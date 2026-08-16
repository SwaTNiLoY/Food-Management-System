<?php
/**
 * Community Sharing Module
 * Handles food sharing and requests
 */

require_once 'config/database.php';
require_login();

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Handle Share Item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'share_item') {
    $item_id = intval($_POST['item_id'] ?? 0);
    $title = sanitize_input($_POST['title'] ?? '');
    $description = sanitize_input($_POST['description'] ?? '');
    $available_quantity = intval($_POST['available_quantity'] ?? 0);
    $location = sanitize_input($_POST['location'] ?? '');
    $contact_phone = sanitize_input($_POST['contact_phone'] ?? '');

    // Verify item belongs to user
    $item_query = "SELECT quantity FROM inventory WHERE item_id = ? AND user_id = ?";
    $item_stmt = $conn->prepare($item_query);
    $item_stmt->bind_param("ii", $item_id, $user_id);
    $item_stmt->execute();
    $item_result = $item_stmt->get_result();

    if ($item_result->num_rows > 0) {
        $item = $item_result->fetch_assoc();
        
        if ($available_quantity > 0 && $available_quantity <= $item['quantity']) {
            $query = "INSERT INTO community_sharing (item_id, user_id, title, description, available_quantity, location, contact_phone) 
                     VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("iississ", $item_id, $user_id, $title, $description, $available_quantity, $location, $contact_phone);

            if ($stmt->execute()) {
                $success = 'Item shared successfully with community!';
                
                // Update inventory status
                $update_query = "UPDATE inventory SET status = 'shared' WHERE item_id = ?";
                $update_stmt = $conn->prepare($update_query);
                $update_stmt->bind_param("i", $item_id);
                $update_stmt->execute();

                // Log activity
                $log_query = "INSERT INTO activity_log (user_id, action, description) VALUES (?, ?, ?)";
                $log_stmt = $conn->prepare($log_query);
                $action = "Share Item";
                $log_description = "Shared item ID: " . $item_id;
                $log_stmt->bind_param("iss", $user_id, $action, $log_description);
                $log_stmt->execute();
            } else {
                $error = 'Failed to share item!';
            }
        } else {
            $error = 'Invalid quantity!';
        }
    } else {
        $error = 'Item not found!';
    }
}

// Handle Request for Shared Item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'request_item') {
    $sharing_id = intval($_POST['sharing_id'] ?? 0);
    $quantity_requested = intval($_POST['quantity_requested'] ?? 0);

    // Verify sharing exists and get details
    $share_query = "SELECT available_quantity FROM community_sharing WHERE sharing_id = ? AND user_id != ?";
    $share_stmt = $conn->prepare($share_query);
    $share_stmt->bind_param("ii", $sharing_id, $user_id);
    $share_stmt->execute();
    $share_result = $share_stmt->get_result();

    if ($share_result->num_rows > 0) {
        $share = $share_result->fetch_assoc();
        
        if ($quantity_requested > 0 && $quantity_requested <= $share['available_quantity']) {
            $query = "INSERT INTO sharing_requests (sharing_id, requester_id, quantity_requested) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("iii", $sharing_id, $user_id, $quantity_requested);

            if ($stmt->execute()) {
                $success = 'Request submitted successfully!';
                
                // Log activity
                $log_query = "INSERT INTO activity_log (user_id, action, description) VALUES (?, ?, ?)";
                $log_stmt = $conn->prepare($log_query);
                $action = "Request Item";
                $log_description = "Requested shared item ID: " . $sharing_id;
                $log_stmt->bind_param("iss", $user_id, $action, $log_description);
                $log_stmt->execute();
            } else {
                $error = 'Failed to submit request!';
            }
        } else {
            $error = 'Invalid quantity!';
        }
    } else {
        $error = 'Sharing not found!';
    }
}

// Handle Approve Request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'approve_request') {
    $request_id = intval($_POST['request_id'] ?? 0);

    // Verify request belongs to user's sharing
    $request_query = "SELECT sr.*, cs.user_id, cs.available_quantity FROM sharing_requests sr 
                     JOIN community_sharing cs ON sr.sharing_id = cs.sharing_id 
                     WHERE sr.request_id = ? AND cs.user_id = ?";
    $request_stmt = $conn->prepare($request_query);
    $request_stmt->bind_param("ii", $request_id, $user_id);
    $request_stmt->execute();
    $request_result = $request_stmt->get_result();

    if ($request_result->num_rows > 0) {
        $request = $request_result->fetch_assoc();
        
        $query = "UPDATE sharing_requests SET status = 'approved', approved_at = NOW() WHERE request_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $request_id);

        if ($stmt->execute()) {
            $success = 'Request approved!';
        } else {
            $error = 'Failed to approve request!';
        }
    }
}

// Handle Reject Request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'reject_request') {
    $request_id = intval($_POST['request_id'] ?? 0);

    $query = "UPDATE sharing_requests SET status = 'rejected' WHERE request_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $request_id);

    if ($stmt->execute()) {
        $success = 'Request rejected!';
    } else {
        $error = 'Failed to reject request!';
    }
}

// Get all available shared items
function get_available_shared_items($conn, $current_user_id) {
    $query = "SELECT cs.*, u.full_name, u.city, i.item_name, i.category, i.expiration_date 
             FROM community_sharing cs 
             JOIN users u ON cs.user_id = u.user_id 
             JOIN inventory i ON cs.item_id = i.item_id 
             WHERE cs.is_available = TRUE AND cs.user_id != ? 
             AND i.expiration_date >= CURDATE()
             ORDER BY cs.created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $current_user_id);
    $stmt->execute();
    return $stmt->get_result();
}

// Get user's shared items
function get_user_shared_items($user_id, $conn) {
    $query = "SELECT cs.*, i.item_name, i.category 
             FROM community_sharing cs 
             JOIN inventory i ON cs.item_id = i.item_id 
             WHERE cs.user_id = ? 
             ORDER BY cs.created_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

// Get requests for user's shared items
function get_user_requests($user_id, $conn) {
    $query = "SELECT sr.*, u.full_name, u.email, u.phone, cs.title, i.item_name 
             FROM sharing_requests sr 
             JOIN users u ON sr.requester_id = u.user_id 
             JOIN community_sharing cs ON sr.sharing_id = cs.sharing_id 
             JOIN inventory i ON cs.item_id = i.item_id 
             WHERE cs.user_id = ? 
             ORDER BY sr.requested_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

// Get user's requests
function get_user_item_requests($user_id, $conn) {
    $query = "SELECT sr.*, cs.title, u.full_name, i.item_name 
             FROM sharing_requests sr 
             JOIN community_sharing cs ON sr.sharing_id = cs.sharing_id 
             JOIN users u ON cs.user_id = u.user_id 
             JOIN inventory i ON cs.item_id = i.item_id 
             WHERE sr.requester_id = ? 
             ORDER BY sr.requested_at DESC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result();
}

?>
