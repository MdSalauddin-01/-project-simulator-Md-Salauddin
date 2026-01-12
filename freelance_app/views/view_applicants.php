<?php
session_start();
include_once '../config/db.php';
include_once '../models/Application.php';

// Security Check: Client only
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header("Location: login.php");
    exit;
}

// Get the Job ID from the URL (e.g., view_applicants.php?job_id=5)
if (!isset($_GET['job_id'])) {
    echo "No job specified.";
    exit;
}

$job_id = $_GET['job_id'];

// Fetch Applicants
$appModel = new Application($conn);
$applicants = $appModel->getApplicantsByJobId($job_id);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Applicants</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #f4f4f4; }
        .btn { padding: 5px 10px; text-decoration: none; background: #eee; border: 1px solid #ccc; }
    </style>
</head>
<body>

    <h2>Applicants for Job ID: <?php echo $job_id; ?></h2>
    <a href="client_dashboard.php" class="btn">Back to Dashboard</a>

    <?php if (count($applicants) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Freelancer Name</th>
                    <th>Email</th>
                    <th>Applied Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($applicants as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td>
                            <?php 
                                if($row['status'] == 'accepted') {
                                    echo "<span style='color:green; font-weight:bold;'>Hired</span>";
                                } elseif($row['status'] == 'rejected') {
                                    echo "<span style='color:red; font-weight:bold;'>Rejected</span>";
                                } else {
                                    echo $row['status'];
                                }
                            ?>
                        </td>
                        <td style="display: flex; gap: 5px;">
                            <?php if ($row['status'] == 'pending'): ?>
                                
                                <form action="../controllers/ApplicationController.php" method="POST">
                                    <input type="hidden" name="application_id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="job_id" value="<?php echo $job_id; ?>">
                                    <button type="submit" name="approve_btn" class="btn" style="background:green; color:white; cursor:pointer;">Hire</button>
                                </form>

                                <form action="../controllers/ApplicationController.php" method="POST">
                                    <input type="hidden" name="application_id" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="job_id" value="<?php echo $job_id; ?>">
                                    <button type="submit" name="reject_btn" class="btn" style="background:red; color:white; cursor:pointer;">Reject</button>
                                </form>

                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No one has applied to this job yet.</p>
    <?php endif; ?>

</body>
</html>