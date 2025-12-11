<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Management - FICA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
            overflow: hidden;
        }

        header {
            background: linear-gradient(135deg, #1a4f72 0%, #3a7ca5 100%);
            color: white;
            padding: 20px;
            text-align: center;
        }

        header h1 {
            margin-bottom: 5px;
            font-size: 2.2rem;
        }

        .admin-container {
            padding: 20px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3a7ca5 0%, #1a4f72 100%);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #1a4f72 0%, #3a7ca5 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .dashboard-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stats-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .stats-card h3 {
            color: #1a4f72;
            margin-bottom: 10px;
            font-size: 1rem;
        }

        .stats-value {
            font-size: 2rem;
            font-weight: bold;
            color: #3a7ca5;
        }

        .stats-detail {
            margin-top: 8px;
            font-size: 0.8rem;
            color: #666;
        }

        .filters {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-group label {
            font-weight: 600;
            color: #1a4f72;
            font-size: 0.9rem;
        }

        .filter-group select, .filter-group input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .teachers-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .teachers-table th, .teachers-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .teachers-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #1a4f72;
            position: sticky;
            top: 0;
        }

        .teachers-table tr:hover {
            background-color: #f8f9fa;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
        }

        .status-active {
            background-color: #e6f7ee;
            color: #27ae60;
        }

        .status-inactive {
            background-color: #fef5e6;
            color: #e67e22;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
        }

        .btn-view {
            background-color: #2ecc71;
            color: white;
        }

        .btn-edit {
            background-color: #3498db;
            color: white;
        }

        .btn-delete {
            background-color: #e74c3c;
            color: white;
        }

        .btn-salary {
            background-color: #f39c12;
            color: white;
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
            background-color: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s;
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 8px;
            width: 90%;
            max-width: 700px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            animation: slideIn 0.3s;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            background: linear-gradient(135deg, #1a4f72 0%, #3a7ca5 100%);
            color: white;
            padding: 15px 20px;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 1.3rem;
        }

        .modal-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: background-color 0.3s;
        }

        .modal-close:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            padding: 15px 20px;
            border-top: 1px solid #eee;
            text-align: right;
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

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #1a4f72;
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #3a7ca5;
            box-shadow: 0 0 0 2px rgba(58, 124, 165, 0.2);
        }

        .grade-checkboxes {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-top: 10px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .salary-history {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .salary-item {
            padding: 10px;
            background: #f9f9f9;
            border-radius: 5px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        @media (max-width: 768px) {
            .dashboard-container {
                grid-template-columns: 1fr;
            }
            
            .form-group {
                flex: 1 1 100%;
            }
            
            .modal-content {
                width: 95%;
                margin: 10% auto;
            }
            
            .grade-checkboxes {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .action-buttons {
                flex-direction: column;
            }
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
            
            <div class="dashboard-container">
                <div class="stats-card">
                    <h3>Total Teachers</h3>
                    <div class="stats-value">24</div>
                    <div class="stats-detail">18 Active, 6 Inactive</div>
                </div>
                <div class="stats-card">
                    <h3>Average Salary</h3>
                    <div class="stats-value">$3,450</div>
                    <div class="stats-detail">Monthly</div>
                </div>
                <div class="stats-card">
                    <h3>Salary Expenditure</h3>
                    <div class="stats-value">$82,800</div>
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
                        <option value="1">Grade 1</option>
                        <option value="2">Grade 2</option>
                        <option value="3">Grade 3</option>
                        <option value="4">Grade 4</option>
                        <option value="5">Grade 5</option>
                        <option value="6">Grade 6</option>
                        <option value="7">Grade 7</option>
                        <option value="8">Grade 8</option>
                        <option value="9">Grade 9</option>
                        <option value="10">Grade 10</option>
                        <option value="11">Grade 11</option>
                        <option value="12">Grade 12</option>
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
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Grades</th>
                            <th>Salary</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Sarah Johnson</td>
                            <td>sarah@fica.edu · (555) 123-4567</td>
                            <td>Grade 7, Grade 8</td>
                            <td>$3,800/month</td>
                            <td><span class="status-badge status-active">Active</span></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-action btn-view"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-action btn-edit"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-action btn-salary"><i class="fas fa-money-bill"></i></button>
                                    <button class="btn btn-action btn-delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Michael Chen</td>
                            <td>michael@fica.edu · (555) 987-6543</td>
                            <td>Grade 10, Grade 11, Grade 12</td>
                            <td>$4,200/month</td>
                            <td><span class="status-badge status-active">Active</span></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-action btn-view"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-action btn-edit"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-action btn-salary"><i class="fas fa-money-bill"></i></button>
                                    <button class="btn btn-action btn-delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Emily Rodriguez</td>
                            <td>emily@fica.edu · (555) 456-7890</td>
                            <td>Grade 1, Grade 2</td>
                            <td>$3,200/month</td>
                            <td><span class="status-badge status-active">Active</span></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-action btn-view"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-action btn-edit"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-action btn-salary"><i class="fas fa-money-bill"></i></button>
                                    <button class="btn btn-action btn-delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>David Wilson</td>
                            <td>david@fica.edu · (555) 234-5678</td>
                            <td>Grade 5, Grade 6</td>
                            <td>$3,600/month</td>
                            <td><span class="status-badge status-inactive">Inactive</span></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-action btn-view"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-action btn-edit"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-action btn-salary"><i class="fas fa-money-bill"></i></button>
                                    <button class="btn btn-action btn-delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>Jennifer Lee</td>
                            <td>jennifer@fica.edu · (555) 876-5432</td>
                            <td>Grade 3, Grade 4</td>
                            <td>$3,400/month</td>
                            <td><span class="status-badge status-active">Active</span></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn btn-action btn-view"><i class="fas fa-eye"></i></button>
                                    <button class="btn btn-action btn-edit"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-action btn-salary"><i class="fas fa-money-bill"></i></button>
                                    <button class="btn btn-action btn-delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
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
                <form id="addTeacherForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="teacher-name">Full Name *</label>
                            <input type="text" id="teacher-name" name="teacher_name" required>
                        </div>
                        <div class="form-group">
                            <label for="teacher-gender">Gender</label>
                            <select id="teacher-gender" name="teacher_gender">
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="teacher-email">Email Address *</label>
                            <input type="email" id="teacher-email" name="teacher_email" required>
                        </div>
                        <div class="form-group">
                            <label for="teacher-phone">Phone Number *</label>
                            <input type="tel" id="teacher-phone" name="teacher_phone" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="teacher-address">Address</label>
                            <textarea id="teacher-address" name="teacher_address" rows="3"></textarea>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Assign Grades (Select one or more)</label>
                            <div class="grade-checkboxes">
                                <?php for ($i = 1; $i <= 12; $i++): ?>
                                <div class="checkbox-group">
                                    <input type="checkbox" id="grade-<?php echo $i; ?>" name="grades[]" value="<?php echo $i; ?>">
                                    <label for="grade-<?php echo $i; ?>">Grade <?php echo $i; ?></label>
                                </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="teacher-salary">Monthly Salary ($)</label>
                            <input type="number" id="teacher-salary" name="teacher_salary" step="0.01" min="0">
                        </div>
                        <div class="form-group">
                            <label for="teacher-status">Status</label>
                            <select id="teacher-status" name="teacher_status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addTeacherModal')">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-primary" onclick="addTeacher()">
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
            <div class="modal-body">
                <div class="teacher-details">
                    <div class="detail-row">
                        <span class="detail-label">Name:</span>
                        <span class="detail-value" id="view-teacher-name"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Gender:</span>
                        <span class="detail-value" id="view-teacher-gender"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email:</span>
                        <span class="detail-value" id="view-teacher-email"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Phone:</span>
                        <span class="detail-value" id="view-teacher-phone"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Address:</span>
                        <span class="detail-value" id="view-teacher-address"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Assigned Grades:</span>
                        <span class="detail-value" id="view-teacher-grades"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Salary:</span>
                        <span class="detail-value" id="view-teacher-salary"></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value" id="view-teacher-status"></span>
                    </div>
                </div>
                
                <div class="salary-history">
                    <h4>Salary History</h4>
                    <div class="salary-item">
                        <span>January 2023 - $3,800.00</span>
                        <small>Updated on: Jan 05, 2023</small>
                    </div>
                    <div class="salary-item">
                        <span>December 2022 - $3,800.00</span>
                        <small>Updated on: Dec 05, 2022</small>
                    </div>
                    <div class="salary-item">
                        <span>November 2022 - $3,700.00</span>
                        <small>Updated on: Nov 05, 2022</small>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" onclick="closeModal('viewTeacherModal')">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>

    <script>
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

        // Sample function to add a teacher
        function addTeacher() {
            const form = document.getElementById('addTeacherForm');
            const formData = new FormData(form);
            
            // Here you would typically send the data to the server via AJAX
            // For now, we'll just show a success message and close the modal
            alert('Teacher added successfully!');
            closeModal('addTeacherModal');
            
            // In a real application, you would reset the form and update the table
        }

        // Sample function to view teacher details
        function viewTeacher(teacherId) {
            // In a real application, you would fetch teacher details from the server
            // For now, we'll use sample data
            document.getElementById('view-teacher-name').textContent = 'Sarah Johnson';
            document.getElementById('view-teacher-gender').textContent = 'Female';
            document.getElementById('view-teacher-email').textContent = 'sarah@fica.edu';
            document.getElementById('view-teacher-phone').textContent = '(555) 123-4567';
            document.getElementById('view-teacher-address').textContent = '123 Education Ave, Academic City';
            document.getElementById('view-teacher-grades').textContent = 'Grade 7, Grade 8';
            document.getElementById('view-teacher-salary').textContent = '$3,800.00 per month';
            document.getElementById('view-teacher-status').innerHTML = '<span class="status-badge status-active">Active</span>';
            
            openModal('viewTeacherModal');
        }

        // Add event listeners to action buttons
        document.addEventListener('DOMContentLoaded', function() {
            const viewButtons = document.querySelectorAll('.btn-view');
            viewButtons.forEach(button => {
                button.addEventListener('click', function() {
                    viewTeacher(1); // In real app, pass actual teacher ID
                });
            });
        });
    </script>
</body>
</html>