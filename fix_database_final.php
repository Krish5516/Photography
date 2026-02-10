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

// SQL to add the missing columns
$sql1 = "ALTER TABLE `payments` 
ADD COLUMN IF NOT EXISTS `payment_note` TEXT NULL 
COMMENT 'Notes about the payment' 
AFTER `payment_method`;";

$sql2 = "ALTER TABLE `payments` 
ADD COLUMN IF NOT EXISTS `notes` TEXT NULL 
COMMENT 'Notes about the payment' 
AFTER `payment_method`;";

$sql3 = "ALTER TABLE `payments`
ADD COLUMN IF NOT EXISTS `created_by` INT NULL
COMMENT 'User who created the payment'
AFTER `created_at`;";

// Execute the queries
if ($conn->query($sql1) === TRUE) {
    echo "Column 'payment_note' added successfully to the payments table.\n";
} else {
    echo "Error adding column payment_note: " . $conn->error . "\n";
}

if ($conn->query($sql2) === TRUE) {
    echo "Column 'notes' added successfully to the payments table.\n";
} else {
    echo "Error adding column notes: " . $conn->error . "\n";
}

if ($conn->query($sql3) === TRUE) {
    echo "Column 'created_by' added successfully to the payments table.\n";
} else {
    echo "Error adding column created_by: " . $conn->error . "\n";
}

// Show the updated table structure
$result = $conn->query("DESCRIBE payments");
echo "\nUpdated structure of payments table:\n";

while($row = $result->fetch_assoc()) {
    echo "- " . $row["Field"] . " (" . $row["Type"] . ")\n";
}

// Close connection
$conn->close();
?> 