<?php
session_start();
ob_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "smith";
$dbname = "ficacademy_school";

// Include the header
include 'header.php';

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to generate Teacher ID
function generateTeacherId($conn) {
    $current_year = date('Y');
    
    // Get the last teacher ID for the current year
    $sql = "SELECT teacher_id FROM teachers WHERE teacher_id LIKE 'FICA%/$current_year' ORDER BY teacher_id DESC LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $last_id = $row['teacher_id'];
        
        // Extract the numeric part and increment
        $parts = explode('/', $last_id);
        $numeric_part = substr($parts[0], 4); // Remove "FICA" prefix
        $next_number = intval($numeric_part) + 1;
    } else {
        $next_number = 1;
    }
    
    // Format the new ID
    $new_id = "FICA" . str_pad($next_number, 3, '0', STR_PAD_LEFT) . "/" . $current_year;
    return $new_id;
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add new teacher
    if (isset($_POST['add_teacher'])) {
        $teacher_id = generateTeacherId($conn);
        $first_name = $conn->real_escape_string($_POST['first_name']);
        $last_name = $conn->real_escape_string($_POST['last_name']);
        $gender = $conn->real_escape_string($_POST['gender']);
        $email = $conn->real_escape_string($_POST['email']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $address = $conn->real_escape_string($_POST['address']);
        $monthly_salary = floatval($_POST['monthly_salary']);
        $status = $conn->real_escape_string($_POST['status']);
        $date_joined = $conn->real_escape_string($_POST['date_joined']);
        $grades = isset($_POST['grades']) ? $_POST['grades'] : [];
        
        // Handle image upload
        $image_path = '';
        if (isset($_FILES['teacher_image']) && $_FILES['teacher_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/teachers/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['teacher_image']['name'], PATHINFO_EXTENSION);
            $file_name = uniqid() . '.' . $file_extension;
            $file_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['teacher_image']['tmp_name'], $file_path)) {
                $image_path = $file_path;
            }
        }
        
        // Insert teacher
        $sql = "INSERT INTO teachers (teacher_id, first_name, last_name, gender, email, phone, address, image_path, monthly_salary, status, date_joined) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssssssdss", $teacher_id, $first_name, $last_name, $gender, $email, $phone, $address, $image_path, $monthly_salary, $status, $date_joined);
        
        if ($stmt->execute()) {
            // Insert assigned grades
            if (!empty($grades)) {
                $grade_sql = "INSERT INTO teacher_grades (teacher_id, grade_level) VALUES (?, ?)";
                $grade_stmt = $conn->prepare($grade_sql);
                
                foreach ($grades as $grade) {
                    $grade_level = intval($grade);
                    $grade_stmt->bind_param("si", $teacher_id, $grade_level);
                    $grade_stmt->execute();
                }
                $grade_stmt->close();
                
                // Insert initial salary record
                $salary_sql = "INSERT INTO salary_history (teacher_id, amount, effective_date) VALUES (?, ?, ?)";
                $salary_stmt = $conn->prepare($salary_sql);
                $salary_stmt->bind_param("sds", $teacher_id, $monthly_salary, $date_joined);
                $salary_stmt->execute();
                $salary_stmt->close();
            }
            
            $_SESSION['success_message'] = "Teacher added successfully with ID: $teacher_id!";
        } else {
            $_SESSION['error_message'] = "Error adding teacher: " . $conn->error;
        }
        
        $stmt->close();
        header("Location: teachers_management.php");
        exit();
    }
    
        // Update teacher
    if (isset($_POST['update_teacher'])) {
        $teacher_id = $conn->real_escape_string($_POST['teacher_id']);
        $first_name = $conn->real_escape_string($_POST['first_name']);
        $last_name = $conn->real_escape_string($_POST['last_name']);
        $gender = $conn->real_escape_string($_POST['gender']);
        $email = $conn->real_escape_string($_POST['email']);
        $phone = $conn->real_escape_string($_POST['phone']);
        $address = $conn->real_escape_string($_POST['address']);
        $monthly_salary = floatval($_POST['monthly_salary']);
        $status = $conn->real_escape_string($_POST['status']);
        
        // Handle image upload
        $image_path = '';
        $params = array();
        $types = "";
        
        if (isset($_FILES['teacher_image']) && $_FILES['teacher_image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/teachers/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['teacher_image']['name'], PATHINFO_EXTENSION);
            $file_name = uniqid() . '.' . $file_extension;
            $file_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['teacher_image']['tmp_name'], $file_path)) {
                $image_path = $file_path;
                
                // If we have a new image, update it in the database
                $sql = "UPDATE teachers SET first_name = ?, last_name = ?, gender = ?, email = ?, phone = ?, address = ?, monthly_salary = ?, status = ?, image_path = ? WHERE teacher_id = ?";
                $types = "ssssssdsss";
                $params = array($first_name, $last_name, $gender, $email, $phone, $address, $monthly_salary, $status, $image_path, $teacher_id);
            }
        }
        
        // If no new image was uploaded, don't update the image_path
        if (empty($params)) {
            $sql = "UPDATE teachers SET first_name = ?, last_name = ?, gender = ?, email = ?, phone = ?, address = ?, monthly_salary = ?, status = ? WHERE teacher_id = ?";
            $types = "ssssssdss";
            $params = array($first_name, $last_name, $gender, $email, $phone, $address, $monthly_salary, $status, $teacher_id);
        }
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        
        if ($stmt->execute()) {
            // Update assigned grades
            if (isset($_POST['grades'])) {
                $grades = $_POST['grades'];
                
                // First, delete existing grade assignments
                $delete_sql = "DELETE FROM teacher_grades WHERE teacher_id = ?";
                $delete_stmt = $conn->prepare($delete_sql);
                $delete_stmt->bind_param("s", $teacher_id);
                $delete_stmt->execute();
                $delete_stmt->close();
                
                // Then insert the new grade assignments
                if (!empty($grades)) {
                    $grade_sql = "INSERT INTO teacher_grades (teacher_id, grade_level) VALUES (?, ?)";
                    $grade_stmt = $conn->prepare($grade_sql);
                    
                    foreach ($grades as $grade) {
                        $grade_level = intval($grade);
                        $grade_stmt->bind_param("si", $teacher_id, $grade_level);
                        $grade_stmt->execute();
                    }
                    $grade_stmt->close();
                }
            }
            
            $_SESSION['success_message'] = "Teacher updated successfully!";
        } else {
            $_SESSION['error_message'] = "Error updating teacher: " . $conn->error;
        }
        
        $stmt->close();
        header("Location: teachers_management.php");
        exit();
    }

    // Delete teacher
    if (isset($_POST['delete_teacher'])) {
        $teacher_id = $conn->real_escape_string($_POST['teacher_id']);
        
        $sql = "DELETE FROM teachers WHERE teacher_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $teacher_id);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Teacher deleted successfully!";
        } else {
            $_SESSION['error_message'] = "Error deleting teacher: " . $conn->error;
        }
        
        $stmt->close();
        header("Location: teachers_management.php");
        exit();
    }
}

