<?php
/**
 * admin/packages.php: manage tour packages (Create, Read, Update, Delete).
 *
 *   packages.php            list of every package (including hidden ones)
 *   packages.php?new=1      form to create a package
 *   packages.php?edit=ID    form to edit a package, plus its departures and price tiers
 *
 * Every change is a POST with a CSRF token, then a redirect (Post/Redirect/Get).
 * Only admins can open it. Customers only see packages that are active AND have an upcoming departure.
 */
require_once __DIR__ . '/../back-end/database.php';
require_once __DIR__ . '/../back-end/helpers.php';
require_admin();

const REGIONS = ['international', 'domestic'];
const DEPARTURE_STATUSES = ['available', 'full', 'closed'];
const CURRENCIES = ['PHP', 'USD'];

function flash(string $type, string $msg): void
{
    $_SESSION['pkg_flash'] = ['type' => $type, 'msg' => $msg];
}

function go(string $to): void
{
    header('Location: ' . $to);
    exit;
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $ascii = function_exists('iconv') ? @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) : false;
    if (is_string($ascii) && $ascii !== '') $text = strtolower($ascii);
    $text = trim(preg_replace('/[^a-z0-9]+/', '-', $text), '-');
    return $text === '' ? 'package' : substr($text, 0, 110);
}

/** Integer in [$min,$max] from POST, or null when blank. Returns false when invalid. */
function post_int_or_null(string $key, int $min, int $max)
{
    $v = post_string($key);
    if ($v === '') return null;
    $n = filter_var($v, FILTER_VALIDATE_INT, ['options' => ['min_range' => $min, 'max_range' => $max]]);
    return $n === false ? false : $n;
}

function valid_date(string $v): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $v);
    return $d && $d->format('Y-m-d') === $v;
}

$csrf = csrf_token('admin_csrf');
$errors = [];
$form = null; // posted package values to redisplay when validation fails

