<?php
session_start();

// Initialize variables to prevent undefined errors
$upcoming_events = $upcoming_events ?? [];
$events = $events ?? [];
$success_message = $success_message ?? '';
$error_message = $error_message ?? '';

// Database connection
$host = 'localhost';
$dbname = 'ficacademy_school';
$username = 'root';
$password = 'smith';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $error_message = "Database connection failed: " . $e->getMessage();
}

// Handle form submissions - MUST BE PROCESSED BEFORE ANY HTML OUTPUT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_event'])) {
        // Add new event
        $title = $_POST['event_title'] ?? '';
        $description = $_POST['event_description'] ?? '';
        $event_date = $_POST['event_date'] ?? '';
        $event_time = $_POST['event_time'] ?? '';
        $event_type = $_POST['event_type'] ?? 'academic';
        $priority = $_POST['priority'] ?? 'medium';
        
        if (!empty($title) && !empty($event_date)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO events (title, description, event_date, event_time, event_type, priority) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $description, $event_date, $event_time, $event_type, $priority]);
                
                // Redirect to avoid form resubmission - MUST BE BEFORE ANY OUTPUT
                header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
                exit();
            } catch (PDOException $e) {
                $error_message = "Error adding event: " . $e->getMessage();
            }
        } else {
            $error_message = "Please fill in all required fields.";
        }
    }
    
    if (isset($_POST['update_event'])) {
        // Update existing event
        $event_id = $_POST['event_id'] ?? '';
        $title = $_POST['event_title'] ?? '';
        $description = $_POST['event_description'] ?? '';
        $event_date = $_POST['event_date'] ?? '';
        $event_time = $_POST['event_time'] ?? '';
        $event_type = $_POST['event_type'] ?? 'academic';
        $priority = $_POST['priority'] ?? 'medium';
        
        if (!empty($event_id) && !empty($title) && !empty($event_date)) {
            try {
                $stmt = $pdo->prepare("UPDATE events SET title = ?, description = ?, event_date = ?, event_time = ?, event_type = ?, priority = ? WHERE id = ?");
                $stmt->execute([$title, $description, $event_date, $event_time, $event_type, $priority, $event_id]);
                
                // Redirect to avoid form resubmission - MUST BE BEFORE ANY OUTPUT
                header("Location: " . $_SERVER['PHP_SELF'] . "?success=2");
                exit();
            } catch (PDOException $e) {
                $error_message = "Error updating event: " . $e->getMessage();
            }
        } else {
            $error_message = "Please fill in all required fields.";
        }
    }
}

// Handle event deletion - MUST BE PROCESSED BEFORE ANY HTML OUTPUT
if (isset($_GET['delete_event'])) {
    $event_id = $_GET['delete_event'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM events WHERE id = ?");
        $stmt->execute([$event_id]);
        
        // Redirect to avoid resubmission - MUST BE BEFORE ANY OUTPUT
        header("Location: " . $_SERVER['PHP_SELF'] . "?success=3");
        exit();
    } catch (PDOException $e) {
        $error_message = "Error deleting event: " . $e->getMessage();
    }
}

// Handle success messages from redirects
if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 1:
            $success_message = "Event added successfully!";
            break;
        case 2:
            $success_message = "Event updated successfully!";
            break;
        case 3:
            $success_message = "Event deleted successfully!";
            break;
    }
}

// Fetch events from database
try {
    $stmt = $pdo->prepare("SELECT * FROM events ORDER BY event_date ASC");
    $stmt->execute();
    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error_message = "Error fetching events: " . $e->getMessage();
    $events = [];
}

// Filter upcoming events (events from today onward)
$today = date('Y-m-d');
$upcoming_events = array_filter($events, function($event) use ($today) {
    return $event['event_date'] >= $today;
});

// Sort upcoming events by date
usort($upcoming_events, function($a, $b) {
    return strcmp($a['event_date'], $b['event_date']);
});

