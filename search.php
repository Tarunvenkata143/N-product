<?php
include("includes/db.php");

header('Content-Type: application/json');

$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (strlen($query) < 1) {
    echo json_encode([]);
    exit;
}

// Search for products matching the query
$stmt = $conn->prepare("SELECT id, name FROM products WHERE name LIKE ? OR description LIKE ? ORDER BY name ASC LIMIT 10");
$searchTerm = '%' . $query . '%';
$stmt->execute([$searchTerm, $searchTerm]);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($results);
?>
