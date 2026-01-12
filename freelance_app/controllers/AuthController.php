<?php
session_start();
// Include the database connection file
// This gives us access to the $conn variable defined in db.php
include_once '../config/db.php'; 
include_once '../models/User.php';

// Check if the button was clicked
if (isset($_POST['register_btn'])) {
    
    // FIX: We use $conn directly from db.php. 
    // We do NOT need "new Database();"
    $user = new User($conn);

    // Get data from form
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // PHP Validation
    if (empty($username) || empty($email) || empty($password)) {
        echo "All fields are required.";
        exit;
    }

    if ($user->emailExists($email)) {
        echo "Email already registered.";
        exit;
    }

    // Security: Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Create User
    if ($user->register($username, $email, $hashed_password, $role)) {
        // Redirect to login page or show success
        echo "Registration Successful! <a href='../views/login.php'>Login here</a>";
    } else {
        echo "Registration Failed.";
    }
}
// ... existing registration code is above this ...

// LOGIN LOGIC
if (isset($_POST['login_btn'])) {
    
    $userModel = new User($conn);

    $email = $_POST['email'];
    $password = $_POST['password'];

    // 1. Check if user exists
    $user = $userModel->login($email);

    if ($user) {
        // 2. Verify Password (using password_verify for security)
        if (password_verify($password, $user['password'])) {
            
            // 3. Create Session Variables (Auth Criteria)
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // 4. Redirect based on Role
            if ($user['role'] == 'admin') {
                header("Location: ../views/admin_dashboard.php");
            } elseif ($user['role'] == 'client') {
                header("Location: ../views/client_dashboard.php");
            } else {
                header("Location: ../views/freelancer_dashboard.php");
            }
            exit;

        } else {
            echo "Invalid Password.";
        }
    } else {
        echo "No account found with that email.";
    }
}
?>