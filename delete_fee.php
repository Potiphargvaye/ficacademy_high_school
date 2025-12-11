<?php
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

// Check if fee_id is provided
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fee_id'])) {
    $fee_id = intval($_POST['fee_id']);
    
    if ($fee_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid fee ID']);
        exit;
    }
    
    // First, get fee details for logging or confirmation
    $sql = "SELECT student_id, fee_type, amount FROM student_fees WHERE fee_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $fee_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Fee record not found']);
        exit;
    }
    
    $fee = $result->fetch_assoc();
    $stmt->close();
    
    // Delete the fee record
    $delete_sql = "DELETE FROM student_fees WHERE fee_id = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $fee_id);
    
    if ($delete_stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Fee record deleted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting fee: ' . $conn->error]);
    }
    
    $delete_stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}

$conn->close();
?>