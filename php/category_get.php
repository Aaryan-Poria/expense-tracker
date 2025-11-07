<?php

require 'auth_check.php'; 
header('Content-Type: application/json');


$stmt = $conn->prepare("SELECT id, name FROM categories WHERE user_id = ? ORDER BY name");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$categories = [];
while ($row = $result->fetch_assoc()) {
  $categories[] = $row;
}

echo json_encode(['success' => true, 'categories' => $categories]);

$stmt->close();
$conn->close();
?>