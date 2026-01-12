<?php
session_start();
include_once '../config/db.php';
include_once '../models/User.php';

// Security Check: Admin only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../views/login.php");
    exit;
}

// Handle User Deletion
if (isset($_POST['delete_user_btn'])) {
    
    $userModel = new User($conn);
    $id = $_POST['user_id'];

    if ($userModel->deleteUser($id)) {
        header("Location: ../views/admin_users.php?msg=UserDeleted");
    } else {
        echo "Failed to delete user.";
    }
}
?>