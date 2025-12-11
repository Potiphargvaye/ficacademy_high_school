<?php
session_start();

// Initialize variables to prevent undefined variable errors
$success_message = '';
$error_message = '';
$dashboard_stats = [
    'current_balance' => 0,
    'total_income' => 0,
    'total_expenses' => 0,
    'total_students' => 0,
    'total_teachers' => 0,
    'upcoming_events' => 0
];
$report_data = null;
$report_results = null;
$upcoming_events = [];
$events = [];

// Handle form submissions for events
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add_event':
                // Add new event
                $new_event = [
                    'id' => uniqid(),
                    'title' => $_POST['event_title'],
                    'description' => $_POST['event_description'],
                    'event_date' => $_POST['event_date'],
                    'event_type' => $_POST['event_type'],
                    'priority' => $_POST['event_priority']
                ];
                
                // In a real application, you would save to database
                $_SESSION['events'][] = $new_event;
                $success_message = 'Event added successfully!';
                break;
                
            case 'update_event':
                // Update existing event
                $event_id = $_POST['event_id'];
                $updated_event = [
                    'id' => $event_id,
                    'title' => $_POST['event_title'],
                    'description' => $_POST['event_description'],
                    'event_date' => $_POST['event_date'],
                    'event_type' => $_POST['event_type'],
                    'priority' => $_POST['event_priority']
                ];
                
                // Enhanced update logic to handle both session events and sample events
                $event_updated = false;
                
                // Update in session events
                if (isset($_SESSION['events'])) {
                    foreach ($_SESSION['events'] as &$event) {
                        if ($event['id'] == $event_id) {
                            $event = $updated_event;
                            $event_updated = true;
                            break;
                        }
                    }
                }
                
                if ($event_updated) {
                    $success_message = 'Event updated successfully!';
                } else {
                    $error_message = 'Event not found!';
                }
                break;
                
            case 'delete_event':
                // Delete event
                $event_id = $_POST['event_id'];
                
                // In a real application, you would delete from database
                if (isset($_SESSION['events'])) {
                    $_SESSION['events'] = array_filter($_SESSION['events'], function($event) use ($event_id) {
                        return $event['id'] != $event_id;
                    });
                }
                $success_message = 'Event deleted successfully!';
                break;
        }
        
        // Redirect to avoid form resubmission
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit();
    }
}

// Check if we have report data in session (from your previous form submission)
if (isset($_SESSION['report_data'])) {
    $report_data = $_SESSION['report_data'];
    $report_results = $_SESSION['report_results'] ?? null;
    
    // Clear the session data after displaying
    unset($_SESSION['report_data']);
    unset($_SESSION['report_results']);
}

// Include header
include 'header.php';

// In a real application, you would fetch this data from your database
// For now, I'll create sample data to demonstrate the functionality

// Sample dashboard statistics
$dashboard_stats = [
    'current_balance' => 15420.75,
    'total_income' => 28500.00,
    'total_expenses' => 13079.25,
    'total_students' => 342,
    'total_teachers' => 28,
    'upcoming_events' => 7
];

// Sample events data
$upcoming_events = [
    [
        'id' => 1,
        'title' => 'Parent-Teacher Conference',
        'description' => 'Quarterly meeting with parents and teachers',
        'event_date' => date('Y-m-d', strtotime('+3 days')),
        'event_type' => 'meeting',
        'priority' => 'high'
    ],
    [
        'id' => 2,
        'title' => 'Science Fair',
        'description' => 'Annual school science fair exhibition',
        'event_date' => date('Y-m-d', strtotime('+10 days')),
        'event_type' => 'academic',
        'priority' => 'medium'
    ],
    [
        'id' => 3,
        'title' => 'Sports Day',
        'description' => 'Inter-class sports competition',
        'event_date' => date('Y-m-d', strtotime('+15 days')),
        'event_type' => 'sports',
        'priority' => 'medium'
    ]
];

$events = array_merge($upcoming_events, [
    [
        'id' => 4,
        'title' => 'Math Olympiad',
        'description' => 'Mathematics competition for grades 6-8',
        'event_date' => date('Y-m-d', strtotime('+20 days')),
        'event_type' => 'academic',
        'priority' => 'low'
    ],
    [
        'id' => 5,
        'title' => 'Art Exhibition',
        'description' => 'Student art work display',
        'event_date' => date('Y-m-d', strtotime('+25 days')),
        'event_type' => 'cultural',
        'priority' => 'low'
    ]
]);

