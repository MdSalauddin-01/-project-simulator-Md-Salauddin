<?php
session_start();
include_once '../config/db.php';
include_once '../models/Application.php';

// General Check: User must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit;
}

$appModel = new Application($conn);

// ==========================================
// 1. FREELANCER: APPLY FOR JOB
// ==========================================
if (isset($_POST['apply_btn'])) {
    
    // Security: Only Freelancers can apply
    if ($_SESSION['role'] != 'freelancer') {
        echo "Access Denied: Only freelancers can apply.";
        exit;
    }
    
    $job_id = $_POST['job_id'];
    $freelancer_id = $_SESSION['user_id'];

    if ($appModel->hasApplied($job_id, $freelancer_id)) {
        echo "You have already applied. <a href='../views/freelancer_dashboard.php'>Go Back</a>";
        exit;
    }

    if ($appModel->apply($job_id, $freelancer_id)) {
        header("Location: ../views/freelancer_dashboard.php?msg=Applied");
    } else {
        echo "Error applying.";
    }
}

// 2. CLIENT: HIRE (APPROVE) FREELANCER

if (isset($_POST['approve_btn'])) {

    // Security: Only Clients can hire
    if ($_SESSION['role'] != 'client') {
        echo "Access Denied: Only clients can hire.";
        exit;
    }

    $application_id = $_POST['application_id'];
    $job_id = $_POST['job_id'];

    // Update status to 'accepted'
    if ($appModel->updateStatus($application_id, 'accepted')) {
        header("Location: ../views/view_applicants.php?job_id=$job_id&msg=Hired");
    } else {
        echo "Failed to update status.";
    }
}

// 3. CLIENT: REJECT FREELANCER

if (isset($_POST['reject_btn'])) {

    // Security: Only Clients can reject
    if ($_SESSION['role'] != 'client') {
        echo "Access Denied: Only clients can reject.";
        exit;
    }

    $application_id = $_POST['application_id'];
    $job_id = $_POST['job_id'];

    // Update status to 'rejected'
    if ($appModel->updateStatus($application_id, 'rejected')) {
        header("Location: ../views/view_applicants.php?job_id=$job_id&msg=Rejected");
    } else {
        echo "Failed to update status.";
    }
}
?>