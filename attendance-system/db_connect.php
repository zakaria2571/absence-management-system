<?php
// db_connect.php
// Database connection file using try/catch block

require_once 'config.php';

function getDBConnection() {
    try {
        // Create a new mysqli connection
        $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        // Check connection
        if ($connection->connect_error) {
            throw new Exception('Connection failed: ' . $connection->connect_error);
        }
        
        // Set charset to UTF-8
        $connection->set_charset("utf8mb4");
        
        return $connection;
        
    } catch (Exception $e) {
        // Log error and display user-friendly message
        error_log('Database Connection Error: ' . $e->getMessage());
        die('Database connection failed. Please contact the administrator.');
    }
}

// Get the connection
$conn = getDBConnection();

?>