// Fetch all teachers with their assigned grades
$teachers_sql = "SELECT t.*, 
                GROUP_CONCAT(tg.grade_level ORDER BY tg.grade_level) as grades
                FROM teachers t
                LEFT JOIN teacher_grades tg ON t.teacher_id = tg.teacher_id
                GROUP BY t.teacher_id
                ORDER BY t.created_at DESC";

$teachers_result = $conn->query($teachers_sql);

// Fetch statistics
$stats_sql = "SELECT 
                COUNT(*) as total_teachers,
                SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_teachers,
                SUM(monthly_salary) as total_salary,
                AVG(monthly_salary) as avg_salary
              FROM teachers";
$stats_result = $conn->query($stats_sql);
$stats = $stats_result->fetch_assoc();

// Check for messages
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
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Management - FICA</title>
    <link rel="stylesheet" href="teachers_management.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
       
        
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
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>FairClough Christian Academy</h1>
            <p>Teacher Management System</p>
        </header>
        
        <div class="admin-container">
            <div class="page-header">
                <h2>Teacher Management</h2>
                <button class="btn btn-primary" onclick="openModal('addTeacherModal')">
                    <i class="fas fa-plus"></i> Add New Teacher
                </button>
            </div>
            
            <!-- Remove the old alert divs since we're using the notification system -->
            
            <div class="dashboard-container">
                <div class="stats-card">
                    <h3>Total Teachers</h3>
                    <div class="stats-value"><?php echo $stats['total_teachers']; ?></div>
                    <div class="stats-detail"><?php echo $stats['active_teachers']; ?> Active</div>
                </div>
                <div class="stats-card">
                    <h3>Average Salary</h3>
                    <div class="stats-value">$<?php echo number_format($stats['avg_salary'], 2); ?></div>
                    <div class="stats-detail">Monthly</div>
                </div>
                <div class="stats-card">
                    <h3>Salary Expenditure</h3>
                    <div class="stats-value">$<?php echo number_format($stats['total_salary'], 2); ?></div>
                    <div class="stats-detail">Monthly Total</div>
                </div>
            </div>
            
            <div class="filters">
                <div class="filter-group">
                    <label for="status-filter">Status</label>
                    <select id="status-filter">
                        <option value="all">All Teachers</option>
                        <option value="active">Active Only</option>
                        <option value="inactive">Inactive Only</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="grade-filter">Grade</label>
                    <select id="grade-filter">
                        <option value="all">All Grades</option>
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?php echo $i; ?>">Grade <?php echo $i; ?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="search-box">Search</label>
                    <input type="text" id="search-box" placeholder="Search by name...">
                </div>
            </div>
            
            <div class="table-container">
                <table class="teachers-table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Grades</th>
                            <th>Salary</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($teachers_result->num_rows > 0): ?>
                            <?php while($teacher = $teachers_result->fetch_assoc()): 
                                $initials = strtoupper(substr($teacher['first_name'], 0, 1) . substr($teacher['last_name'], 0, 1));
                            ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($teacher['image_path'])): ?>
                                            <img src="<?php echo $teacher['image_path']; ?>" alt="<?php echo $teacher['first_name'] . ' ' . $teacher['last_name']; ?>" class="teacher-image">
                                        <?php else: ?>
                                            <div class="avatar-initials">
                                                <?php echo $initials; ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo $teacher['teacher_id']; ?></td>
                                    <td>
                                        <div class="teacher-name">
                                            <div class="full-name"><?php echo $teacher['first_name'] . ' ' . $teacher['last_name']; ?></div>
                                            <div class="gender"><?php echo ucfirst($teacher['gender']); ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="contact-info">
                                            <div class="email"><?php echo $teacher['email']; ?></div>
                                            <div class="phone"><?php echo $teacher['phone']; ?></div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php 
                                        if (!empty($teacher['grades'])) {
                                            $grade_array = explode(',', $teacher['grades']);
                                            echo 'Grade ' . implode(', Grade ', $grade_array);
                                        } else {
                                            echo 'Not assigned';
                                        }
                                        ?>
                                    </td>
                                    <td>$<?php echo number_format($teacher['monthly_salary'], 2); ?>/month</td>
                                    <td>
                                        <span class="status-badge status-<?php echo $teacher['status']; ?>">
                                            <?php echo ucfirst($teacher['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-action btn-view" onclick="viewTeacherDetails('<?php echo $teacher['teacher_id']; ?>')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-action btn-edit" onclick="editTeacherDetails('<?php echo $teacher['teacher_id']; ?>')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-action btn-salary" onclick="manageSalary('<?php echo $teacher['teacher_id']; ?>')">
                                                <i class="fas fa-money-bill"></i>
                                            </button>
                                            <button class="btn btn-action btn-delete" onclick="confirmDelete('<?php echo $teacher['teacher_id']; ?>', '<?php echo addslashes($teacher['first_name'] . ' ' . $teacher['last_name']); ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="no-teachers">
                                    No teachers found. <a href="javascript:void(0)" onclick="openModal('addTeacherModal')">Add a new teacher</a>.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Teacher Modal -->
    <div id="addTeacherModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add New Teacher</h3>
                <button class="modal-close" onclick="closeModal('addTeacherModal')">&times;</button>
            </div>
            <div class="modal-body">
                <form id="addTeacherForm" action="" method="POST" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="teacher-image">Profile Image (Optional)</label>
                            <div class="image-preview" id="imagePreview">
                                <span>Image Preview</span>
                            </div>
                            <input type="file" id="teacher-image" name="teacher_image" accept="image/*" onchange="previewImage(this)">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first-name">First Name *</label>
                            <input type="text" id="first-name" name="first_name" required>
                        </div>
                        <div class="form-group">
                            <label for="last-name">Last Name *</label>
                            <input type="text" id="last-name" name="last_name" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="teacher-gender">Gender *</label>
                            <select id="teacher-gender" name="gender" required>
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="date-joined">Date Joined *</label>
                            <input type="date" id="date-joined" name="date_joined" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="teacher-email">Email Address *</label>
                            <input type="email" id="teacher-email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="teacher-phone">Phone Number *</label>
                            <input type="tel" id="teacher-phone" name="phone" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="teacher-address">Address *</label>
                            <textarea id="teacher-address" name="address" rows="3" required></textarea>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Assign Grades (Select one or more) *</label>
                            <div class="grade-checkboxes">
                                <?php for ($i = 1; $i <= 12; $i++): ?>
                                <div class="checkbox-group">
                                    <input type="checkbox" id="grade-<?php echo $i; ?>" name="grades[]" value="<?php echo $i; ?>" class="grade-checkbox">
                                    <label for="grade-<?php echo $i; ?>">Grade <?php echo $i; ?></label>
                                </div>
                                <?php endfor; ?>
                            </div>
                            <small id="grade-error" style="color: red; display: none;">Please select at least one grade</small>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="teacher-salary">Monthly Salary ($) *</label>
                            <input type="number" id="teacher-salary" name="monthly_salary" step="0.01" min="0" required>
                        </div>
                        <div class="form-group">
                            <label for="teacher-status">Status *</label>
                            <select id="teacher-status" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    
                    <input type="hidden" name="add_teacher" value="1">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addTeacherModal')">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary" onclick="validateTeacherForm()">
                    <i class="fas fa-save"></i> Save Teacher
                </button>
            </div>
        </div>
    </div>

    <!-- View Teacher Modal -->
    <div id="viewTeacherModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Teacher Details</h3>
                <button class="modal-close" onclick="closeModal('viewTeacherModal')">&times;</button>
            </div>
            <div class="modal-body" id="teacherDetailsContent">
                <!-- Content will be loaded via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('viewTeacherModal')">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>

    <!-- Edit Teacher Modal -->
    <div id="editTeacherModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Teacher</h3>
                <button class="modal-close" onclick="closeModal('editTeacherModal')">&times;</button>
            </div>
            <div class="modal-body" id="editTeacherContent">
                <!-- Content will be loaded via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editTeacherModal')">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary" onclick="updateTeacher()">
                    <i class="fas fa-save"></i> Update Teacher
                </button>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteTeacherModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Confirm Delete</h3>
                <button class="modal-close" onclick="closeModal('deleteTeacherModal')">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the teacher record for:</p>
                <p id="delete-teacher-details" class="delete-teacher-info"></p>
                <p class="delete-warning"><i class="fas fa-exclamation-triangle"></i> This action cannot be undone.</p>
                <form id="deleteTeacherForm" action="" method="POST">
                    <input type="hidden" id="delete-teacher-id" name="teacher_id">
                    <input type="hidden" name="delete_teacher" value="1">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('deleteTeacherModal')">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-danger" onclick="document.getElementById('deleteTeacherForm').submit()">
                    <i class="fas fa-trash"></i> Delete Permanently
                </button>
            </div>
        </div>
    </div>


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
                notificationDiv.style.background = '#38a33bff';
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

        // Check for messages on page load
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (!empty($success_message)): ?>
                showNotification('<?php echo addslashes($success_message); ?>', 'success');
            <?php endif; ?>
            
            <?php if (!empty($error_message)): ?>
                showNotification('<?php echo addslashes($error_message); ?>', 'error');
            <?php endif; ?>
        });

        // Modal management functions
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal if clicked outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = "none";
                document.body.style.overflow = 'auto';
            }
        }

        // Image preview function
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.innerHTML = '';
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    preview.appendChild(img);
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Form validation
        function validateTeacherForm() {
            const gradeCheckboxes = document.querySelectorAll('.grade-checkbox');
            let gradeSelected = false;
            
            for (const checkbox of gradeCheckboxes) {
                if (checkbox.checked) {
                    gradeSelected = true;
                    break;
                }
            }
            
            if (!gradeSelected) {
                document.getElementById('grade-error').style.display = 'block';
                return false;
            }
            
            document.getElementById('grade-error').style.display = 'none';
            document.getElementById('addTeacherForm').submit();
        }

        // View teacher details
        function viewTeacherDetails(teacherId) {
            fetch('get_teacher_details.php?teacher_id=' + teacherId)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('teacherDetailsContent').innerHTML = data;
                    openModal('viewTeacherModal');
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error loading teacher details', 'error');
                });
        }

        // Edit teacher details
        function editTeacherDetails(teacherId) {
            fetch('get_teacher_edit.php?teacher_id=' + teacherId)
                .then(response => response.text())
                .then(data => {
                    document.getElementById('editTeacherContent').innerHTML = data;
                    openModal('editTeacherModal');
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error loading teacher edit form', 'error');
                });
        }

        // Update teacher
        function updateTeacher() {
            document.getElementById('editTeacherForm').submit();
        }

        // Confirm delete function
        function confirmDelete(teacherId, teacherName) {
            document.getElementById('delete-teacher-details').textContent = teacherName + ' (ID: ' + teacherId + ')';
            document.getElementById('delete-teacher-id').value = teacherId;
            openModal('deleteTeacherModal');
        }

        // Manage salary
        function manageSalary(teacherId) {
            showNotification('Salary management for teacher: ' + teacherId, 'success');
            // In a real implementation, this would open a salary management form
        }

        // Filter functionality
        document.getElementById('status-filter').addEventListener('change', filterTeachers);
        document.getElementById('grade-filter').addEventListener('change', filterTeachers);
        document.getElementById('search-box').addEventListener('input', filterTeachers);

        function filterTeachers() {
            const statusFilter = document.getElementById('status-filter').value;
            const gradeFilter = document.getElementById('grade-filter').value;
            const searchText = document.getElementById('search-box').value.toLowerCase();
            
            const rows = document.querySelectorAll('.teachers-table tbody tr');
            
            rows.forEach(row => {
                const status = row.querySelector('.status-badge').textContent.toLowerCase();
                const grades = row.cells[4].textContent.toLowerCase();
                const name = row.cells[2].textContent.toLowerCase();
                const id = row.cells[1].textContent.toLowerCase();
                
                let statusMatch = statusFilter === 'all' || status === statusFilter;
                let gradeMatch = gradeFilter === 'all' || grades.includes('grade ' + gradeFilter);
                let searchMatch = name.includes(searchText) || id.includes(searchText);
                
                row.style.display = (statusMatch && gradeMatch && searchMatch) ? '' : 'none';
            });
        }
    </script>
</body>
</html>
<?php
$conn->close();
ob_end_flush();
?>