<?php
class DataSource {
    private $pdo;

    // Constructor to establish a database connection
    public function __construct($host, $username, $password, $database) {
        try {
            $this->pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }

    // Method to execute SELECT queries
    public function select($sql, $paramType = null, $paramValue = []) {
        $stmt = $this->pdo->prepare($sql);
        
        // Bind parameters if provided
        if ($paramType && !empty($paramValue)) {
            foreach ($paramValue as $key => &$value) {
                $stmt->bindParam($key + 1, $value); // PDO uses 1-based index for bindParam
            }
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); // Return results as an associative array
    }

    // Method to execute INSERT, UPDATE, DELETE queries
    public function execute($sql, $paramType = null, $paramValue = []) {
        $stmt = $this->pdo->prepare($sql);
        
        // Bind parameters if provided
        if ($paramType && !empty($paramValue)) {
            foreach ($paramValue as $key => &$value) {
                $stmt->bindParam($key + 1, $value); // PDO uses 1-based index for bindParam
            }
        }

        return $stmt->execute(); // Execute the statement
    }

    // Method to get the last inserted ID
    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }

    // Method to close the database connection
    public function disconnect() {
        $this->pdo = null; // Close the connection
    }
}
?>