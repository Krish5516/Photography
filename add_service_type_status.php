<?php
// Database connection parameters
$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'photography_db';

// Connect to database
$conn = new mysqli($hostname, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL to check if status column exists
$sql = "SHOW COLUMNS FROM `service_types` LIKE 'status';";

$result = $conn->query($sql);
if ($result->num_rows == 0) {
    // Status column doesn't exist, add it
    $sql = "ALTER TABLE `service_types` ADD COLUMN `status` ENUM('active', 'inactive') NOT NULL DEFAULT 'active' AFTER `required_employees`;";
    
    if ($conn->query($sql) === TRUE) {
        echo "Status column added successfully to service_types table.<br>";
        
        // Update existing records to have 'active' status
        $update_sql = "UPDATE `service_types` SET `status` = 'active';";
        if ($conn->query($update_sql) === TRUE) {
            echo "All existing service types set to 'active' status.";
        } else {
            echo "Error updating existing service types: " . $conn->error;
        }
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Status column already exists in service_types table.";
}

// Close connection
$conn->close();
?> 