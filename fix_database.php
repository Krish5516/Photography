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

// SQL to add the missing column
$sql = "ALTER TABLE `payments` 
ADD COLUMN `payment_note` TEXT NULL 
COMMENT 'Notes about the payment' 
AFTER `payment_method`;";

// Execute the query
if ($conn->query($sql) === TRUE) {
    echo "Column 'payment_note' added successfully to the payments table.";
} else {
    echo "Error adding column: " . $conn->error;
}

// Close connection
$conn->close();

// Database fix script - run this directly to fix the tasks table
// Load CodeIgniter environment
include_once('./index.php');

// Get CI instance
$CI =& get_instance();

echo "Starting database fix...\n";

try {
    // Check if column exists
    $query = $CI->db->query("SELECT COUNT(*) as column_exists FROM information_schema.columns 
                            WHERE table_schema = DATABASE() 
                            AND table_name = 'tasks' 
                            AND column_name = 'assigned_by'");
    
    $result = $query->row();
    
    if ($result && $result->column_exists == 0) {
        // Column doesn't exist, add it
        echo "Adding assigned_by column to tasks table...\n";
        $CI->db->query("ALTER TABLE tasks ADD COLUMN assigned_by INT NULL AFTER created_by");
        
        // Add foreign key constraint
        $CI->db->query("ALTER TABLE tasks 
                       ADD CONSTRAINT fk_tasks_assigned_by 
                       FOREIGN KEY (assigned_by) 
                       REFERENCES employees(id) 
                       ON DELETE SET NULL");
        
        // Set assigned_by equal to created_by for existing records
        $CI->db->query("UPDATE tasks SET assigned_by = created_by");
        
        echo "Column added successfully and initialized with created_by values.\n";
    } else {
        echo "Column 'assigned_by' already exists in the tasks table.\n";
    }
    
    echo "Database fix completed successfully.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?> 