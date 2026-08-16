<?php
/**
 * Authentication Module
 * Handles user registration and login
 */

require_once 'config/database.php';

$error = '';
$success = '';

// Handle Registration
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'register') {
    $username = sanitize_input($_POST['username'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $full_name = sanitize_input($_POST['full_name'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $city = sanitize_input($_POST['city'] ?? '');

    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = 'All required fields must be filled!';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match!';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters!';
    } else {
        // Check if username or email already exists
        $check_query = "SELECT user_id FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = 'Username or email already exists!';
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new user
            $insert_query = "INSERT INTO users (username, email, password, full_name, phone, city) 
                           VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("ssssss", $username, $email, $hashed_password, $full_name, $phone, $city);

            if ($stmt->execute()) {
                $success = 'Registration successful! Please log in.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

// Handle Login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'login') {
    $username = sanitize_input($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Username and password are required!';
    } else {
        $query = "SELECT user_id, username, password, full_name FROM users WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];

                // Log activity
                $log_query = "INSERT INTO activity_log (user_id, action, description) VALUES (?, ?, ?)";
                $log_stmt = $conn->prepare($log_query);
                $action = "Login";
                $description = "User logged in";
                $log_stmt->bind_param("iss", $user['user_id'], $action, $description);
                $log_stmt->execute();

                header("Location: dashboard.php");
                exit();
            } else {
                $error = 'Invalid username or password!';
            }
        } else {
            $error = 'Invalid username or password!';
        }
    }
}

// Handle Logout
if (isset($_GET['logout'])) {
    $user_id = $_SESSION['user_id'] ?? 0;
    if ($user_id > 0) {
        $log_query = "INSERT INTO activity_log (user_id, action, description) VALUES (?, ?, ?)";
        $log_stmt = $conn->prepare($log_query);
        $action = "Logout";
        $description = "User logged out";
        $log_stmt->bind_param("iss", $user_id, $action, $description);
        $log_stmt->execute();
    }
    
    session_destroy();
    header("Location: index.php");
    exit();
}

?>
