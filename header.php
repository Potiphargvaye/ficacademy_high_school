<?php
// header.php
// This file contains the header and sidebar code
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FairClough Christian Academy - Student Information System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Your CSS styles here (same as in your original code) */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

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

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: var(--primary);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logo img {
            height: 50px;
        }

        .logo h1 {
            font-size: 1.8rem;
            font-weight: 600;
        }

        .logo span {
            color: var(--accent);
        }

        .main-container {
            display: flex;
            flex: 1;
            min-height: calc(100vh - 130px);
        }

        .sidebar {
            width: 250px;
            background: var(--dark);
            color: white;
            padding: 20px 0;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .user-profile {
            text-align: center;
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-profile img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--accent);
            margin-bottom: 10px;
        }

        .user-profile h3 {
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .user-profile p {
            color: #bbb;
            font-size: 0.9rem;
        }

        .menu {
            list-style: none;
            margin-top: 20px;
        }

        .menu-item {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            transition: var(--transition);
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .menu-item.active {
            background: var(--primary);
            border-left: 4px solid var(--accent);
        }

        .content {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .footer {
            background: var(--dark);
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: auto;
        }

        .footer p {
            font-size: 0.9rem;
        }

        /* Mobile menu toggle */
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
            }
            
            .user-profile h3, .user-profile p, .menu-item span {
                display: none;
            }
            
            .user-profile {
                padding: 10px;
            }
            
            .user-profile img {
                width: 50px;
                height: 50px;
            }
            
            .menu-item {
                justify-content: center;
                padding: 15px 10px;
            }
        }

        @media (max-width: 768px) {
            .logo h1 {
                font-size: 1.4rem;
            }
            
            .main-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                order: 2;
                padding: 10px 0;
            }
            
            .menu {
                display: flex;
                overflow-x: auto;
                padding: 0 10px;
            }
            
            .menu-item {
                padding: 10px 15px;
                flex-direction: column;
                text-align: center;
                min-width: 80px;
            }
            
            .menu-item i {
                margin-bottom: 5px;
            }
            
            .menu-item span {
                display: block;
                font-size: 0.8rem;
            }
            
            .user-profile {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .header {
                padding: 1rem;
            }
            
            .logo {
                margin-bottom: 0;
            }
            
            .logo img {
                height: 40px;
            }
            
            .logo h1 {
                font-size: 1.2rem;
            }
            
            .menu-item {
                padding: 8px 12px;
                min-width: 70px;
            }
            
            .menu-item span {
                font-size: 0.7rem;
            }
            
            .content {
                padding: 15px;
            }
        }

        .menu-item a {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            width: 100%;
            height: 100%;
        }

        .menu-item a:hover {
            color: white;
        }

        .menu-item.active a {
            color: white;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">
            <h1>FairClough<span>Christian Academy</span></h1>
        </div>
    </header>

    <div class="main-container">
        <aside class="sidebar">
            <div class="user-profile">
                <img src="fica logo.jpg" alt="User">
            </div>
            <ul class="menu">
                <li class="menu-item <?php echo ($currentPage == 'dashboard') ? 'active' : ''; ?>">
                    <a href="admindashboard.php">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="menu-item <?php echo ($currentPage == 'students') ? 'active' : ''; ?>">
                    <a href="admin_students.php">
                        <i class="fas fa-user-graduate"></i>
                        <span>Students</span>
                    </a>
                </li>
                <li class="menu-item <?php echo ($currentPage == 'teachers') ? 'active' : ''; ?>">
                    <a href="teachers_management.php">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Manage Teachers</span>
                    </a>
                </li>
                <li class="menu-item <?php echo ($currentPage == 'finance') ? 'active' : ''; ?>">
                    <a href="fees_management.php">
                        <i class="fas fa-money-check"></i>
                        <span>Finance</span>
                    </a>
                </li>
                <li class="menu-item <?php echo ($currentPage == 'calendar') ? 'active' : ''; ?>">
                    <a href="Calender.php">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Calendar</span>
                    </a>
                </li>
                <li class="menu-item <?php echo ($currentPage == 'reports') ? 'active' : ''; ?>">
                    <a href="report_section.php">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                    </a>
                </li>
                <li class="menu-item <?php echo ($currentPage == 'reports') ? 'active' : ''; ?>">
                    <a href="edit_admin_users.php">
                        <i class="fas fa-chart-bar"></i>
                        <span>Add Admin</span>
                    </a>
                </li>
                <li class="menu-item <?php echo ($currentPage == 'settings') ? 'active' : ''; ?>">
                    <a href="save_settings.php">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="logout.php">
                        <i class="fas fa-sign-out-alt"></i>
                        <span>Logout</span>
                    </a>
                </li>
            </ul>
        </aside>

        <main class="content">