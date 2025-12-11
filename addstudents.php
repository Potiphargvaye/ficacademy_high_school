<?php
// Start session at the VERY TOP of the file
session_start();

// dashboard.php
// Set the current page for active menu highlighting
$currentPage = 'addstudents.php';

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

// Function to generate student ID
function generateStudentID($conn) {
    $currentYear = date('Y');
    
    // Get the last student ID for the current year
    $sql = "SELECT student_id FROM students WHERE student_id LIKE '%/$currentYear' ORDER BY id DESC LIMIT 1";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $lastID = $row['student_id'];
        
        // Extract the numeric part and increment
        $parts = explode('/', $lastID);
        $numericPart = intval(substr($parts[0], 4)); // Remove "FICA" prefix
        $newNumeric = $numericPart + 1;
    } else {
        // First student of the year
        $newNumeric = 1;
    }
    
    // Format the new ID
    $paddedNumeric = str_pad($newNumeric, 4, '0', STR_PAD_LEFT);
    return "FICA" . $paddedNumeric . "/" . $currentYear;
}

// Function to handle file uploads
function handleFileUpload($file, $uploadDir = "uploads/") {
    // Create upload directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    // Check if file was uploaded without errors
    if ($file['error'] === UPLOAD_ERR_OK) {
        $filename = uniqid() . '_' . basename($file['name']);
        $targetPath = $uploadDir . $filename;
        
        // Move the uploaded file to the target directory
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $targetPath;
        }
    }
    
    return null;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Generate student ID
    $student_id = generateStudentID($conn);
    
    // Get form data
    $student_name = $_POST['student_name'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $parent_phone_no = $_POST['parent_phone_no'];
    $class_applying_for = $_POST['class_applying_for'];
    $admission_date = $_POST['admission_date'];
    
    // Handle file uploads
    $image = NULL;
    $last_grade_card = NULL;
    $transcript = NULL;
    $recommendation_letter = NULL;
    
    if (!empty($_FILES['image']['name'])) {
        $image = handleFileUpload($_FILES['image']);
    }
    
    if (!empty($_FILES['last_grade_card']['name'])) {
        $last_grade_card = handleFileUpload($_FILES['last_grade_card']);
    }
    
    if (!empty($_FILES['transcript']['name'])) {
        $transcript = handleFileUpload($_FILES['transcript']);
    }
    
    if (!empty($_FILES['recommendation_letter']['name'])) {
        $recommendation_letter = handleFileUpload($_FILES['recommendation_letter']);
    }
    
    // Check if required files were uploaded
    if (!$last_grade_card || !$transcript || !$recommendation_letter) {
        $error_message = "Error: Please upload all required documents (Grade Card, Transcript, and Recommendation Letter)";
    } else {
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO students (student_id, image, student_name, gender, age, last_grade_card, parent_phone_no, transcript, recommendation_letter, class_applying_for, admission_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssissssss", $student_id, $image, $student_name, $gender, $age, $last_grade_card, $parent_phone_no, $transcript, $recommendation_letter, $class_applying_for, $admission_date);
        
        if ($stmt->execute()) {
            // Set success message in session for display on admin page
            $_SESSION['success_message'] = "Student registered successfully! Student ID: " . $student_id;
            
            // Redirect to admin students page
            header("Location: admin_students.php");
            exit();
        } else {
            $error_message = "Error: " . $stmt->error;
        }
        
        $stmt->close();
    }
}

$conn->close();

// Include the header AFTER all processing is done
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - FICA</title>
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
        .form-container {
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
        }
        .form-row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 15px;
            gap: 15px;
        }
        .form-group {
            flex: 1 1 calc(50% - 15px);
            min-width: 250px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #3a7ca5;
            box-shadow: 0 0 0 3px rgba(58, 124, 165, 0.1);
        }
        .btn {
            background: #1a4f72;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #3a7ca5;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            position: relative;
            display: flex;
            justify-content: space-between;
            align-items: center;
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
        .alert-close {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: inherit;
            opacity: 0.7;
            transition: opacity 0.3s;
        }
        .alert-close:hover {
            opacity: 1;
        }
        .file-info {
            font-size: 0.85rem;
            color: #666;
            margin-top: 5px;
        }
        @media (max-width: 768px) {
            .form-group {
                flex: 1 1 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Student Registration System</h1>
          
        </header>
        
        <div class="form-container">
            <h2>Register New Student</h2>
            
            <?php if (isset($success_message)): ?>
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
            
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label for="student_name">Student's Full Name *</label>
                        <input type="text" id="student_name" name="student_name" required>
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="age">Age *</label>
                        <input type="number" id="age" name="age" min="5" max="20" required>
                    </div>
                    <div class="form-group">
                        <label for="class_applying_for">Class Applying For *</label>
                        <select id="class_applying_for" name="class_applying_for" required>
                            <option value="">Select Class</option>
                            <option value="Grade 8">Grade ABC</option>
                            <option value="Grade 7">Grade K1</option>
                            <option value="Grade 8">Grade K2</option>
                            <option value="Grade 8">Grade 1</option>
                            <option value="Grade 7">Grade 2</option>
                            <option value="Grade 8">Grade 4</option>
                            <option value="Grade 9">Grade 5</option>
                            <option value="Grade 6">Grade 6</option>
                            <option value="Grade 7">Grade 7</option>
                            <option value="Grade 8">Grade 8</option>
                            <option value="Grade 9">Grade 9</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="parent_phone_no">Parent's Phone Number *</label>
                        <input type="tel" id="parent_phone_no" name="parent_phone_no" required>
                    </div>
                    <div class="form-group">
                        <label for="admission_date">Date of Admission Form *</label>
                        <input type="date" id="admission_date" name="admission_date" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="last_grade_card">Last Grade Card (PDF, DOC, DOCX) *</label>
                        <input type="file" id="last_grade_card" name="last_grade_card" accept=".pdf,.doc,.docx" required>
                        <div class="file-info">Maximum size: 5MB</div>
                    </div>
                    <div class="form-group">
                        <label for="transcript">Transcript (PDF, DOC, DOCX) *</label>
                        <input type="file" id="transcript" name="transcript" accept=".pdf,.doc,.docx" required>
                        <div class="file-info">Maximum size: 5MB</div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="recommendation_letter">Recommendation Letter (PDF, DOC, DOCX) *</label>
                        <input type="file" id="recommendation_letter" name="recommendation_letter" accept=".pdf,.doc,.docx" required>
                        <div class="file-info">Maximum size: 5MB</div>
                    </div>
                    <div class="form-group">
                        <label for="image">Student Photo (JPG, PNG - Optional)</label>
                        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png">
                        <div class="file-info">Maximum size: 2MB</div>
                    </div>
                </div>
                
                <div class="form-row">
                    <button type="submit" class="btn">Register Student</button>
                </div>
            </form>
        </div>
    </div>

    <?php
    // Include the footer
    include 'footer.php';
    ?>
</body>
</html>