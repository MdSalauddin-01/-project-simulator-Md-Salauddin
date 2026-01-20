<?php
class Job {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    //Create a new job
    public function createJob($client_id, $title, $description, $budget) {
        $query = "INSERT INTO jobs (client_id, title, description, budget, status) 
                  VALUES (:client_id, :title, :description, :budget, 'open')";
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':client_id', $client_id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':budget', $budget);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    //Get jobs by a specific client 
    public function getJobsByClient($client_id) {
        $query = "SELECT * FROM jobs WHERE client_id = :client_id ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':client_id', $client_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get ALL open jobs 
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

    // Search open jobs by keyword 
    public function searchOpenJobs($keyword) {
        $query = "SELECT jobs.*, users.username as client_name 
                  FROM jobs 
                  JOIN users ON jobs.client_id = users.id 
                  WHERE jobs.status = 'open' 
                  AND (jobs.title LIKE :keyword OR jobs.description LIKE :keyword)
                  ORDER BY jobs.id DESC";
        
        $stmt = $this->conn->prepare($query);
        $searchTerm = "%" . $keyword . "%";
        $stmt->bindParam(':keyword', $searchTerm);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getJobById($id) {
        $query = "SELECT * FROM jobs WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateJob($id, $title, $description, $budget, $status) {
        $query = "UPDATE jobs SET title = :title, description = :description, budget = :budget, status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':budget', $budget);
        $stmt->bindParam(':status', $status);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>