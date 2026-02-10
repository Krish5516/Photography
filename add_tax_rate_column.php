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

// SQL to add the missing tax_rate column
$sql = "ALTER TABLE `invoices` 
ADD COLUMN IF NOT EXISTS `tax_rate` DECIMAL(5,2) DEFAULT 0 
COMMENT 'Tax rate percentage' 
AFTER `subtotal`;";

// Execute the query
if ($conn->query($sql) === TRUE) {
    echo "Column 'tax_rate' added successfully to the invoices table.\n";
} else {
    echo "Error adding column: " . $conn->error . "\n";
}

// SQL to add discount_type and discount_value columns if they don't exist
$sql2 = "ALTER TABLE `invoices` 
ADD COLUMN IF NOT EXISTS `discount_type` ENUM('percentage', 'fixed') DEFAULT 'fixed' 
COMMENT 'Type of discount applied' 
AFTER `tax_amount`,
ADD COLUMN IF NOT EXISTS `discount_value` DECIMAL(10,2) DEFAULT 0 
COMMENT 'Value of discount applied' 
AFTER `discount_type`;";

// Execute the second query
if ($conn->query($sql2) === TRUE) {
    echo "Columns 'discount_type' and 'discount_value' added successfully to the invoices table.\n";
} else {
    echo "Error adding columns: " . $conn->error . "\n";
}

// Close connection
$conn->close();
?> 