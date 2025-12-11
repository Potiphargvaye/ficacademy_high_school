

<?php
// Start output buffering at the very top
ob_start();
session_start();

// Your existing code continues here...
// Set the current page for active menu highlighting
$currentPage = 'fees_management.php';

// Include the header
include 'header.php';

// Database connection
$servername = "localhost";
$username = "root";
$password = "smith";
$dbname = "ficacademy_school";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle fee payment
if (isset($_POST['pay_fee'])) {
    $fee_id = $_POST['fee_id'];
    $paid_amount = $_POST['paid_amount'];
    $payment_method = $_POST['payment_method'];
    $reference_number = $_POST['reference_number'];
    
    // Get fee details
    $sql = "SELECT amount, paid_amount FROM student_fees WHERE fee_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $fee_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $fee = $result->fetch_assoc();
    
    $new_paid_amount = $fee['paid_amount'] + $paid_amount;
    $status = 'partial';
    
    if ($new_paid_amount >= $fee['amount']) {
        $status = 'paid';
        $new_paid_amount = $fee['amount']; // Prevent overpayment
    }
    
    // Update fee payment
    $stmt = $conn->prepare("UPDATE student_fees SET paid_amount = ?, payment_date = CURDATE(), payment_method = ?, reference_number = ?, status = ? WHERE fee_id = ?");
    $stmt->bind_param("dsssi", $new_paid_amount, $payment_method, $reference_number, $status, $fee_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Payment recorded successfully!";
        // Flush output buffer before redirect
        ob_end_clean();
        header("Location: fees_management.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Error recording payment: " . $stmt->error;
        ob_end_clean();
        header("Location: fees_management.php");
        exit();
    }
    
    $stmt->close();
}

// Handle new fee assignment
if (isset($_POST['assign_fee'])) {
    $student_id = $_POST['student_id'];
    $fee_type = $_POST['fee_type'];
    $amount = $_POST['amount'];
    $due_date = $_POST['due_date'];
    $installment_number = $_POST['installment_number'] ?? 1;
    $academic_year = $_POST['academic_year'];
    
    $stmt = $conn->prepare("INSERT INTO student_fees (student_id, fee_type, installment_number, academic_year, amount, due_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisds", $student_id, $fee_type, $installment_number, $academic_year, $amount, $due_date);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Fee assigned successfully!";
        // Flush output buffer before redirect
        ob_end_clean();
        header("Location: fees_management.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Error assigning fee: " . $stmt->error;
        ob_end_clean();
        header("Location: fees_management.php");
        exit();
    }
    
    $stmt->close();
}

// Fetch real fee statistics - MUST BE DONE BEFORE CLOSING CONNECTION
$stats_sql = "SELECT 
                SUM(amount) as total_fees_due,
                SUM(paid_amount) as total_fees_collected,
                COUNT(*) as total_records,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                SUM(CASE WHEN status = 'partial' THEN 1 ELSE 0 END) as partial_count,
                SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_count,
                SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue_count
              FROM student_fees";
$stats_result = $conn->query($stats_sql);
$stats = $stats_result->fetch_assoc();

// Calculate remaining fees due (total amount minus paid amount)
$remaining_fees_due = $stats['total_fees_due'] - $stats['total_fees_collected'];

// ACADEMIC YEAR FILTERING - ADD THIS CODE
// Get distinct academic years for filter dropdown
$academic_years_sql = "SELECT DISTINCT academic_year FROM student_fees ORDER BY academic_year DESC";
$academic_years_result = $conn->query($academic_years_sql);

// Get selected academic year from request or use current
$selected_year = isset($_GET['academic_year']) ? $_GET['academic_year'] : '';

// If specific academic year is selected, filter statistics
if (!empty($selected_year) && $selected_year != 'all') {
    $filtered_stats_sql = "SELECT 
                    SUM(amount) as total_fees_due,
                    SUM(paid_amount) as total_fees_collected,
                    COUNT(*) as total_records,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                    SUM(CASE WHEN status = 'partial' THEN 1 ELSE 0 END) as partial_count,
                    SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END) as paid_count,
                    SUM(CASE WHEN status = 'overdue' THEN 1 ELSE 0 END) as overdue_count
                  FROM student_fees 
                  WHERE academic_year = ?";
    
    $stmt = $conn->prepare($filtered_stats_sql);
    $stmt->bind_param("s", $selected_year);
    $stmt->execute();
    $filtered_result = $stmt->get_result();
    $filtered_stats = $filtered_result->fetch_assoc();
    
    // Use filtered stats if available
    if ($filtered_stats['total_records'] > 0) {
        $stats = $filtered_stats;
        $remaining_fees_due = $stats['total_fees_due'] - $stats['total_fees_collected'];
    }
    $stmt->close();
}

