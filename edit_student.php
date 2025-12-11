<?php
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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $student_name = $_POST['student_name'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $parent_phone_no = $_POST['parent_phone_no'];
    $class_applying_for = $_POST['class_applying_for'];
    $admission_date = $_POST['admission_date'];
    
    // Handle file uploads (only if new files are uploaded)
    $image = $student['image'];
    $last_grade_card = $student['last_grade_card'];
    $transcript = $student['transcript'];
    $recommendation_letter = $student['recommendation_letter'];
    
    // Function to handle file uploads
    function handleFileUpload($file, $currentFile, $uploadDir = "uploads/") {
        // If no new file uploaded, return current file
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            return $currentFile;
        }
        
        // Create upload directory if it doesn't exist
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        // Check if file was uploaded without errors
        if ($file['error'] === UPLOAD_ERR_OK) {
            // Delete old file if it exists
            if ($currentFile && file_exists($currentFile)) {
                unlink($currentFile);
            }
            
            $filename = uniqid() . '_' . basename($file['name']);
            $targetPath = $uploadDir . $filename;
            
            // Move the uploaded file to the target directory
            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                return $targetPath;
            }
        }
        
        return $currentFile;
    }
    
    // Handle each file upload
    if (!empty($_FILES['image']['name'])) {
        $image = handleFileUpload($_FILES['image'], $student['image']);
    }
    
    if (!empty($_FILES['last_grade_card']['name'])) {
        $last_grade_card = handleFileUpload($_FILES['last_grade_card'], $student['last_grade_card']);
    }
    
    if (!empty($_FILES['transcript']['name'])) {
        $transcript = handleFileUpload($_FILES['transcript'], $student['transcript']);
    }
    
    if (!empty($_FILES['recommendation_letter']['name'])) {
        $recommendation_letter = handleFileUpload($_FILES['recommendation_letter'], $student['recommendation_letter']);
    }
    
    // Update database
    $stmt = $conn->prepare("UPDATE students SET image=?, student_name=?, gender=?, age=?, last_grade_card=?, parent_phone_no=?, transcript=?, recommendation_letter=?, class_applying_for=?, admission_date=? WHERE id=?");
    $stmt->bind_param("sssissssssi", $image, $student_name, $gender, $age, $last_grade_card, $parent_phone_no, $transcript, $recommendation_letter, $class_applying_for, $admission_date, $student_id);
    
    if ($stmt->execute()) {
        $success_message = "Student record updated successfully!";
        // Refresh student data
        $sql = "SELECT * FROM students WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $student = $result->fetch_assoc();
    } else {
        $error_message = "Error updating record: " . $stmt->error;
    }
    
    $stmt->close();
}

$conn->close();
?>

