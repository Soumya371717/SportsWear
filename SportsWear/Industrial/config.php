<?php
// config.php
session_start();

// Define file paths
define('USERS_FILE', 'users.json');
define('LOG_FILE', 'login_attempts.log');
define('ORDERS_FILE', 'orders.json');

// Initialize files if they don't exist
if (!file_exists(USERS_FILE)) {
    file_put_contents(USERS_FILE, json_encode([]));
}

if (!file_exists(LOG_FILE)) {
    file_put_contents(LOG_FILE, "");
}

if (!file_exists(ORDERS_FILE)) {
    file_put_contents(ORDERS_FILE, json_encode([]));
}

// Function to log activities
function log_activity($message) {
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents(LOG_FILE, "[$timestamp] $message\n", FILE_APPEND);
}

// Function to validate email
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to save order
function save_order($order_data) {
    $orders = json_decode(file_get_contents(ORDERS_FILE), true) ?? [];
    $orders[] = $order_data;
    return file_put_contents(ORDERS_FILE, json_encode($orders, JSON_PRETTY_PRINT));
}

// Function to get all orders
function get_all_orders() {
    if (!file_exists(ORDERS_FILE)) {
        return [];
    }
    
    $orders = json_decode(file_get_contents(ORDERS_FILE), true);
    return is_array($orders) ? $orders : [];
}

// Function to update order status
function update_order_status($order_id, $new_status) {
    $orders = get_all_orders();
    $updated = false;
    
    foreach ($orders as &$order) {
        if (isset($order['order_id']) && $order['order_id'] === $order_id) {
            $order['status'] = $new_status;
            $order['updated_at'] = date('Y-m-d H:i:s');
            $updated = true;
            break;
        }
    }
    
    if ($updated) {
        file_put_contents(ORDERS_FILE, json_encode($orders, JSON_PRETTY_PRINT));
        log_activity("Order status updated: $order_id to $new_status");
        return true;
    }
    
    return false;
}
// Function to delete order
function delete_order($order_id) {
    $orders = get_all_orders();
    $new_orders = [];
    $deleted = false;
    
    foreach ($orders as $order) {
        if (isset($order['order_id']) && $order['order_id'] === $order_id) {
            $deleted = true;
            continue; // Skip this order (effectively deleting it)
        }
        $new_orders[] = $order;
    }
    
    if ($deleted) {
        file_put_contents(ORDERS_FILE, json_encode($new_orders, JSON_PRETTY_PRINT));
        log_activity("Order deleted: $order_id");
        return true;
    }
    
    return false;
}
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>