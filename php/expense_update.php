<?php

require 'auth_check.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

$id = $data['id'] ?? 0;
$date = $data['date'] ?? '';
$category = $data['category'] ?? '';
$description = $data['description'] ?? '';
$amount = $data['amount'] ?? 0;

if (empty($id) || empty($date) || empty($category) || empty($amount)) {
  echo json_encode(['success' => false, 'message' => 'All fields are required.']);
  exit;
}


$stmt = $conn->prepare("UPDATE expenses 
                       SET expense_date = ?, category_name = ?, amount = ?, description = ?
                       WHERE id = ? AND user_id = ?");
$stmt->bind_param("ssdssi", $date, $category, $amount, $description, $id, $user_id);

if ($stmt->execute()) {
  if ($stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Expense updated!']);
  } else {
    echo json_encode(['success' => false, 'message' => 'Expense not found or no changes made.']);
  }
} else {
  echo json_encode(['success' => false, 'message' => 'Failed to update expense.']);
}

$stmt->close();
$conn->close();
?>