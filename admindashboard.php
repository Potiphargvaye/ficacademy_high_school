<?php
// dashboard.php
// Set the current page for active menu highlighting
$currentPage = 'dashboard';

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

// Fetch statistics
$total_teachers = 0;
$total_students = 0;
$male_students = 0;
$female_students = 0;

// Get total teachers (removed status filter)
$teacher_query = "SELECT COUNT(*) as count FROM teachers";
$teacher_result = $conn->query($teacher_query);
if ($teacher_result && $teacher_result->num_rows > 0) {
    $row = $teacher_result->fetch_assoc();
    $total_teachers = $row['count'];
}

// Get student statistics (removed status filter)
$student_query = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN gender = 'Male' THEN 1 ELSE 0 END) as male,
    SUM(CASE WHEN gender = 'Female' THEN 1 ELSE 0 END) as female
    FROM students";
$student_result = $conn->query($student_query);
if ($student_result && $student_result->num_rows > 0) {
    $row = $student_result->fetch_assoc();
    $total_students = $row['total'];
    $male_students = $row['male'];
    $female_students = $row['female'];
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - FICA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #1a4f72;
            --secondary: #3a7ca5;
            --accent: #f39c12;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --success: #27ae60;
            --warning: #e67e22;
            --danger: #e74c3c;
            --text: #333;
            --text-light: #777;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        .dashboard-container {
            padding: 20px;
        }

        .welcome-section {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .admin-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: bold;
            color: white;
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
        }

        .admin-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .welcome-text h2 {
            color: var(--primary);
            margin-bottom: 5px;
        }

        .welcome-text p {
            color: var(--text-light);
            margin: 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
        }

        .stat-card.teachers::before {
            background: var(--primary);
        }

        .stat-card.students::before {
            background: var(--success);
        }

        .stat-card.male::before {
            background: var(--secondary);
        }

        .stat-card.female::before {
            background: var(--accent);
        }

        .stat-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 2.5rem;
            opacity: 0.2;
        }

        .stat-content h3 {
            font-size: 1.1rem;
            color: var(--text-light);
            margin-bottom: 10px;
            font-weight: 500;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
        }

        .stat-description {
            color: var(--text-light);
            font-size: 0.9rem;
        }

        .recent-activity {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: var(--shadow);
        }

        .recent-activity h3 {
            color: var(--primary);
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--light);
        }

        .activity-list {
            list-style: none;
            padding: 0;
        }

        .activity-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid var(--light);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .activity-icon.student {
            background: rgba(39, 174, 96, 0.1);
            color: var(--success);
        }

        .activity-icon.teacher {
            background: rgba(26, 79, 114, 0.1);
            color: var(--primary);
        }

        .activity-icon.payment {
            background: rgba(243, 156, 18, 0.1);
            color: var(--accent);
        }

        .activity-content {
            flex-grow: 1;
        }

        .activity-content p {
            margin: 0;
            color: var(--text);
        }

        .activity-time {
            font-size: 0.8rem;
            color: var(--text-light);
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 30px;
        }

        .action-btn {
            background: white;
            border: 2px solid var(--light);
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
            text-decoration: none;
            color: var(--text);
        }

        .action-btn:hover {
            border-color: var(--secondary);
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .action-icon {
            font-size: 2rem;
            color: var(--secondary);
            margin-bottom: 10px;
        }

        .action-btn h4 {
            margin: 0;
            color: var(--primary);
            font-size: 1rem;
        }

        @media (max-width: 768px) {
            .welcome-section {
                flex-direction: column;
                text-align: center;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .quick-actions {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .quick-actions {
                grid-template-columns: 1fr;
            }
            
            .stat-value {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Welcome Section with Admin Profile -->
        <div class="welcome-section">
            <div class="admin-avatar">
                <?php 
                // Display admin initials if no image is available
                $admin_name = "Sarah Johnson";
                $names = explode(' ', $admin_name);
                $initials = '';
                foreach ($names as $n) {
                    $initials .= strtoupper(substr($n, 0, 1));
                    if (strlen($initials) >= 2) break;
                }
                echo $initials;
                ?>
            </div>
            <div class="welcome-text">
                <h2>Welcome back, Mrs. Eva Smith!</h2>
                <p>Here's what's happening with your school today.</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card teachers">
                <div class="stat-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="stat-content">
                    <h3>TOTAL TEACHERS</h3>
                    <div class="stat-value"><?php echo $total_teachers; ?></div>
                    <p class="stat-description">Teaching staff members</p>
                </div>
            </div>

            <div class="stat-card students">
                <div class="stat-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="stat-content">
                    <h3>TOTAL STUDENTS</h3>
                    <div class="stat-value"><?php echo $total_students; ?></div>
                    <p class="stat-description">Currently enrolled</p>
                </div>
            </div>

            <div class="stat-card male">
                <div class="stat-icon">
                    <i class="fas fa-male"></i>
                </div>
                <div class="stat-content">
                    <h3>MALE STUDENTS</h3>
                    <div class="stat-value"><?php echo $male_students; ?></div>
                    <p class="stat-description"><?php echo $total_students > 0 ? round(($male_students/$total_students)*100) : 0; ?>% of total</p>
                </div>
            </div>

            <div class="stat-card female">
                <div class="stat-icon">
                    <i class="fas fa-female"></i>
                </div>
                <div class="stat-content">
                    <h3>FEMALE STUDENTS</h3>
                    <div class="stat-value"><?php echo $female_students; ?></div>
                    <p class="stat-description"><?php echo $total_students > 0 ? round(($female_students/$total_students)*100) : 0; ?>% of total</p>
                </div>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="recent-activity">
            <h3>Recent Activity</h3>
            <ul class="activity-list">
                <li class="activity-item">
                    <div class="activity-icon student">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="activity-content">
                        <p>New student registered: Emily Johnson</p>
                        <span class="activity-time">2 hours ago</span>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon payment">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div class="activity-content">
                        <p>Tuition payment received from Michael Smith</p>
                        <span class="activity-time">5 hours ago</span>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon teacher">
                        <i class="fas fa-chalkboard"></i>
                    </div>
                    <div class="activity-content">
                        <p>Mr. Robert Davis updated Science grades</p>
                        <span class="activity-time">Yesterday</span>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon student">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="activity-content">
                        <p>Sophia Williams submitted assignment</p>
                        <span class="activity-time">2 days ago</span>
                    </div>
                </li>
            </ul>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="admin_students.php" class="action-btn">
                <div class="action-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h4>Manage Students</h4>
            </a>
            <a href="teachers_management.php" class="action-btn">
                <div class="action-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <h4>Manage Teachers</h4>
            </a>
            <a href="fees_management.php" class="action-btn">
                <div class="action-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h4>Fee Management</h4>
            </a>
            <a href="report_section.php" class="action-btn">
                <div class="action-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h4>View Reports</h4>
            </a>
        </div>
    </div>

    <?php
    // Include the footer
    include 'footer.php';
    ?>
</body>
</html>