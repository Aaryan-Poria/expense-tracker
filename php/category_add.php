<?php
require 'auth_check.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);
$category_name = $data['name'] ?? '';

if (empty($category_name)) {
  echo json_encode(['success' => false, 'message' => 'Category name cannot be empty.']);
  exit;
}

$stmt = $conn->prepare("INSERT INTO categories (user_id, name) VALUES (?, ?)");
$stmt->bind_param("is", $user_id, $category_name);

if ($stmt->execute()) {

  $new_id = $conn->insert_id;
  echo json_encode(['success' => true, 'message' => 'Category added!', 'id' => $new_id]);
} else {
  echo json_encode(['success' => false, 'message' => 'Failed to add category.']);
}

$stmt->close();
$conn->close();
?>