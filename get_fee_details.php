<?php
// get_fee_details.php
session_start();
header('Content-Type: application/json');

// Database connection
$servername = "localhost";
$username = "root";
$password = "smith";
$dbname = "ficacademy_school";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Get fee ID from request
$fee_id = isset($_GET['fee_id']) ? intval($_GET['fee_id']) : 0;

if ($fee_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid fee ID']);
    exit;
}

// Fetch fee details
$sql = "SELECT sf.*, s.student_name, s.student_id 
        FROM student_fees sf 
        JOIN students s ON sf.student_id = s.student_id 
        WHERE sf.fee_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $fee_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Fee record not found']);
    exit;
}

$fee = $result->fetch_assoc();

// Fetch payment history (if you have a separate payments table)
$payment_history = [];
// $payment_sql = "SELECT * FROM payments WHERE fee_id = ? ORDER BY payment_date DESC";
// $payment_stmt = $conn->prepare($payment_sql);
// $payment_stmt->bind_param("i", $fee_id);
// $payment_stmt->execute();
// $payment_result = $payment_stmt->get_result();
// while ($payment = $payment_result->fetch_assoc()) {
//     $payment_history[] = $payment;
// }

// For now, we'll return empty payment history since we don't have the table structure
echo json_encode([
    'success' => true,
    'fee_id' => $fee['fee_id'],
    'student_id' => $fee['student_id'],
    'student_name' => $fee['student_name'],
    'fee_type' => $fee['fee_type'],
    'installment_number' => $fee['installment_number'],
    'academic_year' => $fee['academic_year'],
    'amount' => $fee['amount'],
    'paid_amount' => $fee['paid_amount'],
    'due_date' => $fee['due_date'],
    'status' => $fee['status'],
    'payment_history' => $payment_history
]);

$conn->close();
?>