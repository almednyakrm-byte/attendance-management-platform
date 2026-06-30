<?php
// Start the session to store user data
session_start();

// Import database connection
require_once 'db.php';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    // If user is logged in, return JSON response with user data
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array('status' => 'logged_in', 'user_id' => $user_id, 'username' => $username);
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Handle login request
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if username and password are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Prepare SQL query to select user data
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch();

        // Check if user exists and password is correct
        if ($user && password_verify($password, $user['password'])) {
            // If user exists and password is correct, store user data in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $response = array('status' => 'logged_in', 'user_id' => $user['id'], 'username' => $user['username']);
            header('Content-Type: application/json');
            echo json_encode($response);
        } else {
            // If user does not exist or password is incorrect, return error message
            $response = array('status' => 'error', 'message' => 'Invalid username or password');
            header('Content-Type: application/json');
            echo json_encode($response);
        }
    } else {
        // If username or password is missing, return error message
        $response = array('status' => 'error', 'message' => 'Missing username or password');
        header('Content-Type: application/json');
        echo json_encode($response);
    }
}

// Handle register request
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if username, email, and password are set
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize input fields
        $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
        $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
        $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

        // Check if username and email are unique
        $stmt = $db->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch();

        // If username or email is already taken, return error message
        if ($user) {
            $response = array('status' => 'error', 'message' => 'Username or email already taken');
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }

        // Hash password using password_hash()
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare SQL query to insert new user
        $stmt = $db->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->execute();

        // If user is created successfully, return success message
        $response = array('status' => 'success', 'message' => 'User created successfully');
        header('Content-Type: application/json');
        echo json_encode($response);
    } else {
        // If username, email, or password is missing, return error message
        $response = array('status' => 'error', 'message' => 'Missing username, email, or password');
        header('Content-Type: application/json');
        echo json_encode($response);
    }
}

// Handle logout request
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy session to log out user
    session_destroy();
    $response = array('status' => 'logged_out');
    header('Content-Type: application/json');
    echo json_encode($response);
}

// If no action is specified, return JSON response with session status
$response = array('status' => 'logged_out');
header('Content-Type: application/json');
echo json_encode($response);


This code handles user registration, login, logout, and checks the current session user status. It uses prepared statements to prevent SQL injection and hashes passwords using `password_hash()` for secure password storage. The code also sanitizes input fields using `filter_var()` to prevent XSS attacks.