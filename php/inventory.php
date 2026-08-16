<?php
/**
 * Inventory Management Module
 * Handles CRUD operations for food inventory
 */

require_once 'config/database.php';
require_login();

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle Add Item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_item') {
    $item_name = sanitize_input($_POST['item_name'] ?? '');
    $category = sanitize_input($_POST['category'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);
    $unit = sanitize_input($_POST['unit'] ?? '');
    $purchase_date = sanitize_input($_POST['purchase_date'] ?? '');
    $expiration_date = sanitize_input($_POST['expiration_date'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');

    if (empty($item_name) || empty($category) || empty($quantity) || empty($unit) || empty($purchase_date) || empty($expiration_date)) {
        $error = 'All required fields must be filled!';
    } else {
        $query = "INSERT INTO inventory (user_id, item_name, category, quantity, unit, purchase_date, expiration_date, description) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("issiisss", $user_id, $item_name, $category, $quantity, $unit, $purchase_date, $expiration_date, $description);

        if ($stmt->execute()) {
            $success = 'Item added successfully!';
            
            // Log activity
            $log_query = "INSERT INTO activity_log (user_id, action, description) VALUES (?, ?, ?)";
            $log_stmt = $conn->prepare($log_query);
            $action = "Add Inventory";
            $log_description = "Added item: " . $item_name;
            $log_stmt->bind_param("iss", $user_id, $action, $log_description);
            $log_stmt->execute();
        } else {
            $error = 'Failed to add item!';
        }
    }
}

// Handle Update Item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_item') {
    $item_id = intval($_POST['item_id'] ?? 0);
    $item_name = sanitize_input($_POST['item_name'] ?? '');
    $category = sanitize_input($_POST['category'] ?? '');
    $quantity = intval($_POST['quantity'] ?? 0);
    $unit = sanitize_input($_POST['unit'] ?? '');
    $expiration_date = sanitize_input($_POST['expiration_date'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');

    if ($item_id > 0 && !empty($item_name)) {
        $query = "UPDATE inventory SET item_name = ?, category = ?, quantity = ?, unit = ?, expiration_date = ?, description = ? 
                 WHERE item_id = ? AND user_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssissii", $item_name, $category, $quantity, $unit, $expiration_date, $description, $item_id, $user_id);

        if ($stmt->execute()) {
            $success = 'Item updated successfully!';
            
            // Log activity
            $log_query = "INSERT INTO activity_log (user_id, action, description) VALUES (?, ?, ?)";
            $log_stmt = $conn->prepare($log_query);
            $action = "Update Inventory";
            $log_description = "Updated item: " . $item_name;
            $log_stmt->bind_param("iss", $user_id, $action, $log_description);
            $log_stmt->execute();
        } else {
            $error = 'Failed to update item!';
        }
    }
}

// Handle Delete Item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete_item') {
    $item_id = intval($_POST['item_id'] ?? 0);

    if ($item_id > 0) {
        $query = "DELETE FROM inventory WHERE item_id = ? AND user_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $item_id, $user_id);

        if ($stmt->execute()) {
            $success = 'Item deleted successfully!';
            
            // Log activity
            $log_query = "INSERT INTO activity_log (user_id, action, description) VALUES (?, ?, ?)";
            $log_stmt = $conn->prepare($log_query);
            $action = "Delete Inventory";
            $log_description = "Deleted item ID: " . $item_id;
            $log_stmt->bind_param("iss", $user_id, $action, $log_description);
            $log_stmt->execute();
        } else {
            $error = 'Failed to delete item!';
        }
    }
}

// Fetch user inventory
function get_user_inventory($user_id, $conn) {
    $query = "SELECT * FROM inventory WHERE user_id = ? ORDER BY expiration_date ASC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

// Check expired items
function get_expired_items_count($user_id, $conn) {
    $today = date('Y-m-d');
    $query = "SELECT COUNT(*) as count FROM inventory WHERE user_id = ? AND expiration_date < ? AND status = 'available'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("is", $user_id, $today);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    return $row['count'];
}

// Get alerts for expiring items (within 7 days)
function get_expiring_soon_items($user_id, $conn) {
    $today = date('Y-m-d');
    $seven_days = date('Y-m-d', strtotime('+7 days'));
    $query = "SELECT item_name, expiration_date FROM inventory 
             WHERE user_id = ? AND expiration_date BETWEEN ? AND ? AND status = 'available'
             ORDER BY expiration_date ASC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("iss", $user_id, $today, $seven_days);
    $stmt->execute();
    return $stmt->get_result();
}

// Get item details
function get_item_details($item_id, $user_id, $conn) {
    $query = "SELECT * FROM inventory WHERE item_id = ? AND user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $item_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    return null;
}

?>
