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
        $assigned_grades = !empty($teacher['grades']) ? explode(',', $teacher['grades']) : [];
        
        echo '
        <form id="editTeacherForm" action="teachers_management.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="update_teacher" value="1">
            <input type="hidden" name="teacher_id" value="' . $teacher['teacher_id'] . '">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="edit-teacher-image">Profile Image</label>
                    <div class="image-preview" id="editImagePreview">';
        
        if (!empty($teacher['image_path'])) {
            echo '<img src="' . $teacher['image_path'] . '" alt="Current Image">';
        } else {
            echo '<span>Image Preview</span>';
        }
        
        echo '
                    </div>
                    <input type="file" id="edit-teacher-image" name="teacher_image" accept="image/*" onchange="previewEditImage(this)">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="edit-first-name">First Name *</label>
                    <input type="text" id="edit-first-name" name="first_name" value="' . $teacher['first_name'] . '" required>
                </div>
                <div class="form-group">
                    <label for="edit-last-name">Last Name *</label>
                    <input type="text" id="edit-last-name" name="last_name" value="' . $teacher['last_name'] . '" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="edit-teacher-gender">Gender *</label>
                    <select id="edit-teacher-gender" name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="male" ' . ($teacher['gender'] == 'male' ? 'selected' : '') . '>Male</option>
                        <option value="female" ' . ($teacher['gender'] == 'female' ? 'selected' : '') . '>Female</option>
                        <option value="other" ' . ($teacher['gender'] == 'other' ? 'selected' : '') . '>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="edit-date-joined">Date Joined *</label>
                    <input type="date" id="edit-date-joined" name="date_joined" value="' . $teacher['date_joined'] . '" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="edit-teacher-email">Email Address *</label>
                    <input type="email" id="edit-teacher-email" name="email" value="' . $teacher['email'] . '" required>
                </div>
                <div class="form-group">
                    <label for="edit-teacher-phone">Phone Number *</label>
                    <input type="tel" id="edit-teacher-phone" name="phone" value="' . $teacher['phone'] . '" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="edit-teacher-address">Address *</label>
                    <textarea id="edit-teacher-address" name="address" rows="3" required>' . $teacher['address'] . '</textarea>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Assign Grades (Select one or more) *</label>
                    <div class="grade-checkboxes">';
        
        for ($i = 1; $i <= 12; $i++) {
            $checked = in_array($i, $assigned_grades) ? 'checked' : '';
            echo '
                        <div class="checkbox-group">
                            <input type="checkbox" id="edit-grade-' . $i . '" name="grades[]" value="' . $i . '" class="grade-checkbox" ' . $checked . '>
                            <label for="edit-grade-' . $i . '">Grade ' . $i . '</label>
                        </div>';
        }
        
        echo '
                    </div>
                    <small id="edit-grade-error" style="color: red; display: none;">Please select at least one grade</small>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="edit-teacher-salary">Monthly Salary ($) *</label>
                    <input type="number" id="edit-teacher-salary" name="monthly_salary" step="0.01" min="0" value="' . $teacher['monthly_salary'] . '" required>
                </div>
                <div class="form-group">
                    <label for="edit-teacher-status">Status *</label>
                    <select id="edit-teacher-status" name="status" required>
                        <option value="active" ' . ($teacher['status'] == 'active' ? 'selected' : '') . '>Active</option>
                        <option value="inactive" ' . ($teacher['status'] == 'inactive' ? 'selected' : '') . '>Inactive</option>
                    </select>
                </div>
            </div>
        </form>
        
        <script>
        function previewEditImage(input) {
            const preview = document.getElementById("editImagePreview");
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.innerHTML = "";
                    const img = document.createElement("img");
                    img.src = e.target.result;
                    preview.appendChild(img);
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function validateEditForm() {
            const gradeCheckboxes = document.querySelectorAll("#editTeacherForm .grade-checkbox");
            let gradeSelected = false;
            
            for (const checkbox of gradeCheckboxes) {
                if (checkbox.checked) {
                    gradeSelected = true;
                    break;
                }
            }
            
            if (!gradeSelected) {
                document.getElementById("edit-grade-error").style.display = "block";
                return false;
            }
            
            document.getElementById("edit-grade-error").style.display = "none";
            document.getElementById("editTeacherForm").submit();
        }
        </script>';
    } else {
        echo '<p>Teacher not found.</p>';
    }
} else {
    echo '<p>No teacher ID provided.</p>';
}

$conn->close();
?>