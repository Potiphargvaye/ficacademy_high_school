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

// Handle delete action via POST
$success_message = '';
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    $delete_sql = "DELETE FROM admin_users WHERE id = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $delete_id);
    
    if ($delete_stmt->execute()) {
        $success_message = "Admin user deleted successfully!";
    } else {
        $error_message = "Error deleting admin user: " . $delete_stmt->error;
    }
    $delete_stmt->close();
}

// Handle edit action via POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_id'])) {
    $edit_id = $_POST['edit_id'];
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $role = isset($_POST['role']) ? $_POST['role'] : '';
    
    // Validate required fields
    if (empty($username) || empty($email) || empty($full_name) || empty($role)) {
        $error_message = "All required fields must be filled!";
    } else {
        // Check if username or email already exists (excluding current user)
        $check_sql = "SELECT id FROM admin_users WHERE (username = ? OR email = ?) AND id != ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ssi", $username, $email, $edit_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $error_message = "Username or email already exists!";
        } else {
            // Handle file upload if a new image is provided
            $image = NULL;
            if (!empty($_FILES['image']['name'])) {
                $upload_dir = "uploads/admin/";
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $file_name = uniqid() . '_' . basename($_FILES['image']['name']);
                $target_path = $upload_dir . $file_name;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    $image = $target_path;
                }
            }
            
            // Update query
            if ($image) {
                $update_sql = "UPDATE admin_users SET username = ?, email = ?, full_name = ?, role = ?, image = ? WHERE id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("sssssi", $username, $email, $full_name, $role, $image, $edit_id);
            } else {
                $update_sql = "UPDATE admin_users SET username = ?, email = ?, full_name = ?, role = ? WHERE id = ?";
                $update_stmt = $conn->prepare($update_sql);
                $update_stmt->bind_param("ssssi", $username, $email, $full_name, $role, $edit_id);
            }
            
            if ($update_stmt->execute()) {
                $success_message = "Admin user updated successfully!";
            } else {
                $error_message = "Error updating admin user: " . $update_stmt->error;
            }
            $update_stmt->close();
        }
        $check_stmt->close();
    }
}

