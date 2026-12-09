<?php
require_once __DIR__ . '/../back-end/database.php';
require_once __DIR__ . '/../back-end/helpers.php';
require_admin();

// Whitelist: table names and allowed statuses are never taken from user input.
$views = [
    'inquiries' => ['table' => 'booking_inquiries', 'label' => 'Booking inquiries', 'statuses' => ['new', 'contacted', 'closed']],
    'messages'  => ['table' => 'contact_messages',  'label' => 'Messages',          'statuses' => ['new', 'read', 'closed']],
];
$view = get_string('view');
if (!isset($views[$view])) $view = 'inquiries';

// Status update (POST, CSRF-protected), then redirect back (Post/Redirect/Get).
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postView = post_string('view');
    $id = filter_var(post_string('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $status = post_string('status');
    if (isset($views[$postView]) && $id !== false && in_array($status, $views[$postView]['statuses'], true)
        && csrf_valid('admin_csrf', post_string('csrf_token'))) {
        $pdo->prepare('UPDATE ' . $views[$postView]['table'] . ' SET status = ? WHERE id = ?')->execute([$status, $id]);
    }
    header('Location: dashboard.php?view=' . urlencode(isset($views[$postView]) ? $postView : 'inquiries'));
    exit;
}

$csrf = csrf_token('admin_csrf');
$counts = [];
foreach ($views as $key => $v) {
    $counts[$key] = array_fill_keys($v['statuses'], 0);
    foreach ($pdo->query('SELECT status, COUNT(*) AS n FROM ' . $v['table'] . ' GROUP BY status')->fetchAll() as $row) {
        $counts[$key][$row['status']] = (int) $row['n'];
    }
}

if ($view === 'inquiries') {
    $rows = $pdo->query("SELECT i.*, p.name AS package_name, p.destination, d.depart_date, d.return_date, d.departure_city
        FROM booking_inquiries i
        JOIN packages p ON p.id = i.package_id
        JOIN package_departures d ON d.id = i.package_departure_id
        ORDER BY i.created_at DESC LIMIT 200")->fetchAll();
} else {
    $rows = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 200')->fetchAll();
}
$statuses = $views[$view]['statuses'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Bryvelrisse Travel and Tours</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="bar">
    <strong>Bryvelrisse Admin</strong>
    <nav aria-label="Admin">
        <span class="bar__who"><?= h($_SESSION['first_name'] ?? 'Admin') ?></span>
        <a href="dashboard.php" aria-current="page">Inbox</a><a href="packages.php">Packages</a><a href="users.php">Users</a>
        <span class="bar__sep" aria-hidden="true"></span>
        <a href="../index.php">View site</a><a href="../pages/account.php">My account</a>
    </nav>
</div>
<div class="wrap">
    <h1>Inbox</h1>
    <p class="sub">Booking inquiries and contact messages, newest first. Set a status as you work through them so the counts below stay true.</p>

    <div class="tabs">
        <?php foreach ($views as $key => $v): $n = (int) $counts[$key]['new']; ?>
            <a class="tab <?= $key === $view ? 'on' : '' ?>" href="dashboard.php?view=<?= h($key) ?>"<?= $key === $view ? ' aria-current="true"' : '' ?>><?= h($v['label']) ?><span<?= $n ? ' class="has-new"' : '' ?>><?= $n ?> new</span></a>
        <?php endforeach; ?>
    </div>

    <dl class="stats">
        <?php foreach ($statuses as $s): ?>
            <div<?= $s === 'new' && $counts[$view][$s] ? ' class="is-waiting"' : '' ?>><dt><?= h(ucfirst($s)) ?></dt><dd><?= (int) $counts[$view][$s] ?></dd></div>
        <?php endforeach; ?>
        <div><dt>Total</dt><dd><?= (int) array_sum($counts[$view]) ?></dd></div>
    </dl>

    <?php if (!$rows): ?><div class="empty">Nothing here yet. New <?= $view === 'inquiries' ? 'booking inquiries' : 'messages' ?> will appear at the top of this list.</div><?php endif; ?>

    <?php foreach ($rows as $r): ?>
    <div class="entry<?= $r['status'] === 'closed' ? ' is-closed' : '' ?>">
        <div class="row">
            <div>
                <?php if ($view === 'inquiries'): ?>
                    <div class="ref">BTT-<?= str_pad((string) (int) $r['id'], 6, '0', STR_PAD_LEFT) ?></div>
                    <h3><?= h($r['first_name'] . ' ' . $r['last_name']) ?></h3>
                    <div class="meta">
                        <strong><?= h($r['package_name']) ?></strong> (<?= h($r['destination']) ?>)<br>
                        Departs <?= h($r['depart_date']) ?> from <?= h($r['departure_city']) ?><?= $r['return_date'] ? ', returns ' . h($r['return_date']) : '' ?><br>
                        <?= (int) $r['adults'] ?> adult(s), <?= (int) $r['children'] ?> child(ren, 0&ndash;12)
                        &middot; <?php if (($r['seniors_pwd'] ?? null) === null): ?>Seniors/PWD: not asked<?php elseif ((int) $r['seniors_pwd'] > 0): ?><strong>Seniors/PWD: <?= (int) $r['seniors_pwd'] ?></strong><?php else: ?>Seniors/PWD: none<?php endif; ?>
                        &middot; <?= h($r['trip_type']) ?><?= $r['budget_range'] ? ' &middot; Budget ' . h($r['budget_range']) : '' ?><br>
                        <a href="mailto:<?= h($r['email']) ?>"><?= h($r['email']) ?></a> &middot; <a href="tel:<?= h($r['phone']) ?>"><?= h($r['phone']) ?></a><br>
                        Received <?= h($r['created_at']) ?>
                    </div>
                    <?php if (!empty($r['deleted_at'])): ?><div class="msg msg--warn"><strong>Deleted by the customer</strong> on <?= h($r['deleted_at']) ?>. Kept here for your records.</div><?php endif; ?>
                    <?php if ($r['special_requests']): ?><div class="msg"><?= h($r['special_requests']) ?></div><?php endif; ?>
                <?php else: ?>
                    <div class="ref">MSG-<?= str_pad((string) (int) $r['id'], 6, '0', STR_PAD_LEFT) ?></div>
                    <h3><?= h($r['subject']) ?> <small>(<?= h($r['source']) ?> form)</small></h3>
                    <div class="meta">
                        <?= h($r['full_name']) ?> &middot; <a href="mailto:<?= h($r['email']) ?>"><?= h($r['email']) ?></a> &middot; <a href="tel:<?= h($r['phone']) ?>"><?= h($r['phone']) ?></a><br>
                        Received <?= h($r['created_at']) ?>
                    </div>
                    <div class="msg"><?= h($r['message']) ?></div>
                <?php endif; ?>
            </div>
            <div>
                <span class="b b-<?= h($r['status']) ?>"><?= h($r['status']) ?></span>
                <form class="st" method="post" action="dashboard.php">
                    <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                    <input type="hidden" name="view" value="<?= h($view) ?>">
                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                    <select name="status" aria-label="Status for <?= $view === 'inquiries' ? 'inquiry' : 'message' ?> <?= (int) $r['id'] ?>">
                        <?php foreach ($statuses as $s): ?><option value="<?= h($s) ?>" <?= $s === $r['status'] ? 'selected' : '' ?>><?= h(ucfirst($s)) ?></option><?php endforeach; ?>
                    </select>
                    <button type="submit">Save</button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
</body>
</html>
