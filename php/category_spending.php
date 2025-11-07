<?php
// php/category_spending.php
require 'auth_check.php'; 
header('Content-Type: application/json');

// Get spending totals for the current month
$month_start = date('Y-m-01');
$month_end = date('Y-m-t');

$stmt = $conn->prepare("SELECT category_name, SUM(amount) AS total
                       FROM expenses
                       WHERE user_id = ? AND expense_date BETWEEN ? AND ?
                       GROUP BY category_name
                       HAVING total > 0");
$stmt->bind_param("iss", $user_id, $month_start, $month_end);
$stmt->execute();
$result = $stmt->get_result();

$labels = [];
$data = [];

while ($row = $result->fetch_assoc()) {
  $labels[] = $row['category_name'];
  $data[] = $row['total'];
}

$stmt->close();
$conn->close();

echo json_encode(['success' => true, 'labels' => $labels, 'data' => $data]);
?>