// Fetch all admin users
$sql = "SELECT id, username, email, full_name, role, image, created_at FROM admin_users ORDER BY created_at DESC";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Management - FICA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        :root {
            --primary: #1a4f72;
            --primary-light: #3a7ca5;
            --secondary: #f47a60;
            --light: #f5f7fa;
            --dark: #2c3e50;
            --success: #27ae60;
            --warning: #e67e22;
            --danger: #e74c3c;
            --gray: #7f8c8d;
            --white: #ffffff;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --border-radius: 8px;
        }
        
        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .page-title {
            color: var(--primary);
            font-size: 1.8rem;
        }
        
        .btn {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn:hover {
            background: var(--primary-light);
        }
        
        .btn-primary {
            background: var(--primary);
        }
        
        .btn-primary:hover {
            background: var(--primary-light);
        }
        
        .btn-danger {
            background: var(--danger);
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .btn-edit {
            background: var(--warning);
        }
        
        .btn-edit:hover {
            background: #d35400;
        }
        
        .table-container {
            background: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        
        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .admin-table th {
            background: var(--primary);
            color: var(--white);
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        .admin-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .admin-table tr:hover {
            background-color: #f8f9fa;
        }
        
        .admin-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--primary-light);
        }
        
        .avatar-placeholder {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .admin-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .admin-details h3 {
            margin-bottom: 5px;
            color: var(--dark);
        }
        
        .admin-details p {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .role-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .role-admin {
            background: #e8f5e9;
            color: #2e7d32;
        }
        
        .role-moderator {
            background: #e3f2fd;
            color: #1565c0;
        }
        
        .role-super_admin {
            background: #fce4ec;
            color: #c2185b;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
        }
        
        .btn-icon {
            padding: 8px;
            border-radius: 5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
        }
        
        .no-admins {
            text-align: center;
            padding: 40px;
            color: var(--gray);
        }
        
        .no-admins i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #bdc3c7;
        }
        
        .no-admins p {
            margin-bottom: 20px;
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
            background-color: var(--white);
            margin: 5% auto;
            padding: 0;
            border-radius: var(--border-radius);
            width: 90%;
            max-width: 600px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            animation: modalopen 0.4s;
        }
        
        @keyframes modalopen {
            from { opacity: 0; transform: translateY(-60px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .modal-header {
            background: var(--primary);
            color: var(--white);
            padding: 15px 20px;
            border-top-left-radius: var(--border-radius);
            border-top-right-radius: var(--border-radius);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h2 {
            margin: 0;
            font-size: 1.5rem;
        }
        
        .close {
            color: var(--white);
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .close:hover {
            color: #ccc;
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .modal-footer {
            padding: 15px 20px;
            background: #f5f5f5;
            border-bottom-left-radius: var(--border-radius);
            border-bottom-right-radius: var(--border-radius);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 2px rgba(58, 124, 165, 0.2);
        }
        
        .image-preview {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            overflow: hidden;
            margin: 10px 0;
            border: 2px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f5f5;
        }
        
        .image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .delete-message {
            padding: 20px;
            text-align: center;
        }
        
        .delete-message i {
            font-size: 3rem;
            color: var(--danger);
            margin-bottom: 15px;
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
            .admin-table {
                display: block;
                overflow-x: auto;
            }
            
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .admin-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .modal-content {
                width: 95%;
                margin: 10% auto;
            }
        }
    </style>
</head>
<body>
    <?php
    // Include the header
    include 'header.php';
    ?>
    
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Admin Users Management</h1>
            <a href="add_admin.php" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Add New Admin
            </a>
        </div>
        
        <div class="table-container">
            <?php if ($result->num_rows > 0): ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Admin</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($admin = $result->fetch_assoc()): 
                            $initials = strtoupper(substr($admin['full_name'], 0, 1));
                            $role_class = '';
                            switch($admin['role']) {
                                case 'admin':
                                    $role_class = 'role-admin';
                                    break;
                                case 'moderator':
                                    $role_class = 'role-moderator';
                                    break;
                                case 'super_admin':
                                    $role_class = 'role-super_admin';
                                    break;
                            }
                        ?>
                            <tr>
                                <td>
                                    <div class="admin-info">
                                        <?php if (!empty($admin['image'])): ?>
                                            <img src="<?php echo $admin['image']; ?>" alt="<?php echo $admin['full_name']; ?>" class="admin-avatar">
                                        <?php else: ?>
                                            <div class="avatar-placeholder">
                                                <?php echo $initials; ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="admin-details">
                                            <h3><?php echo $admin['full_name']; ?></h3>
                                            <p>ID: <?php echo $admin['id']; ?></p>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo $admin['username']; ?></td>
                                <td><?php echo $admin['email']; ?></td>
                                <td>
                                    <span class="role-badge <?php echo $role_class; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $admin['role'])); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($admin['created_at'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-edit btn-icon" title="Edit Admin" onclick="openEditModal(<?php echo $admin['id']; ?>, '<?php echo $admin['username']; ?>', '<?php echo $admin['email']; ?>', '<?php echo $admin['full_name']; ?>', '<?php echo $admin['role']; ?>', '<?php echo $admin['image']; ?>')">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-danger btn-icon" title="Delete Admin" onclick="openDeleteModal(<?php echo $admin['id']; ?>, '<?php echo $admin['full_name']; ?>')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-admins">
                    <i class="fas fa-users"></i>
                    <h3>No Admin Users Found</h3>
                    <p>There are no admin users in the system yet.</p>
                    <a href="add_admin.php" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Add First Admin
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Edit Admin Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Edit Admin User</h2>
                <span class="close" onclick="closeModal('editModal')">&times;</span>
            </div>
            <form id="editForm" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="edit_id">
                    
                    <div class="form-group">
                        <label for="edit_username">Username *</label>
                        <input type="text" id="edit_username" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_email">Email Address *</label>
                        <input type="email" id="edit_email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_full_name">Full Name *</label>
                        <input type="text" id="edit_full_name" name="full_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_role">Role *</label>
                        <select id="edit_role" name="role" required>
                            <option value="">Select Role</option>
                            <option value="admin">Admin</option>
                            <option value="moderator">Moderator</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_image">Profile Image (Optional)</label>
                        <div class="image-preview" id="editImagePreview">
                            <span>Image Preview</span>
                        </div>
                        <input type="file" id="edit_image" name="image" accept=".jpg,.jpeg,.png">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" onclick="closeModal('editModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Admin Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Delete Admin User</h2>
                <span class="close" onclick="closeModal('deleteModal')">&times;</span>
            </div>
            <form id="deleteForm" method="POST">
                <input type="hidden" id="delete_id" name="delete_id">
                <div class="modal-body">
                    <div class="delete-message">
                        <i class="fas fa-exclamation-triangle"></i>
                        <h3>Are you sure you want to delete this admin user?</h3>
                        <p>You are about to delete: <strong id="deleteUserName"></strong></p>
                        <p>This action cannot be undone.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" onclick="closeModal('deleteModal')">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete Permanently</button>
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
        
        // Modal functions
        function openEditModal(id, username, email, fullName, role, image) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_username').value = username;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_full_name').value = fullName;
            document.getElementById('edit_role').value = role;
            
            // Set image preview
            const preview = document.getElementById('editImagePreview');
            if (image) {
                preview.innerHTML = `<img src="${image}" alt="Preview">`;
            } else {
                preview.innerHTML = '<span>No image available</span>';
            }
            
            document.getElementById('editModal').style.display = 'block';
        }
        
        function openDeleteModal(id, userName) {
            document.getElementById('delete_id').value = id;
            document.getElementById('deleteUserName').textContent = userName;
            document.getElementById('deleteModal').style.display = 'block';
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        // Close modal if clicked outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                const modals = document.getElementsByClassName('modal');
                for (let i = 0; i < modals.length; i++) {
                    modals[i].style.display = 'none';
                }
            }
        }
        
        // Check for messages on page load
        document.addEventListener('DOMContentLoaded', function() {
            <?php if (!empty($success_message)): ?>
                showNotification('<?php echo addslashes($success_message); ?>', 'success');
            <?php endif; ?>
            
            <?php if (!empty($error_message)): ?>
                showNotification('<?php echo addslashes($error_message); ?>', 'error');
            <?php endif; ?>
            
            // Handle image preview for edit form
            const editImageInput = document.getElementById('edit_image');
            if (editImageInput) {
                editImageInput.addEventListener('change', function() {
                    const preview = document.getElementById('editImagePreview');
                    if (this.files && this.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                        }
                        reader.readAsDataURL(this.files[0]);
                    }
                });
            }
        });
    </script>
    
    <?php
    // Include the footer
    include 'footer.php';
    ?>
</body>
</html>