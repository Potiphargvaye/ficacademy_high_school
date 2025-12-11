<?php
// Include the header AFTER all processing is done
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Settings - FICA</title>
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
        
        .settings-container {
            display: grid;
            grid-template-columns: 250px 1fr;
            gap: 20px;
        }
        
        .settings-sidebar {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 20px;
            height: fit-content;
        }
        
        .settings-nav {
            list-style: none;
        }
        
        .settings-nav li {
            margin-bottom: 5px;
        }
        
        .settings-nav a {
            display: block;
            padding: 10px 15px;
            color: var(--dark);
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s;
        }
        
        .settings-nav a:hover, .settings-nav a.active {
            background: var(--primary-light);
            color: var(--white);
        }
        
        .settings-nav a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .settings-content {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 25px;
        }
        
        .settings-section {
            display: none;
        }
        
        .settings-section.active {
            display: block;
        }
        
        .settings-section h2 {
            color: var(--primary);
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #f39c12;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(58, 124, 165, 0.1);
        }
        
        .btn {
            background: var(--primary);
            color: var(--white);
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn:hover {
            background: var(--primary-light);
        }
        
        .btn:disabled {
            background: var(--gray);
            cursor: not-allowed;
        }
        
        .btn-success {
            background: var(--success);
        }
        
        .btn-success:hover {
            background: #219653;
        }
        
        .btn-danger {
            background: var(--danger);
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .card h3 {
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 30px;
        }
        
        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 30px;
        }
        
        .slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .slider {
            background-color: var(--success);
        }
        
        input:checked + .slider:before {
            transform: translateX(30px);
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .user-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary-light);
        }
        
        .avatar-placeholder {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: bold;
            font-size: 1.5rem;
        }
        
        .user-info h3 {
            margin-bottom: 5px;
            color: var(--dark);
        }
        
        .user-info p {
            color: var(--gray);
        }
        
        .permissions-list {
            list-style: none;
        }
        
        .permissions-list li {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .permissions-list li:last-child {
            border-bottom: none;
        }
        
        .backup-options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .backup-card {
            background: #f8f9fa;
            border-radius: var(--border-radius);
            padding: 20px;
            text-align: center;
            transition: transform 0.3s;
        }
        
        .backup-card:hover {
            transform: translateY(-5px);
        }
        
        .backup-card i {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .backup-card h3 {
            margin-bottom: 10px;
            color: var(--dark);
        }
        
        .backup-card p {
            color: var(--gray);
            margin-bottom: 15px;
        }
        
        .system-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .info-card {
            background: #f8f9fa;
            border-radius: var(--border-radius);
            padding: 15px;
            text-align: center;
        }
        
        .info-card h4 {
            color: var(--dark);
            margin-bottom: 10px;
        }
        
        .info-card p {
            color: var(--primary);
            font-size: 1.2rem;
            font-weight: bold;
        }
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: var(--border-radius);
            color: white;
            z-index: 1000;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 10px;
            transform: translateX(100%);
            transition: transform 0.3s ease-in-out;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .notification.success {
            background-color: var(--success);
        }
        
        .notification.error {
            background-color: var(--danger);
        }
        
        .notification.warning {
            background-color: var(--warning);
        }
        
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        @media (max-width: 768px) {
            .settings-container {
                grid-template-columns: 1fr;
            }
            
            .settings-sidebar {
                margin-bottom: 20px;
            }
            
            .backup-options, .system-info {
                grid-template-columns: 1fr;
            }
            
            .notification {
                left: 20px;
                right: 20px;
                transform: translateY(-100px);
            }
            
            .notification.show {
                transform: translateY(0);
            }
        }
        
        .form-error {
            color: var(--danger);
            font-size: 0.85rem;
            margin-top: 5px;
            display: none;
        }
        
        input.error, select.error, textarea.error {
            border-color: var(--danger);
        }
        
        .last-saved {
            font-size: 0.9rem;
            color: var(--gray);
            margin-top: 10px;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">System Settings</h1>
        </div>
        
        <div class="settings-container">
            <div class="settings-sidebar">
                <ul class="settings-nav">
                    <li><a href="#" class="active" data-section="general"><i class="fas fa-cog"></i> General Settings</a></li>
                    <li><a href="#" data-section="user"><i class="fas fa-user"></i> User Profile</a></li>
                    <li><a href="#" data-section="security"><i class="fas fa-shield-alt"></i> Security</a></li>
                    <li><a href="#" data-section="notifications"><i class="fas fa-bell"></i> Notifications</a></li>
                    <li><a href="#" data-section="backup"><i class="fas fa-database"></i> Backup & Restore</a></li>
                    <li><a href="#" data-section="system"><i class="fas fa-info-circle"></i> System Info</a></li>
                </ul>
            </div>
            
            <div class="settings-content">
                <!-- General Settings -->
                <div class="settings-section active" id="general">
                    <h2>General Settings</h2>
                    
                    <form id="general-form">
                        <div class="form-group">
                            <label for="school-name">School Name</label>
                            <input type="text" id="school-name" name="school_name" required>
                            <div class="form-error" id="school-name-error">School name is required</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="school-address">School Address</label>
                            <textarea id="school-address" name="school_address" rows="3" required></textarea>
                            <div class="form-error" id="school-address-error">School address is required</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="school-phone">Phone Number</label>
                            <input type="tel" id="school-phone" name="school_phone" required>
                            <div class="form-error" id="school-phone-error">Valid phone number is required</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="school-email">Email Address</label>
                            <input type="email" id="school-email" name="school_email" required>
                            <div class="form-error" id="school-email-error">Valid email address is required</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="academic-year">Academic Year</label>
                            <select id="academic-year" name="academic_year" required>
                                <option value="2023-2024">2023-2024</option>
                                <option value="2024-2025">2024-2025</option>
                                <option value="2025-2026">2025-2026</option>
                            </select>
                            <div class="form-error" id="academic-year-error">Academic year is required</div>
                        </div>
                        
                        <button type="submit" class="btn"><i class="fas fa-save"></i> Save Changes</button>
                        <div class="last-saved" id="general-last-saved"></div>
                    </form>
                </div>
                
                <!-- User Profile -->
                <div class="settings-section" id="user">
                    <h2>User Profile</h2>
                    
                    <div class="user-profile">
                        <div class="avatar-placeholder">SJ</div>
                        <div class="user-info">
                            <h3 id="profile-display-name">Dr. Sarah Johnson</h3>
                            <p>Administrator</p>
                        </div>
                    </div>
                    
                    <form id="profile-form">
                        <div class="form-group">
                            <label for="profile-name">Full Name</label>
                            <input type="text" id="profile-name" name="full_name" required>
                            <div class="form-error" id="profile-name-error">Full name is required</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="profile-email">Email Address</label>
                            <input type="email" id="profile-email" name="email" required>
                            <div class="form-error" id="profile-email-error">Valid email address is required</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="profile-phone">Phone Number</label>
                            <input type="tel" id="profile-phone" name="phone">
                        </div>
                        
                        <div class="form-group">
                            <label for="profile-password">Change Password</label>
                            <input type="password" id="profile-password" name="password" placeholder="Enter new password">
                            <div class="form-error" id="profile-password-error">Password must be at least 8 characters</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="profile-confirm">Confirm Password</label>
                            <input type="password" id="profile-confirm" name="confirm_password" placeholder="Confirm new password">
                            <div class="form-error" id="profile-confirm-error">Passwords do not match</div>
                        </div>
                        
                        <button type="submit" class="btn"><i class="fas fa-save"></i> Update Profile</button>
                        <div class="last-saved" id="profile-last-saved"></div>
                    </form>
                </div>
                
                <!-- Security Settings -->
                <div class="settings-section" id="security">
                    <h2>Security Settings</h2>
                    
                    <form id="security-form">
                        <div class="card">
                            <h3>Login Security</h3>
                            
                            <div class="form-group">
                                <label for="session-timeout">Session Timeout</label>
                                <select id="session-timeout" name="session_timeout">
                                    <option value="15">15 minutes</option>
                                    <option value="30">30 minutes</option>
                                    <option value="60">1 hour</option>
                                    <option value="120">2 hours</option>
                                    <option value="240">4 hours</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="max-login-attempts">Maximum Login Attempts</label>
                                <select id="max-login-attempts" name="max_login_attempts">
                                    <option value="3">3 attempts</option>
                                    <option value="5">5 attempts</option>
                                    <option value="10">10 attempts</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label style="display: inline-block; margin-right: 15px;">Two-Factor Authentication</label>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="two-factor" name="two_factor">
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="card">
                            <h3>Password Policy</h3>
                            
                            <div class="form-group">
                                <label for="password-length">Minimum Password Length</label>
                                <select id="password-length" name="min_password_length">
                                    <option value="6">6 characters</option>
                                    <option value="8">8 characters</option>
                                    <option value="10">10 characters</option>
                                    <option value="12">12 characters</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label style="display: inline-block; margin-right: 15px;">Require Special Characters</label>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="require-special" name="require_special">
                                    <span class="slider"></span>
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label style="display: inline-block; margin-right: 15px;">Require Numbers</label>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="require-numbers" name="require_numbers">
                                    <span class="slider"></span>
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label for="password-expiry">Password Expiry</label>
                                <select id="password-expiry" name="password_expiry">
                                    <option value="30">30 days</option>
                                    <option value="60">60 days</option>
                                    <option value="90">90 days</option>
                                    <option value="180">180 days</option>
                                    <option value="0">Never</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn"><i class="fas fa-save"></i> Save Security Settings</button>
                        <div class="last-saved" id="security-last-saved"></div>
                    </form>
                </div>
                
                <!-- Notification Settings -->
                <div class="settings-section" id="notifications">
                    <h2>Notification Settings</h2>
                    
                    <form id="notifications-form">
                        <div class="card">
                            <h3>Email Notifications</h3>
                            
                            <div class="form-group">
                                <label style="display: inline-block; margin-right: 15px;">New Student Registrations</label>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="notify-registrations" name="notify_registrations">
                                    <span class="slider"></span>
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label style="display: inline-block; margin-right: 15px;">Student Updates</label>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="notify-updates" name="notify_updates">
                                    <span class="slider"></span>
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label style="display: inline-block; margin-right: 15px;">System Alerts</label>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="notify-alerts" name="notify_alerts">
                                    <span class="slider"></span>
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label style="display: inline-block; margin-right: 15px;">Backup Notifications</label>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="notify-backup" name="notify_backup">
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="card">
                            <h3>In-App Notifications</h3>
                            
                            <div class="form-group">
                                <label style="display: inline-block; margin-right: 15px;">Show Success Notifications</label>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="show-success" name="show_success">
                                    <span class="slider"></span>
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label style="display: inline-block; margin-right: 15px;">Show Error Notifications</label>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="show-errors" name="show_errors">
                                    <span class="slider"></span>
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label style="display: inline-block; margin-right: 15px;">Notification Sound</label>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="notification-sound" name="notification_sound">
                                    <span class="slider"></span>
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label for="notification-position">Notification Position</label>
                                <select id="notification-position" name="notification_position">
                                    <option value="top-right">Top Right</option>
                                    <option value="top-left">Top Left</option>
                                    <option value="bottom-right">Bottom Right</option>
                                    <option value="bottom-left">Bottom Left</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn"><i class="fas fa-save"></i> Save Notification Settings</button>
                        <div class="last-saved" id="notifications-last-saved"></div>
                    </form>
                </div>
                
                <!-- Backup & Restore -->
                <div class="settings-section" id="backup">
                    <h2>Backup & Restore</h2>
                    
                    <div class="backup-options">
                        <div class="backup-card">
                            <i class="fas fa-download"></i>
                            <h3>Backup Database</h3>
                            <p>Create a full backup of your system data</p>
                            <button class="btn" id="backup-now"><i class="fas fa-download"></i> Backup Now</button>
                        </div>
                        
                        <div class="backup-card">
                            <i class="fas fa-upload"></i>
                            <h3>Restore Database</h3>
                            <p>Restore your system from a previous backup</p>
                            <input type="file" id="restore-file" accept=".sql,.backup" style="display: none;">
                            <button class="btn" id="restore-btn"><i class="fas fa-upload"></i> Restore</button>
                        </div>
                    </div>
                    
                    <form id="backup-form">
                        <div class="card">
                            <h3>Automatic Backups</h3>
                            
                            <div class="form-group">
                                <label style="display: inline-block; margin-right: 15px;">Enable Automatic Backups</label>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="auto-backup" name="auto_backup">
                                    <span class="slider"></span>
                                </label>
                            </div>
                            
                            <div class="form-group">
                                <label for="backup-frequency">Backup Frequency</label>
                                <select id="backup-frequency" name="backup_frequency">
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly">Monthly</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="backup-retention">Backup Retention</label>
                                <select id="backup-retention" name="backup_retention">
                                    <option value="7">7 days</option>
                                    <option value="30">30 days</option>
                                    <option value="90">90 days</option>
                                    <option value="365">1 year</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn"><i class="fas fa-save"></i> Save Backup Settings</button>
                        <div class="last-saved" id="backup-last-saved"></div>
                    </form>
                </div>
                
                <!-- System Information -->
                <div class="settings-section" id="system">
                    <h2>System Information</h2>
                    
                    <div class="system-info">
                        <div class="info-card">
                            <h4>PHP Version</h4>
                            <p>8.1.10</p>
                        </div>
                        
                        <div class="info-card">
                            <h4>Database Version</h4>
                            <p>MySQL 8.0</p>
                        </div>
                        
                        <div class="info-card">
                            <h4>System Version</h4>
                            <p>2.1.4</p>
                        </div>
                        
                        <div class="info-card">
                            <h4>Last Backup</h4>
                            <p id="last-backup-date">Oct 28, 2023</p>
                        </div>
                    </div>
                    
                    <div class="card">
                        <h3>Server Information</h3>
                        
                        <div class="form-group">
                            <label>Server Name</label>
                            <p>ficacademy_server</p>
                        </div>
                        
                        <div class="form-group">
                            <label>Server OS</label>
                            <p>Linux Ubuntu 20.04</p>
                        </div>
                        
                        <div class="form-group">
                            <label>Web Server</label>
                            <p>Apache 2.4.52</p>
                        </div>
                        
                        <div class="form-group">
                            <label>Database Size</label>
                            <p>45.2 MB</p>
                        </div>
                    </div>
                    
                    <div class="card">
                        <h3>System Maintenance</h3>
                        
                        <div class="form-group">
                            <label style="display: inline-block; margin-right: 15px;">Maintenance Mode</label>
                            <label class="toggle-switch">
                                <input type="checkbox" id="maintenance-mode">
                                <span class="slider"></span>
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label for="cache-clear">Clear Cache</label>
                            <button class="btn" id="cache-clear"><i class="fas fa-broom"></i> Clear System Cache</button>
                        </div>
                        
                        <div class="form-group">
                            <label for="system-update">Check for Updates</label>
                            <button class="btn" id="system-update"><i class="fas fa-sync-alt"></i> Check for Updates</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="notification" class="notification" style="display: none;">
        <i class="fas fa-check-circle"></i>
        <span id="notification-message"></span>
    </div>

    <script>
        // Default settings data structure
        const defaultSettings = {
            general: {
                school_name: "FairClough Christian Academy",
                school_address: "123 Education Lane, Learning City",
                school_phone: "(555) 123-4567",
                school_email: "info@fica.edu",
                academic_year: "2023-2024"
            },
            profile: {
                full_name: "Dr. Sarah Johnson",
                email: "s.johnson@fica.edu",
                phone: "(555) 123-4567",
                password: "",
                confirm_password: ""
            },
            security: {
                session_timeout: "60",
                max_login_attempts: "5",
                two_factor: false,
                min_password_length: "8",
                require_special: true,
                require_numbers: true,
                password_expiry: "60"
            },
            notifications: {
                notify_registrations: true,
                notify_updates: true,
                notify_alerts: true,
                notify_backup: false,
                show_success: true,
                show_errors: true,
                notification_sound: false,
                notification_position: "top-right"
            },
            backup: {
                auto_backup: true,
                backup_frequency: "weekly",
                backup_retention: "30"
            },
            system: {
                maintenance_mode: false
            }
        };

        // Initialize settings when the page loads
        document.addEventListener('DOMContentLoaded', function() {
            // Load settings from localStorage or use defaults
            loadAllSettings();
            
            // Initialize navigation
            const navLinks = document.querySelectorAll('.settings-nav a');
            const sections = document.querySelectorAll('.settings-section');
            
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Remove active class from all links
                    navLinks.forEach(navLink => navLink.classList.remove('active'));
                    
                    // Add active class to clicked link
                    this.classList.add('active');
                    
                    // Hide all sections
                    sections.forEach(section => section.classList.remove('active'));
                    
                    // Show the target section
                    const targetSection = this.getAttribute('data-section');
                    document.getElementById(targetSection).classList.add('active');
                });
            });
            
            // Initialize form submissions
            initFormSubmissions();
            
            // Initialize backup and restore functionality
            initBackupRestore();
            
            // Simulate update check
            document.getElementById('system-update').addEventListener('click', function() {
                showNotification('Your system is up to date! Version 2.1.4 is the latest version.', 'success');
            });
            
            // Simulate cache clear
            document.getElementById('cache-clear').addEventListener('click', function() {
                showNotification('System cache has been cleared successfully!', 'success');
            });
            
            // Maintenance mode toggle
            document.getElementById('maintenance-mode').addEventListener('change', function() {
                const isEnabled = this.checked;
                saveMaintenanceMode(isEnabled);
            });
        });
        
        // Load all settings from localStorage
        function loadAllSettings() {
            // Load general settings
            loadSettings('general', defaultSettings.general);
            
            // Load profile settings
            loadSettings('profile', defaultSettings.profile);
            
            // Load security settings
            loadSettings('security', defaultSettings.security);
            
            // Load notifications settings
            loadSettings('notifications', defaultSettings.notifications);
            
            // Load backup settings
            loadSettings('backup', defaultSettings.backup);
            
            // Load system settings
            loadSettings('system', defaultSettings.system);
        }
        
        // Load settings for a specific section
        function loadSettings(section, defaults) {
            const savedSettings = localStorage.getItem(`settings_${section}`);
            const settings = savedSettings ? JSON.parse(savedSettings) : defaults;
            
            // Update form fields with saved values
            const form = document.getElementById(`${section}-form`);
            if (form) {
                for (const [key, value] of Object.entries(settings)) {
                    const input = form.elements[key];
                    if (input) {
                        if (input.type === 'checkbox') {
                            input.checked = value;
                        } else {
                            input.value = value;
                        }
                    }
                }
                
                // Update last saved timestamp
                const lastSaved = localStorage.getItem(`settings_${section}_lastSaved`);
                if (lastSaved) {
                    document.getElementById(`${section}-last-saved`).textContent = 
                        `Last saved: ${new Date(parseInt(lastSaved)).toLocaleString()}`;
                }
            }
            
            // Update profile display name
            if (section === 'profile' && settings.full_name) {
                document.getElementById('profile-display-name').textContent = settings.full_name;
            }
        }
        
        // Initialize form submissions
        function initFormSubmissions() {
            // General settings form
            document.getElementById('general-form').addEventListener('submit', function(e) {
                e.preventDefault();
                if (validateForm('general')) {
                    saveSettings('general', getFormData(this));
                }
            });
            
            // Profile form
            document.getElementById('profile-form').addEventListener('submit', function(e) {
                e.preventDefault();
                if (validateForm('profile')) {
                    const formData = getFormData(this);
                    
                    // Validate password match
                    const password = document.getElementById('profile-password').value;
                    const confirmPassword = document.getElementById('profile-confirm').value;
                    
                    if (password && password !== confirmPassword) {
                        showNotification('Passwords do not match!', 'error');
                        document.getElementById('profile-confirm-error').style.display = 'block';
                        document.getElementById('profile-confirm').classList.add('error');
                        return;
                    }
                    
                    saveSettings('profile', formData);
                }
            });
            
            // Security form
            document.getElementById('security-form').addEventListener('submit', function(e) {
                e.preventDefault();
                saveSettings('security', getFormData(this));
            });
            
            // Notifications form
            document.getElementById('notifications-form').addEventListener('submit', function(e) {
                e.preventDefault();
                saveSettings('notifications', getFormData(this));
            });
            
            // Backup form
            document.getElementById('backup-form').addEventListener('submit', function(e) {
                e.preventDefault();
                saveSettings('backup', getFormData(this));
            });
        }
        
        // Initialize backup and restore functionality
        function initBackupRestore() {
            // Backup now button
            document.getElementById('backup-now').addEventListener('click', function() {
                createBackup();
            });
            
            // Restore button
            document.getElementById('restore-btn').addEventListener('click', function() {
                document.getElementById('restore-file').click();
            });
            
            // Handle file selection for restore
            document.getElementById('restore-file').addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    restoreBackup(this.files[0]);
                }
            });
        }
        
        // Validate form fields
        function validateForm(section) {
            let isValid = true;
            const form = document.getElementById(`${section}-form`);
            
            // Reset error states
            const errorElements = form.querySelectorAll('.form-error');
            errorElements.forEach(el => {
                el.style.display = 'none';
            });
            
            const inputElements = form.querySelectorAll('input, select, textarea');
            inputElements.forEach(input => {
                input.classList.remove('error');
            });
            
            // General validation
            if (section === 'general') {
                const schoolName = document.getElementById('school-name');
                const schoolAddress = document.getElementById('school-address');
                const schoolPhone = document.getElementById('school-phone');
                const schoolEmail = document.getElementById('school-email');
                
                if (!schoolName.value.trim()) {
                    document.getElementById('school-name-error').style.display = 'block';
                    schoolName.classList.add('error');
                    isValid = false;
                }
                
                if (!schoolAddress.value.trim()) {
                    document.getElementById('school-address-error').style.display = 'block';
                    schoolAddress.classList.add('error');
                    isValid = false;
                }
                
                if (!schoolPhone.value.trim()) {
                    document.getElementById('school-phone-error').style.display = 'block';
                    schoolPhone.classList.add('error');
                    isValid = false;
                }
                
                if (!schoolEmail.value.trim() || !isValidEmail(schoolEmail.value)) {
                    document.getElementById('school-email-error').style.display = 'block';
                    schoolEmail.classList.add('error');
                    isValid = false;
                }
            }
            
            // Profile validation
            if (section === 'profile') {
                const profileName = document.getElementById('profile-name');
                const profileEmail = document.getElementById('profile-email');
                const profilePassword = document.getElementById('profile-password');
                
                if (!profileName.value.trim()) {
                    document.getElementById('profile-name-error').style.display = 'block';
                    profileName.classList.add('error');
                    isValid = false;
                }
                
                if (!profileEmail.value.trim() || !isValidEmail(profileEmail.value)) {
                    document.getElementById('profile-email-error').style.display = 'block';
                    profileEmail.classList.add('error');
                    isValid = false;
                }
                
                if (profilePassword.value && profilePassword.value.length < 8) {
                    document.getElementById('profile-password-error').style.display = 'block';
                    profilePassword.classList.add('error');
                    isValid = false;
                }
            }
            
            return isValid;
        }
        
        // Validate email format
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
        
        // Get form data as object
        function getFormData(form) {
            const formData = new FormData(form);
            const data = {};
            
            for (let [key, value] of formData.entries()) {
                // Handle checkboxes
                if (form.elements[key] && form.elements[key].type === 'checkbox') {
                    data[key] = form.elements[key].checked;
                } else {
                    data[key] = value;
                }
            }
            
            return data;
        }
        
        // Save settings to localStorage
        function saveSettings(section, data) {
            const button = document.querySelector(`#${section}-form button[type="submit"]`);
            const originalText = button.innerHTML;
            
            // Show loading state
            button.disabled = true;
            button.innerHTML = '<span class="loading"></span> Saving...';
            
            // Simulate API call to save settings
            setTimeout(() => {
                try {
                    // Save to localStorage
                    localStorage.setItem(`settings_${section}`, JSON.stringify(data));
                    localStorage.setItem(`settings_${section}_lastSaved`, Date.now().toString());
                    
                    // Update last saved timestamp
                    document.getElementById(`${section}-last-saved`).textContent = 
                        `Last saved: ${new Date().toLocaleString()}`;
                    
                    // Update profile display name if needed
                    if (section === 'profile' && data.full_name) {
                        document.getElementById('profile-display-name').textContent = data.full_name;
                    }
                    
                    // Show success message
                    showNotification(`${section.charAt(0).toUpperCase() + section.slice(1)} settings saved successfully!`, 'success');
                } catch (error) {
                    // Show error message
                    showNotification(`Error saving ${section} settings: ${error.message}`, 'error');
                } finally {
                    // Restore button state
                    button.disabled = false;
                    button.innerHTML = originalText;
                    
                    // If this was a backup settings change, update the last backup date
                    if (section === 'backup') {
                        document.getElementById('last-backup-date').textContent = new Date().toLocaleDateString('en-US', { 
                            year: 'numeric', 
                            month: 'short', 
                            day: 'numeric' 
                        });
                    }
                }
            }, 1000);
        }
        
        // Create a backup
        function createBackup() {
            const button = document.getElementById('backup-now');
            const originalText = button.innerHTML;
            
            // Show loading state
            button.disabled = true;
            button.innerHTML = '<span class="loading"></span> Creating Backup...';
            
            // Simulate backup process
            setTimeout(() => {
                try {
                    // Create backup data
                    const backupData = {};
                    for (let i = 0; i < localStorage.length; i++) {
                        const key = localStorage.key(i);
                        if (key.startsWith('settings_')) {
                            backupData[key] = localStorage.getItem(key);
                        }
                    }
                    
                    // Create download link
                    const dataStr = JSON.stringify(backupData);
                    const dataUri = 'data:application/json;charset=utf-8,'+ encodeURIComponent(dataStr);
                    
                    const exportFileDefaultName = `fica_backup_${new Date().toISOString().slice(0,10)}.json`;
                    
                    const linkElement = document.createElement('a');
                    linkElement.setAttribute('href', dataUri);
                    linkElement.setAttribute('download', exportFileDefaultName);
                    linkElement.click();
                    
                    // Update last backup date
                    document.getElementById('last-backup-date').textContent = new Date().toLocaleDateString('en-US', { 
                        year: 'numeric', 
                        month: 'short', 
                        day: 'numeric' 
                    });
                    
                    // Show success message
                    showNotification('Backup created successfully!', 'success');
                } catch (error) {
                    // Show error message
                    showNotification('Error creating backup: ' + error.message, 'error');
                } finally {
                    // Restore button state
                    button.disabled = false;
                    button.innerHTML = originalText;
                }
            }, 2000);
        }
        
        // Restore from backup
        function restoreBackup(file) {
            // Show confirmation dialog
            if (!confirm('WARNING: This will overwrite all current settings with the backup. Are you sure you want to continue?')) {
                return;
            }
            
            const button = document.getElementById('restore-btn');
            const originalText = button.innerHTML;
            
            // Show loading state
            button.disabled = true;
            button.innerHTML = '<span class="loading"></span> Restoring...';
            
            // Read the file
            const reader = new FileReader();
            reader.onload = function(e) {
                try {
                    const backupData = JSON.parse(e.target.result);
                    
                    // Restore all settings from backup
                    for (const [key, value] of Object.entries(backupData)) {
                        localStorage.setItem(key, value);
                    }
                    
                    // Reload all settings
                    loadAllSettings();
                    
                    // Show success message
                    showNotification('Backup restored successfully! All settings have been updated.', 'success');
                } catch (error) {
                    // Show error message
                    showNotification('Error restoring backup: ' + error.message, 'error');
                } finally {
                    // Restore button state
                    button.disabled = false;
                    button.innerHTML = originalText;
                    document.getElementById('restore-file').value = '';
                }
            };
            
            reader.onerror = function() {
                // Show error message
                showNotification('Error reading backup file', 'error');
                
                // Restore button state
                button.disabled = false;
                button.innerHTML = originalText;
                document.getElementById('restore-file').value = '';
            };
            
            // Simulate delay for UX purposes
            setTimeout(() => {
                reader.readAsText(file);
            }, 1000);
        }
        
        // Save maintenance mode setting
        function saveMaintenanceMode(isEnabled) {
            try {
                // Save to localStorage
                localStorage.setItem('maintenance_mode', isEnabled.toString());
                
                // Show success message
                showNotification(`Maintenance mode ${isEnabled ? 'enabled' : 'disabled'}`, 'success');
            } catch (error) {
                // Show error message
                showNotification('Error updating maintenance mode: ' + error.message, 'error');
                
                // Revert the toggle if there was an error
                document.getElementById('maintenance-mode').checked = !isEnabled;
            }
        }
        
        // Show notification
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const messageEl = document.getElementById('notification-message');
            const icon = notification.querySelector('i');
            
            // Set message and type
            messageEl.textContent = message;
            notification.className = `notification ${type}`;
            
            // Update icon based on type
            if (type === 'success') {
                icon.className = 'fas fa-check-circle';
            } else if (type === 'error') {
                icon.className = 'fas fa-exclamation-circle';
            } else if (type === 'warning') {
                icon.className = 'fas fa-exclamation-triangle';
            }
            
            // Show notification
            notification.style.display = 'flex';
            setTimeout(() => {
                notification.classList.add('show');
            }, 10);
            
            // Hide after 5 seconds
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 300);
            }, 5000);
        }
    </script>

    <?php
    // Include the footer
    include 'footer.php';
    ?>
</body>
</html>