// Fetch all fees
$sql = "SELECT sf.*, s.student_name 
        FROM student_fees sf 
        JOIN students s ON sf.student_id = s.student_id 
        ORDER BY sf.due_date DESC";
$fees_result = $conn->query($sql);

// Fetch all students for dropdown
$students_sql = "SELECT student_id, student_name FROM students ORDER BY student_name";
$students_result = $conn->query($students_sql);

// Check for success/error messages after potential redirects
$success_message = '';
$error_message = '';

if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}
// Reset pointer for academic years dropdown
$academic_years_result->data_seek(0);

// Close connection AFTER all database operations are complete
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fees Management - FICA</title>
    <link rel="stylesheet" href="fees_management.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   
</head>
<body>
    <div class="container">
        <header>
            <h1>Fees Management System</h1>
            
        </header>
        
        <div class="admin-container">
            <h2>
                <span>Fees Management</span>
                <button class="btn" onclick="openModal('assignFeeModal')">
                    <i class="fas fa-plus"></i> Assign New Fee
                </button>
            </h2>
            
 <!-- ACADEMIC YEAR FILTER - ADD THIS -->
    <div class="academic-year-filter">
        <form method="GET" action="">
            <label for="academic_year">Filter by Academic Year:</label>
            <select id="academic_year" name="academic_year" onchange="this.form.submit()">
                <option value="all" <?php echo empty($selected_year) || $selected_year == 'all' ? 'selected' : ''; ?>>All Academic Years</option>
                <?php while($year = $academic_years_result->fetch_assoc()): ?>
                    <option value="<?php echo $year['academic_year']; ?>" 
                        <?php echo $selected_year == $year['academic_year'] ? 'selected' : ''; ?>>
                        <?php echo $year['academic_year']; ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </form>
    </div>
    

    <?php if (!empty($success_message) || !empty($error_message)): ?>
    <div id="message-container" style="display: none;">
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <span><?php echo $success_message; ?></span>
                <button class="alert-close" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error">
                <span><?php echo $error_message; ?></span>
                <button class="alert-close" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>
        </div>
       <?php endif; ?>
            
           
       
    
 
 <!-- Real Statistics Dashboard -->
<div class="dashboard-container">
    <div class="stats-card">
        <h3>Total Fees Due <?php echo !empty($selected_year) && $selected_year != 'all' ? "($selected_year)" : ''; ?></h3>
        <div class="stats-value">$<?php echo number_format($remaining_fees_due, 2); ?></div>
        <div class="stats-detail">
            <small>From <?php echo $stats['total_records']; ?> fee records</small>
            <?php if (!empty($selected_year) && $selected_year != 'all'): ?>
                <div class="filter-indicator">
                    <i class="fas fa-filter"></i> Filtered by: <?php echo $selected_year; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="stats-card">
        <h3>Total Fees Collected <?php echo !empty($selected_year) && $selected_year != 'all' ? "($selected_year)" : ''; ?></h3>
        <div class="stats-value">$<?php echo number_format($stats['total_fees_collected'], 2); ?></div>
        <div class="stats-detail">
            <small>
                <?php 
                if ($stats['total_fees_due'] > 0) {
                    echo number_format(($stats['total_fees_collected'] / $stats['total_fees_due']) * 100, 1) . '% collected';
                } else {
                    echo 'No fees due';
                }
                ?>
            </small>
        </div>
    </div>
