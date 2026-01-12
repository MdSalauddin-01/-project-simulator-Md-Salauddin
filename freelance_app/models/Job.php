<?php
class Job {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Function to create a new job
    public function createJob($client_id, $title, $description, $budget) {
        $query = "INSERT INTO jobs (client_id, title, description, budget, status) 
                  VALUES (:client_id, :title, :description, :budget, 'open')";
        
        $stmt = $this->conn->prepare($query);

        // Bind parameters
        $stmt->bindParam(':client_id', $client_id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':budget', $budget);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Function to get jobs by a specific client (for Dashboard)
    public function getJobsByClient($client_id) {
        $query = "SELECT * FROM jobs WHERE client_id = :client_id ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':client_id', $client_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Function to get ALL open jobs (for Freelancers)
    public function getAllOpenJobs() {
        $query = "SELECT jobs.*, users.username as client_name 
                  FROM jobs 
                  JOIN users ON jobs.client_id = users.id 
                  WHERE jobs.status = 'open' 
                  ORDER BY jobs.id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>