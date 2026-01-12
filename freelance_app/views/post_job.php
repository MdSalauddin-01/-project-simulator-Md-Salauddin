<?php
session_start();
// Security check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Post a Job</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { max-width: 500px; margin: 0 auto; }
        input, textarea, button { width: 100%; margin-bottom: 15px; padding: 10px; }
    </style>
</head>
<body>

    <h2 style="text-align:center;">Post a New Job</h2>
    
    <form action="../controllers/JobController.php" method="POST">
        <label>Job Title</label>
        <input type="text" name="title" required placeholder="e.g., Build a Website">
        
        <label>Budget ($)</label>
        <input type="number" name="budget" required placeholder="100">

        <label>Description</label>
        <textarea name="description" rows="5" required placeholder="Describe the work..."></textarea>

        <button type="submit" name="post_job_btn">Post Job</button>
        <br><br>
        <a href="client_dashboard.php">Back to Dashboard</a>
    </form>

</body>
</html>