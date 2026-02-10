<?php
// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'photography_db';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL to add the missing terms column
$sql = "ALTER TABLE `invoices` 
ADD COLUMN IF NOT EXISTS `terms` TEXT NULL 
COMMENT 'Invoice terms and conditions' 
AFTER `notes`;";

// Execute the query
if ($conn->query($sql) === TRUE) {
    echo "Column 'terms' added successfully to the invoices table.\n";
} else {
    echo "Error adding column: " . $conn->error . "\n";
}

// Close connection
$conn->close();
?> 