</div>

            <!-- Status Breakdown -->
            <div class="status-breakdown">
                <div class="status-item">
                    <span class="status-indicator status-pending"></span>
                    <span class="status-count"><?php echo $stats['pending_count']; ?> Pending</span>
                </div>
                <div class="status-item">
                    <span class="status-indicator status-partial"></span>
                    <span class="status-count"><?php echo $stats['partial_count']; ?> Partial</span>
                </div>
                <div class="status-item">
                    <span class="status-indicator status-paid"></span>
                    <span class="status-count"><?php echo $stats['paid_count']; ?> Paid</span>
                </div>
                <div class="status-item">
                    <span class="status-indicator status-overdue"></span>
                    <span class="status-count"><?php echo $stats['overdue_count']; ?> Overdue</span>
                </div>
            </div>
            

       <!-- calculationE  -->
            
            <div class="payment-form">
                <h3>Record Payment</h3>
                <form action="" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="fee_id">Select Fee Record</label>
                            <select id="fee_id" name="fee_id" required>
                                <option value="">Select Fee Record</option>
                                <?php while($fee = $fees_result->fetch_assoc()): ?>
                                    <option value="<?php echo $fee['fee_id']; ?>">
                                        <?php echo $fee['student_name'] . ' - ' . $fee['fee_type'] . ' ($' . $fee['amount'] . ')'; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="paid_amount">Amount Paid</label>
                            <input type="number" id="paid_amount" name="paid_amount" step="0.01" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="payment_method">Payment Method</label>
                            <select id="payment_method" name="payment_method" required>
                                <option value="">Select Method</option>
                                <option value="Cash">Cash</option>
                                <option value="Check">Check</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Credit Card">Credit Card</option>
                                <option value="Mobile Money">Mobile Money</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="reference_number">Reference Number</label>
                            <input type="text" id="reference_number" name="reference_number">
                        </div>
                    </div>
                    <div class="form-row">
                        <button type="submit" name="pay_fee" class="btn">
                            <i class="fas fa-money-bill-wave"></i> Record Payment
                        </button>
                    </div>
                </form>
            </div>
            
            <h3>Fee Records</h3>
            <div class="table-container">
                <table class="fees-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Fee Type</th>
                            <th>Installment</th>
                            <th>Amount</th>
                            <th>Paid</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Reset pointer and loop through fees again
                        $fees_result->data_seek(0);
                        while($fee = $fees_result->fetch_assoc()): 
                        ?>
                            <tr>
                                <td><?php echo $fee['student_name']; ?></td>
                                <td><?php echo $fee['fee_type']; ?></td>
                                <td><?php echo $fee['installment_number']; ?></td>
                                <td>$<?php echo number_format($fee['amount'], 2); ?></td>
                                <td>$<?php echo number_format($fee['paid_amount'], 2); ?></td>
                                <td><?php echo date('M j, Y', strtotime($fee['due_date'])); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $fee['status']; ?>">
                                        <?php echo ucfirst($fee['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
    <button class="btn btn-view" onclick="viewFee(<?php echo $fee['fee_id']; ?>)">
        <i class="fas fa-eye"></i> View
    </button>
    <button class="btn btn-edit" onclick="editFee(<?php echo $fee['fee_id']; ?>)">
        <i class="fas fa-edit"></i> Edit
    </button>
    <button class="btn btn-delete" onclick="confirmDelete(<?php echo $fee['fee_id']; ?>, '<?php echo addslashes($fee['student_name'] . ' - ' . $fee['fee_type']); ?>')">
        <i class="fas fa-trash"></i> Delete
    </button>
</div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Assign Fee Modal -->
    <div id="assignFeeModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Assign New Fee</h3>
                <button class="modal-close" onclick="closeModal('assignFeeModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form action="" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="student_id">Student</label>
                            <select id="student_id" name="student_id" required>
                                <option value="">Select Student</option>
                                <?php 
                                $students_result->data_seek(0);
                                while($student = $students_result->fetch_assoc()): 
                                ?>
                                    <option value="<?php echo $student['student_id']; ?>">
                                        <?php echo $student['student_name'] . ' (' . $student['student_id'] . ')'; ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="fee_type">Fee Type</label>
                            <select id="fee_type" name="fee_type" required>
                                <option value="">Select Fee Type</option>
                                <option value="Tuition Fee">Tuition Fee</option>
                                <option value="Registration Fee">Registration Fee</option>
                                <option value="Activity Fee">Activity Fee</option>
                                <option value="Technology Fee">Technology Fee</option>
                                <option value="Library Fee">Library Fee</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="installment_number">Installment Number</label>
                            <select id="installment_number" name="installment_number">
                                <option value="1">1st Installment</option>
                                <option value="2">2nd Installment</option>
                                <option value="3">3rd Installment</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="academic_year">Academic Year</label>
                            <input type="text" id="academic_year" name="academic_year" value="<?php echo date('Y') . '/' . (date('Y') + 1); ?>" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="amount">Amount</label>
                            <input type="number" id="amount" name="amount" step="0.01" required>
                        </div>
                        <div class="form-group">
                            <label for="due_date">Due Date</label>
                            <input type="date" id="due_date" name="due_date" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn" style="background: #f7031cff;" onclick="closeModal('assignFeeModal')">
                            Cancel
                        </button>
                        <button type="submit" name="assign_fee" class="btn">
                            <i class="fas fa-save"></i> Assig Fee
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


<!-- Delete Confirmation Modal -->
<div id="deleteFeeModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Confirm Delete</h3>
            <button class="modal-close" onclick="closeModal('deleteFeeModal')">&times;</button>
        </div>
        <div class="modal-body">
            <p>Are you sure you want to delete the fee record for:</p>
            <p id="delete-fee-details" style="font-weight: bold; margin: 15px 0; padding: 10px; background: #f8f9fa; border-radius: 4px;"></p>
            <p style="color: #e74c3c;"><i class="fas fa-exclamation-triangle"></i> This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('deleteFeeModal')">
                <i class="fas fa-times"></i> Cancel
            </button>
            <button type="button" class="btn btn-delete" id="confirm-delete-btn">
                <i class="fas fa-trash"></i> Delete Permanently
            </button>
        </div>
    </div>
</div>


    
    <!-- View Fee Modal -->
<div id="viewFeeModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Fee Details</h3>
            <button class="modal-close" onclick="closeModal('viewFeeModal')">&times;</button>
        </div>
        <div class="modal-body">
            <div class="fee-details">
                <!-- Student Information -->
                <div class="detail-row">
                    <span class="detail-label">Student:</span>
                    <span class="detail-value" id="view-student"></span>
                </div>
                
                <!-- Fee Type Information -->
                <div class="detail-row">
                    <span class="detail-label">Fee Type:</span>
                    <span class="detail-value" id="view-fee-type"></span>
                </div>
                
                <!-- Installment Information -->
                <div class="detail-row">
                    <span class="detail-label">Installment:</span>
                    <span class="detail-value" id="view-installment"></span>
                </div>
                
                <!-- Academic Year Information -->
                <div class="detail-row">
                    <span class="detail-label">Academic Year:</span>
                    <span class="detail-value" id="view-academic-year"></span>
                </div>
                
                <!-- Amount Information -->
                <div class="detail-row">
                    <span class="detail-label">Amount:</span>
                    <span class="detail-value" id="view-amount"></span>
                </div>
                
                <!-- Paid Amount Information -->
                <div class="detail-row">
                    <span class="detail-label">Paid Amount:</span>
                    <span class="detail-value" id="view-paid-amount"></span>
                </div>
                
                <!-- Due Date Information -->
                <div class="detail-row">
                    <span class="detail-label">Due Date:</span>
                    <span class="detail-value" id="view-due-date"></span>
                </div>
                
                <!-- Status Information -->
                <div class="detail-row">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value" id="view-status"></span>
                </div>
            </div>
            
            <!-- Payment History Section -->
            <div class="payment-history">
                <h4>Payment History</h4>
                <div id="payment-history-container">
                    <!-- Payment history will be dynamically inserted here -->
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn" style="background: #f7031cff;" onclick="closeModal('viewFeeModal')">
                <i class="fas fa-times" ></i> Close
            </button>
        </div>
    </div>
</div>



<!-- Edit Fee Modal -->
<div id="editFeeModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Fee</h3>
            <button class="modal-close" onclick="closeModal('editFeeModal')">&times;</button>
        </div>
        <div class="modal-body">
            <form action="update_fee.php" method="POST" id="editFeeForm">
                <!-- Hidden field to store fee ID -->
                <input type="hidden" id="edit-fee-id" name="fee_id">
                
                <div class="form-row">
                    <!-- Fee Type Field -->
                    <div class="form-group">
                        <label for="edit-fee-type">Fee Type</label>
                        <select id="edit-fee-type" name="fee_type" required>
                            <option value="">Select Fee Type</option>
                            <option value="Tuition Fee">Tuition Fee</option>
                            <option value="Registration Fee">Registration Fee</option>
                            <option value="Activity Fee">Activity Fee</option>
                            <option value="Technology Fee">Technology Fee</option>
                            <option value="Library Fee">Library Fee</option>
                        </select>
                    </div>
                    
                    <!-- Installment Field -->
                    <div class="form-group">
                        <label for="edit-installment">Installment</label>
                        <select id="edit-installment" name="installment_number" required>
                            <option value="1">1st Installment</option>
                            <option value="2">2nd Installment</option>
                            <option value="3">3rd Installment</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <!-- Amount Input Field -->
                    <div class="form-group">
                        <label for="edit-amount">Amount ($)</label>
                        <input type="number" id="edit-amount" name="amount" step="0.01" min="0" required>
                    </div>
                    
                    <!-- Paid Amount Input Field -->
                    <div class="form-group">
                        <label for="edit-paid-amount">Paid Amount ($)</label>
                        <input type="number" id="edit-paid-amount" name="paid_amount" step="0.01" min="0">
                    </div>
                </div>
                
                <div class="form-row">
                    <!-- Due Date Input Field -->
                    <div class="form-group">
                        <label for="edit-due-date">Due Date</label>
                        <input type="date" id="edit-due-date" name="due_date" required>
                    </div>
                    
                    <!-- Status Selection Field -->
                    <div class="form-group">
                        <label for="edit-status">Status</label>
                        <select id="edit-status" name="status" required>
                            <option value="pending">Pending</option>
                            <option value="partial">Partial</option>
                            <option value="paid">Paid</option>
                            <option value="overdue">Overdue</option>
                        </select>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <!-- Cancel Button -->
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editFeeModal')">
                        <i  class="fas fa-times" style="color: #f01e07ff;" ></i> Cancel
                    </button>
                    
                    <!-- Update Fee Button -->
                    <button type="submit" name="update_fee" class="btn">
                        <i class="fas fa-save" ></i> Update Fee
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
// Include the footer
include 'footer.php';
ob_end_flush();
?>




<script>
// Function to show a custom success/error message
function showNotification(message, type = 'success') {
    // Create notification container if it doesn't exist
    if (!document.getElementById('custom-notification')) {
        const notificationDiv = document.createElement('div');
        notificationDiv.id = 'custom-notification';
        notificationDiv.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-width: 300px;
            max-width: 500px;
            animation: slideIn 0.5s forwards;
            color: white;
            font-weight: 500;
        `;
        
        const messageText = document.createElement('span');
        messageText.style.marginRight = '15px';
        messageText.style.flexGrow = '1';
        
        const closeButton = document.createElement('button');
        closeButton.innerHTML = '&times;';
        closeButton.style.cssText = `
            background: none;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            padding: 0;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
        `;
        closeButton.onclick = function() {
            notificationDiv.style.animation = 'slideOut 3s forwards';
            setTimeout(() => {
                if (notificationDiv.parentNode) {
                    notificationDiv.parentNode.removeChild(notificationDiv);
                }
            }, 500);
        };
        
        notificationDiv.appendChild(messageText);
        notificationDiv.appendChild(closeButton);
        document.body.appendChild(notificationDiv);
    }
    
    // Update notification content and style
    const notificationDiv = document.getElementById('custom-notification');
    const messageText = notificationDiv.querySelector('span');
    
    messageText.textContent = message;
    
    if (type === 'success') {
        notificationDiv.style.background = '#38a33bff';
    } else {
        notificationDiv.style.background = '#F44336';
    }
    
    // Auto-hide after 5 seconds
    setTimeout(() => {
        if (notificationDiv.parentNode) {
            notificationDiv.style.animation = 'slideOut 3s forwards';
            setTimeout(() => {
                if (notificationDiv.parentNode) {
                    notificationDiv.parentNode.removeChild(notificationDiv);
                }
            }, 500);
        }
    }, 5000);
}

// Check for messages on page load
document.addEventListener('DOMContentLoaded', function() {
    <?php if (!empty($success_message)): ?>
        showNotification('<?php echo addslashes($success_message); ?>', 'success');
    <?php endif; ?>
    
    <?php if (!empty($error_message)): ?>
        showNotification('<?php echo addslashes($error_message); ?>', 'error');
    <?php endif; ?>
});

// Add CSS animations for the notification
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);
</script>
</body>
</html>

<script>

    // Check for success message in URL parameters
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('success')) {
        showSuccessMessage(decodeURIComponent(urlParams.get('success')));
        // Clean URL
        const cleanUrl = window.location.origin + window.location.pathname;
        window.history.replaceState({}, document.title, cleanUrl);
    }
});
// ==============================================
// EDIT FEE FUNCTION ENHANCEMENT
// ==============================================

/**
 * Edits fee details by fetching data from the server and populating the form
 * @param {number} feeId - The ID of the fee to edit
 */
function editFee(feeId) {
    // Fetch fee details from server using AJAX
    fetch(`get_fee_details.php?fee_id=${feeId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Populate form with actual data from database
                document.getElementById('edit-fee-id').value = data.fee_id;
                document.getElementById('edit-fee-type').value = data.fee_type;
                document.getElementById('edit-installment').value = data.installment_number;
                document.getElementById('edit-amount').value = data.amount;
                document.getElementById('edit-paid-amount').value = data.paid_amount;
                document.getElementById('edit-due-date').value = data.due_date;
                document.getElementById('edit-status').value = data.status;
                
                // Open the modal after data is loaded
                openModal('editFeeModal');
            } else {
                alert('Error loading fee details: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading fee details. Please try again.');
        });
}

// ==============================================
// FORM SUBMISSION HANDLING
// ==============================================

// Handle form submission with AJAX
document.getElementById('editFeeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Validate form data
    const amount = parseFloat(document.getElementById('edit-amount').value);
    const paidAmount = parseFloat(document.getElementById('edit-paid-amount').value || 0);
    const status = document.getElementById('edit-status').value;
    
    // Validate that paid amount doesn't exceed total amount
    if (paidAmount > amount) {
        alert('Paid amount cannot exceed the total fee amount.');
        return false;
    }
    
    // Validate status consistency with payment amount
    if (status === 'paid' && paidAmount < amount) {
        alert('Status cannot be "Paid" when paid amount is less than total amount.');
        return false;
    }
    
    if (status === 'partial' && (paidAmount <= 0 || paidAmount >= amount)) {
        alert('Status cannot be "Partial" when paid amount is zero or equal to total amount.');
        return false;
    }
    
    if (status === 'pending' && paidAmount > 0) {
        alert('Status cannot be "Pending" when there is a paid amount.');
        return false;
    }
    
    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
    submitBtn.disabled = true;
    
    // Submit form via AJAX
    const formData = new FormData(this);
    
    fetch('update_fee.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        // Check if response is JSON
        const contentType = response.headers.get('content-type');
        if (contentType && contentType.includes('application/json')) {
            return response.json();
        } else {
            // If not JSON, get the text to see what's wrong
            return response.text().then(text => {
                throw new Error('Expected JSON but got: ' + text);
            });
        }
    })
    .then(data => {
        if (data.success) {
            // Show success message
            alert(data.message || 'Fee updated successfully!');
            
            // Close modal and reload page
            closeModal('editFeeModal');
            window.location.reload();
        } else {
            alert(data.message || 'Error updating fee. Please try again.');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error updating fee. Please check your update_fee.php file. Error: ' + error.message);
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});
</script>








<script>
// ==============================================
// MODAL MANAGEMENT FUNCTIONS
// ==============================================

/**
 * Opens a modal by its ID
 * @param {string} modalId - The ID of the modal to open
 */
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'block';
    document.body.style.overflow = 'hidden'; // Prevent background scrolling
}

/**
 * Closes a modal by its ID
 * @param {string} modalId - The ID of the modal to close
 */
function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
    document.body.style.overflow = 'auto'; // Re-enable background scrolling
}

// Close modal if clicked outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = "none";
        document.body.style.overflow = 'auto'; // Re-enable background scrolling
    }
}

