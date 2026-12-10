<?php
/**
 * admin/users.php: manage user accounts (Create, Read, Update, Deactivate = soft delete, Delete forever = hard delete).
 *
 *   users.php            list of accounts, with search and a role filter
 *   users.php?new=1      create an account (customer or admin)
 *   users.php?edit=ID    edit details, change role, set a new password, see their inquiries
 *
 * Every change is a POST with a CSRF token, then a redirect. Only admins can open it.
 * Safety rules: you cannot delete or demote yourself, and the last admin can never be removed.
 */
require_once __DIR__ . '/../back-end/database.php';
require_once __DIR__ . '/../back-end/helpers.php';
require_admin();

const ROLES = ['customer', 'admin'];

function flash(string $type, string $msg): void
{
    $_SESSION['usr_flash'] = ['type' => $type, 'msg' => $msg];
}

function go(string $to): void
{
    header('Location: ' . $to);
    exit;
}

/** Same phone rule as the sign-up form: +639XXXXXXXXX. Blank is allowed. */
function clean_phone(string $raw): string
{
    return preg_replace('/[\s\-()]/', '', $raw);
}

$csrf = csrf_token('admin_csrf');
$me = (int) $_SESSION['user_id'];
$errors = [];
$form = null;

/** How many admins exist (used to protect the last one). */
function admin_count(PDO $pdo): int
{
    return (int) $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin' AND is_active = 1")->fetchColumn();
}

// Needs database/old/soft_delete.sql (adds users.is_active). Say so clearly instead of crashing.
if (!$pdo->query("SHOW COLUMNS FROM users LIKE 'is_active'")->fetch()) {
    http_response_code(500);
    exit('<p style="font-family:sans-serif;padding:2rem">Please run <strong>database/old/soft_delete.sql</strong> in phpMyAdmin first, then reload this page.</p>');
}

