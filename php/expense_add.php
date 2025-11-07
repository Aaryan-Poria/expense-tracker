<?php
require 'auth_check.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$date = $data['date'] ?? '';
$category = $data['category'] ?? '';
$description = $data['description'] ?? '';
$amount = $data['amount'] ?? 0;

if (empty($date) || empty($category) || empty($amount)) {
  echo json_encode(['success' => false, 'message' => 'Date, category, and amount are required.']);
  exit;
}

$stmt = $conn->prepare("INSERT INTO expenses (user_id, category_name, amount, description, expense_date) 
                       VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("isdss", $user_id, $category, $amount, $description, $date);

if ($stmt->execute()) {
  $new_id = $conn->insert_id;
  echo json_encode(['success' => true, 'message' => 'Expense added!', 'id' => $new_id]);
} else {
  echo json_encode(['success' => false, 'message' => 'Failed to add expense.']);
}

$stmt->close();
$conn->close();
?>