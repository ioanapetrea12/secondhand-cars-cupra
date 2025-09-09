<?php
require_once '../db/db_connect.php';

$sql = "SELECT * FROM cars WHERE 1=1";
$params = [];

if (!empty($_GET['fuel'])) {
    $sql .= " AND fuel = ?";
    $params[] = $_GET['fuel'];
}
if (!empty($_GET['model'])) {
    $sql .= " AND model = ?";
    $params[] = $_GET['model'];
}
if (!empty($_GET['age'])) {
    $sql .= " AND age <= ?";
    $params[] = $_GET['age'];
}
if (!empty($_GET['price'])) {
    $sql .= " AND price <= ?";
    $params[] = $_GET['price'];
}

//interogare
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$cars = $stmt->fetchAll();

header('Content-Type: application/json');
echo json_encode($cars);
?>
