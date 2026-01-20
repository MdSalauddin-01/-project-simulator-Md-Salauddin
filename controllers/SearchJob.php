<?php
include_once '../config/db.php';
include_once '../models/Job.php';

$keyword = isset($_GET['q']) ? $_GET['q'] : '';

$jobModel = new Job($conn);
$jobs = $jobModel->searchOpenJobs($keyword);

header('Content-Type: application/json');
echo json_encode($jobs);
?>