// NOW include the header AFTER all processing is done
include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Calendar - FICA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Your CSS remains the same */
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
            max-width: 1400px;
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
        
        .btn-warning {
            background: var(--warning);
        }
        
        .btn-warning:hover {
            background: #d35400;
        }
        
        .calendar-container {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 20px;
        }
        
        .calendar-main {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 25px;
        }
        
        .calendar-sidebar {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .calendar-card {
            background: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            padding: 20px;
        }
        
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .calendar-nav {
            display: flex;
            gap: 10px;
        }
        
        .calendar-nav-btn {
            background: var(--light);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .calendar-nav-btn:hover {
            background: #e0e0e0;
        }
        
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 1px;
            background: #e0e0e0;
            border: 1px solid #e0e0e0;
        }
        
        .calendar-day-header {
            background: var(--primary);
            color: white;
            padding: 15px 10px;
            text-align: center;
            font-weight: 600;
        }
        
        .calendar-day {
            background: white;
            padding: 10px;
            min-height: 120px;
            border: 1px solid #e0e0e0;
        }
        
        .calendar-day.other-month {
            background: #f9f9f9;
            color: #999;
        }
        
        .calendar-day.today {
            background: #e3f2fd;
            border: 2px solid var(--primary-light);
        }
        
        .day-number {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .event-item {
            background: var(--primary-light);
            color: white;
            padding: 3px 6px;
            margin: 2px 0;
            border-radius: 3px;
            font-size: 0.8rem;
            cursor: pointer;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .event-item.high {
            background: var(--danger);
        }
        
        .event-item.medium {
            background: var(--warning);
        }
        
        .event-item.low {
            background: var(--success);
        }
        
        .event-item.holiday {
            background: #9b59b6;
        }
        
        .event-item:hover {
            opacity: 0.9;
        }
        
        .upcoming-events {
            max-height: 400px;
            overflow-y: auto;
        }
        
        .event-list {
            list-style: none;
        }
        
        .event-list-item {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        
        .event-list-item:last-child {
            border-bottom: none;
        }
        
        .event-date {
            background: var(--primary-light);
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            text-align: center;
            min-width: 70px;
        }
        
        .event-date .day {
            font-size: 1.2rem;
            font-weight: bold;
        }
        
        .event-date .month {
            font-size: 0.8rem;
        }
        
        .event-details {
            flex: 1;
            padding: 0 15px;
        }
        
        .event-title {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .event-time {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .event-actions {
            display: flex;
            gap: 5px;
        }
        
        .btn-icon {
            padding: 5px;
            border-radius: 3px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 10000;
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
            color: white;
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
            color: white;
        }
        
        .close {
            color: white;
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
        
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 2px rgba(58, 124, 165, 0.2);
        }
        
        .form-row {
            display: flex;
            gap: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .alert-success {
            background-color: #e6f7ee;
            color: var(--success);
            border-left: 4px solid var(--success);
        }
        
        .alert-error {
            background-color: #fef5e6;
            color: var(--warning);
            border-left: 4px solid var(--warning);
        }
        
        .alert-close {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: inherit;
        }
        
        .no-events {
            text-align: center;
            padding: 20px;
            color: var(--gray);
        }
        
        .no-events i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ddd;
        }
        
        @media (max-width: 1024px) {
            .calendar-container {
                grid-template-columns: 1fr;
            }
            
            .calendar-sidebar {
                order: -1;
            }
        }
        
        @media (max-width: 768px) {
            .calendar-grid {
                grid-template-columns: repeat(7, 1fr);
                font-size: 0.8rem;
            }
            
            .calendar-day {
                min-height: 80px;
                padding: 5px;
            }
            
            .event-item {
                font-size: 0.7rem;
                padding: 2px 4px;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .modal-content {
                width: 95%;
                margin: 10% auto;
            }
        }
        
        #custom-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            z-index: 10001;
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
        
        .event-type-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 5px;
        }
        
        .event-type-academic { background-color: var(--primary-light); }
        .event-type-sports { background-color: var(--success); }
        .event-type-cultural { background-color: var(--warning); }
        .event-type-holiday { background-color: #9b59b6; }
        .event-type-meeting { background-color: var(--danger); }
        .event-type-other { background-color: var(--gray); }
    </style>
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">School Calendar</h1>
            <button class="btn" onclick="openEventModal()">
                <i class="fas fa-plus"></i> Add New Event
            </button>
        </div>
        
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success">
                <span><?php echo $success_message; ?></span>
                <button class="alert-close" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error">
                <span><?php echo $error_message; ?></span>
                <button class="alert-close" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        <?php endif; ?>
        
        <div class="calendar-container">
            <div class="calendar-main">
                <div class="calendar-header">
                    <h2 id="calendar-month"><?php echo date('F Y'); ?></h2>
                    <div class="calendar-nav">
                        <button class="calendar-nav-btn" onclick="changeMonth(-1)">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="calendar-nav-btn" onclick="changeMonth(0)">
                            <i class="fas fa-calendar-alt"></i>
                        </button>
                        <button class="calendar-nav-btn" onclick="changeMonth(1)">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
                
                <div class="calendar-grid" id="calendar-grid">
                    <!-- Calendar will be generated by JavaScript -->
                </div>
            </div>
            
            <div class="calendar-sidebar">
                <div class="calendar-card">
                    <h3>Upcoming Events</h3>
                    <div class="upcoming-events">
                        <?php if (count($upcoming_events) > 0): ?>
                            <ul class="event-list">
                                <?php foreach ($upcoming_events as $event): ?>
                                    <li class="event-list-item">
                                        <div class="event-date">
                                            <div class="day"><?php echo date('j', strtotime($event['event_date'])); ?></div>
                                            <div class="month"><?php echo date('M', strtotime($event['event_date'])); ?></div>
                                        </div>
                                        <div class="event-details">
                                            <div class="event-title">
                                                <span class="event-type-indicator event-type-<?php echo $event['event_type']; ?>"></span>
                                                <?php echo htmlspecialchars($event['title']); ?>
                                            </div>
                                            <div class="event-time">
                                                <?php if (!empty($event['event_time'])): ?>
                                                    <?php echo date('g:i A', strtotime($event['event_time'])); ?>
                                                <?php else: ?>
                                                    All day
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="event-actions">
                                            <button class="btn btn-warning btn-icon" onclick="editEvent(<?php echo $event['id']; ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-danger btn-icon" onclick="deleteEvent(<?php echo $event['id']; ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <div class="no-events">
                                <i class="fas fa-calendar-times"></i>
                                <p>No upcoming events</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="calendar-card">
                    <h3>Quick Stats</h3>
                    <div class="stats">
                        <p>Total Events: <strong><?php echo count($events); ?></strong></p>
                        <p>Upcoming Events: <strong><?php echo count($upcoming_events); ?></strong></p>
                        <p>Today: <strong><?php echo date('F j, Y'); ?></strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Event Modal -->
    <div id="eventModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modal-title">Add New Event</h2>
                <span class="close" onclick="closeEventModal()">&times;</span>
            </div>
            <form id="eventForm" method="POST" action="">
                <input type="hidden" id="event_id" name="event_id" value="">
                
                <div class="modal-body">
                    <div class="form-group">
                        <label for="event_title">Event Title *</label>
                        <input type="text" id="event_title" name="event_title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="event_description">Event Description</label>
                        <textarea id="event_description" name="event_description" rows="3"></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="event_date">Event Date *</label>
                            <input type="date" id="event_date" name="event_date" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="event_time">Event Time</label>
                            <input type="time" id="event_time" name="event_time">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="event_type">Event Type</label>
                            <select id="event_type" name="event_type">
                                <option value="academic">Academic</option>
                                <option value="sports">Sports</option>
                                <option value="cultural">Cultural</option>
                                <option value="holiday">Holiday</option>
                                <option value="meeting">Meeting</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="priority">Priority</label>
                            <select id="priority" name="priority">
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" onclick="closeEventModal()">Cancel</button>
                    <button type="submit" class="btn btn-success" id="submit-btn">Save Event</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content" style="max-width: 500px;">
            <div class="modal-header">
                <h2>Confirm Delete</h2>
                <span class="close" onclick="closeDeleteModal()">&times;</span>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this event? This action cannot be undone.</p>
                <input type="hidden" id="delete_event_id" value="">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" onclick="closeDeleteModal()">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="confirmDelete()">Delete Event</button>
            </div>
        </div>
    </div>

    <div id="custom-notification" style="display: none;">
        <span id="notification-message"></span>
        <button onclick="hideNotification()">&times;</button>
    </div>

    <script>
        // Calendar variables
        let currentDate = new Date();
        let currentMonth = currentDate.getMonth();
        let currentYear = currentDate.getFullYear();
        
        // Store events data from PHP
        const eventsData = <?php echo json_encode($events); ?>;
        
        // Initialize calendar
        document.addEventListener('DOMContentLoaded', function() {
            generateCalendar(currentMonth, currentYear);
            
            // Set today's date as default in the form
            document.getElementById('event_date').value = new Date().toISOString().split('T')[0];
            
            // Check for messages on page load
            <?php if (!empty($success_message)): ?>
                showNotification('<?php echo addslashes($success_message); ?>', 'success');
            <?php endif; ?>
            
            <?php if (!empty($error_message)): ?>
                showNotification('<?php echo addslashes($error_message); ?>', 'error');
            <?php endif; ?>
        });
        
        // Generate calendar for specific month and year
        function generateCalendar(month, year) {
            const calendarGrid = document.getElementById('calendar-grid');
            const monthNames = ["January", "February", "March", "April", "May", "June",
                "July", "August", "September", "October", "November", "December"];
            
            // Update month header
            document.getElementById('calendar-month').textContent = `${monthNames[month]} ${year}`;
            
            // Clear previous calendar
            calendarGrid.innerHTML = '';
            
            // Add day headers
            const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            days.forEach(day => {
                const dayHeader = document.createElement('div');
                dayHeader.className = 'calendar-day-header';
                dayHeader.textContent = day;
                calendarGrid.appendChild(dayHeader);
            });
            
            // Get first day of month and number of days
            const firstDay = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            
            // Add empty cells for days before first day of month
            for (let i = 0; i < firstDay; i++) {
                const emptyDay = document.createElement('div');
                emptyDay.className = 'calendar-day other-month';
                calendarGrid.appendChild(emptyDay);
            }
            
            // Add days of the month
            for (let day = 1; day <= daysInMonth; day++) {
                const dayElement = document.createElement('div');
                dayElement.className = 'calendar-day';
                
                // Check if this is today
                const today = new Date();
                if (day === today.getDate() && month === today.getMonth() && year === today.getFullYear()) {
                    dayElement.classList.add('today');
                }
                
                // Day number
                const dayNumber = document.createElement('div');
                dayNumber.className = 'day-number';
                dayNumber.textContent = day;
                dayElement.appendChild(dayNumber);
                
                // Add events for this day
                const eventDate = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                addEventsToDay(dayElement, eventDate);
                
                calendarGrid.appendChild(dayElement);
            }
        }
        
        // Add events to a specific day
        function addEventsToDay(dayElement, date) {
            // Ensure eventsData is an array before filtering
            const dayEvents = Array.isArray(eventsData) ? eventsData.filter(event => event.event_date === date) : [];
            
            dayEvents.forEach(event => {
                const eventElement = document.createElement('div');
                eventElement.className = `event-item ${event.priority} ${event.event_type === 'holiday' ? 'holiday' : ''}`;
                eventElement.textContent = event.title;
                eventElement.title = `${event.title} - ${event.event_time || 'All day'}`;
                eventElement.onclick = () => viewEvent(event.id);
                
                dayElement.appendChild(eventElement);
            });
        }
        
        // Change month
        function changeMonth(direction) {
            if (direction === 0) {
                // Reset to current month
                currentDate = new Date();
                currentMonth = currentDate.getMonth();
                currentYear = currentDate.getFullYear();
            } else {
                currentMonth += direction;
                
                if (currentMonth < 0) {
                    currentMonth = 11;
                    currentYear--;
                } else if (currentMonth > 11) {
                    currentMonth = 0;
                    currentYear++;
                }
            }
            
            generateCalendar(currentMonth, currentYear);
        }
        
        // Event modal functions
        function openEventModal(eventId = null) {
            const modal = document.getElementById('eventModal');
            const title = document.getElementById('modal-title');
            const form = document.getElementById('eventForm');
            const submitBtn = document.getElementById('submit-btn');
            
            // Remove any existing hidden input fields for action
            const existingActionInput = document.querySelector('input[name="add_event"], input[name="update_event"]');
            if (existingActionInput) {
                existingActionInput.remove();
            }
            
            if (eventId && eventId !== 'null') {
                title.textContent = 'Edit Event';
                submitBtn.textContent = 'Update Event';
                
                // Create hidden input for update action
                const updateInput = document.createElement('input');
                updateInput.type = 'hidden';
                updateInput.name = 'update_event';
                updateInput.value = '1';
                form.appendChild(updateInput);
                
                document.getElementById('event_id').value = eventId;
                
                // Find the event in our data and populate the form
                const event = Array.isArray(eventsData) ? eventsData.find(e => parseInt(e.id) === parseInt(eventId)) : null;
                if (event) {
                    document.getElementById('event_title').value = event.title || '';
                    document.getElementById('event_description').value = event.description || '';
                    document.getElementById('event_date').value = event.event_date || '';
                    document.getElementById('event_time').value = event.event_time || '';
                    document.getElementById('event_type').value = event.event_type || 'academic';
                    document.getElementById('priority').value = event.priority || 'medium';
                } else {
                    console.error('Event not found with ID:', eventId);
                }
            } else {
                title.textContent = 'Add New Event';
                submitBtn.textContent = 'Save Event';
                
                // Create hidden input for add action
                const addInput = document.createElement('input');
                addInput.type = 'hidden';
                addInput.name = 'add_event';
                addInput.value = '1';
                form.appendChild(addInput);
                
                document.getElementById('event_id').value = '';
                form.reset();
                document.getElementById('event_date').value = new Date().toISOString().split('T')[0];
            }
            
            modal.style.display = 'block';
        }
        
        function closeEventModal() {
            document.getElementById('eventModal').style.display = 'none';
        }
        
        function editEvent(eventId) {
            openEventModal(eventId);
        }
        
        function deleteEvent(eventId) {
            document.getElementById('delete_event_id').value = eventId;
            document.getElementById('deleteModal').style.display = 'block';
        }
        
        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }
        
        function confirmDelete() {
            const eventId = document.getElementById('delete_event_id').value;
            if (eventId) {
                window.location.href = `?delete_event=${eventId}`;
            }
        }
        
        function viewEvent(eventId) {
            const event = Array.isArray(eventsData) ? eventsData.find(e => parseInt(e.id) === parseInt(eventId)) : null;
            if (event) {
                alert(`Event: ${event.title}\nDate: ${event.event_date}\nTime: ${event.event_time || 'All day'}\nDescription: ${event.description || 'No description'}\nType: ${event.event_type}\nPriority: ${event.priority}`);
            }
        }
        
        // Close modal if clicked outside
        window.onclick = function(event) {
            const eventModal = document.getElementById('eventModal');
            const deleteModal = document.getElementById('deleteModal');
            
            if (event.target === eventModal) {
                closeEventModal();
            }
            if (event.target === deleteModal) {
                closeDeleteModal();
            }
        }
        
        // Notification functions
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('custom-notification');
            const messageEl = document.getElementById('notification-message');
            
            messageEl.textContent = message;
            notification.style.background = type === 'success' ? '#38a33b' : '#F44336';
            notification.style.display = 'flex';
            
            setTimeout(() => {
                notification.style.animation = 'slideIn 0.5s forwards';
            }, 10);
            
            setTimeout(hideNotification, 5000);
        }
        
        function hideNotification() {
            const notification = document.getElementById('custom-notification');
            notification.style.animation = 'slideOut 0.5s forwards';
            
            setTimeout(() => {
                notification.style.display = 'none';
            }, 500);
        }
    </script>
    
    <?php
    // Include the footer
    include 'footer.php';
    ?>
</body>
</html>