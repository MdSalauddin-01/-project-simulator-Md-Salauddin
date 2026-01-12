<?php
session_start();
include_once '../config/db.php';
include_once '../models/Job.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header("Location: login.php");
    exit;
}

// Fetch jobs for this client
$jobModel = new Job($conn);
$myJobs = $jobModel->getJobsByClient($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Client Dashboard</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .nav { background: #eee; padding: 10px; margin-bottom: 20px; }
        .job-card { border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; }
        .btn { background: #28a745; color: white; padding: 10px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="nav">
        <strong>Client Panel</strong> | 
        Welcome, <?php echo $_SESSION['username']; ?> | 
        <a href="../controllers/Logout.php">Logout</a>
    </div>

    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'JobPosted'): ?>
        <p style="color: green;">Job Posted Successfully!</p>
    <?php endif; ?>

    <h1>My Job Postings</h1>
    <a href="post_job.php" class="btn">+ Post New Job</a>
    <br><br>

    <?php if (count($myJobs) > 0): ?>
        <?php foreach ($myJobs as $job): ?>
            <div class="job-card">
                <h3><?php echo htmlspecialchars($job['title']); ?> ($<?php echo $job['budget']; ?>)</h3>
                <p><?php echo htmlspecialchars($job['description']); ?></p>
                <small>Status: <?php echo $job['status']; ?></small>
                <br><br>
                
                <a href="view_applicants.php?job_id=<?php echo $job['id']; ?>" class="btn" style="background:#007bff;">View Applicants</a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>You haven't posted any jobs yet.</p>
    <?php endif; ?>

</body>
</html>