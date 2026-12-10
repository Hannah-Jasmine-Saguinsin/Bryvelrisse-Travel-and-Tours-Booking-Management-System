<?php
define('API_MODE', true);
define('NO_SESSION', true);
require_once __DIR__ . '/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_out(['success' => false, 'message' => 'Use a GET request to search packages.'], 405);
}

$query = $_GET['q'] ?? '';
$destination = $_GET['destination'] ?? '';
$travelDate = $_GET['date'] ?? '';
$type = $_GET['type'] ?? 'search';
if (!is_string($query) || !is_string($destination) || !is_string($travelDate) || !is_string($type)) {
    json_out(['success' => false, 'message' => 'Search parameters must be single text values.'], 400);
}
$query = trim($query);
$destination = trim($destination);
$travelDate = trim($travelDate);
if (!in_array($type, ['search', 'destinations', 'dates'], true)) {
    json_out(['success' => false, 'message' => 'Invalid search type.'], 400);
}
if (mb_strlen($query) > 100 || mb_strlen($destination) > 100) {
    json_out(['success' => false, 'message' => 'Search text is too long.'], 400);
}
if ($travelDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $travelDate)) {
    json_out(['success' => false, 'message' => 'Travel date must use YYYY-MM-DD format.'], 400);
}

/** Escape LIKE wildcards using '|' as the escape character. */
function like_escape(string $s): string
{
    return str_replace(['|', '%', '_'], ['||', '|%', '|_'], $s);
}

// Destination suggestions: matches anywhere in the name, prefix matches listed first.
if ($type === 'destinations') {
    try {
        $sql = "SELECT p.destination
                FROM packages p
                INNER JOIN package_departures d ON d.package_id = p.id
                WHERE p.is_active = 1
                  AND d.status = 'available'
                  AND d.depart_date >= GREATEST(CURDATE(), ?)";
        $params = [MIN_DEPARTURE_DATE];
        $order = ' GROUP BY p.destination ORDER BY p.destination ASC';
        if ($query !== '') {
            $sql .= " AND (p.destination LIKE ? ESCAPE '|' OR p.keywords LIKE ? ESCAPE '|')";
            $params[] = '%' . like_escape($query) . '%';
            $params[] = '%' . like_escape($query) . '%';
            $order = " GROUP BY p.destination ORDER BY MAX(p.destination LIKE ? ESCAPE '|') DESC, p.destination ASC";
            $orderParams = [like_escape($query) . '%'];
        }
        $stmt = $pdo->prepare($sql . $order);
        $stmt->execute(array_merge($params, $orderParams ?? []));
        $destinations = array_column($stmt->fetchAll(), 'destination');
        json_out(['success' => true, 'count' => count($destinations), 'destinations' => $destinations]);
    } catch (PDOException $e) {
        error_log('Destination search failed: ' . $e->getMessage());
        json_out(['success' => false, 'message' => 'Destination search is temporarily unavailable.'], 500);
    }
}

if ($type === 'dates' && $destination === '') {
    json_out(['success' => false, 'message' => 'Choose a destination to load its travel dates.'], 400);
}

$sql = "SELECT p.id, p.slug, p.name, p.destination, p.keywords,
               d.id AS departure_id, d.depart_date, d.return_date, d.departure_city
        FROM packages p
        INNER JOIN package_departures d ON d.package_id = p.id
        WHERE p.is_active = 1
          AND d.status = 'available'
          AND d.depart_date >= GREATEST(CURDATE(), ?)";
$params = [MIN_DEPARTURE_DATE];

if ($query !== '') {
    $like = '%' . like_escape($query) . '%';
    $sql .= " AND (p.name LIKE ? ESCAPE '|' OR p.destination LIKE ? ESCAPE '|' OR p.keywords LIKE ? ESCAPE '|' OR d.departure_city LIKE ? ESCAPE '|')";
    array_push($params, $like, $like, $like, $like);
}
if ($destination !== '') {
    if ($type === 'dates') {
        $sql .= ' AND p.destination = ?';
        $params[] = $destination;
    } else {
        $sql .= " AND p.destination LIKE ? ESCAPE '|'";
        $params[] = '%' . like_escape($destination) . '%';
    }
}
if ($travelDate !== '') {
    $sql .= ' AND d.depart_date = ?';
    $params[] = $travelDate;
}
$sql .= ' ORDER BY d.depart_date ASC, p.destination ASC, p.name ASC, d.departure_city ASC';

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $packages = $stmt->fetchAll();
    foreach ($packages as &$package) {
        $package['id'] = (int) $package['id'];
        $package['departure_id'] = (int) $package['departure_id'];
    }
    unset($package);
    json_out(['success' => true, 'count' => count($packages), 'packages' => $packages]);
} catch (PDOException $e) {
    error_log('Package search failed: ' . $e->getMessage());
    json_out(['success' => false, 'message' => 'Package search is temporarily unavailable.'], 500);
}