/* ------------------------------------------------------------------ POST actions */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid('admin_csrf', post_string('csrf_token'))) {
        flash('err', 'Your session expired. Please try again.');
        go('users.php');
    }
    $action = post_string('action');
    $uid = filter_var(post_string('user_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    try {
        /* ---- Create / update ---- */
        if ($action === 'save_user') {
            $name = post_string('full_name');
            $email = strtolower(post_string('email'));
            $phone = clean_phone(post_string('phone'));
            $role = post_string('role');
            $password = post_raw('password');
            $form = ['id' => $uid ?: 0, 'full_name' => $name, 'email' => $email, 'phone' => post_string('phone'), 'role' => $role];

            if (!valid_person_name($name, 2, 120)) $errors[] = 'Enter a valid full name (letters, spaces, . \' - only; 2 to 120 characters).';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $errors[] = 'Enter a valid email address.';
            if ($phone !== '' && !preg_match('/^\+639\d{9}$/', $phone)) $errors[] = 'Phone must be a PH mobile number like +639171234567 (or leave it blank).';
            if (!in_array($role, ROLES, true)) $errors[] = 'Choose a role.';
            if (!$uid && $password === '') $errors[] = 'Enter a password for the new account.';
            if ($password !== '' && !valid_password($password)) $errors[] = 'Password needs 8-64 characters with uppercase, lowercase and a number, and no spaces.';

            if (!$errors) {
                $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email = ? AND id <> ?');
                $stmt->execute([$email, $uid ?: 0]);
                if ((int) $stmt->fetchColumn() > 0) $errors[] = 'Another account already uses that email.';
            }
            if (!$errors && $uid) {
                $cur = $pdo->prepare('SELECT role, is_active FROM users WHERE id = ?');
                $cur->execute([$uid]);
                $curRow = $cur->fetch();
                if (!$curRow) { flash('err', 'That user was not found.'); go('users.php'); }
                $currentRole = $curRow['role'];
                if ($currentRole === 'admin' && $role !== 'admin' && ($uid === $me || ((int) $curRow['is_active'] === 1 && admin_count($pdo) <= 1))) {
                    $errors[] = $uid === $me ? 'You cannot remove your own admin role.' : 'This is the last admin, so it cannot be demoted.';
                }
            }

            if (!$errors) {
                if ($uid) {
                    $pdo->prepare('UPDATE users SET full_name = ?, email = ?, phone = ?, role = ? WHERE id = ?')
                        ->execute([$name, $email, $phone ?: null, $role, $uid]);
                    if ($password !== '') {
                        $newHash = password_hash($password, PASSWORD_DEFAULT);
                        $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([$newHash, $uid]);
                        $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$uid]); // old reset links stop working
                        if ($uid === $me) $_SESSION['pw_fp'] = password_fingerprint($newHash); // the user's other sessions end; yours stays
                    }
                    if ($uid === $me) { // keep the logged-in admin's session in step
                        $_SESSION['full_name'] = $name;
                        $_SESSION['first_name'] = preg_split('/\s+/', $name)[0];
                        $_SESSION['email'] = $email;
                    }
                    flash('ok', 'Account saved.');
                    go('users.php?edit=' . $uid);
                }
                $pdo->prepare('INSERT INTO users (full_name, email, phone, password, role) VALUES (?,?,?,?,?)')
                    ->execute([$name, $email, $phone ?: null, password_hash($password, PASSWORD_DEFAULT), $role]);
                flash('ok', 'Account created.');
                go('users.php?edit=' . (int) $pdo->lastInsertId());
            }
        }

        /* ---- Deactivate / reactivate (soft delete) ---- */
        elseif (($action === 'deactivate_user' || $action === 'reactivate_user') && $uid) {
            $cur = $pdo->prepare('SELECT role, is_active FROM users WHERE id = ?');
            $cur->execute([$uid]);
            $row = $cur->fetch();
            if (!$row) {
                flash('err', 'That user was not found.');
            } elseif ($action === 'reactivate_user') {
                $pdo->prepare('UPDATE users SET is_active = 1 WHERE id = ?')->execute([$uid]);
                flash('ok', 'Account reactivated. They can log in again.');
            } elseif ($uid === $me) {
                flash('err', 'You cannot deactivate your own account while logged in.');
            } elseif ($row['role'] === 'admin' && (int) $row['is_active'] === 1 && admin_count($pdo) <= 1) {
                flash('err', 'This is the last active admin, so it cannot be deactivated.');
            } else {
                // Nothing is erased: their bookings and messages stay linked. They just cannot log in.
                $pdo->prepare('UPDATE users SET is_active = 0 WHERE id = ?')->execute([$uid]);
                $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$uid]);
                flash('ok', 'Account deactivated. Their data is kept and you can reactivate it any time.');
            }
            go('users.php');
        }

        /* ---- Delete permanently (hard delete): only a deactivated account with no bookings ---- */
        elseif ($action === 'purge_user' && $uid) {
            $cur = $pdo->prepare('SELECT is_active, (SELECT COUNT(*) FROM booking_inquiries i WHERE i.user_id = users.id) AS n FROM users WHERE id = ?');
            $cur->execute([$uid]);
            $row = $cur->fetch();
            if (!$row) {
                flash('err', 'That user was not found.');
            } elseif ($uid === $me || (int) $row['is_active'] === 1) {
                flash('err', 'Deactivate the account first. Only deactivated accounts can be deleted permanently.');
            } elseif ((int) $row['n'] > 0) {
                flash('err', 'This account has bookings, so it can only stay deactivated.');
            } else {
                $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$uid]);
                flash('ok', 'Account permanently deleted.');
            }
            go('users.php');
        } else {
            go('users.php');
        }
    } catch (PDOException $e) {
        error_log('admin/users.php: ' . $e->getMessage());
        flash('err', ($e->errorInfo[1] ?? 0) === 1062 ? 'Another account already uses that email.' : 'Something went wrong while saving. Please try again.');
        go($uid ? 'users.php?edit=' . $uid : 'users.php');
    }
}

/* ------------------------------------------------------------------ Page data */
$flash = $_SESSION['usr_flash'] ?? null;
unset($_SESSION['usr_flash']);

