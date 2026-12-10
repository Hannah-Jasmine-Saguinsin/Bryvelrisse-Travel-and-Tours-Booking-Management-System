<?php
/**
 * account.php: the personal account page (customers and admins).
 *
 * Logged in:  profile details, change password, and every booking inquiry made with this account.
 * Logged out: a "Log in now" screen. After logging in, the visitor comes straight back here.
 */
require_once __DIR__ . '/../back-end/database.php';
require_once __DIR__ . '/../back-end/helpers.php';

$user = null;
$hasAvatar = false;
$hasActive = false;
$hasSoft = false; // booking_inquiries.deleted_at (database/old/soft_delete.sql)
$hasSeniors = false; // booking_inquiries.seniors_pwd (database/old/seniors_pwd.sql)
if (!empty($_SESSION['user_id'])) {
    try {
        // Profile pictures need the users.avatar column (database/old/add_avatar.sql). Work without it too.
        $hasAvatar = (bool) $pdo->query("SHOW COLUMNS FROM users LIKE 'avatar'")->fetch();
        $hasActive = (bool) $pdo->query("SHOW COLUMNS FROM users LIKE 'is_active'")->fetch();
        $hasSoft = (bool) $pdo->query("SHOW COLUMNS FROM booking_inquiries LIKE 'deleted_at'")->fetch();
        $hasSeniors = (bool) $pdo->query("SHOW COLUMNS FROM booking_inquiries LIKE 'seniors_pwd'")->fetch(); // database/old/seniors_pwd.sql
        $stmt = $pdo->prepare('SELECT id, full_name, email, phone, role, created_at' . ($hasAvatar ? ', avatar' : '') . ($hasActive ? ', is_active' : '') . ' FROM users WHERE id = ?');
        $stmt->execute([(int) $_SESSION['user_id']]);
        $user = $stmt->fetch() ?: null;
        if ($user && $hasActive && (int) $user['is_active'] !== 1) $user = null; // deactivated by an admin
    } catch (PDOException $e) {
        error_log('account.php: ' . $e->getMessage());
    }
    if (!$user) { // the account was deleted or deactivated while this visitor was still logged in
        $_SESSION = [];
        session_regenerate_id(true);
    }
}

/* ---------------------------------------------------------------- Guest: "Log in now" */
if (!$user) {
    $_SESSION['after_login'] = 'account.php'; // login_back-end.php sends them back here
}

$flash = $_SESSION['acct_flash'] ?? null;
unset($_SESSION['acct_flash']);
$errors = ['profile' => [], 'password' => []];
$formName = $user['full_name'] ?? '';
$formPhone = $user['phone'] ?? '';

/* ---------------------------------------------------------------- Helpers */
const TRIP_TYPES = ['Package Tour', 'Custom Itinerary', 'Honeymoon', 'Family', 'Group', 'Business'];
const AVATAR_DIR = __DIR__ . '/../uploads/avatars';

function back_with(string $type, string $msg, string $anchor = ''): void
{
    $_SESSION['acct_flash'] = ['type' => $type, 'msg' => $msg];
    header('Location: account.php' . $anchor);
    exit;
}

/** Deletes an avatar file, but only if the stored path is one we created ourselves. */
function delete_avatar_file(?string $path): void
{
    if ($path && preg_match('#^uploads/avatars/u\d+_[a-f0-9]{16}\.(jpg|png|webp)$#D', $path)) {
        $full = __DIR__ . '/../' . $path;
        if (is_file($full)) @unlink($full);
    }
}

