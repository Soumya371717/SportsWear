<?php
require_once 'config.php';

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

$admin_username = $_SESSION['admin_username'];
$orders = get_all_orders();

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_status'])) {
        $order_id = $_POST['order_id'] ?? '';
        $new_status = $_POST['status'] ?? '';
        
        if (!empty($order_id) && !empty($new_status)) {
            if (update_order_status($order_id, $new_status)) {
                $_SESSION['success_message'] = "Order status updated successfully!";
            } else {
                $_SESSION['error_message'] = "Failed to update order status. Order not found.";
            }
        } else {
            $_SESSION['error_message'] = "Invalid order data.";
        }
    }
    
    // Handle order deletion
    if (isset($_POST['delete_order'])) {
        $order_id = $_POST['order_id'] ?? '';
        
        if (!empty($order_id)) {
            if (delete_order($order_id)) {
                $_SESSION['delete_success'] = true;
                $_SESSION['success_message'] = "Order #" . $order_id . " deleted successfully!";
            } else {
                $_SESSION['error_message'] = "Failed to delete order. Order not found.";
            }
        } else {
            $_SESSION['error_message'] = "Invalid order data.";
        }
    }
    
    // Redirect to prevent form resubmission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Get messages from session
$success_message = $_SESSION['success_message'] ?? '';
$error_message = $_SESSION['error_message'] ?? '';
$delete_success = $_SESSION['delete_success'] ?? false;

// Clear session messages
unset($_SESSION['success_message']);
unset($_SESSION['error_message']);
unset($_SESSION['delete_success']);

// Calculate statistics
$total_orders = count($orders);
$pending_orders = 0;
$confirmed_orders = 0;
$completed_orders = 0;
$cancelled_orders = 0;
$total_revenue = 0;

