<?php
session_start();
include_once '../config/db.php';
include_once '../models/Job.php';
include_once '../models/Application.php';

// Security Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'freelancer') {
    header("Location: login.php");
    exit;
}

$jobModel = new Job($conn);
$appModel = new Application($conn);

// 1. Get Open Jobs
$jobs = $jobModel->getAllOpenJobs();

// 2. Get My Applications
$myApps = $appModel->getApplicationsByFreelancer($_SESSION['user_id']);

// 3. Create a simple list of Job IDs I have applied to (e.g., [1, 5, 8])
$appliedJobIds = [];
foreach ($myApps as $app) {
    $appliedJobIds[] = $app['job_id'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Freelancer Dashboard</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .nav { background: #eee; padding: 10px; margin-bottom: 20px; }
        .section { margin-bottom: 40px; border-bottom: 2px solid #ddd; padding-bottom: 20px; }
        .job-card { border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; background: #fafafa; }
        .status-box { border: 1px solid #aaa; padding: 10px; margin-bottom: 5px; background: #fff; }
        
        .btn-apply { background: #007bff; color: white; padding: 8px 15px; text-decoration: none; border: none; cursor: pointer; }
        
        /* New Style for Disabled Button */
        .btn-disabled { background: #6c757d; color: white; padding: 8px 15px; border: none; cursor: not-allowed; }
    </style>
</head>
<body>
    <div class="nav">
        <strong>Freelancer Panel</strong> | 
        Welcome, <?php echo $_SESSION['username']; ?> | 
        <a href="../controllers/Logout.php">Logout</a>
    </div>

    <?php if(isset($_GET['msg']) && $_GET['msg'] == 'Applied'): ?>
        <p style="color: green;"><strong>Success! You have applied for the job.</strong></p>
    <?php endif; ?>

    <div class="section">
        <h2>My Application Status</h2>
        <?php if (count($myApps) > 0): ?>
            <?php foreach ($myApps as $app): ?>
                <div class="status-box">
                    <strong>Job:</strong> <?php echo htmlspecialchars($app['title']); ?> | 
                    <strong>Status:</strong> 
                    <?php 
                        if($app['app_status'] == 'accepted') {
                            echo "<span style='color:green; font-weight:bold;'>HIRED!</span>";
                        } elseif ($app['app_status'] == 'rejected') {
                            echo "<span style='color:red;'>Rejected</span>";
                        } else {
                            echo "<span style='color:orange;'>Pending</span>";
                        }
                    ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>You haven't applied to any jobs yet.</p>
        <?php endif; ?>
    </div>

    <div class="section">
        <input type="text" id="searchBox" placeholder="Search jobs by title..." style="width: 100%; padding: 10px; font-size: 16px;">
    </div>

    <div class="section">
        <h2>Available Jobs</h2>
        <div id="jobList">
            <?php if (count($jobs) > 0): ?>
                <?php foreach ($jobs as $job): ?>
                    <div class="job-card">
                        <h3><?php echo htmlspecialchars($job['title']); ?></h3>
                        <p><strong>Client:</strong> <?php echo htmlspecialchars($job['client_name']); ?> | <strong>Budget:</strong> $<?php echo $job['budget']; ?></p>
                        <p><?php echo htmlspecialchars($job['description']); ?></p>
                        
                        <?php if (in_array($job['id'], $appliedJobIds)): ?>
                            <button class="btn-disabled" disabled>Already Applied</button>
                        <?php else: ?>
                            <form action="../controllers/ApplicationController.php" method="POST">
                                <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
                                <button type="submit" name="apply_btn" class="btn-apply">Apply Now</button>
                            </form>
                        <?php endif; ?>

                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No jobs available right now.</p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Pass the PHP list of applied IDs to Javascript
        const appliedJobIds = <?php echo json_encode($appliedJobIds); ?>;

        document.getElementById('searchBox').addEventListener('keyup', function() {
            let query = this.value;

            fetch('../controllers/SearchJob.php?q=' + query)
            .then(response => response.json())
            .then(data => {
                let output = '';
                if(data.length > 0) {
                    data.forEach(job => {
                        
                        // JS CHECK: If job ID is in the list, disable button
                        let actionButton = '';
                        // Note: appliedJobIds contains strings or ints, we force comparison to work
                        if (appliedJobIds.includes(job.id) || appliedJobIds.includes(String(job.id))) {
                             actionButton = `<button class="btn-disabled" disabled>Already Applied</button>`;
                        } else {
                             actionButton = `
                                <form action="../controllers/ApplicationController.php" method="POST">
                                    <input type="hidden" name="job_id" value="${job.id}">
                                    <button type="submit" name="apply_btn" class="btn-apply">Apply Now</button>
                                </form>
                             `;
                        }

                        output += `
                            <div class="job-card">
                                <h3>${job.title}</h3>
                                <p><strong>Client:</strong> ${job.client_name} | <strong>Budget:</strong> $${job.budget}</p>
                                <p>${job.description}</p>
                                ${actionButton}
                            </div>
                        `;
                    });
                } else {
                    output = '<p>No jobs found.</p>';
                }
                document.getElementById('jobList').innerHTML = output;
            })
            .catch(error => console.error('Error:', error));
        });
    </script>

</body>
</html>