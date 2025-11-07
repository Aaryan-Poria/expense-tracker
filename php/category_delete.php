<?php
require 'auth_check.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$category_id = $data['id'] ?? 0;

if ($category_id <= 0) {
  echo json_encode(['success' => false, 'message' => 'Invalid category ID.']);
  exit;
}

$stmt = $conn->prepare("DELETE FROM categories WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $category_id, $user_id);

if ($stmt->execute()) {
  if ($stmt->affected_rows > 0) {
    echo json_encode(['success' => true, 'message' => 'Category deleted.']);
  } else {

    echo json_encode(['success' => false, 'message' => 'Category not found or you do not have permission.']);
  }
} else {
  echo json_encode(['success' => false, 'message' => 'Failed to delete category.']);
}

$stmt->close();
$conn->close();
?>