/** Validates an uploaded picture and saves a cropped square copy. Returns [relative path, error]. */
function save_avatar(array $file, int $userId): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return [null, 'Choose a picture first.'];
    if (($file['error'] ?? 0) === UPLOAD_ERR_INI_SIZE || ($file['error'] ?? 0) === UPLOAD_ERR_FORM_SIZE) return [null, 'That picture is too large (2 MB maximum).'];
    if (($file['error'] ?? 0) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) return [null, 'The upload failed. Please try again.'];
    if ($file['size'] > 2 * 1024 * 1024) return [null, 'That picture is too large (2 MB maximum).'];

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $info = @getimagesize($file['tmp_name']);
    if (!isset($types[$mime]) || !$info || $info[0] < 1 || $info[1] < 1 || $info[0] > 6000 || $info[1] > 6000) {
        return [null, 'Please upload a JPG, PNG or WebP picture.'];
    }
    if (!is_dir(AVATAR_DIR) && !@mkdir(AVATAR_DIR, 0755, true)) return [null, 'The pictures folder could not be created.'];

    $name = 'u' . $userId . '_' . bin2hex(random_bytes(8));
    $loader = ['image/jpeg' => 'imagecreatefromjpeg', 'image/png' => 'imagecreatefrompng', 'image/webp' => 'imagecreatefromwebp'][$mime];
    if (extension_loaded('gd') && function_exists($loader)) {
        // Re-draw as a 400x400 JPEG: removes hidden data and keeps every file small.
        $src = @$loader($file['tmp_name']);
        if (!$src) return [null, 'That picture could not be read.'];
        $side = min($info[0], $info[1]);
        $dst = imagecreatetruecolor(400, 400);
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $src, 0, 0, intdiv($info[0] - $side, 2), intdiv($info[1] - $side, 2), 400, 400, $side, $side);
        $ok = imagejpeg($dst, AVATAR_DIR . '/' . $name . '.jpg', 85);
        imagedestroy($src);
        imagedestroy($dst);
        return $ok ? ['uploads/avatars/' . $name . '.jpg', null] : [null, 'The picture could not be saved.'];
    }
    $ext = $types[$mime]; // no GD: keep the validated original
    return move_uploaded_file($file['tmp_name'], AVATAR_DIR . '/' . $name . '.' . $ext)
        ? ['uploads/avatars/' . $name . '.' . $ext, null] : [null, 'The picture could not be saved.'];
}

