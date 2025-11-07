<?php
// php/dashboard_data.php
require 'auth_check.php'; // We get $user_id from here
header('Content-Type: application/json');

$response = [
  'success' => true,
  'totalMonth' => 0,
  'totalWeek' => 0,
  'recent' => []
];

// --- 1. Get Total Spent (This Month) ---
$month_start = date('Y-m-01'); // First day of current month
$month_end = date('Y-m-t');   // Last day of current month

$stmt = $conn->prepare("SELECT SUM(amount) AS total 
                       FROM expenses 
                       WHERE user_id = ? AND expense_date BETWEEN ? AND ?");
$stmt->bind_param("iss", $user_id, $month_start, $month_end);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$response['totalMonth'] = $row['total'] ?? 0; // <-- THIS WAS THE FIX
$stmt->close();

// --- 2. Get Total Spent (This Week) ---
// Note: This assumes Sunday is the first day of the week.
$day_of_week = date('w'); // Get the numeric day of the week (0-6)
$week_start = date('Y-m-d', strtotime("-$day_of_week days"));
$week_end = date('Y-m-d', strtotime("+" . (6 - $day_of_week) . " days"));

$stmt = $conn->prepare("SELECT SUM(amount) AS total 
                       FROM expenses 
                       WHERE user_id = ? AND expense_date BETWEEN ? AND ?");
$stmt->bind_param("iss", $user_id, $week_start, $week_end);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$response['totalWeek'] = $row['total'] ?? 0;
$stmt->close();

// --- 3. Get Recent Transactions (Last 5) ---
$stmt = $conn->prepare("SELECT category_name, amount, description, expense_date 
                       FROM expenses 
                       WHERE user_id = ? 
                       ORDER BY expense_date DESC, id DESC 
                       LIMIT 5");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
  $response['recent'][] = $row;
}
$stmt->close();

// --- 4. Send the complete response ---
$conn->close();
echo json_encode($response);
?>