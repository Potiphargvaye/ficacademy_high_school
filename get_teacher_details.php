<?php
session_start();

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

if (isset($_GET['teacher_id'])) {
    $teacher_id = $conn->real_escape_string($_GET['teacher_id']);
    
    // Fetch teacher details
    $sql = "SELECT t.*, 
            GROUP_CONCAT(tg.grade_level ORDER BY tg.grade_level) as grades
            FROM teachers t
            LEFT JOIN teacher_grades tg ON t.teacher_id = tg.teacher_id
            WHERE t.teacher_id = '$teacher_id'
            GROUP BY t.teacher_id";
    
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $teacher = $result->fetch_assoc();
        $initials = strtoupper(substr($teacher['first_name'], 0, 1) . substr($teacher['last_name'], 0, 1));
        
        // Fetch salary history
        $salary_sql = "SELECT * FROM salary_history WHERE teacher_id = '$teacher_id' ORDER BY effective_date DESC";
        $salary_result = $conn->query($salary_sql);
        
        echo '
        <div class="teacher-details">
            <div class="teacher-header">
                <div class="teacher-image">';
        
        if (!empty($teacher['image_path'])) {
            echo '<img src="' . $teacher['image_path'] . '" alt="' . $teacher['first_name'] . ' ' . $teacher['last_name'] . '">';
        } else {
            echo '<div class="avatar-initials">' . $initials . '</div>';
        }
        
        echo '
                </div>
                <div class="teacher-info">
                    <h3>' . $teacher['first_name'] . ' ' . $teacher['last_name'] . '</h3>
                    <p>Teacher ID: ' . $teacher['teacher_id'] . '</p>
                    <p>Status: <span class="status-badge status-' . $teacher['status'] . '">' . ucfirst($teacher['status']) . '</span></p>
                </div>
            </div>
            
            <div class="details-grid">
                <div class="detail-group">
                    <h4>Personal Information</h4>
                    <div class="detail-item">
                        <label>Gender:</label>
                        <span>' . ucfirst($teacher['gender']) . '</span>
                    </div>
                    <div class="detail-item">
                        <label>Date Joined:</label>
                        <span>' . $teacher['date_joined'] . '</span>
                    </div>
                </div>
                
                <div class="detail-group">
                    <h4>Contact Information</h4>
                    <div class="detail-item">
                        <label>Email:</label>
                        <span>' . $teacher['email'] . '</span>
                    </div>
                    <div class="detail-item">
                        <label>Phone:</label>
                        <span>' . $teacher['phone'] . '</span>
                    </div>
                    <div class="detail-item">
                        <label>Address:</label>
                        <span>' . $teacher['address'] . '</span>
                    </div>
                </div>
                
                <div class="detail-group">
                    <h4>Professional Information</h4>
                    <div class="detail-item">
                        <label>Assigned Grades:</label>
                        <span>';
        
        if (!empty($teacher['grades'])) {
            $grade_array = explode(',', $teacher['grades']);
            echo 'Grade ' . implode(', Grade ', $grade_array);
        } else {
            echo 'Not assigned';
        }
        
        echo '</span>
                    </div>
                    <div class="detail-item">
                        <label>Monthly Salary:</label>
                        <span>$' . number_format($teacher['monthly_salary'], 2) . '</span>
                    </div>
                </div>
            </div>';
        
        // Salary History
        if ($salary_result && $salary_result->num_rows > 0) {
            echo '
            <div class="salary-history">
                <h4>Salary History</h4>
                <div class="salary-list">';
            
            while ($salary = $salary_result->fetch_assoc()) {
                echo '
                <div class="salary-item">
                    <div class="salary-amount">$' . number_format($salary['amount'], 2) . '</div>
                    <div class="salary-date">Effective: ' . $salary['effective_date'] . '</div>
                    <div class="salary-notes">' . $salary['notes'] . '</div>
                </div>';
            }
            
            echo '
                </div>
            </div>';
        }
        
        echo '
        </div>';
    } else {
        echo '<p>Teacher not found.</p>';
    }
} else {
    echo '<p>No teacher ID provided.</p>';
}

$conn->close();
?>