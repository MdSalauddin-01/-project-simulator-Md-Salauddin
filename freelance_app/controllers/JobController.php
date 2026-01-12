<?php
session_start();
include_once '../config/db.php';
include_once '../models/Job.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit;
}

// HANDLE JOB POSTING
if (isset($_POST['post_job_btn'])) {
    
    $jobModel = new Job($conn);

    $client_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $budget = $_POST['budget'];
    $description = $_POST['description'];

    // Validation
    if (empty($title) || empty($description) || empty($budget)) {
        echo "All fields are required.";
        exit;
    }

    // Insert into DB
    if ($jobModel->createJob($client_id, $title, $description, $budget)) {
        // Success: Go back to dashboard
        header("Location: ../views/client_dashboard.php?msg=JobPosted");
    } else {
        echo "Failed to post job.";
    }
}
?>