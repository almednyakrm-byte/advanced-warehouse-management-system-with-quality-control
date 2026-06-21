<?php
// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array('status' => 'logged_in', 'user_id' => $user_id, 'username' => $username);
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register or login
if (isset($_POST['action'])) {
    // Check if the action is login or register
    if ($_POST['action'] == 'login') {
        // Login functionality
        $username = $_POST['username'];
        $password = $_POST['password'];
        
        // Check if the input fields are not empty
        if (empty($username) || empty($password)) {
            $response = array('status' => 'error', 'message' => 'Please fill in all fields');
            echo json_encode($response);
            exit;
        }
        
        // Prepare the SQL query to select the user from the database
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        // Check if the user exists in the database
        if ($result->num_rows == 1) {
            // Get the user's details from the database
            $user = $result->fetch_assoc();
            
            // Check if the password is correct
            if (password_verify($password, $user['password'])) {
                // If the password is correct, log the user in and return a JSON response
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $response = array('status' => 'logged_in', 'user_id' => $user['id'], 'username' => $user['username']);
                echo json_encode($response);
                exit;
            } else {
                // If the password is incorrect, return an error message
                $response = array('status' => 'error', 'message' => 'Incorrect password');
                echo json_encode($response);
                exit;
            }
        } else {
            // If the user does not exist, return an error message
            $response = array('status' => 'error', 'message' => 'User not found');
            echo json_encode($response);
            exit;
        }
    } elseif ($_POST['action'] == 'register') {
        // Register functionality
        $username = $_POST['username'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Check if the input fields are not empty
        if (empty($username) || empty($password) || empty($confirm_password)) {
            $response = array('status' => 'error', 'message' => 'Please fill in all fields');
            echo json_encode($response);
            exit;
        }
        
        // Check if the password and confirm password match
        if ($password !== $confirm_password) {
            $response = array('status' => 'error', 'message' => 'Passwords do not match');
            echo json_encode($response);
            exit;
        }
        
        // Hash the password using password_hash()
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Prepare the SQL query to insert the new user into the database
        $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hashed_password);
        $stmt->execute();
        
        // Check if the user was inserted successfully
        if ($stmt->affected_rows == 1) {
            // If the user was inserted successfully, log them in and return a JSON response
            $_SESSION['user_id'] = $conn->insert_id;
            $_SESSION['username'] = $username;
            $response = array('status' => 'logged_in', 'user_id' => $conn->insert_id, 'username' => $username);
            echo json_encode($response);
            exit;
        } else {
            // If the user was not inserted successfully, return an error message
            $response = array('status' => 'error', 'message' => 'Failed to register user');
            echo json_encode($response);
            exit;
        }
    }
}

// Logout functionality
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    $response = array('status' => 'logged_out');
    echo json_encode($response);
    exit;
}


This code handles user registration, login, logout, and checking the current session user status. It uses prepared statements to prevent SQL injection and password_hash() to securely store passwords. It also checks input fields securely and returns JSON responses for AJAX calls.