<?php
require 'auth_check.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? 0;

if (empty($id)) {
  echo json_encode(['success' => false, 'message' => 'Invalid expense ID.']);
  exit;
}


$stmt = $conn->prepare("DELETE FROM expenses WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $user_id);

if ($stmt->execute()) {
  if ($stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Expense deleted.']);
  } else {
    echo json_encode(['success' => false, 'message' => 'Expense not found or you do not have permission.']);
  }
} else {
  echo json_encode(['success' => false, 'message' => 'Failed to delete expense.']);
}

$stmt->close();
$conn->close();
?>