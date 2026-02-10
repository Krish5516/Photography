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

// SQL to add missing columns (if they don't exist)
$sql = "
SHOW COLUMNS FROM `clients` LIKE 'city';
";

$result = $conn->query($sql);
if ($result->num_rows == 0) {
    // City column doesn't exist, add the columns
    $sql = "
    ALTER TABLE `clients` 
    ADD COLUMN `city` VARCHAR(100) NULL DEFAULT NULL AFTER `address`,
    ADD COLUMN `state` VARCHAR(100) NULL DEFAULT NULL AFTER `city`,
    ADD COLUMN `zip` VARCHAR(20) NULL DEFAULT NULL AFTER `state`,
    ADD COLUMN `country` VARCHAR(100) NULL DEFAULT NULL AFTER `zip`;
    ";
    
    if ($conn->multi_query($sql) === TRUE) {
        echo "Columns added successfully";
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Columns already exist";
}

// Close connection
$conn->close();
?> 