// ==============================================
// FEE MANAGEMENT FUNCTIONS
// ==============================================

/**
 * Views fee details by fetching data from the server
 * @param {number} feeId - The ID of the fee to view
 */
function viewFee(feeId) {
    // Show loading state
    document.getElementById('view-student').textContent = 'Loading...';
    document.getElementById('view-fee-type').textContent = 'Loading...';
    document.getElementById('view-installment').textContent = 'Loading...';
    document.getElementById('view-academic-year').textContent = 'Loading...';
    document.getElementById('view-amount').textContent = 'Loading...';
    document.getElementById('view-paid-amount').textContent = 'Loading...';
    document.getElementById('view-due-date').textContent = 'Loading...';
    document.getElementById('view-status').innerHTML = 'Loading...';
    document.getElementById('payment-history-container').innerHTML = '<div class="payment-item">Loading payment history...</div>';
    
    // Open modal immediately for better UX
    openModal('viewFeeModal');
    
    // Fetch fee details from server using AJAX
    fetch(`get_fee_details.php?fee_id=${feeId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Populate modal with actual data from database
                document.getElementById('view-student').textContent = `${data.student_name} (${data.student_id})`;
                document.getElementById('view-fee-type').textContent = data.fee_type;
                document.getElementById('view-installment').textContent = getOrdinalNumber(data.installment_number) + ' Installment';
                document.getElementById('view-academic-year').textContent = data.academic_year;
                document.getElementById('view-amount').textContent = `$${parseFloat(data.amount).toFixed(2)}`;
                document.getElementById('view-paid-amount').textContent = `$${parseFloat(data.paid_amount).toFixed(2)}`;
                document.getElementById('view-due-date').textContent = formatDate(data.due_date);
                document.getElementById('view-status').innerHTML = `<span class="status-badge status-${data.status}">${capitalizeFirstLetter(data.status)}</span>`;
                
                // Display payment history if available
                if (data.payment_history && data.payment_history.length > 0) {
                    let paymentHistoryHTML = '';
                    data.payment_history.forEach(payment => {
                        paymentHistoryHTML += `
                            <div class="payment-item">
                                <span>${formatDate(payment.payment_date)}</span>
                                <span>$${parseFloat(payment.amount).toFixed(2)} (${payment.payment_method})</span>
                                ${payment.reference_number ? `<br><small>Reference: ${payment.reference_number}</small>` : ''}
                            </div>
                        `;
                    });
                    document.getElementById('payment-history-container').innerHTML = paymentHistoryHTML;
                } else {
                    document.getElementById('payment-history-container').innerHTML = '<div class="payment-item">No payment history available</div>';
                }
            } else {
                alert('Error loading fee details: ' + data.message);
                closeModal('viewFeeModal');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error loading fee details. Please try again.');
            closeModal('viewFeeModal');
        });
}

// ==============================================
// HELPER FUNCTIONS
// ==============================================

/**
 * Formats a date string to a more readable format
 * @param {string} dateString - The date string to format
 * @returns {string} - Formatted date string
 */
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString(undefined, options);
}

/**
 * Converts a number to its ordinal representation (1st, 2nd, 3rd, etc.)
 * @param {number} n - The number to convert
 * @returns {string} - Ordinal number string
 */
function getOrdinalNumber(n) {
    const s = ["th", "st", "nd", "rd"];
    const v = n % 100;
    return n + (s[(v - 20) % 10] || s[v] || s[0]);
}

/**
 * Capitalizes the first letter of a string
 * @param {string} string - The string to capitalize
 * @returns {string} - Capitalized string
 */
function capitalizeFirstLetter(string) {
    return string.charAt(0).toUpperCase() + string.slice(1);
}










// ==============================================
// DELETE FEE FUNCTIONALITY
// ==============================================

let currentFeeIdToDelete = null;

/**
 * Confirms fee deletion by showing a confirmation modal
 * @param {number} feeId - The ID of the fee to delete
 * @param {string} feeDetails - Details about the fee for confirmation message
 */
function confirmDelete(feeId, feeDetails) {
    currentFeeIdToDelete = feeId;
    
    // Show fee details in confirmation modal
    document.getElementById('delete-fee-details').textContent = feeDetails;
    
    // Open the confirmation modal
    openModal('deleteFeeModal');
}

/**
 * Deletes the fee record after confirmation
 */
function deleteFee() {
    if (!currentFeeIdToDelete) return;
    
    // Show loading state
    const deleteBtn = document.getElementById('confirm-delete-btn');
    const originalText = deleteBtn.innerHTML;
    deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
    deleteBtn.disabled = true;
    
    // Send delete request via AJAX
    fetch('delete_fee.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'fee_id=' + currentFeeIdToDelete
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            showNotification(data.message || 'Fee deleted successfully!', 'success');
            
            // Close modal and reload page after a short delay
            setTimeout(() => {
                closeModal('deleteFeeModal');
                window.location.reload();
            }, 1500);
        } else {
            // Show error message
            showNotification(data.message || 'Error deleting fee. Please try again.', 'error');
            deleteBtn.innerHTML = originalText;
            deleteBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Error deleting fee. Please try again.', 'error');
        deleteBtn.innerHTML = originalText;
        deleteBtn.disabled = false;
    });
}

// Add event listener to confirm delete button
document.addEventListener('DOMContentLoaded', function() {
    const confirmDeleteBtn = document.getElementById('confirm-delete-btn');
    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', deleteFee);
    }
});
</script>