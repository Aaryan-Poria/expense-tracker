<?php
// php/expense_get.php
require 'auth_check.php'; 
header('Content-Type: application/json');


$sql = "SELECT id, category_name, amount, description, expense_date 
        FROM expenses 
        WHERE user_id = ?";


$conditions = [];
$types = "i"; 
$values = [$user_id]; 


if (!empty($_GET['startDate'])) {
    $conditions[] = "expense_date >= ?";
    $types .= "s"; 
    $values[] = $_GET['startDate'];
}

if (!empty($_GET['endDate'])) {
    $conditions[] = "expense_date <= ?";
    $types .= "s";
    $values[] = $_GET['endDate'];
}

if (!empty($_GET['category'])) {
    $conditions[] = "category_name = ?";
    $types .= "s";
    $values[] = $_GET['category'];
}


if (count($conditions) > 0) {
    $sql .= " AND " . implode(" AND ", $conditions);
}


$sql .= " ORDER BY expense_date DESC, id DESC";


$stmt = $conn->prepare($sql);

$stmt->bind_param($types, ...$values);

$stmt->execute();
$result = $stmt->get_result();

$expenses = [];
while ($row = $result->fetch_assoc()) {
  $expenses[] = $row;
}

echo json_encode(['success' => true, 'expenses' => $expenses]);

$stmt->close();
$conn->close();
?>