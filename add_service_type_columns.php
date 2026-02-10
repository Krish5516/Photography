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

// Function to check if a column exists
function column_exists($conn, $table, $column) {
    $sql = "SHOW COLUMNS FROM `$table` LIKE '$column';";
    $result = $conn->query($sql);
    return $result->num_rows > 0;
}

// Array of columns to check and add if missing
$columns = [
    [
        'name' => 'duration_hours',
        'definition' => 'DECIMAL(5,2) NULL DEFAULT NULL',
        'after' => 'base_price'
    ],
    [
        'name' => 'required_employees',
        'definition' => 'INT(11) NULL DEFAULT 1',
        'after' => 'duration_hours'
    ],
    [
        'name' => 'status',
        'definition' => "ENUM('active', 'inactive') NOT NULL DEFAULT 'active'",
        'after' => NULL  // Add at the end if no specific position
    ]
];

// Check and add each column if needed
foreach ($columns as $column) {
    if (!column_exists($conn, 'service_types', $column['name'])) {
        $sql = "ALTER TABLE `service_types` ADD COLUMN `{$column['name']}` {$column['definition']}";
        
        // Add positioning if specified
        if (!empty($column['after'])) {
            // First check if the 'after' column exists
            if (column_exists($conn, 'service_types', $column['after'])) {
                $sql .= " AFTER `{$column['after']}`";
            }
        }
        
        $sql .= ";";
        
        if ($conn->query($sql) === TRUE) {
            echo "{$column['name']} column added successfully to service_types table.<br>";
        } else {
            echo "Error adding {$column['name']} column: " . $conn->error . "<br>";
        }
    } else {
        echo "{$column['name']} column already exists in service_types table.<br>";
    }
}

// Close connection
$conn->close();
?> 