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

echo "Starting modification of invoices table...\n";

// First, drop the existing foreign key constraint on booking_id
$dropFKSql = "ALTER TABLE `invoices` 
DROP FOREIGN KEY `invoices_ibfk_1`;";

// Execute the query to drop the foreign key constraint
if ($conn->query($dropFKSql) === TRUE) {
    echo "Foreign key constraint on booking_id dropped successfully.\n";
} else {
    // If there's an error, it might be because the constraint name is different
    echo "Error dropping foreign key: " . $conn->error . "\n";
    echo "Attempting to identify and drop the constraint...\n";
    
    // Get the constraint name
    $constraintSql = "SELECT CONSTRAINT_NAME 
                     FROM information_schema.KEY_COLUMN_USAGE 
                     WHERE TABLE_SCHEMA = '$database' 
                     AND TABLE_NAME = 'invoices' 
                     AND COLUMN_NAME = 'booking_id' 
                     AND REFERENCED_TABLE_NAME = 'bookings';";
    
    $result = $conn->query($constraintSql);
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $constraintName = $row['CONSTRAINT_NAME'];
        
        $dropNamedFKSql = "ALTER TABLE `invoices` DROP FOREIGN KEY `$constraintName`;";
        if ($conn->query($dropNamedFKSql) === TRUE) {
            echo "Foreign key constraint '$constraintName' on booking_id dropped successfully.\n";
        } else {
            echo "Error dropping named foreign key: " . $conn->error . "\n";
            echo "Continuing with modification anyway...\n";
        }
    } else {
        echo "No foreign key constraint found or error querying constraints. Continuing...\n";
    }
}

// Modify the booking_id column to allow NULL values
$modifySql = "ALTER TABLE `invoices` 
MODIFY `booking_id` INT(11) NULL;";

// Execute the query to modify the column
if ($conn->query($modifySql) === TRUE) {
    echo "Column 'booking_id' modified to allow NULL values successfully.\n";
} else {
    echo "Error modifying column: " . $conn->error . "\n";
}

// Add the foreign key constraint back, but with ON DELETE SET NULL
$addFKSql = "ALTER TABLE `invoices` 
ADD CONSTRAINT `invoices_booking_fk` 
FOREIGN KEY (`booking_id`) 
REFERENCES `bookings`(`id`) 
ON DELETE SET NULL;";

// Execute the query to add the foreign key constraint back
if ($conn->query($addFKSql) === TRUE) {
    echo "Foreign key constraint added back with ON DELETE SET NULL successfully.\n";
} else {
    echo "Error adding foreign key: " . $conn->error . "\n";
}

echo "Modification of invoices table completed.\n";

// Close connection
$conn->close();
?> 