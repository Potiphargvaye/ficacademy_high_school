<?php

// dashboard.php
// Set the current page for active menu highlighting
$currentPage = 'addstudents.php';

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

// Get student ID from URL
$student_id = $_GET['id'];

// Fetch student data
$sql = "SELECT * FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $student = $result->fetch_assoc();
} else {
    die("Student not found");
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student - FICA</title>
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
            color: #333;
            line-height: 1.6;
        }
        .container {
            max-width: 1000px;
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
        .view-container {
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .back-button {
            display: inline-flex;
            align-items: center;
            margin-bottom: 20px;
            color: #1a4f72;
            text-decoration: none;
            font-weight: 500;
        }
        .back-button:hover {
            text-decoration: underline;
        }
        .student-profile {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
        }
        .student-image {
            text-align: center;
        }
        .avatar {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            font-size: 4rem;
            background: linear-gradient(135deg, #3a7ca5 0%, #1a4f72 100%);
            margin: 0 auto 20px;
        }
        .avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }
        .action-buttons {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 15px;
        }
        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
            transition: all 0.3s;
        }
        .btn-edit {
            background-color: #3498db;
            color: white;
        }
        .btn-back {
            background-color: #95a5a6;
            color: white;
        }
        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        .student-info h2 {
            color: #1a4f72;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f39c12;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .info-item {
            margin-bottom: 15px;
        }
        .info-item strong {
            display: block;
            color: #1a4f72;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }
        .info-item p {
            font-size: 1.1rem;
        }
        .documents {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .documents h3 {
            color: #1a4f72;
            margin-bottom: 15px;
        }
        .document-links {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .doc-link {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            text-decoration: none;
            color: #2c3e50;
            transition: all 0.3s;
        }
        .doc-link:hover {
            background-color: #e9ecef;
            transform: translateX(5px);
        }
        .doc-link i {
            margin-right: 10px;
            color: #e74c3c;
            font-size: 1.2rem;
        }
        @media (max-width: 768px) {
            .student-profile {
                grid-template-columns: 1fr;
            }
            .info-grid {
                grid-template-columns: 1fr;
            }
            .document-links {
                grid-template-columns: 1fr;
            }
            .avatar {
                width: 150px;
                height: 150px;
                font-size: 3rem;
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <h1>Student Profile</h1>
          
        </header>
        
        <div class="view-container">
            <a href="admin_students.php" class="back-button">
                <i class="fas fa-arrow-left"></i> Back to Students List
            </a>
            
            <div class="student-profile">
                <div class="student-image">
                    <?php if (!empty($student['image'])): ?>
                        <div class="avatar">
                            <img src="<?php echo $student['image']; ?>" alt="Student Image">
                        </div>
                    <?php else: ?>
                        <div class="avatar">
                            <?php 
                            $name = $student['student_name'];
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
                    
                    <div class="action-buttons">
                        <a href="edit_student.php?id=<?php echo $student['id']; ?>" class="btn btn-edit">
                            <i class="fas fa-edit"></i> Edit Profile
                        </a>
                    </div>
                </div>
                
                <div class="student-info">
                    <h2><?php echo $student['student_name']; ?></h2>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <strong>Student ID</strong>
                            <p><?php echo $student['student_id']; ?></p>
                        </div>
                        <div class="info-item">
                            <strong>Gender</strong>
                            <p><?php echo $student['gender']; ?></p>
                        </div>
                        <div class="info-item">
                            <strong>Age</strong>
                            <p><?php echo $student['age']; ?></p>
                        </div>
                        <div class="info-item">
                            <strong>Class</strong>
                            <p><?php echo $student['class_applying_for']; ?></p>
                        </div>
                        <div class="info-item">
                            <strong>Parent Phone</strong>
                            <p><?php echo $student['parent_phone_no']; ?></p>
                        </div>
                        <div class="info-item">
                            <strong>Admission Date</strong>
                            <p><?php echo date('M j, Y', strtotime($student['admission_date'])); ?></p>
                        </div>
                    </div>
                    
                    <div class="documents">
                        <h3>Documents</h3>
                        <div class="document-links">
                            <a href="<?php echo $student['last_grade_card']; ?>" target="_blank" class="doc-link">
                                <i class="fas fa-file-pdf"></i> Last Grade Card
                            </a>
                            <a href="<?php echo $student['transcript']; ?>" target="_blank" class="doc-link">
                                <i class="fas fa-file-pdf"></i> Transcript
                            </a>
                            <a href="<?php echo $student['recommendation_letter']; ?>" target="_blank" class="doc-link">
                                <i class="fas fa-file-pdf"></i> Recommendation Letter
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


     <?php
// Include the footer
include 'footer.php';
?>
</body>
</html>