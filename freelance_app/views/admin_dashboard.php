<?php
session_start();

// Security: Check if user is logged in AND is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: sans-serif; padding: 20px; text-align: center; }
        .menu { margin-top: 50px; }
        .btn { display: inline-block; padding: 15px 30px; margin: 10px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; font-size: 18px; }
        .btn-logout { background: #dc3545; }
    </style>
</head>
<body>
    <h1>Admin Control Panel</h1>
    <p>Welcome, <?php echo $_SESSION['username']; ?>!</p>

    <div class="menu">
        <a href="admin_users.php" class="btn">Manage Users</a>
        
        <a href="register.php" class="btn" style="background: #28a745;">Add New User</a> 
        
        <br><br>
        <a href="../controllers/Logout.php" class="btn btn-logout">Logout</a>
    </div>
</body>
</html>