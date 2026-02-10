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

// Query to show the table structure
$sql = "DESCRIBE payments";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "Columns in payments table:\n";
    
    $has_payment_note = false;
    $has_notes = false;
    
    while($row = $result->fetch_assoc()) {
        echo "- " . $row["Field"] . " (" . $row["Type"] . ")\n";
        
        if ($row["Field"] == "payment_note") {
            $has_payment_note = true;
        }
        
        if ($row["Field"] == "notes") {
            $has_notes = true;
        }
    }
    
    echo "\nColumn check:\n";
    echo "- payment_note column exists: " . ($has_payment_note ? "YES" : "NO") . "\n";
    echo "- notes column exists: " . ($has_notes ? "YES" : "NO") . "\n";
    
} else {
    echo "No results found";
}

// Close connection
$conn->close();
?> 