foreach ($orders as $order) {
    switch ($order['status']) {
        case 'pending':
            $pending_orders++;
            break;
        case 'confirmed':
            $confirmed_orders++;
            break;
        case 'completed':
            $completed_orders++;
            $total_revenue += $order['total'];
            break;
        case 'cancelled':
            $cancelled_orders++;
            break;
        default:
            $pending_orders++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SportsWear</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #FF6B35;
            --secondary: #00A8E8;
            --accent: #FFD166;
            --dark: #1A1A2E;
            --light: #F8F9FA;
            --success: #06D6A0;
            --flash: #EF476F;
            --warning: #FFC107;
            --danger: #DC3545;
            --info: #17A2B8;
        }

        body {
            background: linear-gradient(135deg, #1A1A2E 0%, #16213E 100%);
            color: white;
            line-height: 1.6;
            min-height: 100vh;
        }

        /* User Info Bar */
        .user-info-bar {
            background: linear-gradient(135deg, #1A1A2E 0%, #16213E 100%);
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 101;
        }

        .user-info-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .user-details {
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.15);
            padding: 8px 15px;
            border-radius: 20px;
            backdrop-filter: blur(5px);
        }

        .logout-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 8px 20px;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        header {
            background: rgba(26, 26, 46, 0.9);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            color: var(--accent);
            font-size: 32px;
            text-shadow: 0 0 10px rgba(255, 209, 102, 0.5);
        }

        .logo h1 {
            font-size: 28px;
            color: white;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .logo span {
            color: var(--secondary);
            text-shadow: 0 0 10px rgba(0, 168, 232, 0.5);
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 25px;
        }

        nav a {
            text-decoration: none;
            color: white;
            font-weight: 600;
            transition: all 0.3s;
            padding: 8px 0;
            position: relative;
        }

        nav a:hover {
            color: var(--accent);
        }

        nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: var(--accent);
            transition: width 0.3s;
            border-radius: 3px;
        }

        nav a:hover::after {
            width: 100%;
        }

        .header-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 30px;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(0, 168, 232, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 168, 232, 0.4);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, #04B582 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(6, 214, 160, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(6, 214, 160, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--flash) 0%, #D32F5A 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(239, 71, 111, 0.3);
        }

        .btn-danger:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(239, 71, 111, 0.4);
        }

        .btn-warning {
            background: linear-gradient(135deg, var(--warning) 0%, #E6A800 100%);
            color: #1A1A2E;
            box-shadow: 0 5px 15px rgba(255, 193, 7, 0.3);
        }

        .btn-warning:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 193, 7, 0.4);
        }

        /* Dashboard Stats */
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin: 40px 0;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            position: relative;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 209, 102, 0.3);
        }

        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
            flex-shrink: 0;
        }

        .stat-icon.primary {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
        }

        .stat-icon.success {
            background: linear-gradient(135deg, var(--success) 0%, #04B582 100%);
        }

        .stat-icon.warning {
            background: linear-gradient(135deg, var(--warning) 0%, #E6A800 100%);
        }

        .stat-icon.danger {
            background: linear-gradient(135deg, var(--flash) 0%, #D32F5A 100%);
        }

        .stat-icon.info {
            background: linear-gradient(135deg, var(--info) 0%, #138496 100%);
        }

        .stat-info h3 {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-info .number {
            font-size: 28px;
            font-weight: 700;
            color: white;
        }

        /* Orders Section */
        .orders-section {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            margin-bottom: 50px;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .section-header {
            padding: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-header h2 {
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .refresh-btn {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0, 168, 232, 0.3);
        }

        .refresh-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 168, 232, 0.4);
        }

        .refresh-btn.loading {
            pointer-events: none;
            opacity: 0.7;
        }

        .refresh-btn.loading i {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .orders-table {
            width: 100%;
            border-collapse: collapse;
        }

        .orders-table th,
        .orders-table td {
            padding: 18px 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .orders-table th {
            background: rgba(255, 255, 255, 0.05);
            font-weight: 600;
            color: white;
            position: sticky;
            top: 0;
        }

        .orders-table tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .status-badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
            min-width: 100px;
            text-align: center;
            backdrop-filter: blur(5px);
        }

        .status-pending {
            background: rgba(255, 193, 7, 0.2);
            color: var(--warning);
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .status-confirmed {
            background: rgba(0, 168, 232, 0.2);
            color: var(--secondary);
            border: 1px solid rgba(0, 168, 232, 0.3);
        }

        .status-completed {
            background: rgba(6, 214, 160, 0.2);
            color: var(--success);
            border: 1px solid rgba(6, 214, 160, 0.3);
        }

        .status-cancelled {
            background: rgba(239, 71, 111, 0.2);
            color: var(--flash);
            border: 1px solid rgba(239, 71, 111, 0.3);
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .action-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-weight: 600;
        }

        .delete-btn {
            background: rgba(239, 71, 111, 0.2);
            color: var(--flash);
            border: 1px solid rgba(239, 71, 111, 0.3);
            padding: 8px 12px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .delete-btn:hover {
            background: rgba(239, 71, 111, 0.3);
            transform: scale(1.1);
        }

        .empty-state {
            padding: 60px 40px;
            text-align: center;
            color: rgba(255, 255, 255, 0.5);
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 20px;
            color: rgba(255, 255, 255, 0.2);
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .order-details {
            background: rgba(255, 255, 255, 0.05);
            padding: 20px;
            border-radius: 10px;
            margin-top: 15px;
            border-left: 4px solid var(--primary);
        }

        .order-items {
            margin-top: 15px;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .alert {
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border: 1px solid transparent;
            display: flex;
            align-items: center;
            gap: 15px;
            backdrop-filter: blur(5px);
        }

        .alert-success {
            background: rgba(6, 214, 160, 0.2);
            color: var(--success);
            border-color: rgba(6, 214, 160, 0.3);
        }

        .alert-error {
            background: rgba(239, 71, 111, 0.2);
            color: var(--flash);
            border-color: rgba(239, 71, 111, 0.3);
        }

        .status-form {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        /* Fixed Select Dropdown Styling */
        .status-select {
            padding: 10px 45px 10px 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            background: rgba(26, 26, 46, 0.9);
            cursor: pointer;
            min-width: 140px;
            color: white;
            backdrop-filter: blur(5px);
            font-size: 14px;
            font-weight: 500;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='white'%3e%3cpath d='M7 10l5 5 5-5z'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 16px;
            transition: all 0.3s ease;
        }

        .status-select:hover {
            border-color: rgba(255, 255, 255, 0.3);
            background: rgba(26, 26, 46, 0.95);
        }

        .status-select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(255, 209, 102, 0.2);
            background: rgba(26, 26, 46, 0.95);
        }

        /* Style for dropdown options */
        .status-select option {
            background: #1A1A2E;
            color: white;
            padding: 12px 15px;
            font-size: 14px;
            border: none;
        }

        .status-select option:checked {
            background: var(--primary);
            color: white;
        }

        .status-select option:hover {
            background: var(--secondary);
        }

        /* For Internet Explorer */
        .status-select::-ms-expand {
            display: none;
        }

        /* For Firefox */
        @-moz-document url-prefix() {
            .status-select {
                color: white;
                text-shadow: 0 0 0 white;
            }
            
            .status-select option {
                background: #1A1A2E;
                color: white;
            }
        }

        .action-column {
            min-width: 220px;
        }

        /* Stylish Notification */
        .notification {
            position: fixed;
            top: 120px;
            right: 30px;
            background: linear-gradient(135deg, var(--success), #04B582);
            color: white;
            padding: 20px 25px;
            border-radius: 12px;
            box-shadow: 0 15px 40px rgba(6, 214, 160, 0.3);
            z-index: 10000;
            display: flex;
            align-items: center;
            gap: 15px;
            transform: translateX(400px);
            opacity: 0;
            transition: all 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            max-width: 400px;
            border-left: 5px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px);
        }

        .notification.active {
            transform: translateX(0);
            opacity: 1;
        }

        .notification-icon {
            font-size: 1.8rem;
            background: rgba(255, 255, 255, 0.2);
            padding: 12px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .notification-content {
            flex: 1;
        }

        .notification-content h4 {
            font-size: 1.2rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .notification-content p {
            font-size: 0.95rem;
            opacity: 0.9;
            margin: 0;
        }

        .notification-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            width: 100%;
            border-radius: 0 0 12px 12px;
            overflow: hidden;
        }

        .notification-progress::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background: white;
            animation: progressBar 4s linear forwards;
        }

        @keyframes progressBar {
            from { transform: translateX(-100%); }
            to { transform: translateX(0); }
        }

        .notification-close {
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 5px;
            border-radius: 50%;
            transition: background 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
        }

        .notification-close:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Delete Animation */
        .deleting {
            animation: deleteAnimation 0.5s ease forwards;
        }

        @keyframes deleteAnimation {
            0% {
                transform: translateX(0);
                opacity: 1;
            }
            50% {
                transform: translateX(-20px);
                opacity: 0.7;
            }
            100% {
                transform: translateX(100%);
                opacity: 0;
                height: 0;
                padding: 0;
                margin: 0;
                border: none;
            }
        }

        /* Footer */
        footer {
            background: linear-gradient(135deg, #0F0F1E 0%, #1A1A2E 100%);
            color: white;
            padding: 60px 0 20px;
            margin-top: 50px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            font-size: 1.4rem;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 12px;
            font-weight: 600;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background: linear-gradient(135deg, var(--accent) 0%, var(--flash) 100%);
        }

        .footer-column p {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 12px;
        }

        .footer-column a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-column a:hover {
            color: var(--accent);
            transform: translateX(5px);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.95rem;
        }

        /* Responsive Styles */
        @media (max-width: 1024px) {
            .dashboard-stats {
                grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .header-container {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }

            nav ul {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }

            .dashboard-stats {
                grid-template-columns: 1fr;
            }
            
            .orders-table {
                display: block;
                overflow-x: auto;
            }
            
            .user-info-content {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            
            .orders-table th,
            .orders-table td {
                padding: 12px 8px;
                font-size: 14px;
            }
            
            .action-buttons {
                flex-direction: column;
                gap: 8px;
            }
            
            .status-form {
                flex-direction: column;
                gap: 8px;
            }

            .notification {
                right: 15px;
                left: 15px;
                max-width: none;
            }

            .section-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .refresh-btn {
                align-self: flex-end;
            }
        }

        @media (max-width: 576px) {
            .stat-card {
                padding: 20px;
            }
            
            .stat-icon {
                width: 60px;
                height: 60px;
                font-size: 24px;
            }
            
            .stat-info .number {
                font-size: 24px;
            }
            
            .notification {
                padding: 15px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- User Info Bar -->
    <div class="user-info-bar">
        <div class="user-info-content">
            <div class="user-details">
                <div class="info-item">
                    <i class="fas fa-user-shield"></i>
                    <span>Admin: <?php echo htmlspecialchars($admin_username); ?></span>
                </div>
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <span>Session: <span id="sessionTimer">0</span>s</span>
                </div>
            </div>
            <a href="admin_logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <!-- Header -->
    <header>
        <div class="container header-container">
            <div class="logo">
                <i class="fas fa-dumbbell"></i>
                <h1>Sports<span>Wear</span> Admin</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="dashboard.php"><i class="fas fa-home"></i> View Site</a></li>
                    <li><a href="#"><i class="fas fa-chart-bar"></i> Analytics</a></li>
                    <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
                </ul>
            </nav>
            <div class="header-actions">
                <button class="btn btn-primary" onclick="refreshPage()">
                    <i class="fas fa-sync-alt"></i> Refresh Data
                </button>
            </div>
        </div>
    </header>

    <div class="container">
        <?php if (!empty($success_message) && !$delete_success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>

        <!-- Stylish Delete Notification -->
        <?php if ($delete_success && !empty($success_message)): ?>
        <div class="notification active" id="deleteNotification">
            <div class="notification-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="notification-content">
                <h4>Success!</h4>
                <p><?php echo htmlspecialchars($success_message); ?></p>
            </div>
            <button class="notification-close" onclick="closeNotification()">
                <i class="fas fa-times"></i>
            </button>
            <div class="notification-progress"></div>
        </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-icon primary">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Orders</h3>
                    <div class="number"><?php echo $total_orders; ?></div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>Pending Orders</h3>
                    <div class="number"><?php echo $pending_orders; ?></div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon info">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>Confirmed Orders</h3>
                    <div class="number"><?php echo $confirmed_orders; ?></div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon success">
                    <i class="fas fa-check-double"></i>
                </div>
                <div class="stat-info">
                    <h3>Completed Orders</h3>
                    <div class="number"><?php echo $completed_orders; ?></div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon danger">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>Cancelled Orders</h3>
                    <div class="number"><?php echo $cancelled_orders; ?></div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon primary">
                    <i class="fas fa-rupee-sign"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Revenue</h3>
                    <div class="number">₹<?php echo number_format($total_revenue, 2); ?></div>
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="orders-section">
            <div class="section-header">
                <h2><i class="fas fa-list-alt"></i> Customer Orders (<?php echo $total_orders; ?>)</h2>
                <button class="refresh-btn" id="refreshBtn" onclick="refreshPage()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
            
            <?php if (empty($orders)): ?>
                <div class="empty-state">
                    <i class="fas fa-shopping-cart fa-3x"></i>
                    <h3>No orders yet</h3>
                    <p>Customer orders will appear here once they start placing orders.</p>
                </div>
            <?php else: ?>
                <div style="overflow-x: auto;">
                    <table class="orders-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Email</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Order Time</th>
                                <th>Status</th>
                                <th class="action-column">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_reverse($orders) as $order): ?>
                                <tr id="order-<?php echo $order['order_id'] ?? ''; ?>">
                                    <td><strong><?php echo htmlspecialchars($order['order_id'] ?? 'N/A'); ?></strong></td>
                                    <td><?php echo htmlspecialchars($order['customer_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_email'] ?? 'N/A'); ?></td>
                                    <td>
                                        <button class="btn btn-secondary" onclick="toggleOrderDetails('<?php echo $order['order_id'] ?? ''; ?>')">
                                            <i class="fas fa-eye"></i> View Items (<?php echo count($order['items'] ?? []); ?>)
                                        </button>
                                        <div id="details-<?php echo $order['order_id'] ?? ''; ?>" class="order-details" style="display: none;">
                                            <h4>Order Items:</h4>
                                            <div class="order-items">
                                                <?php if (isset($order['items']) && is_array($order['items'])): ?>
                                                    <?php foreach ($order['items'] as $item): ?>
                                                        <div class="order-item">
                                                            <span><strong><?php echo htmlspecialchars($item['name'] ?? 'Unknown Item'); ?></strong></span>
                                                            <span>Qty: <?php echo $item['quantity'] ?? 0; ?> × ₹<?php echo $item['price'] ?? 0; ?></span>
                                                            <span><strong>₹<?php echo number_format(($item['quantity'] ?? 0) * ($item['price'] ?? 0), 2); ?></strong></span>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <p>No items found in this order.</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td><strong>₹<?php echo number_format($order['total'] ?? 0, 2); ?></strong></td>
                                    <td><?php echo isset($order['order_time']) ? date('M j, Y g:i A', strtotime($order['order_time'])) : 'N/A'; ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $order['status'] ?? 'pending'; ?>">
                                            <?php echo ucfirst($order['status'] ?? 'pending'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <form method="POST" class="status-form">
                                                <input type="hidden" name="order_id" value="<?php echo $order['order_id'] ?? ''; ?>">
                                                <select name="status" class="status-select" onchange="this.form.submit()">
                                                    <option value="pending" <?php echo ($order['status'] ?? '') === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="confirmed" <?php echo ($order['status'] ?? '') === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                    <option value="completed" <?php echo ($order['status'] ?? '') === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                    <option value="cancelled" <?php echo ($order['status'] ?? '') === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                                <input type="hidden" name="update_status" value="1">
                                            </form>
                                            
                                            <?php if (($order['status'] ?? '') === 'completed' || ($order['status'] ?? '') === 'cancelled'): ?>
                                                <form method="POST" class="delete-form" onsubmit="handleDelete(event, '<?php echo $order['order_id'] ?? ''; ?>')">
                                                    <input type="hidden" name="order_id" value="<?php echo $order['order_id'] ?? ''; ?>">
                                                    <input type="hidden" name="delete_order" value="1">
                                                    <button type="submit" class="delete-btn" title="Delete Order">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>SportsWear Admin</h3>
                    <p>Complete admin panel for managing SportsWear orders and inventory.</p>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="dashboard.php"><i class="fas fa-chevron-right"></i> View Site</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Analytics</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Settings</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Admin Info</h3>
                    <ul>
                        <li><a href="#"><i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($admin_username); ?></a></li>
                        <li><a href="admin_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 SportsWear Admin Panel. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Session timer
        const loginTime = <?php echo time(); ?>;
        function updateTimer() {
            const now = Math.floor(Date.now() / 1000);
            const duration = now - loginTime;
            document.getElementById('sessionTimer').textContent = duration;
        }
        setInterval(updateTimer, 1000);
        updateTimer();

        function toggleOrderDetails(orderId) {
            const detailsElement = document.getElementById('details-' + orderId);
            if (detailsElement.style.display === 'none') {
                detailsElement.style.display = 'block';
            } else {
                detailsElement.style.display = 'none';
            }
        }
        
        function handleDelete(event, orderId) {
            event.preventDefault();
            
            // Add deleting animation to the row
            const row = document.getElementById('order-' + orderId);
            if (row) {
                row.classList.add('deleting');
            }
            
            // Submit the form after a short delay to show animation
            setTimeout(() => {
                event.target.closest('form').submit();
            }, 500);
        }
        
        function refreshPage() {
            const refreshBtn = document.getElementById('refreshBtn');
            
            // Add loading animation
            refreshBtn.classList.add('loading');
            
            // Reload the page after a short delay to show loading animation
            setTimeout(() => {
                window.location.reload();
            }, 800);
        }
        
        function closeNotification() {
            const notification = document.getElementById('deleteNotification');
            if (notification) {
                notification.classList.remove('active');
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 500);
            }
        }
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.display = 'none';
            });
        }, 5000);
        
        // Auto-hide notification after 4 seconds
        const notification = document.getElementById('deleteNotification');
        if (notification) {
            setTimeout(() => {
                closeNotification();
            }, 4000);
        }

        // Auto-refresh every 30 seconds to check for new orders
        setInterval(() => {
            console.log('Auto-refreshing to check for new orders...');
            refreshPage();
        }, 30000); // 30 seconds
    </script>
</body>
</html>