<?php

session_start();


require 'db.php';


header('Content-Type: application/json');


$data = json_decode(file_get_contents('php://input'), true);

$email = $data['email'] ?? '';
$password = $data['password'] ?? '';


if (empty($email) || empty($password)) {
  echo json_encode(['success' => false, 'message' => 'Please enter both email and password.']);
  exit;
}

$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
  $user = $result->fetch_assoc();
  
  if (password_verify($password, $user['password'])) {
    
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['logged_in'] = true;

  
    echo json_encode(['success' => true, 'message' => 'Login successful! Redirecting...']);
    
  } else {
    echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
  }
} else {

  echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
}


$stmt->close();
$conn->close();
?>