// Merge with session events if they exist
if (isset($_SESSION['events'])) {
    $events = array_merge($events, $_SESSION['events']);
    $upcoming_events = array_merge($upcoming_events, array_filter($_SESSION['events'], function($event) {
        return strtotime($event['event_date']) > time();
    }));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System - FICA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Include jsPDF library for PDF generation -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        :root {
            --primary: #1a4f72;
            --primary-light: #2a6ba5;
            --primary-dark: #0d3a5c;
            --success: #2ecc71;
            --warning: #f39c12;
            --danger: #e74c3c;
            --gray: #95a5a6;
            --border-radius: 8px;
            --shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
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
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }

        .page-title {
            color: #2c3e50;
            font-size: 2.5rem;
        }

        /* Alert Styles */
        .alert {
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: var(--border-radius);
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: slideIn 0.3s ease;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert-close {
            background: none;
            border: none;
            font-size: 1.2rem;
            cursor: pointer;
            color: inherit;
        }

        /* Enhanced Blue Button Styles */
        .btn {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: var(--border-radius);
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 0.95rem;
            box-shadow: 0 2px 8px rgba(26, 79, 114, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(26, 79, 114, 0.4);
        }

        .btn:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(26, 79, 114, 0.3);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        .btn:disabled:hover {
            transform: none !important;
            box-shadow: 0 2px 8px rgba(26, 79, 114, 0.3);
        }

        .btn:disabled::before {
            display: none;
        }

        .btn-info { 
            background: linear-gradient(135deg, var(--primary-light), #3a86ff);
        }
        .btn-info:hover { 
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
        }

        .btn-success { 
            background: linear-gradient(135deg, var(--success), #27ae60);
        }
        .btn-success:hover { 
            background: linear-gradient(135deg, #27ae60, var(--success));
        }

        .btn-warning { 
            background: linear-gradient(135deg, var(--warning), #e67e22);
        }
        .btn-warning:hover { 
            background: linear-gradient(135deg, #e67e22, var(--warning));
        }

        .btn-danger { 
            background: linear-gradient(135deg, var(--danger), #c0392b);
        }
        .btn-danger:hover { 
            background: linear-gradient(135deg, #c0392b, var(--danger));
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 0.85rem;
            gap: 5px;
        }

        .btn-lg {
            padding: 16px 32px;
            font-size: 1.1rem;
            gap: 10px;
        }

        /* Dashboard Stats */
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: center;
            border-left: 4px solid var(--primary);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card.financial { border-left-color: var(--success); }
        .stat-card.students { border-left-color: var(--primary-light); }
        .stat-card.teachers { border-left-color: var(--warning); }
        .stat-card.events { border-left-color: var(--danger); }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .stat-card.financial .stat-number { color: var(--success); }
        .stat-card.students .stat-number { color: var(--primary-light); }
        .stat-card.teachers .stat-number { color: var(--warning); }
        .stat-card.events .stat-number { color: var(--danger); }

        .stat-label {
            color: var(--gray);
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Report Section */
        .report-section {
            background: white;
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
        }

        .report-header {
            border-bottom: 2px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 20px;
            text-align: center;
        }

        .report-header h3 {
            color: #2c3e50;
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .balance-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .balance-card {
            background: white;
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            text-align: center;
            border-top: 4px solid transparent;
            transition: transform 0.3s ease;
        }

        .balance-card:hover {
            transform: translateY(-5px);
        }

        .balance-card.income { border-top-color: var(--success); }
        .balance-card.expense { border-top-color: var(--danger); }
        .balance-card.balance { border-top-color: var(--primary); }

        .balance-amount {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .balance-card.income .balance-amount { color: var(--success); }
        .balance-card.expense .balance-amount { color: var(--danger); }
        .balance-card.balance .balance-amount { color: var(--primary); }

        .report-actions {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        /* Calendar Section */
        .calendar-section {
            background: white;
            padding: 30px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
        }

        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .event-card {
            background: #f8f9fa;
            border-left: 4px solid var(--primary);
            padding: 15px;
            border-radius: var(--border-radius);
            display: flex;
            gap: 15px;
            transition: transform 0.3s ease;
        }

        .event-card:hover {
            transform: translateX(5px);
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: white;
            box-shadow: var(--shadow);
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .data-table th {
            background: var(--primary);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        .data-table td {
            padding: 15px;
            border-bottom: 1px solid #ecf0f1;
        }

        .data-table tr:hover {
            background-color: #f8f9fa;
        }

        /* Event type and priority badges */
        .event-type {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .event-type.academic { background: #e3f2fd; color: #1976d2; }
        .event-type.sports { background: #f3e5f5; color: #7b1fa2; }
        .event-type.cultural { background: #e8f5e8; color: #388e3c; }
        .event-type.meeting { background: #fff3e0; color: #f57c00; }
        .event-type.holiday { background: #fbe9e7; color: #d84315; }

        .priority-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .priority-badge.high { background: #ffebee; color: #c62828; }
        .priority-badge.medium { background: #fff3e0; color: #ef6c00; }
        .priority-badge.low { background: #e8f5e8; color: #2e7d32; }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: var(--border-radius);
            width: 90%;
            max-width: 600px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            animation: slideIn 0.3s ease;
            transform: translateY(-20px);
            opacity: 0;
            transition: all 0.3s ease;
        }

        .modal.show .modal-content {
            transform: translateY(0);
            opacity: 1;
        }

        .modal-header {
            background: var(--primary);
            color: white;
            padding: 20px;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 1.5rem;
        }

        .close {
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }

        .close:hover {
            color: #ecf0f1;
            transform: scale(1.1);
        }

        .modal-body {
            padding: 20px;
            max-height: 70vh;
            overflow-y: auto;
        }

        .modal-footer {
            padding: 20px;
            background: #f8f9fa;
            border-radius: 0 0 var(--border-radius) var(--border-radius);
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #2c3e50;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #bdc3c7;
            border-radius: var(--border-radius);
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(26, 79, 114, 0.2);
        }

        /* Print Styles */
        @media print {
            body * {
                visibility: hidden;
            }
            .report-section, .report-section * {
                visibility: visible;
            }
            .report-section {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                box-shadow: none;
                border: none;
            }
            .report-actions {
                display: none;
            }
            .btn {
                display: none;
            }
        }

        /* Loading Spinner */
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 2s linear infinite;
            margin: 20px auto;
        }

        /* Confirmation Dialog */
        .confirmation-dialog {
            background: white;
            padding: 30px;
            border-radius: var(--border-radius);
            text-align: center;
            max-width: 400px;
            margin: 100px auto;
            box-shadow: var(--shadow);
        }

        .confirmation-dialog h3 {
            margin-bottom: 15px;
            color: var(--primary);
        }

        .confirmation-dialog p {
            margin-bottom: 25px;
            color: #666;
        }

        .confirmation-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .confirmation-dialog .text-warning {
            color: var(--warning);
            font-weight: 600;
            margin: 10px 0;
        }

        .confirmation-dialog .text-info {
            color: var(--primary);
            font-size: 0.9rem;
            margin: 5px 0;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .dashboard-stats {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .report-actions {
                flex-direction: column;
                align-items: center;
            }
            
            .modal-content {
                width: 95%;
                margin: 10% auto;
            }
            
            .modal-footer {
                flex-direction: column;
            }
            
            .data-table {
                font-size: 0.9rem;
            }
            
            .data-table th,
            .data-table td {
                padding: 10px 8px;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { 
                transform: translateY(-20px);
                opacity: 0;
            }
            to { 
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">School Management System</h1>
            <div>
                <button class="btn btn-info" onclick="openReportModal()" style="margin-right: 10px;">
                    <i class="fas fa-chart-bar"></i> Generate Report
                </button>
                <button class="btn" onclick="openEventModal()">
                    <i class="fas fa-plus"></i> Add New Event
                </button>
            </div>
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
        
        <!-- Dashboard Statistics -->
        <div class="dashboard-stats">
            <div class="stat-card financial">
                <div class="stat-number">$<?php echo number_format($dashboard_stats['current_balance'], 2); ?></div>
                <div class="stat-label">School Current Balance</div>
                <div class="stat-subtext">
                    Income: $<?php echo number_format($dashboard_stats['total_income'], 2); ?><br>
                    Expenses: $<?php echo number_format($dashboard_stats['total_expenses'], 2); ?>
                </div>
            </div>
            <div class="stat-card students">
                <div class="stat-number"><?php echo $dashboard_stats['total_students']; ?></div>
                <div class="stat-label">Active Students</div>
            </div>
            <div class="stat-card teachers">
                <div class="stat-number"><?php echo $dashboard_stats['total_teachers']; ?></div>
                <div class="stat-label">Active Teachers</div>
            </div>
            <div class="stat-card events">
                <div class="stat-number"><?php echo count($upcoming_events); ?></div>
                <div class="stat-label">Upcoming Events</div>
            </div>
        </div>

        <!-- Enhanced Report Section -->
        <?php if ($report_data && $report_results): ?>
        <div id="report-section" class="report-section">
            <div class="report-header">
                <h3>
                    <i class="fas fa-chart-bar"></i>
                    <?php echo ucfirst($report_data['type']); ?> Report
                </h3>
                <div class="report-meta">
                    <?php echo $report_data['category'] === 'monthly' ? 
                        date('F Y', strtotime($report_data['year'] . '-' . $report_data['month'] . '-01')) : 
                        'Year ' . $report_data['year']; ?>
                    • Generated on: <?php echo date('F j, Y \a\t g:i A'); ?>
                </div>
            </div>
            
            <!-- Sample report content for demonstration -->
            <div class="balance-cards">
                <div class="balance-card income">
                    <div class="balance-amount">$28,500.00</div>
                    <div class="balance-label">Total Income</div>
                </div>
                <div class="balance-card expense">
                    <div class="balance-amount">$13,079.25</div>
                    <div class="balance-label">Total Expenses</div>
                </div>
                <div class="balance-card balance">
                    <div class="balance-amount">$15,420.75</div>
                    <div class="balance-label">Net Balance</div>
                </div>
            </div>

            <div class="report-actions">
                <button class="btn btn-info" onclick="printReport()">
                    <i class="fas fa-print"></i> Print Report
                </button>
                <button class="btn btn-success" onclick="generatePDF()">
                    <i class="fas fa-file-pdf"></i> Export as PDF
                </button>
                <button class="btn btn-warning" onclick="downloadExcel()">
                    <i class="fas fa-file-excel"></i> Export as Excel
                </button>
            </div>
        </div>
        <?php endif; ?>

        <!-- Calendar Section -->
        <div class="calendar-section">
            <h2>School Calendar</h2>
            
            <!-- Upcoming Events -->
            <div class="upcoming-events">
                <h3>Upcoming Events (Next 30 Days)</h3>
                <?php if (!empty($upcoming_events)): ?>
                    <div class="events-grid">
                        <?php foreach (array_slice($upcoming_events, 0, 6) as $event): ?>
                            <div class="event-card">
                                <div class="event-date">
                                    <strong><?php echo date('M j', strtotime($event['event_date'])); ?></strong>
                                </div>
                                <div class="event-details">
                                    <h4><?php echo htmlspecialchars($event['title']); ?></h4>
                                    <p><?php echo htmlspecialchars($event['description']); ?></p>
                                    <span class="event-type <?php echo $event['event_type']; ?>">
                                        <?php echo ucfirst($event['event_type']); ?>
                                    </span>
                                    <span class="priority-badge <?php echo $event['priority']; ?>" style="margin-left: 10px;">
                                        <?php echo ucfirst($event['priority']); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>No upcoming events scheduled.</p>
                <?php endif; ?>
            </div>

            <!-- All Events Table -->
            <div class="events-table-section">
                <h3>All Events</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Priority</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($events)): ?>
                            <?php foreach ($events as $event): ?>
                                <tr data-event-id="<?php echo $event['id']; ?>">
                                    <td><?php echo date('M j, Y', strtotime($event['event_date'])); ?></td>
                                    <td><?php echo htmlspecialchars($event['title']); ?></td>
                                    <td>
                                        <span class="event-type <?php echo $event['event_type']; ?>">
                                            <?php echo ucfirst($event['event_type']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="priority-badge <?php echo $event['priority']; ?>">
                                            <?php echo ucfirst($event['priority']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm" onclick="editEvent('<?php echo $event['id']; ?>')">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-sm btn-danger" 
                                                onclick="deleteEvent('<?php echo $event['id']; ?>', '<?php echo htmlspecialchars($event['title']); ?>')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center;">No events found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Report Modal -->
    <div id="reportModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-chart-bar"></i> Generate Report</h2>
                <span class="close" onclick="closeReportModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="reportForm" method="POST" action="generate_report.php">
                    <div class="form-group">
                        <label for="report_type">Report Type</label>
                        <select id="report_type" name="report_type" required>
                            <option value="">Select Report Type</option>
                            <option value="financial">Financial Report</option>
                            <option value="calendar">Calendar Report</option>
                            <option value="attendance">Attendance Report</option>
                            <option value="academic">Academic Report</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="report_category">Report Period</label>
                        <select id="report_category" name="report_category" required onchange="toggleMonthField()">
                            <option value="">Select Period</option>
                            <option value="monthly">Monthly</option>
                            <option value="yearly">Yearly</option>
                        </select>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="report_year">Year</label>
                            <select id="report_year" name="report_year" required>
                                <option value="">Select Year</option>
                                <?php for ($year = date('Y'); $year >= 2020; $year--): ?>
                                    <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        
                        <div class="form-group" id="month-field" style="display: none;">
                            <label for="report_month">Month</label>
                            <select id="report_month" name="report_month">
                                <option value="">Select Month</option>
                                <?php for ($month = 1; $month <= 12; $month++): ?>
                                    <option value="<?php echo $month; ?>"><?php echo date('F', mktime(0, 0, 0, $month, 1)); ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="report_format">Export Format</label>
                        <select id="report_format" name="report_format" required>
                            <option value="web">Web View</option>
                            <option value="pdf">PDF Document</option>
                            <option value="print">Print Directly</option>
                            <option value="excel">Excel Spreadsheet</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" onclick="closeReportModal()">Cancel</button>
                <button type="button" class="btn btn-success" onclick="submitReportForm()">
                    <i class="fas fa-cog"></i> Generate Report
                </button>
            </div>
        </div>
    </div>

    <!-- Add/Edit Event Modal -->
    <div id="eventModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-calendar-plus"></i> <span id="eventModalTitle">Add New Event</span></h2>
                <span class="close" onclick="closeEventModal()">&times;</span>
            </div>
            <div class="modal-body">
                <form id="eventForm" method="POST">
                    <input type="hidden" id="event_id" name="event_id">
                    <input type="hidden" id="action" name="action" value="add_event">
                    
                    <div class="form-group">
                        <label for="event_title">Event Title</label>
                        <input type="text" id="event_title" name="event_title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="event_description">Description</label>
                        <textarea id="event_description" name="event_description" rows="3"></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="event_date">Date</label>
                            <input type="date" id="event_date" name="event_date" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="event_type">Event Type</label>
                            <select id="event_type" name="event_type" required>
                                <option value="">Select Type</option>
                                <option value="academic">Academic</option>
                                <option value="sports">Sports</option>
                                <option value="cultural">Cultural</option>
                                <option value="meeting">Meeting</option>
                                <option value="holiday">Holiday</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="event_priority">Priority</label>
                        <select id="event_priority" name="event_priority" required>
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn" onclick="closeEventModal()">Cancel</button>
                <button type="button" class="btn btn-success" onclick="submitEventForm()">
                    <i class="fas fa-plus"></i> <span id="eventModalSubmitText">Add Event</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-exclamation-triangle"></i> Confirm Deletion</h2>
                <span class="close" onclick="closeDeleteModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="confirmation-dialog">
                    <h3>Delete Event</h3>
                    <p>Are you sure you want to delete the event: <strong id="eventToDelete"></strong>?</p>
                    <p class="text-warning">This action cannot be undone.</p>
                    <div class="confirmation-actions">
                        <button class="btn" onclick="closeDeleteModal()">Cancel</button>
                        <button class="btn btn-danger" onclick="confirmDelete()">
                            <i class="fas fa-trash"></i> Delete Event
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize jsPDF
        const { jsPDF } = window.jspdf;

        // Global variables for event management
        let currentEventId = null;
        let events = <?php echo json_encode($events); ?>;

        // Modal functions
        function openReportModal() {
            const modal = document.getElementById('reportModal');
            modal.style.display = 'block';
            setTimeout(() => modal.classList.add('show'), 10);
        }

        function closeReportModal() {
            const modal = document.getElementById('reportModal');
            modal.classList.remove('show');
            setTimeout(() => modal.style.display = 'none', 300);
        }

        function openEventModal(eventId = null) {
            const modal = document.getElementById('eventModal');
            const title = document.getElementById('eventModalTitle');
            const submitText = document.getElementById('eventModalSubmitText');
            const form = document.getElementById('eventForm');
            const actionInput = document.getElementById('action');
            const eventIdInput = document.getElementById('event_id');

            if (eventId) {
                // Edit mode
                title.textContent = 'Edit Event';
                submitText.textContent = 'Update Event';
                actionInput.value = 'update_event';
                eventIdInput.value = eventId;
                
                // Enhanced event finding logic
                let event = events.find(e => e.id == eventId);
                
                // If not found in main events array, check session events
                if (!event && <?php echo isset($_SESSION['events']) ? 'true' : 'false'; ?>) {
                    const sessionEvents = <?php echo isset($_SESSION['events']) ? json_encode($_SESSION['events']) : '[]'; ?>;
                    event = sessionEvents.find(e => e.id == eventId);
                }
                
                if (event) {
                    document.getElementById('event_title').value = event.title || '';
                    document.getElementById('event_description').value = event.description || '';
                    document.getElementById('event_date').value = event.event_date || '';
                    document.getElementById('event_type').value = event.event_type || '';
                    document.getElementById('event_priority').value = event.priority || 'medium';
                } else {
                    alert('Event not found!');
                    closeEventModal();
                    return;
                }
            } else {
                // Add mode
                title.textContent = 'Add New Event';
                submitText.textContent = 'Add Event';
                actionInput.value = 'add_event';
                eventIdInput.value = '';
                form.reset();
            }

            modal.style.display = 'block';
            setTimeout(() => modal.classList.add('show'), 10);
        }

        function closeEventModal() {
            const modal = document.getElementById('eventModal');
            modal.classList.remove('show');
            setTimeout(() => modal.style.display = 'none', 300);
        }

        function openDeleteModal(eventId, eventTitle) {
            currentEventId = eventId;
            document.getElementById('eventToDelete').textContent = eventTitle;
            
            const modal = document.getElementById('deleteModal');
            modal.style.display = 'block';
            setTimeout(() => modal.classList.add('show'), 10);
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('show');
            setTimeout(() => modal.style.display = 'none', 300);
            currentEventId = null;
        }

        function confirmDelete() {
            if (currentEventId) {
                // Show deleting state
                const deleteBtn = document.querySelector('#deleteModal .btn-danger');
                const originalText = deleteBtn.innerHTML;
                deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
                deleteBtn.disabled = true;
                
                // Create a form and submit it
                const form = document.createElement('form');
                form.method = 'POST';
                form.style.display = 'none';
                
                const actionInput = document.createElement('input');
                actionInput.name = 'action';
                actionInput.value = 'delete_event';
                form.appendChild(actionInput);
                
                const eventIdInput = document.createElement('input');
                eventIdInput.name = 'event_id';
                eventIdInput.value = currentEventId;
                form.appendChild(eventIdInput);
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Toggle month field based on report category
        function toggleMonthField() {
            const category = document.getElementById('report_category').value;
            const monthField = document.getElementById('month-field');
            const monthSelect = document.getElementById('report_month');
            
            if (category === 'monthly') {
                monthField.style.display = 'block';
                monthSelect.required = true;
            } else {
                monthField.style.display = 'none';
                monthSelect.required = false;
            }
        }

        // Enhanced event functions
        function editEvent(eventId) {
            // Find the event in all available arrays
            let event = events.find(e => e.id == eventId);
            
            if (!event && <?php echo isset($_SESSION['events']) ? 'true' : 'false'; ?>) {
                // Try to find in session events
                const sessionEvents = <?php echo isset($_SESSION['events']) ? json_encode($_SESSION['events']) : '[]'; ?>;
                event = sessionEvents.find(e => e.id == eventId);
            }
            
            if (event) {
                openEventModal(eventId);
            } else {
                alert('Event not found!');
            }
        }

        function deleteEvent(eventId, eventTitle) {
            // Double-check if event exists before showing confirmation
            let eventExists = events.some(e => e.id == eventId);
            
            if (!eventExists && <?php echo isset($_SESSION['events']) ? 'true' : 'false'; ?>) {
                const sessionEvents = <?php echo isset($_SESSION['events']) ? json_encode($_SESSION['events']) : '[]'; ?>;
                eventExists = sessionEvents.some(e => e.id == eventId);
            }
            
            if (eventExists) {
                openDeleteModal(eventId, eventTitle);
            } else {
                alert('Event not found!');
            }
        }

        function submitEventForm() {
            const form = document.getElementById('eventForm');
            const formData = new FormData(form);
            
            // Enhanced validation
            const eventTitle = formData.get('event_title').trim();
            const eventDate = formData.get('event_date');
            const eventType = formData.get('event_type');
            
            if (!eventTitle || !eventDate || !eventType) {
                alert('Please fill in all required fields.');
                return;
            }
            
            // Validate date is not in the past
            const selectedDate = new Date(eventDate);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (selectedDate < today) {
                if (!confirm('The selected date is in the past. Are you sure you want to create an event for a past date?')) {
                    return;
                }
            }
            
            // Show enhanced loading state
            const submitBtn = document.querySelector('#eventModal .btn-success');
            const originalText = submitBtn.innerHTML;
            const isEdit = formData.get('action') === 'update_event';
            
            submitBtn.innerHTML = isEdit 
                ? '<i class="fas fa-spinner fa-spin"></i> Updating...' 
                : '<i class="fas fa-spinner fa-spin"></i> Saving...';
            submitBtn.disabled = true;
            
            // Submit the form
            form.submit();
        }

        // Enhanced PDF Generation Function
        function generatePDF() {
            const reportSection = document.getElementById('report-section');
            if (!reportSection) {
                alert('No report available to export.');
                return;
            }

            // Show loading indicator
            const originalText = event.target.innerHTML;
            event.target.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating PDF...';
            event.target.disabled = true;

            html2canvas(reportSection, {
                scale: 2,
                useCORS: true,
                logging: false,
                backgroundColor: '#ffffff'
            }).then(canvas => {
                const imgData = canvas.toDataURL('image/png');
                const pdf = new jsPDF('p', 'mm', 'a4');
                const imgWidth = 190;
                const pageHeight = 280;
                const imgHeight = canvas.height * imgWidth / canvas.width;
                let heightLeft = imgHeight;
                let position = 10;

                pdf.addImage(imgData, 'PNG', 10, position, imgWidth, imgHeight);
                heightLeft -= pageHeight;

                while (heightLeft >= 0) {
                    position = heightLeft - imgHeight + 10;
                    pdf.addPage();
                    pdf.addImage(imgData, 'PNG', 10, position, imgWidth, imgHeight);
                    heightLeft -= pageHeight;
                }

                // Get report title for filename
                const reportTitle = document.querySelector('.report-header h3')?.textContent || 'school_report';
                const filename = `${reportTitle.replace(/\s+/g, '_')}_${new Date().toISOString().split('T')[0]}.pdf`;
                
                pdf.save(filename);

                // Restore button
                event.target.innerHTML = originalText;
                event.target.disabled = false;
            }).catch(error => {
                console.error('Error generating PDF:', error);
                alert('Error generating PDF. Please try again.');
                event.target.innerHTML = originalText;
                event.target.disabled = false;
            });
        }

        // Enhanced Print Function
        function printReport() {
            const reportSection = document.getElementById('report-section');
            if (!reportSection) {
                alert('No report available to print.');
                return;
            }

            // Create a print-friendly version
            const printContent = reportSection.innerHTML;
            const originalContent = document.body.innerHTML;
            
            document.body.innerHTML = `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Print Report - School Management System</title>
                    <style>
                        body { 
                            font-family: Arial, sans-serif; 
                            margin: 20px; 
                            line-height: 1.4;
                            color: #333;
                        }
                        .report-section { 
                            border: 1px solid #ddd; 
                            padding: 30px; 
                            border-radius: 8px;
                            max-width: 100%;
                        }
                        .report-header { 
                            text-align: center; 
                            border-bottom: 2px solid #eee; 
                            margin-bottom: 20px;
                            padding-bottom: 20px;
                        }
                        .report-header h3 {
                            color: #2c3e50;
                            font-size: 24px;
                            margin: 0 0 10px 0;
                        }
                        .balance-cards {
                            display: flex;
                            justify-content: space-around;
                            margin: 30px 0;
                            flex-wrap: wrap;
                        }
                        .balance-card {
                            text-align: center;
                            padding: 20px;
                            min-width: 200px;
                            margin: 10px;
                        }
                        .balance-amount {
                            font-size: 24px;
                            font-weight: bold;
                            margin: 10px 0;
                        }
                        .report-actions { display: none; }
                        .btn { display: none; }
                        @media print {
                            body { margin: 0; }
                            .report-section { 
                                border: none; 
                                padding: 20px; 
                                box-shadow: none;
                            }
                            .balance-cards {
                                page-break-inside: avoid;
                            }
                        }
                    </style>
                </head>
                <body>
                    ${printContent}
                    <div style="text-align: center; margin-top: 30px; font-size: 12px; color: #666;">
                        Generated on: ${new Date().toLocaleDateString()} at ${new Date().toLocaleTimeString()}
                    </div>
                </body>
                </html>
            `;

            window.print();
            
            // Restore original content
            document.body.innerHTML = originalContent;
        }

        // Excel Export Function
        function downloadExcel() {
            // This is a simplified version - in a real application, you'd use a library like SheetJS
            const reportData = {
                title: document.querySelector('.report-header h3')?.textContent || 'School Report',
                date: document.querySelector('.report-meta')?.textContent || new Date().toLocaleDateString(),
                balances: {
                    income: '$28,500.00',
                    expenses: '$13,079.25',
                    net: '$15,420.75'
                }
            };

            const csvContent = `Report Title,${reportData.title}
Generated Date,${reportData.date}
,,,
Category,Amount,
Total Income,${reportData.balances.income}
Total Expenses,${reportData.balances.expenses}
Net Balance,${reportData.balances.net}`;

            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `school_report_${new Date().toISOString().split('T')[0]}.csv`;
            a.click();
            window.URL.revokeObjectURL(url);
        }

        // Submit Report Form with Enhanced Functionality
        function submitReportForm() {
            const form = document.getElementById('reportForm');
            const format = document.getElementById('report_format').value;

            if (form.report_type.value && form.report_category.value && form.report_year.value) {
                if (form.report_category.value === 'monthly' && !form.report_month.value) {
                    alert('Please select a month for monthly reports.');
                    return;
                }

                // Show loading state
                const generateBtn = document.querySelector('.modal-footer .btn-success');
                const originalText = generateBtn.innerHTML;
                generateBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';
                generateBtn.disabled = true;

                if (format === 'print') {
                    // Simulate report generation and then print
                    setTimeout(() => {
                        alert('Report generated successfully! Opening print dialog...');
                        closeReportModal();
                        printReport();
                        generateBtn.innerHTML = originalText;
                        generateBtn.disabled = false;
                    }, 1500);
                } else if (format === 'pdf') {
                    // Simulate report generation and then export as PDF
                    setTimeout(() => {
                        alert('Report generated successfully! Downloading PDF...');
                        closeReportModal();
                        generatePDF();
                        generateBtn.innerHTML = originalText;
                        generateBtn.disabled = false;
                    }, 1500);
                } else {
                    // For web view and excel, submit the form normally
                    form.submit();
                }
            } else {
                alert('Please fill in all required fields.');
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const reportModal = document.getElementById('reportModal');
            const eventModal = document.getElementById('eventModal');
            const deleteModal = document.getElementById('deleteModal');
            
            if (event.target === reportModal) closeReportModal();
            if (event.target === eventModal) closeEventModal();
            if (event.target === deleteModal) closeDeleteModal();
        }

        // Auto-hide success messages after 5 seconds
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.display = 'none';
            });
        }, 5000);
    </script>
</body>
</html>