$editId = filter_var(get_string('edit'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (!$editId && $form !== null && !empty($form['id'])) $editId = (int) $form['id'];
$isNew = get_string('new') !== '' || ($form !== null && empty($form['id']));
$user = null; $inquiries = [];

if ($editId) {
    $stmt = $pdo->prepare('SELECT id, full_name, email, phone, role, is_active, created_at FROM users WHERE id = ?');
    $stmt->execute([$editId]);
    $user = $stmt->fetch();
    if (!$user) { flash('err', 'That user was not found.'); go('users.php'); }
    $stmt = $pdo->prepare('SELECT i.id, i.created_at, i.status, p.name AS package_name
        FROM booking_inquiries i JOIN packages p ON p.id = i.package_id
        WHERE i.user_id = ? ORDER BY i.created_at DESC LIMIT 10');
    $stmt->execute([$editId]);
    $inquiries = $stmt->fetchAll();
}

$showForm = $isNew || $user;
$values = $form ?? ($user ?: ['id' => 0, 'full_name' => '', 'email' => '', 'phone' => '', 'role' => 'customer']);

$list = []; $q = ''; $roleFilter = '';
if (!$showForm) {
    $q = get_string('q');
    $roleFilter = get_string('role');
    $where = []; $params = [];
    if ($q !== '') {
        $like = '%' . str_replace(['|', '%', '_'], ['||', '|%', '|_'], $q) . '%';
        $where[] = "(u.full_name LIKE ? ESCAPE '|' OR u.email LIKE ? ESCAPE '|')";
        array_push($params, $like, $like);
    }
    if (in_array($roleFilter, ROLES, true)) { $where[] = 'u.role = ?'; $params[] = $roleFilter; }
    $sql = 'SELECT u.id, u.full_name, u.email, u.phone, u.role, u.is_active, u.created_at,
                   (SELECT COUNT(*) FROM booking_inquiries i WHERE i.user_id = u.id) AS inquiries
            FROM users u' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY u.is_active DESC, u.role, u.created_at DESC LIMIT 500';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $list = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users | Bryvelrisse Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="bar">
    <strong>Bryvelrisse Admin</strong>
    <nav aria-label="Admin">
        <span class="bar__who"><?= h($_SESSION['first_name'] ?? 'Admin') ?></span>
        <a href="dashboard.php">Inbox</a><a href="packages.php">Packages</a><a href="users.php" aria-current="page">Users</a>
        <span class="bar__sep" aria-hidden="true"></span>
        <a href="../index.php">View site</a><a href="../pages/account.php">My account</a>
    </nav>
</div>
<div class="wrap">
<?php if ($flash): ?><div class="flash <?= h($flash['type']) ?>"><?= h($flash['msg']) ?></div><?php endif; ?>

<?php if (!$showForm): ?>
    <!-- ===================== LIST ===================== -->
    <h1>Users</h1>
    <p class="sub">Everyone who has an account. Customers sign up on the site; you can also create, edit or remove accounts here.</p>
    <form class="toolbar" method="get" action="users.php">
        <input type="search" name="q" value="<?= h($q) ?>" placeholder="Search by name or email" aria-label="Search users">
        <select name="role" aria-label="Filter by role">
            <option value="">All roles</option>
            <?php foreach (ROLES as $r): ?><option value="<?= h($r) ?>" <?= $roleFilter === $r ? 'selected' : '' ?>><?= h(ucfirst($r)) ?></option><?php endforeach; ?>
        </select>
        <button class="btn btn-ghost" type="submit">Search</button>
        <a class="btn btn-gold" href="users.php?new=1">+ New user</a>
    </form>
    <div class="card card-table card-list">
    <?php if (!$list): ?>
        <p class="muted empty-note">No users found.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Name</th><th>Phone</th><th>Role</th><th>Inquiries</th><th>Joined</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($list as $r): ?>
                <tr>
                    <td><strong><?= h($r['full_name']) ?></strong><?= (int) $r['id'] === $me ? ' <span class="muted">(you)</span>' : '' ?><?= (int) $r['is_active'] === 1 ? '' : ' <span class="b b-closed">inactive</span>' ?><br><span class="muted"><?= h($r['email']) ?></span></td>
                    <td><?= h($r['phone'] ?: '—') ?></td>
                    <td><span class="b b-<?= h($r['role']) ?>"><?= h($r['role']) ?></span></td>
                    <td><?= (int) $r['inquiries'] ?></td>
                    <td><?= h(substr((string) $r['created_at'], 0, 10)) ?></td>
                    <td class="actions">
                        <a class="btn btn-sm" href="users.php?edit=<?= (int) $r['id'] ?>">Edit</a>
                        <?php if ((int) $r['id'] !== $me): ?>
                            <?php if ((int) $r['is_active'] === 1): ?>
                            <form method="post" action="users.php" onsubmit="return confirm('Deactivate this account? They will not be able to log in, but nothing is erased and you can reactivate it later.');">
                                <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                                <input type="hidden" name="action" value="deactivate_user">
                                <input type="hidden" name="user_id" value="<?= (int) $r['id'] ?>">
                                <button class="btn btn-sm btn-danger" type="submit">Deactivate</button>
                            </form>
                            <?php else: ?>
                            <form method="post" action="users.php">
                                <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                                <input type="hidden" name="action" value="reactivate_user">
                                <input type="hidden" name="user_id" value="<?= (int) $r['id'] ?>">
                                <button class="btn btn-sm" type="submit">Reactivate</button>
                            </form>
                            <?php if ((int) $r['inquiries'] === 0): ?>
                            <form method="post" action="users.php" onsubmit="return confirm('Delete this account PERMANENTLY? This cannot be undone.');">
                                <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                                <input type="hidden" name="action" value="purge_user">
                                <input type="hidden" name="user_id" value="<?= (int) $r['id'] ?>">
                                <button class="btn btn-sm btn-danger" type="submit">Delete forever</button>
                            </form>
                            <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    </div>

<?php else: ?>
    <!-- ===================== CREATE / EDIT ===================== -->
    <p><a href="users.php">&larr; Back to all users</a></p>
    <h1><?= $user ? 'Edit user' : 'New user' ?></h1>
    <p class="sub"><?= $user ? h($user['email']) . ' &middot; joined ' . h(substr((string) $user['created_at'], 0, 10)) : 'Create an account for a customer or another admin.' ?></p>

    <?php if ($errors): ?><ul class="errors"><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul><?php endif; ?>

    <form class="card" method="post" action="users.php" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
        <input type="hidden" name="action" value="save_user">
        <input type="hidden" name="user_id" value="<?= (int) ($values['id'] ?? 0) ?>">
        <div class="grid">
            <div class="full"><label for="full_name">Full name *</label><input type="text" id="full_name" name="full_name" maxlength="120" required value="<?= h($values['full_name']) ?>"></div>
            <div><label for="email">Email *</label><input type="email" id="email" name="email" maxlength="150" required value="<?= h($values['email']) ?>"></div>
            <div><label for="phone">Phone <small>(+639171234567, optional)</small></label><input type="text" id="phone" name="phone" maxlength="30" value="<?= h($values['phone']) ?>"></div>
            <div><label for="role">Role *</label>
                <select id="role" name="role"><?php foreach (ROLES as $r): ?><option value="<?= h($r) ?>" <?= $values['role'] === $r ? 'selected' : '' ?>><?= h(ucfirst($r)) ?></option><?php endforeach; ?></select></div>
            <div><label for="password"><?= $user ? 'New password <small>(leave blank to keep the current one)</small>' : 'Password *' ?></label>
                <input type="password" id="password" name="password" maxlength="64" autocomplete="new-password" <?= $user ? '' : 'required' ?>></div>
        </div>
        <p class="form-actions"><button class="btn btn-gold" type="submit"><?= $user ? 'Save changes' : 'Create account' ?></button>
            <a class="btn btn-ghost" href="users.php">Cancel</a></p>
    </form>

    <?php if ($user): ?>
    <div class="card card-table">
        <h2>Recent booking inquiries <span class="muted">(<?= count($inquiries) ?>)</span></h2>
        <?php if (!$inquiries): ?><p class="muted">No inquiries linked to this account.</p><?php else: ?>
        <table>
            <thead><tr><th>#</th><th>Package</th><th>Status</th><th>Received</th></tr></thead>
            <tbody>
            <?php foreach ($inquiries as $i): ?>
                <tr><td><?= (int) $i['id'] ?></td><td><?= h($i['package_name']) ?></td><td><?= h($i['status']) ?></td><td><?= h($i['created_at']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
    <?php endif; ?>
<?php endif; ?>
</div>
</body>
</html>
