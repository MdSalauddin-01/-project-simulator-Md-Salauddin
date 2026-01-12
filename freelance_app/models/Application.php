<?php
class Application {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Check if user already applied for this job
    public function hasApplied($job_id, $freelancer_id) {
        $query = "SELECT id FROM applications WHERE job_id = :job_id AND freelancer_id = :freelancer_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':job_id', $job_id);
        $stmt->bindParam(':freelancer_id', $freelancer_id);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }

    // Apply for a job
    public function apply($job_id, $freelancer_id) {
        $query = "INSERT INTO applications (job_id, freelancer_id, status) VALUES (:job_id, :freelancer_id, 'pending')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':job_id', $job_id);
        $stmt->bindParam(':freelancer_id', $freelancer_id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
    // Get all applicants for a specific job
    public function getApplicantsByJobId($job_id) {
        // We join with the 'users' table to get the Freelancer's name and email
        $query = "SELECT applications.*, users.username, users.email 
                  FROM applications 
                  JOIN users ON applications.freelancer_id = users.id 
                  WHERE applications.job_id = :job_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':job_id', $job_id);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Update application status (e.g., 'accepted' or 'rejected')
    public function updateStatus($application_id, $status) {
        $query = "UPDATE applications SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $application_id);
        
        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
    // Get all applications for a specific freelancer
    public function getApplicationsByFreelancer($freelancer_id) {
        // ADDED: applications.job_id to the SELECT list
        $query = "SELECT applications.job_id, applications.status as app_status, jobs.title, jobs.budget 
                  FROM applications 
                  JOIN jobs ON applications.job_id = jobs.id 
                  WHERE applications.freelancer_id = :fid 
                  ORDER BY applications.id DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fid', $freelancer_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>