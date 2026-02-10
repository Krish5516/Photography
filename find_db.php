<?php
// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';

// Create connection without database
$conn = new mysqli($host, $username, $password);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get all databases
$sql = "SHOW DATABASES";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "Available databases:\n";
    
    while($row = $result->fetch_assoc()) {
        $db_name = $row["Database"];
        echo "- " . $db_name . "\n";
        
        // Check if this database has a payments table
        $conn->select_db($db_name);
        $check_table = $conn->query("SHOW TABLES LIKE 'payments'");
        
        if ($check_table->num_rows > 0) {
            echo "  [FOUND payments table in this database]\n";
            
            // Check the structure of the payments table
            $structure = $conn->query("DESCRIBE payments");
            echo "  Columns in payments table:\n";
            
            while($col = $structure->fetch_assoc()) {
                echo "  - " . $col["Field"] . " (" . $col["Type"] . ")\n";
            }
            
            echo "\n";
        }
    }
} else {
    echo "No databases found";
}

// Close connection
$conn->close();
?> 