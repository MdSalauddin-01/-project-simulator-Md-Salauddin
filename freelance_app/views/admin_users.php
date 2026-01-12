<?php
session_start();
include_once '../config/db.php';
include_once '../models/User.php';

// Security Check: Admin only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

$userModel = new User($conn);
$users = $userModel->getAllUsers();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #f4f4f4; }
        .btn-delete { background: red; color: white; border: none; padding: 5px 10px; cursor: pointer; }
        .btn-back { background: #ddd; text-decoration: none; padding: 5px 10px; color: black; }
    </style>
</head>
<body>

    <h2>Manage Users</h2>
    <a href="admin_dashboard.php" class="btn-back">Back to Dashboard</a>
    
    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'UserDeleted'): ?>
        <p style="color: red;">User deleted successfully.</p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo $user['role']; ?></td>
                    <td>
                        <?php if($user['id'] != $_SESSION['user_id']): ?>
                            <form action="../controllers/AdminController.php" method="POST" onsubmit="return confirm('Are you sure?');">
                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                <button type="submit" name="delete_user_btn" class="btn-delete">Delete</button>
                            </form>
                        <?php else: ?>
                            <span>(You)</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>