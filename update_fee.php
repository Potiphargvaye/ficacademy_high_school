<?php
// update_fee.php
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

// Check if form was submitted - MODIFIED CONDITION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fee_id'])) {
    // Get form data
    $fee_id = isset($_POST['fee_id']) ? intval($_POST['fee_id']) : 0;
    $fee_type = isset($_POST['fee_type']) ? $conn->real_escape_string($_POST['fee_type']) : '';
    $installment_number = isset($_POST['installment_number']) ? intval($_POST['installment_number']) : 1;
    $amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
    $paid_amount = isset($_POST['paid_amount']) ? floatval($_POST['paid_amount']) : 0;
    $due_date = isset($_POST['due_date']) ? $conn->real_escape_string($_POST['due_date']) : '';
    $status = isset($_POST['status']) ? $conn->real_escape_string($_POST['status']) : '';
    
    // Validate input
    if ($fee_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid fee ID']);
        exit;
    }
    
    if (empty($fee_type)) {
        echo json_encode(['success' => false, 'message' => 'Fee type is required']);
        exit;
    }
    
    if ($amount <= 0) {
        echo json_encode(['success' => false, 'message' => 'Amount must be greater than 0']);
        exit;
    }
    
    if ($paid_amount > $amount) {
        echo json_encode(['success' => false, 'message' => 'Paid amount cannot exceed total amount']);
        exit;
    }
    
    // Update fee in database
    $sql = "UPDATE student_fees 
            SET fee_type = ?, installment_number = ?, amount = ?, 
                paid_amount = ?, due_date = ?, status = ?, updated_at = NOW() 
            WHERE fee_id = ?";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siddssi", $fee_type, $installment_number, $amount, 
                      $paid_amount, $due_date, $status, $fee_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Fee updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating fee: ' . $conn->error]);
    }
    
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}

$conn->close();
?>