<?php
session_start();
// Include the header AFTER all processing is done
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - FICA</title>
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
        .edit-container {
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
        h2 {
            color: #1a4f72;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f39c12;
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
            display: inline-flex;
            align-items: center;
            gap: 5px;
            text-decoration: none;
        }
        .btn:hover {
            background: #3a7ca5;
        }
        .file-info {
            font-size: 0.85rem;
            color: #666;
            margin-top: 5px;
        }
        .current-file {
            background-color: #f8f9fa;
            padding: 8px 12px;
            border-radius: 4px;
            margin-top: 5px;
            font-size: 0.9rem;
        }
        .current-file a {
            color: #1a4f72;
            text-decoration: none;
        }
        .current-file a:hover {
            text-decoration: underline;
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
            <h1>FairClough Christian Academy</h1>
            <p>Edit Student Record</p>
        </header>
        
        <div class="edit-container">
            <a href="view_student.php?id=<?php echo $student['id']; ?>" class="back-button">
                <i class="fas fa-arrow-left"></i> Back to Student Profile
            </a>
            
            <h2>Edit Student: <?php echo $student['student_name']; ?></h2>
            
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="alert alert-error">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label for="student_name">Student's Full Name *</label>
                        <input type="text" id="student_name" name="student_name" value="<?php echo $student['student_name']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="gender">Gender *</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="Male" <?php echo $student['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo $student['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo $student['gender'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="age">Age *</label>
                        <input type="number" id="age" name="age" min="1" max="20" value="<?php echo $student['age']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="class_applying_for">Class Applying For *</label>
                        <select id="class_applying_for" name="class_applying_for" required>
                            <option value="">Select Class</option>
                            <option value="Grade ABC" <?php echo $student['class_applying_for'] == 'Grade ABC' ? 'selected' : ''; ?>>Grade ABC</option>
                            <option value="Grade K1" <?php echo $student['class_applying_for'] == 'Grade K1' ? 'selected' : ''; ?>>Grade K1</option>
                            <option value="Grade K2" <?php echo $student['class_applying_for'] == 'Grade K2' ? 'selected' : ''; ?>>Grade K2</option> 
                            <option value="Grade 1" <?php echo $student['class_applying_for'] == 'Grade 1' ? 'selected' : ''; ?>>Grade 1</option>
                             <option value="Grade 2" <?php echo $student['class_applying_for'] == 'Grade 2' ? 'selected' : ''; ?>>Grade 2</option>
                            <option value="Grade 3" <?php echo $student['class_applying_for'] == 'Grade 3' ? 'selected' : ''; ?>>Grade 3</option>
                            <option value="Grade 4" <?php echo $student['class_applying_for'] == 'Grade 4' ? 'selected' : ''; ?>>Grade 4</option>
                            <option value="Grade 5" <?php echo $student['class_applying_for'] == 'Grade 5' ? 'selected' : ''; ?>>Grade 5</option> 
                            <option value="Grade 6" <?php echo $student['class_applying_for'] == 'Grade 6' ? 'selected' : ''; ?>>Grade 6</option>
                            <option value="Grade 7" <?php echo $student['class_applying_for'] == 'Grade 7' ? 'selected' : ''; ?>>Grade 7</option>
                            <option value="Grade 8" <?php echo $student['class_applying_for'] == 'Grade 8' ? 'selected' : ''; ?>>Grade 8</option>
                            <option value="Grade 9" <?php echo $student['class_applying_for'] == 'Grade 9' ? 'selected' : ''; ?>>Grade 9</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="parent_phone_no">Parent's Phone Number *</label>
                        <input type="tel" id="parent_phone_no" name="parent_phone_no" value="<?php echo $student['parent_phone_no']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="admission_date">Date of Admission Form *</label>
                        <input type="date" id="admission_date" name="admission_date" value="<?php echo $student['admission_date']; ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="image">Student Photo (Optional)</label>
                        <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png">
                        <div class="file-info">Maximum size: 2MB</div>
                        <?php if (!empty($student['image'])): ?>
                            <div class="current-file">
                                Current file: <a href="<?php echo $student['image']; ?>" target="_blank">View Image</a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="last_grade_card">Last Grade Card (Optional - Leave blank to keep current)</label>
                        <input type="file" id="last_grade_card" name="last_grade_card" accept=".pdf,.doc,.docx">
                        <div class="file-info">Maximum size: 5MB</div>
                        <?php if (!empty($student['last_grade_card'])): ?>
                            <div class="current-file">
                                Current file: <a href="<?php echo $student['last_grade_card']; ?>" target="_blank">View Grade Card</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="transcript">Transcript (Optional - Leave blank to keep current)</label>
                        <input type="file" id="transcript" name="transcript" accept=".pdf,.doc,.docx">
                        <div class="file-info">Maximum size: 5MB</div>
                        <?php if (!empty($student['transcript'])): ?>
                            <div class="current-file">
                                Current file: <a href="<?php echo $student['transcript']; ?>" target="_blank">View Transcript</a>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="recommendation_letter">Recommendation Letter (Optional - Leave blank to keep current)</label>
                        <input type="file" id="recommendation_letter" name="recommendation_letter" accept=".pdf,.doc,.docx">
                        <div class="file-info">Maximum size: 5MB</div>
                        <?php if (!empty($student['recommendation_letter'])): ?>
                            <div class="current-file">
                                Current file: <a href="<?php echo $student['recommendation_letter']; ?>" target="_blank">View Recommendation Letter</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="form-row">
                    <button type="submit" class="btn">
                        <i class="fas fa-save"></i> Update Student Record
                    </button>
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