/* ---------------------------------------------------------------- POST (logged in only) */
if ($user && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST) && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        back_with('err', 'That file is too large. Please choose a picture under 2 MB.');
    }
    if (!csrf_valid('account_csrf', post_string('csrf_token'))) {
        back_with('err', 'Your session expired. Please try again.');
    }
    $action = post_string('action');
    try {
        if ($action === 'update_profile') {
            $formName = post_string('full_name');
            $formPhone = preg_replace('/[\s\-()]/', '', post_string('phone'));
            if (!valid_person_name($formName, 2, 120)) $errors['profile'][] = 'Enter a valid full name (letters, spaces, . \' - only).';
            if ($formPhone !== '' && !preg_match('/^\+639\d{9}$/', $formPhone)) $errors['profile'][] = 'Phone must be a PH mobile number like +639171234567 (or leave it blank).';
            if (!$errors['profile']) {
                $pdo->prepare('UPDATE users SET full_name = ?, phone = ? WHERE id = ?')->execute([$formName, $formPhone ?: null, $user['id']]);
                $_SESSION['full_name'] = $formName;
                $_SESSION['first_name'] = preg_split('/\s+/', $formName)[0];
                back_with('ok', 'Your details were saved.');
            }
        } elseif ($action === 'change_password') {
            $current = post_raw('current_password');
            $new = post_raw('new_password');
            $confirm = post_raw('confirm_password');
            $hash = $pdo->prepare('SELECT password FROM users WHERE id = ?');
            $hash->execute([$user['id']]);
            if (!password_verify($current, (string) $hash->fetchColumn())) $errors['password'][] = 'Your current password is not correct.';
            if (!valid_password($new)) $errors['password'][] = 'New password needs 8-64 characters with uppercase, lowercase and a number, and no spaces.';
            elseif ($new !== $confirm) $errors['password'][] = 'The new passwords do not match.';
            if (!$errors['password']) {
                $newHash = password_hash($new, PASSWORD_DEFAULT);
                $pdo->prepare('UPDATE users SET password = ? WHERE id = ?')->execute([$newHash, $user['id']]);
                $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?')->execute([$user['id']]);
                session_regenerate_id(true);
                $_SESSION['pw_fp'] = password_fingerprint($newHash); // this device stays in; every other device is signed out
                back_with('ok', 'Your password was changed.');
            }
        } elseif ($action === 'upload_avatar' && $hasAvatar) {
            [$path, $err] = save_avatar($_FILES['avatar'] ?? [], (int) $user['id']);
            if ($err) back_with('err', $err);
            $pdo->prepare('UPDATE users SET avatar = ? WHERE id = ?')->execute([$path, $user['id']]);
            delete_avatar_file($user['avatar'] ?? null);
            back_with('ok', 'Your profile picture was updated.');
        } elseif ($action === 'remove_avatar' && $hasAvatar) {
            $pdo->prepare('UPDATE users SET avatar = NULL WHERE id = ?')->execute([$user['id']]);
            delete_avatar_file($user['avatar'] ?? null);
            back_with('ok', 'Your profile picture was removed.');
        } elseif ($action === 'update_booking') {
            $bid = filter_var(post_string('booking_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $adults = filter_var(post_string('adults'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]]);
            $children = filter_var(post_string('children'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 99]]);
            $trip = post_string('trip_type');
            $budget = post_string('budget_range');
            $phone = post_string('phone');
            $notes = post_string('special_requests');
            if (!$bid || $adults === false || $children === false || !in_array($trip, TRIP_TYPES, true)
                || mb_strlen($budget) > 80 || mb_strlen($notes) > 5000
                || !preg_match('/^[0-9+().\s-]{6,30}$/D', $phone) || !preg_match('/[0-9]/', $phone)) {
                back_with('err', 'Please check the booking details (travelers, phone and trip type) and try again.', '#bookings');
            }
            // Only your own booking, and only while it is still new (our consultant has not started on it).
            $upd = $pdo->prepare("UPDATE booking_inquiries SET adults = ?, children = ?," . ($hasSeniors ? " seniors_pwd = LEAST(seniors_pwd, " . ((int) $adults + (int) $children) . ")," : "") . " trip_type = ?, budget_range = ?, phone = ?, special_requests = ?
                WHERE id = ? AND user_id = ? AND status = 'new'" . ($hasSoft ? ' AND deleted_at IS NULL' : ''));
            $upd->execute([$adults, $children, $trip, $budget ?: null, $phone, $notes ?: null, $bid, $user['id']]);
            if ($upd->rowCount() === 0) {
                $own = $pdo->prepare("SELECT status FROM booking_inquiries WHERE id = ? AND user_id = ?" . ($hasSoft ? ' AND deleted_at IS NULL' : ''));
                $own->execute([$bid, $user['id']]);
                $st = $own->fetchColumn();
                back_with($st === 'new' || $st === false ? ($st === false ? 'err' : 'ok') : 'err',
                    $st === false ? 'That booking was not found.' : ($st === 'new' ? 'No changes were made.' : 'This booking is already being handled, so it can no longer be edited here. Please contact us.'), '#bookings');
            }
            back_with('ok', 'Your booking was updated.', '#bookings');
        } elseif ($action === 'delete_booking') {
            // Soft delete: it disappears from this page, but our staff keep the record (deleted_at is set).
            $bid = filter_var(post_string('booking_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if (!$hasSoft) back_with('err', 'Deleting is not available yet. Please try again later.', '#bookings');
            $del = $pdo->prepare("UPDATE booking_inquiries SET deleted_at = NOW() WHERE id = ? AND user_id = ? AND status IN ('new','closed') AND deleted_at IS NULL");
            $del->execute([$bid ?: 0, $user['id']]);
            back_with($del->rowCount() ? 'ok' : 'err',
                $del->rowCount() ? 'The booking was deleted.' : 'This booking is already being handled, so it cannot be deleted here. Please contact us to cancel it.', '#bookings');
        }
    } catch (PDOException $e) {
        error_log('account.php: ' . $e->getMessage());
        back_with('err', 'Something went wrong. Please try again.');
    }
}

/* ---------------------------------------------------------------- Page data */
$bookings = [];
if ($user) {
    try {
        $stmt = $pdo->prepare('SELECT i.id, i.created_at, i.status, i.adults, i.children,' . ($hasSeniors ? ' i.seniors_pwd,' : '') . ' i.trip_type, i.budget_range, i.special_requests, i.phone,
                p.name AS package_name, p.destination, d.depart_date, d.return_date, d.departure_city
            FROM booking_inquiries i
            JOIN packages p ON p.id = i.package_id
            JOIN package_departures d ON d.id = i.package_departure_id
            WHERE i.user_id = ?' . ($hasSoft ? ' AND i.deleted_at IS NULL' : '') . '
            ORDER BY i.created_at DESC LIMIT 100');
        $stmt->execute([$user['id']]);
        $bookings = $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log('account.php bookings: ' . $e->getMessage());
    }
}
$csrf = csrf_token('account_csrf');

function pretty_date(?string $d): string
{
    return $d ? date('M j, Y', strtotime($d)) : '—';
}
$statusLabel = ['new' => 'Received', 'contacted' => 'In progress', 'closed' => 'Closed'];
$initials = '';
if ($user) {
    foreach (array_slice(preg_split('/\s+/', trim($user['full_name'])), 0, 2) as $part) $initials .= mb_strtoupper(mb_substr($part, 0, 1));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $user ? 'My Account' : 'Log In' ?> | Bryvelrisse Travel and Tours</title>

    <!-- Icons (Font Awesome, stored locally) -->
    <link rel="stylesheet" href="../assets/vendor/fontawesome/css/all.min.css">

    <!-- Styles: global first, then this page -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/navbar.css">
    <link rel="stylesheet" href="../assets/css/account.css">

    <!-- Scripts (defer = run after the HTML has loaded) -->
    <script src="../assets/js/navbar.js" defer></script>
    <script src="../assets/js/account.js" defer></script>
</head>
<body>

<?php
$activePage = 'account';
$root = '../';
include __DIR__ . '/../includes/navbar.php';
?>

<?php if (!$user): ?>
    <header class="acct-hero"><div class="acct-hero-in"><small>Your trips, in one place</small><h1>My account</h1></div></header>
    <main class="login-now">
        <div class="card">
            <h2>Log in to see your bookings</h2>
            <p class="lead">Log in to see your bookings, keep your details up to date and book faster. No account yet? Creating one takes a minute.</p>
            <div class="actions">
                <a class="btn btn-gold" href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Log in or sign up</a>
                <a class="btn btn-ghost" href="destinations.php">Keep browsing destinations</a>
            </div>
        </div>
    </main>
<?php else: ?>
    <header class="acct-hero"><div class="acct-hero-in"><small>Welcome back</small><h1>Hi, <?= h(preg_split('/\s+/', trim($user['full_name']))[0]) ?></h1></div></header>
    <main class="acct-wrap">
        <aside>
            <div class="card profile-card">
                <div class="avatar-wrap">
                    <?php if (!empty($user['avatar'])): ?>
                        <button type="button" class="avatar avatar-view" id="avatar-view" aria-label="View profile picture" title="View picture"><img src="../<?= h($user['avatar']) ?>" alt="Your profile picture"></button>
                    <?php else: ?>
                        <div class="avatar" aria-hidden="true"><span><?= h($initials) ?></span></div>
                    <?php endif; ?>
                    <?php if ($hasAvatar): ?>
                        <button type="button" class="avatar-badge badge-edit" id="avatar-pick" aria-label="<?= !empty($user['avatar']) ? 'Change picture' : 'Add picture' ?>" title="<?= !empty($user['avatar']) ? 'Change picture' : 'Add picture' ?>"><i class="fa-solid fa-pencil"></i></button>
                        <?php if (!empty($user['avatar'])): ?>
                        <form method="post" action="account.php" class="badge-form" data-confirm="Remove your profile picture?">
                            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                            <input type="hidden" name="action" value="remove_avatar">
                            <button type="submit" class="avatar-badge badge-remove" aria-label="Remove picture" title="Remove picture"><i class="fa-solid fa-trash"></i></button>
                        </form>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
                <?php if ($hasAvatar): ?>
                <form method="post" action="account.php" enctype="multipart/form-data" id="avatar-form" hidden>
                    <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                    <input type="hidden" name="action" value="upload_avatar">
                    <input type="file" name="avatar" id="avatar-input" accept="image/jpeg,image/png,image/webp">
                </form>
                <?php endif; ?>
                <?php if (!empty($user['avatar'])): ?>
                <dialog id="avatar-dialog" class="avatar-dialog"><button type="button" class="dialog-close" aria-label="Close" id="avatar-close"><i class="fa-solid fa-xmark"></i></button><img src="../<?= h($user['avatar']) ?>" alt="Your profile picture, full size"></dialog>
                <?php endif; ?>
                <h3><?= h($user['full_name']) ?></h3>
                <div class="email"><?= h($user['email']) ?></div>
                <span class="role <?= h($user['role']) ?>"><?= h($user['role']) ?></span>
                <div class="facts">
                    <div><span>Phone</span><span><?= h($user['phone'] ?: 'Not added') ?></span></div>
                    <div><span>Member since</span><span><?= h(pretty_date($user['created_at'])) ?></span></div>
                    <div><span>Bookings</span><span><?= count($bookings) ?></span></div>
                </div>
                <div class="side-links">
                    <a class="btn btn-gold" href="booking.php"><i class="fa-solid fa-plane"></i> Book a trip</a>
                    <?php if ($user['role'] === 'admin'): ?><a class="btn btn-primary" href="../admin/dashboard.php"><i class="fa-solid fa-gauge"></i> Admin dashboard</a><?php endif; ?>
                    <form method="post" action="../back-end/logout.php"><input type="hidden" name="csrf_token" value="<?= h(csrf_token('logout_csrf')) ?>"><button type="submit" class="btn btn-ghost btn-logout"><i class="fa-solid fa-right-from-bracket"></i> Log out</button></form>
                </div>
            </div>
        </aside>

        <div>
            <?php if ($flash): ?><div class="flash <?= h($flash['type']) ?>" role="status"><?= h($flash['msg']) ?></div><?php endif; ?>

            <section class="card" id="bookings">
                <h2>My bookings</h2>
                <p class="lead">Every booking inquiry you made while logged in. Our travel consultant contacts you to confirm the details and pricing.</p>
                <?php if (!$bookings): ?>
                    <div class="empty">No bookings yet. When you send an inquiry, it shows up here with its reference number.<br><a href="booking.php">Plan your first trip</a></div>
                <?php else: foreach ($bookings as $b): ?>
                    <article class="booking">
                        <div class="booking-top">
                            <div>
                                <div class="ref">BTT-<?= str_pad((string) (int) $b['id'], 6, '0', STR_PAD_LEFT) ?></div>
                                <h3><?= h($b['package_name']) ?></h3>
                                <div class="meta"><?= h($b['destination']) ?></div>
                            </div>
                            <span class="chip chip-<?= h($b['status']) ?>"><?= h($statusLabel[$b['status']] ?? $b['status']) ?></span>
                        </div>
                        <div class="meta">
                            Departs <?= h(pretty_date($b['depart_date'])) ?> from <?= h($b['departure_city']) ?><?= $b['return_date'] ? ', returns ' . h(pretty_date($b['return_date'])) : '' ?><br>
                            <?= (int) $b['adults'] ?> adult<?= (int) $b['adults'] === 1 ? '' : 's' ?><?= (int) $b['children'] ? ', ' . (int) $b['children'] . ' child' . ((int) $b['children'] === 1 ? '' : 'ren') : '' ?><?= !empty($b['seniors_pwd']) ? ' (' . (int) $b['seniors_pwd'] . ' senior citizen / PWD)' : '' ?>
                            &middot; <?= h($b['trip_type']) ?><br>
                            Sent <?= h(pretty_date($b['created_at'])) ?>
                        </div>
                        <?php if ($b['budget_range'] || $b['special_requests']): ?>
                        <details>
                            <summary>More details</summary>
                            <?php if ($b['budget_range']): ?><p><strong>Budget:</strong> <?= h($b['budget_range']) ?></p><?php endif; ?>
                            <?php if ($b['special_requests']): ?><p><strong>Your notes:</strong> <?= h($b['special_requests']) ?></p><?php endif; ?>
                        </details>
                        <?php endif; ?>
                        <?php $canEdit = $b['status'] === 'new'; $canDelete = $hasSoft && in_array($b['status'], ['new', 'closed'], true); $bid = (int) $b['id']; ?>
                        <?php if ($canEdit || $canDelete): ?>
                        <div class="booking-actions">
                            <?php if ($canEdit): ?><button type="button" class="btn btn-ghost btn-sm" data-edit="edit-<?= $bid ?>" aria-expanded="false" aria-controls="edit-<?= $bid ?>"><i class="fa-solid fa-pen"></i> Edit</button><?php endif; ?>
                            <?php if ($canDelete): ?>
                            <form method="post" action="account.php#bookings" data-confirm="Delete this booking? This cannot be undone.">
                                <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                                <input type="hidden" name="action" value="delete_booking">
                                <input type="hidden" name="booking_id" value="<?= $bid ?>">
                                <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Delete</button>
                            </form>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        <?php if (!$canEdit): ?><p class="locked"><i class="fa-solid fa-lock"></i> Our consultant is already handling this booking, so it can no longer be edited. Please contact us for changes.</p><?php endif; ?>
                        <?php if ($canEdit): ?>
                        <form class="edit-form" id="edit-<?= $bid ?>" method="post" action="account.php#bookings" hidden>
                            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                            <input type="hidden" name="action" value="update_booking">
                            <input type="hidden" name="booking_id" value="<?= $bid ?>">
                            <div class="form-grid">
                                <div><label for="ad-<?= $bid ?>">Adults</label><input type="number" id="ad-<?= $bid ?>" name="adults" min="1" max="99" required value="<?= (int) $b['adults'] ?>"></div>
                                <div><label for="ch-<?= $bid ?>">Children (0&ndash;12)</label><input type="number" id="ch-<?= $bid ?>" name="children" min="0" max="99" required value="<?= (int) $b['children'] ?>"></div>
                                <div><label for="tt-<?= $bid ?>">Trip type</label>
                                    <select id="tt-<?= $bid ?>" name="trip_type"><?php foreach (TRIP_TYPES as $t): ?><option<?= $t === $b['trip_type'] ? ' selected' : '' ?>><?= h($t) ?></option><?php endforeach; ?></select></div>
                                <div><label for="ph-<?= $bid ?>">Contact phone</label><input type="text" id="ph-<?= $bid ?>" name="phone" maxlength="30" required value="<?= h($b['phone']) ?>"></div>
                                <div class="full"><label for="bu-<?= $bid ?>">Budget <small>(optional)</small></label><input type="text" id="bu-<?= $bid ?>" name="budget_range" maxlength="80" value="<?= h($b['budget_range'] ?? '') ?>"></div>
                                <div class="full"><label for="sr-<?= $bid ?>">Notes <small>(optional)</small></label><textarea id="sr-<?= $bid ?>" name="special_requests" rows="3" maxlength="5000"><?= h($b['special_requests'] ?? '') ?></textarea></div>
                            </div>
                            <p class="locked">The package and departure date cannot be changed here. To switch, delete this booking and make a new one.</p>
                            <p class="form-actions"><button class="btn btn-primary btn-sm" type="submit">Save changes</button> <button class="btn btn-ghost btn-sm" type="button" data-edit="edit-<?= $bid ?>">Cancel</button></p>
                        </form>
                        <?php endif; ?>
                    </article>
                <?php endforeach; endif; ?>
            </section>

            <?php $editingDetails = (bool) $errors['profile']; ?>
            <section class="card" id="details">
                <div class="card-head">
                    <div>
                        <h2>Personal information</h2>
                        <p class="lead">These details are used to prefill your bookings.</p>
                    </div>
                    <button type="button" class="icon-btn" id="edit-details-btn" aria-label="Edit personal information" title="Edit" aria-expanded="<?= $editingDetails ? 'true' : 'false' ?>" aria-controls="details-form"><i class="fa-solid fa-pencil"></i></button>
                </div>
                <?php if ($errors['profile']): ?><ul class="errors"><?php foreach ($errors['profile'] as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul><?php endif; ?>
                <dl class="info-list" id="details-view"<?= $editingDetails ? ' hidden' : '' ?>>
                    <div class="full"><dt>Full name</dt><dd><?= h($user['full_name']) ?></dd></div>
                    <div><dt>Email</dt><dd><?= h($user['email']) ?></dd></div>
                    <div><dt>Phone</dt><dd><?= h($user['phone'] ?: 'Not added') ?></dd></div>
                </dl>
                <form method="post" action="account.php#details" autocomplete="off" id="details-form"<?= $editingDetails ? '' : ' hidden' ?>>
                    <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                    <input type="hidden" name="action" value="update_profile">
                    <div class="form-grid">
                        <div class="full"><label for="full_name">Full name</label><input type="text" id="full_name" name="full_name" maxlength="120" required value="<?= h($formName) ?>"></div>
                        <div><label for="email">Email <small>(to change it, contact us)</small></label><input type="email" id="email" value="<?= h($user['email']) ?>" readonly></div>
                        <div><label for="phone">Phone <small>(+639171234567)</small></label><input type="text" id="phone" name="phone" maxlength="30" value="<?= h($formPhone) ?>"></div>
                    </div>
                    <p class="form-actions"><button class="btn btn-primary" type="submit">Save details</button> <button class="btn btn-ghost" type="button" id="cancel-details">Cancel</button></p>
                </form>
            </section>

            <section class="card" id="password">
                <h2>Change password</h2>
                <p class="lead">Use at least 8 characters with an uppercase letter, a lowercase letter and a number.</p>
                <?php if ($errors['password']): ?><ul class="errors"><?php foreach ($errors['password'] as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul><?php endif; ?>
                <form method="post" action="account.php#password" autocomplete="off">
                    <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                    <input type="hidden" name="action" value="change_password">
                    <div class="form-grid">
                        <div class="full"><label for="current_password">Current password</label><input type="password" id="current_password" name="current_password" maxlength="64" autocomplete="current-password" required></div>
                        <div><label for="new_password">New password</label><input type="password" id="new_password" name="new_password" maxlength="64" autocomplete="new-password" required></div>
                        <div><label for="confirm_password">Confirm new password</label><input type="password" id="confirm_password" name="confirm_password" maxlength="64" autocomplete="new-password" required></div>
                    </div>
                    <p class="form-actions"><button class="btn btn-primary" type="submit">Change password</button></p>
                </form>
            </section>
        </div>
    </main>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