/* ------------------------------------------------------------------ POST actions */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid('admin_csrf', post_string('csrf_token'))) {
        flash('err', 'Your session expired. Please try again.');
        go('packages.php');
    }
    $action = post_string('action');
    $pid = filter_var(post_string('package_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    try {
        /* ---- Create / update a package ---- */
        if ($action === 'save_package') {
            $name = post_string('name');
            $destination = post_string('destination');
            $keywords = post_string('keywords');
            $description = post_string('description');
            $days = post_int_or_null('duration_days', 1, 90);
            $nights = post_int_or_null('duration_nights', 0, 90);
            $region = post_string('region');
            $airline = post_string('airline');
            $minPax = post_int_or_null('min_pax', 1, 500);
            $inclusions = post_string('inclusions');
            $exclusions = post_string('exclusions');
            $active = isset($_POST['is_active']) ? 1 : 0;
            $slug = slugify(post_string('slug') !== '' ? post_string('slug') : $name);

            $form = compact('name', 'destination', 'keywords', 'description', 'region', 'airline', 'inclusions', 'exclusions', 'slug') + [
                'duration_days' => post_string('duration_days'), 'duration_nights' => post_string('duration_nights'),
                'min_pax' => post_string('min_pax'), 'is_active' => $active, 'id' => $pid ?: 0,
            ];

            if (mb_strlen($name) < 3 || mb_strlen($name) > 150) $errors[] = 'Name must be 3 to 150 characters.';
            if (mb_strlen($destination) < 2 || mb_strlen($destination) > 100) $errors[] = 'Destination must be 2 to 100 characters.';
            if (mb_strlen($keywords) > 255) $errors[] = 'Keywords can be at most 255 characters.';
            if (mb_strlen($description) > 5000 || mb_strlen($inclusions) > 5000 || mb_strlen($exclusions) > 5000) $errors[] = 'Description, inclusions and exclusions can be at most 5000 characters each.';
            if ($days === false) $errors[] = 'Days must be a whole number from 1 to 90 (or blank).';
            if ($nights === false) $errors[] = 'Nights must be a whole number from 0 to 90 (or blank).';
            if ($minPax === false) $errors[] = 'Minimum travelers must be a whole number from 1 to 500 (or blank).';
            if (!in_array($region, REGIONS, true)) $errors[] = 'Choose international or domestic.';
            if (mb_strlen($airline) > 80) $errors[] = 'Airline can be at most 80 characters.';

            if (!$errors) {
                // Slug must be unique (ignore this package itself when editing).
                $stmt = $pdo->prepare('SELECT COUNT(*) FROM packages WHERE slug = ? AND id <> ?');
                $stmt->execute([$slug, $pid ?: 0]);
                if ((int) $stmt->fetchColumn() > 0) $errors[] = 'Another package already uses the address name "' . $slug . '". Change the name or the address name.';
            }

            if (!$errors) {
                $values = [$slug, $name, $destination, $keywords ?: null, $description ?: null, $days, $nights, $active,
                    $region, $airline ?: null, $minPax, $inclusions ?: null, $exclusions ?: null];
                if ($pid) {
                    $pdo->prepare('UPDATE packages SET slug=?, name=?, destination=?, keywords=?, description=?, duration_days=?,
                        duration_nights=?, is_active=?, region=?, airline=?, min_pax=?, inclusions=?, exclusions=? WHERE id=?')
                        ->execute(array_merge($values, [$pid]));
                    flash('ok', 'Package saved.');
                    go('packages.php?edit=' . $pid);
                }
                $pdo->prepare('INSERT INTO packages (slug, name, destination, keywords, description, duration_days,
                    duration_nights, is_active, region, airline, min_pax, inclusions, exclusions) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)')
                    ->execute($values);
                flash('ok', 'Package created. Add at least one departure and a price below so customers can book it.');
                go('packages.php?edit=' . (int) $pdo->lastInsertId());
            }
        }

        /* ---- Show / hide ---- */
        elseif ($action === 'toggle_active' && $pid) {
            $pdo->prepare('UPDATE packages SET is_active = 1 - is_active WHERE id = ?')->execute([$pid]);
            flash('ok', 'Visibility updated.');
            go('packages.php');
        }

        /* ---- Delete a package ---- */
        elseif ($action === 'delete_package' && $pid) {
            $pdo->prepare('DELETE FROM packages WHERE id = ?')->execute([$pid]);
            flash('ok', 'Package deleted.');
            go('packages.php');
        }

        /* ---- Departures ---- */
        elseif ($action === 'add_departure' && $pid) {
            $dep = post_string('depart_date');
            $ret = post_string('return_date');
            $city = post_string('departure_city');
            $status = post_string('status');
            if (!valid_date($dep)) $errors[] = 'Enter a valid departure date.';
            if ($ret !== '' && (!valid_date($ret) || $ret < $dep)) $errors[] = 'The return date must be a valid date on or after the departure date.';
            if (mb_strlen($city) < 2 || mb_strlen($city) > 80) $errors[] = 'Departure city must be 2 to 80 characters.';
            if (!in_array($status, DEPARTURE_STATUSES, true)) $status = 'available';
            if ($errors) { flash('err', implode(' ', $errors)); go('packages.php?edit=' . $pid); }
            $p = $pdo->prepare('SELECT duration_days, duration_nights FROM packages WHERE id = ?');
            $p->execute([$pid]);
            $pk = $p->fetch() ?: ['duration_days' => null, 'duration_nights' => null];
            $pdo->prepare('INSERT INTO package_departures (package_id, depart_date, return_date, departure_city, duration_days, duration_nights, status)
                VALUES (?,?,?,?,?,?,?)')
                ->execute([$pid, $dep, $ret ?: null, $city, $pk['duration_days'], $pk['duration_nights'], $status]);
            flash('ok', 'Departure added.');
            go('packages.php?edit=' . $pid);
        } elseif ($action === 'set_departure_status' && $pid) {
            $did = filter_var(post_string('departure_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $status = post_string('status');
            if ($did && in_array($status, DEPARTURE_STATUSES, true)) {
                $pdo->prepare('UPDATE package_departures SET status = ? WHERE id = ? AND package_id = ?')->execute([$status, $did, $pid]);
                flash('ok', 'Departure updated.');
            }
            go('packages.php?edit=' . $pid);
        } elseif ($action === 'delete_departure' && $pid) {
            $did = filter_var(post_string('departure_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($did) {
                $pdo->prepare('DELETE FROM package_departures WHERE id = ? AND package_id = ?')->execute([$did, $pid]);
                flash('ok', 'Departure deleted.');
            }
            go('packages.php?edit=' . $pid);
        }

        /* ---- Price tiers ---- */
        elseif ($action === 'add_price' && $pid) {
            $label = post_string('tier_label');
            $group = post_string('group_size_label');
            $amountRaw = post_string('amount');
            $currency = post_string('currency');
            $basis = post_string('price_basis');
            $amount = preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $amountRaw) ? (float) $amountRaw : null;
            if ($amount === null) $errors[] = 'Enter the price as a number, for example 37888 or 1288.50.';
            if (!in_array($currency, CURRENCIES, true)) $errors[] = 'Choose PHP or USD.';
            if (mb_strlen($label) > 80 || mb_strlen($group) > 80 || mb_strlen($basis) > 80) $errors[] = 'Labels can be at most 80 characters.';
            if ($errors) { flash('err', implode(' ', $errors)); go('packages.php?edit=' . $pid); }
            $pdo->prepare('INSERT INTO package_price_tiers (package_id, tier_label, group_size_label, amount, currency, price_basis)
                VALUES (?,?,?,?,?,?)')
                ->execute([$pid, $label ?: null, $group ?: null, $amount, $currency, $basis ?: 'per person']);
            flash('ok', 'Price added.');
            go('packages.php?edit=' . $pid);
        } elseif ($action === 'delete_price' && $pid) {
            $tid = filter_var(post_string('price_id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($tid) {
                $pdo->prepare('DELETE FROM package_price_tiers WHERE id = ? AND package_id = ?')->execute([$tid, $pid]);
                flash('ok', 'Price deleted.');
            }
            go('packages.php?edit=' . $pid);
        } elseif ($action !== 'save_package') {
            go('packages.php');
        }
    } catch (PDOException $e) {
        error_log('admin/packages.php: ' . $e->getMessage());
        // 1451 = a booking inquiry still points at this row
        if (($e->errorInfo[1] ?? 0) === 1451) {
            flash('err', 'This cannot be deleted because customers have booking inquiries for it. Hide the package (or close the departure) instead.');
        } else {
            flash('err', 'Something went wrong while saving. Please try again.');
        }
        go($pid ? 'packages.php?edit=' . $pid : 'packages.php');
    }
}

/* ------------------------------------------------------------------ Page data */
$flash = $_SESSION['pkg_flash'] ?? null;
unset($_SESSION['pkg_flash']);

$editId = filter_var(get_string('edit'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$isNew = get_string('new') !== '' || ($form !== null && empty($form['id']));
$package = null; $departures = []; $prices = [];

if ($editId || ($form !== null && !empty($form['id']))) {
    $editId = $editId ?: (int) $form['id'];
    $stmt = $pdo->prepare('SELECT * FROM packages WHERE id = ?');
    $stmt->execute([$editId]);
    $package = $stmt->fetch();
    if (!$package) { flash('err', 'That package was not found.'); go('packages.php'); }
    $stmt = $pdo->prepare('SELECT d.*, (SELECT COUNT(*) FROM booking_inquiries i WHERE i.package_departure_id = d.id) AS inquiries
        FROM package_departures d WHERE d.package_id = ? ORDER BY d.depart_date, d.departure_city');
    $stmt->execute([$editId]);
    $departures = $stmt->fetchAll();
    $stmt = $pdo->prepare('SELECT * FROM package_price_tiers WHERE package_id = ? ORDER BY id');
    $stmt->execute([$editId]);
    $prices = $stmt->fetchAll();
}

$showForm = $isNew || $package;
$values = $form ?? ($package ?: [
    'id' => 0, 'name' => '', 'slug' => '', 'destination' => '', 'keywords' => '', 'description' => '', 'duration_days' => '',
    'duration_nights' => '', 'region' => 'international', 'airline' => '', 'min_pax' => '', 'inclusions' => '', 'exclusions' => '', 'is_active' => 1,
]);

$list = [];
if (!$showForm) {
    $q = get_string('q');
    $sql = "SELECT p.id, p.name, p.destination, p.region, p.duration_days, p.is_active,
                   (SELECT COUNT(*) FROM package_departures d WHERE d.package_id = p.id AND d.status = 'available'
                        AND d.depart_date >= GREATEST(CURDATE(), ?)) AS upcoming
            FROM packages p";
    $params = [MIN_DEPARTURE_DATE];
    if ($q !== '') {
        $like = '%' . str_replace(['|', '%', '_'], ['||', '|%', '|_'], $q) . '%';
        $sql .= " WHERE p.name LIKE ? ESCAPE '|' OR p.destination LIKE ? ESCAPE '|'";
        array_push($params, $like, $like);
    }
    $sql .= ' ORDER BY p.is_active DESC, p.destination, p.name LIMIT 500';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $list = $stmt->fetchAll();
}

function money($cur, $amt): string
{
    return ($cur === 'USD' ? '$' : ($cur === 'PHP' ? '₱' : $cur . ' ')) . number_format((float) $amt, 2);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Packages | Bryvelrisse Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
<div class="bar">
    <strong>Bryvelrisse Admin</strong>
    <nav aria-label="Admin">
        <span class="bar__who"><?= h($_SESSION['first_name'] ?? 'Admin') ?></span>
        <a href="dashboard.php">Inbox</a><a href="packages.php" aria-current="page">Packages</a><a href="users.php">Users</a>
        <span class="bar__sep" aria-hidden="true"></span>
        <a href="../index.php">View site</a><a href="../pages/account.php">My account</a>
    </nav>
</div>
<div class="wrap">
<?php if ($flash): ?><div class="flash <?= h($flash['type']) ?>"><?= h($flash['msg']) ?></div><?php endif; ?>

<?php if (!$showForm): ?>
    <!-- ===================== LIST ===================== -->
    <h1>Packages</h1>
    <p class="sub">Create, edit, hide or delete the tours shown on the website. Customers only see a package when it is <strong>visible</strong> and has an <strong>upcoming available departure</strong>.</p>
    <form class="toolbar" method="get" action="packages.php">
        <input type="search" name="q" value="<?= h($q) ?>" placeholder="Search by name or destination" aria-label="Search packages">
        <button class="btn btn-ghost" type="submit">Search</button>
        <a class="btn btn-gold" href="packages.php?new=1">+ New package</a>
    </form>
    <div class="card card-table card-list">
    <?php if (!$list): ?>
        <p class="muted empty-note">No packages found.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Package</th><th>Region</th><th>Days</th><th>Upcoming departures</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($list as $r): ?>
                <tr>
                    <td><strong><?= h($r['name']) ?></strong><br><span class="muted"><?= h($r['destination']) ?></span></td>
                    <td><?= h(ucfirst($r['region'])) ?></td>
                    <td><?= $r['duration_days'] ? (int) $r['duration_days'] : '—' ?></td>
                    <td><?= (int) $r['upcoming'] ?><?php if ($r['is_active'] && !$r['upcoming']): ?> <span class="b b-warn">not shown</span><?php endif; ?></td>
                    <td><span class="b <?= $r['is_active'] ? 'b-on' : 'b-off' ?>"><?= $r['is_active'] ? 'Visible' : 'Hidden' ?></span></td>
                    <td class="actions">
                        <a class="btn btn-sm" href="packages.php?edit=<?= (int) $r['id'] ?>">Edit</a>
                        <form method="post" action="packages.php">
                            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                            <input type="hidden" name="action" value="toggle_active">
                            <input type="hidden" name="package_id" value="<?= (int) $r['id'] ?>">
                            <button class="btn btn-sm btn-ghost" type="submit"><?= $r['is_active'] ? 'Hide' : 'Show' ?></button>
                        </form>
                        <form method="post" action="packages.php" onsubmit="return confirm('Delete this package and all its departures, prices and itinerary? This cannot be undone.');">
                            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                            <input type="hidden" name="action" value="delete_package">
                            <input type="hidden" name="package_id" value="<?= (int) $r['id'] ?>">
                            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    </div>

<?php else: ?>
    <!-- ===================== CREATE / EDIT ===================== -->
    <p><a href="packages.php">&larr; Back to all packages</a></p>
    <h1><?= $package ? 'Edit package' : 'New package' ?></h1>
    <p class="sub"><?= $package ? h($package['name']) : 'Fill in the details, save, then add departures and prices.' ?></p>

    <?php if ($errors): ?><ul class="errors"><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul><?php endif; ?>

    <form class="card" method="post" action="packages.php">
        <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
        <input type="hidden" name="action" value="save_package">
        <input type="hidden" name="package_id" value="<?= (int) ($values['id'] ?? 0) ?>">
        <div class="grid">
            <div class="full"><label for="name">Package name *</label><input type="text" id="name" name="name" maxlength="150" required value="<?= h($values['name']) ?>"></div>
            <div><label for="destination">Destination * <small>(groups packages in search, e.g. "South Korea")</small></label><input type="text" id="destination" name="destination" maxlength="100" required value="<?= h($values['destination']) ?>"></div>
            <div><label for="region">Region *</label>
                <select id="region" name="region"><?php foreach (REGIONS as $rg): ?><option value="<?= h($rg) ?>" <?= $values['region'] === $rg ? 'selected' : '' ?>><?= h(ucfirst($rg)) ?></option><?php endforeach; ?></select></div>
            <div><label for="duration_days">Days</label><input type="number" id="duration_days" name="duration_days" min="1" max="90" value="<?= h($values['duration_days']) ?>"></div>
            <div><label for="duration_nights">Nights</label><input type="number" id="duration_nights" name="duration_nights" min="0" max="90" value="<?= h($values['duration_nights']) ?>"></div>
            <div><label for="airline">Airline</label><input type="text" id="airline" name="airline" maxlength="80" value="<?= h($values['airline']) ?>"></div>
            <div><label for="min_pax">Minimum travelers</label><input type="number" id="min_pax" name="min_pax" min="1" max="500" value="<?= h($values['min_pax']) ?>"></div>
            <div class="full"><label for="keywords">Search keywords <small>(extra words people might type)</small></label><input type="text" id="keywords" name="keywords" maxlength="255" value="<?= h($values['keywords']) ?>"></div>
            <div class="full"><label for="description">Description</label><textarea id="description" name="description" maxlength="5000"><?= h($values['description']) ?></textarea></div>
            <div><label for="inclusions">Inclusions <small>(one per line)</small></label><textarea id="inclusions" name="inclusions" maxlength="5000"><?= h($values['inclusions']) ?></textarea></div>
            <div><label for="exclusions">Exclusions <small>(one per line)</small></label><textarea id="exclusions" name="exclusions" maxlength="5000"><?= h($values['exclusions']) ?></textarea></div>
            <div><label for="slug">Address name <small>(leave blank to create from the name)</small></label><input type="text" id="slug" name="slug" maxlength="110" value="<?= h($values['slug']) ?>"></div>
            <div><label>&nbsp;</label><label class="check"><input type="checkbox" name="is_active" value="1" <?= !empty($values['is_active']) ? 'checked' : '' ?>> Visible on the website</label></div>
        </div>
        <p class="form-actions"><button class="btn btn-gold" type="submit"><?= $package ? 'Save changes' : 'Create package' ?></button>
            <a class="btn btn-ghost" href="packages.php">Cancel</a></p>
    </form>

    <?php if ($package): ?>
    <!-- Departures -->
    <div class="card card-table">
        <h2>Departures <span class="muted">(<?= count($departures) ?>)</span></h2>
        <?php if (!$departures): ?><p class="muted">No departures yet. Customers cannot book this package until you add one.</p><?php else: ?>
        <table>
            <thead><tr><th>Departs</th><th>Returns</th><th>From</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($departures as $d): ?>
                <tr>
                    <td><?= h($d['depart_date']) ?></td>
                    <td><?= h($d['return_date'] ?: '—') ?></td>
                    <td><?= h($d['departure_city']) ?></td>
                    <td>
                        <form method="post" action="packages.php" class="status-form">
                            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                            <input type="hidden" name="action" value="set_departure_status">
                            <input type="hidden" name="package_id" value="<?= (int) $package['id'] ?>">
                            <input type="hidden" name="departure_id" value="<?= (int) $d['id'] ?>">
                            <select name="status" class="small-select"><?php foreach (DEPARTURE_STATUSES as $s): ?><option value="<?= h($s) ?>" <?= $d['status'] === $s ? 'selected' : '' ?>><?= h(ucfirst($s)) ?></option><?php endforeach; ?></select>
                            <button class="btn btn-sm btn-ghost" type="submit">Save</button>
                        </form>
                    </td>
                    <td class="actions">
                        <?php if ((int) $d['inquiries'] > 0): ?><span class="muted"><?= (int) $d['inquiries'] ?> inquiries</span>
                        <?php else: ?>
                        <form method="post" action="packages.php" onsubmit="return confirm('Delete this departure?');">
                            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                            <input type="hidden" name="action" value="delete_departure">
                            <input type="hidden" name="package_id" value="<?= (int) $package['id'] ?>">
                            <input type="hidden" name="departure_id" value="<?= (int) $d['id'] ?>">
                            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
        <form class="inline-form" method="post" action="packages.php">
            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
            <input type="hidden" name="action" value="add_departure">
            <input type="hidden" name="package_id" value="<?= (int) $package['id'] ?>">
            <div><label for="depart_date">Departure date</label><input type="date" id="depart_date" name="depart_date" required></div>
            <div><label for="return_date">Return date</label><input type="date" id="return_date" name="return_date"></div>
            <div><label for="departure_city">Departure city</label><input type="text" id="departure_city" name="departure_city" maxlength="80" required placeholder="Manila"></div>
            <div><label for="dep_status">Status</label><select id="dep_status" name="status"><?php foreach (DEPARTURE_STATUSES as $s): ?><option value="<?= h($s) ?>"><?= h(ucfirst($s)) ?></option><?php endforeach; ?></select></div>
            <div><button class="btn btn-gold" type="submit">Add departure</button></div>
        </form>
        <p class="muted note-below">The website only offers departures on or after <?= h(MIN_DEPARTURE_DATE) ?> that are marked Available.</p>
    </div>

    <!-- Prices -->
    <div class="card card-table">
        <h2>Prices <span class="muted">(<?= count($prices) ?>)</span></h2>
        <?php if (!$prices): ?><p class="muted">No prices yet.</p><?php else: ?>
        <table>
            <thead><tr><th>Label</th><th>Group size</th><th>Price</th><th>Basis</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($prices as $t): ?>
                <tr>
                    <td><?= h($t['tier_label'] ?: '—') ?></td>
                    <td><?= h($t['group_size_label'] ?: '—') ?></td>
                    <td><strong><?= h(money($t['currency'], $t['amount'])) ?></strong></td>
                    <td><?= h($t['price_basis'] ?: '—') ?></td>
                    <td class="actions">
                        <form method="post" action="packages.php" onsubmit="return confirm('Delete this price?');">
                            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
                            <input type="hidden" name="action" value="delete_price">
                            <input type="hidden" name="package_id" value="<?= (int) $package['id'] ?>">
                            <input type="hidden" name="price_id" value="<?= (int) $t['id'] ?>">
                            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
        <form class="inline-form" method="post" action="packages.php">
            <input type="hidden" name="csrf_token" value="<?= h($csrf) ?>">
            <input type="hidden" name="action" value="add_price">
            <input type="hidden" name="package_id" value="<?= (int) $package['id'] ?>">
            <div><label for="tier_label">Label</label><input type="text" id="tier_label" name="tier_label" maxlength="80" placeholder="Starting price"></div>
            <div><label for="group_size_label">Group size</label><input type="text" id="group_size_label" name="group_size_label" maxlength="80" placeholder="10 to 14 travelers"></div>
            <div><label for="amount">Amount</label><input type="text" id="amount" name="amount" inputmode="decimal" required placeholder="37888"></div>
            <div><label for="currency">Currency</label><select id="currency" name="currency"><?php foreach (CURRENCIES as $c): ?><option value="<?= h($c) ?>"><?= h($c) ?></option><?php endforeach; ?></select></div>
            <div><label for="price_basis">Basis</label><input type="text" id="price_basis" name="price_basis" maxlength="80" placeholder="per person"></div>
            <div><button class="btn btn-gold" type="submit">Add price</button></div>
        </form>
    </div>

    <p class="muted">The day-by-day itinerary is imported from the catalog and is not edited here.</p>
    <?php endif; ?>
<?php endif; ?>
</div>
</body>
</html>
