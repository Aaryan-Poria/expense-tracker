<?php

require 'db.php';

header('Content-Type: application/json');


$data = json_decode(file_get_contents('php://input'), true); // asso-arr vs obj

$username = $data['username'] ?? '';
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';
$confirm_password = $data['confirm_password'] ?? '';

if (empty($username) || empty($email) || empty($password)) {
  echo json_encode(['success' => false, 'message' => 'Please fill in all fields.']);
  exit;
}

if ($password !== $confirm_password) {
  echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  echo json_encode(['success' => false, 'message' => 'Invalid email format.']);
  exit;
}

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
  echo json_encode(['success' => false, 'message' => 'Email address is already in use.']);
  $stmt->close();
  $conn->close();
  exit;
}
$stmt->close();

$hashed_password = password_hash($password, PASSWORD_BCRYPT);


$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $hashed_password);

if ($stmt->execute()) {
  $new_user_id = $conn->insert_id;

  $default_categories = ['Food', 'Transport', 'Shopping', 'Bills', 'Entertainment'];
  
  $cat_stmt = $conn->prepare("INSERT INTO categories (user_id, name) VALUES (?, ?)");
  
  foreach ($default_categories as $category_name) {
    $cat_stmt->bind_param("is", $new_user_id, $category_name);
    $cat_stmt->execute();
  }
  
  $cat_stmt->close();
  echo json_encode(['success' => true, 'message' => 'Registration successful! You can now login.']);
} else {
  echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
}

$stmt->close();
$conn->close();
?>