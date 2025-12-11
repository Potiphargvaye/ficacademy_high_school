<?php
session_start();

// Check for success message
$success_message = '';
if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']); // Clear the message after displaying
}

// Set the current page for active menu highlighting
$currentPage = 'admin_students.php';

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

// Handle delete action via POST (not GET)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    
    // First, get file paths to delete them from server
    $sql = "SELECT image, last_grade_card, transcript, recommendation_letter FROM students WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Delete files from server
        $files_to_delete = [
            $row['image'],
            $row['last_grade_card'],
            $row['transcript'],
            $row['recommendation_letter']
        ];
        
        foreach ($files_to_delete as $file) {
            if ($file && file_exists($file)) {
                unlink($file);
            }
        }
    }
    
    // Delete student record
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Student record deleted successfully!";
        // Redirect to avoid form resubmission
        header("Location: admin_students.php");
        exit();
    } else {
        $error_message = "Error deleting record: " . $stmt->error;
    }
    
    $stmt->close();
}

// Fetch all students
$sql = "SELECT * FROM students ORDER BY created_at DESC";
$result = $conn->query($sql);

$conn->close();

// Include the header AFTER all processing is done
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Student Management - FICA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f5f7fa;
            color: #0a0a0aff;
            line-height: 1.6;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        header {
            background: linear-gradient(135deg, #1a4f72 0%, #3a7ca5 100%);
            color: white;
            padding: 1rem 2rem;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        .admin-container {
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #1a4f72;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f39c12;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success {
            background-color: #e6f7ee;
            color: #27ae60;
            border-left: 4px solid #27ae60;
        }
        .alert-error {
            background-color: #fef5e6;
            color: #e67e22;
            border-left: 4px solid #e67e22;
        }
        .table-container {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f8f9fa;
            font-weight: 600;
            position: sticky;
            top: 0;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            background-color: #3a7ca5;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
            color: #fafdfbff;
            background-color: #1a4f72;
        }
        .btn-edit {
            background-color: #3498db;
            color: white;
        }
        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }
        .btn-view {
            background-color: #2ecc71;
            color: white;
        }
        .btn:hover {
            opacity: 0.9;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .status-active {
            background-color: #e6f7ee;
            color: #27ae60;
        }
        .status-pending {
            background-color: #fef5e6;
            color: #e67e22;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #777;
        }
        .no-data i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ddd;
        }
        
        /* Search Container */
        .search-container {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }
        .search-box {
            display: flex;
            align-items: center;
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 5px 10px;
            width: 300px;
        }
        .search-box input {
            border: none;
            outline: none;
            padding: 8px;
            width: 100%;
            font-size: 1rem;
        }
        .search-box i {
            color: #777;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0, 0, 0, 0.5);
        }
        
        .modal-content {
            background-color: #fff;
            margin: 10% auto;
            padding: 0;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            animation: modalopen 0.4s;
        }
        
        @keyframes modalopen {
            from { opacity: 0; transform: translateY(-60px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .modal-header {
            background: #e74c3c;
            color: white;
            padding: 15px 20px;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h2 {
            margin: 0;
            font-size: 1.5rem;
            color: white;
            border: none;
        }
        
        .close {
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: #ccc;
        }
        
        .modal-body {
            padding: 20px;
            text-align: center;
        }
        
        .modal-body i {
            font-size: 3rem;
            color: #e74c3c;
            margin-bottom: 15px;
        }
        
        .modal-footer {
            padding: 15px 20px;
            background: #f5f5f5;
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        /* Custom Notification Styles */
        @keyframes slideIn {
            from { 
                transform: translateX(100%); 
                opacity: 0; 
            }
            to { 
                transform: translateX(0); 
                opacity: 1; 
            }
        }
        
        @keyframes slideOut {
            from { 
                transform: translateX(0); 
                opacity: 1; 
            }
            to { 
                transform: translateX(100%); 
                opacity: 0; 
            }
        }
        
        #custom-notification {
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
        }
        
        #custom-notification span {
            margin-right: 15px;
            flex-grow: 1;
        }
        
        #custom-notification button {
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
        }
        
        @media (max-width: 768px) {
            .action-buttons {
                flex-direction: column;
            }
            th, td {
                padding: 8px 10px;
            }
            .modal-content {
                width: 95%;
                margin: 20% auto;
            }
            .search-container {
                justify-content: center;
            }
            .search-box {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Student Management System</h1>
            <p>Student Management System</p>
        </header>
        
        <div class="admin-container">
            <h2>
                <span>Student Records</span>
                <a href="addstudents.php" class="btn" style="background-color: #0a85d7ff;">
                    <i class="fas fa-plus"></i> Add New Student
                </a>
            </h2>
            
            <!-- Search Box -->
            <div class="search-container">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="search-input" placeholder="Search students...">
                </div>
            </div>
            
            <?php if (!empty($success_message)): ?>
                <div class="alert alert-success">
                    <span><?php echo $success_message; ?></span>
                    <button class="alert-close" onclick="this.parentElement.style.display='none'">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="alert alert-error">
                    <span><?php echo $error_message; ?></span>
                    <button class="alert-close" onclick="this.parentElement.style.display='none'">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            <?php endif; ?>
            
            <div class="table-container">
                <?php if ($result && $result->num_rows > 0): ?>
                    <table id="students-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Gender</th>
                                <th>Age</th>
                                <th>Class</th>
                                <th>Parent Phone</th>
                                <th>Admission Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($row['image'])): ?>
                                            <img src="<?php echo $row['image']; ?>" alt="Student Image" class="avatar">
                                        <?php else: ?>
                                            <div class="avatar">
                                                <?php 
                                                // Get initials from student name for fallback avatar
                                                $name = $row['student_name'];
                                                $names = explode(' ', $name);
                                                $initials = '';
                                                foreach ($names as $n) {
                                                    $initials .= strtoupper(substr($n, 0, 1));
                                                    if (strlen($initials) >= 2) break;
                                                }
                                                echo $initials;
                                                ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $row['student_id']; ?></td>
                                    <td><?php echo $row['student_name']; ?></td>
                                    <td><?php echo $row['gender']; ?></td>
                                    <td><?php echo $row['age']; ?></td>
                                    <td><?php echo $row['class_applying_for']; ?></td>
                                    <td><?php echo $row['parent_phone_no']; ?></td>
                                    <td><?php echo date('M j, Y', strtotime($row['admission_date'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="view_student.php?id=<?php echo $row['id']; ?>" class="btn btn-view">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <a href="edit_student.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <button class="btn btn-delete" onclick="openDeleteModal(<?php echo $row['id']; ?>, '<?php echo addslashes($row['student_name']); ?>')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-data">
                        <i class="fas fa-user-graduate"></i>
                        <h3>No Student Records Found</h3>
                        <p>Get started by adding your first student record.</p>
                        <a href="addstudents.php" class="btn" style="background-color: #0c8de3ff; margin-top: 15px;">
                            <i class="fas fa-plus"></i> Add New Student
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Confirm Deletion</h2>
                <span class="close" onclick="closeModal('deleteModal')">&times;</span>
            </div>
            <form id="deleteForm" method="POST">
                <input type="hidden" id="delete_id" name="delete_id">
                <div class="modal-body">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h3>Are you sure you want to delete this student record?</h3>
                    <p>You are about to delete: <strong id="deleteStudentName"></strong></p>
                    <p>This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" onclick="closeModal('deleteModal')">Cancel</button>
                    <button type="submit" class="btn btn-delete">Delete Permanently</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Function to show a custom success/error message
        function showNotification(message, type = 'success') {
            // Create notification container if it doesn't exist
            if (!document.getElementById('custom-notification')) {
                const notificationDiv = document.createElement('div');
                notificationDiv.id = 'custom-notification';
                
                const messageText = document.createElement('span');
                messageText.style.marginRight = '15px';
                messageText.style.flexGrow = '1';
                
                const closeButton = document.createElement('button');
                closeButton.innerHTML = '&times;';
                closeButton.onclick = function() {
                    notificationDiv.style.animation = 'slideOut 0.5s forwards';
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
                notificationDiv.style.background = '#38a33b';
            } else {
                notificationDiv.style.background = '#F44336';
            }
            
            // Auto-hide after 5 seconds
            setTimeout(() => {
                if (notificationDiv.parentNode) {
                    notificationDiv.style.animation = 'slideOut 0.5s forwards';
                    setTimeout(() => {
                        if (notificationDiv.parentNode) {
                            notificationDiv.parentNode.removeChild(notificationDiv);
                        }
                    }, 500);
                }
            }, 5000);
        }
        
        // Search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('search-input');
            const table = document.getElementById('students-table');
            
            if (searchInput && table) {
                searchInput.addEventListener('input', function() {
                    const searchText = this.value.toLowerCase();
                    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
                    
                    for (let i = 0; i < rows.length; i++) {
                        const cells = rows[i].getElementsByTagName('td');
                        let found = false;
                        
                        for (let j = 0; j < cells.length; j++) {
                            const cellText = cells[j].textContent.toLowerCase();
                            if (cellText.includes(searchText)) {
                                found = true;
                                break;
                            }
                        }
                        
                        rows[i].style.display = found ? '' : 'none';
                    }
                });
            }
            
            // Modal functions
            function openDeleteModal(id, studentName) {
                document.getElementById('delete_id').value = id;
                document.getElementById('deleteStudentName').textContent = studentName;
                document.getElementById('deleteModal').style.display = 'block';
            }
            
            function closeModal(modalId) {
                document.getElementById(modalId).style.display = 'none';
            }
            
            // Close modal if clicked outside
            window.onclick = function(event) {
                if (event.target.classList.contains('modal')) {
                    closeModal('deleteModal');
                }
            }
            
            // Check for messages on page load
            <?php if (!empty($success_message)): ?>
                showNotification('<?php echo addslashes($success_message); ?>', 'success');
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                showNotification('<?php echo addslashes($error_message); ?>', 'error');
            <?php endif; ?>
            
            // Expose functions to global scope for onclick attributes
            window.openDeleteModal = openDeleteModal;
            window.closeModal = closeModal;
        });
    </script>
    
    <?php
    // Include the footer
    include 'footer.php';
    ?>
</body>
</html>