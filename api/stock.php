<?php
// api/stock.php — returns JSON blood stock data for AJAX polling
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/BloodStock.php';
require_once __DIR__ . '/../models/HospitalInventory.php';

header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Access-Control-Allow-Origin: *');

$stockModel = new BloodStock();
$inventoryModel = new HospitalInventory();

$stmt = $stockModel->getAllStock();
$stocks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all hospitals and their inventory breakdowns
require_once __DIR__ . '/../models/Hospital.php';
$hospitalModel = new Hospital();
$hospitals = $hospitalModel->getAll()->fetchAll(PDO::FETCH_ASSOC);
foreach($hospitals as &$h) {
    $h['inventory'] = $inventoryModel->getByHospital($h['id']);
}

$totalUnits = 0;
foreach ($stocks as $s) {
    $totalUnits += (int)$s['quantity'];
}

$lastUpdated = date('H:i:s');

echo json_encode([
    'stocks'      => $stocks,
    'hospitals'   => $hospitals,
    'totalUnits'  => $totalUnits,
    'lastUpdated' => $lastUpdated,
    'timestamp'   => time(),
]);
?>
