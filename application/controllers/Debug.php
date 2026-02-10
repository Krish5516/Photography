<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Debug extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper('url');
    }
    
    // Test database connection and display employees
    public function index() {
        echo '<h1>Debug Information</h1>';
        
        // Show session data
        echo '<h2>Session Data</h2>';
        echo '<pre>' . print_r($this->session->userdata(), true) . '</pre>';
        
        // Check database connection
        echo '<h2>Database Connection</h2>';
        try {
            if ($this->db->conn_id) {
                echo '<p style="color: green;">Database connection successful!</p>';
                
                // Try to get database version
                $query = $this->db->query("SELECT version() as version");
                $result = $query->row();
                echo '<p>MySQL Version: ' . $result->version . '</p>';
                
                // Check if employees table exists
                $tables = $this->db->list_tables();
                echo '<p>Tables in database:</p>';
                echo '<ul>';
                foreach ($tables as $table) {
                    echo '<li>' . $table . '</li>';
                }
                echo '</ul>';
                
                // Check if employees table exists
                if (in_array('employees', $tables)) {
                    echo '<p style="color: green;">Employees table exists!</p>';
                    
                    // Check employee table structure
                    $fields = $this->db->field_data('employees');
                    echo '<p>Employees table structure:</p>';
                    echo '<ul>';
                    foreach ($fields as $field) {
                        echo '<li>' . $field->name . ' (' . $field->type . ')</li>';
                    }
                    echo '</ul>';
                    
                    // Get users from employees table
                    $query = $this->db->query("SELECT id, name, email, username, password FROM employees");
                    $employees = $query->result();
                    
                    echo '<h2>Employees</h2>';
                    if (count($employees) > 0) {
                        echo '<table border="1" cellpadding="5">';
                        echo '<tr><th>ID</th><th>Name</th><th>Email</th><th>Username</th><th>Password (Hashed)</th></tr>';
                        foreach ($employees as $employee) {
                            echo '<tr>';
                            echo '<td>' . $employee->id . '</td>';
                            echo '<td>' . $employee->name . '</td>';
                            echo '<td>' . $employee->email . '</td>';
                            echo '<td>' . $employee->username . '</td>';
                            echo '<td>' . substr($employee->password, 0, 20) . '...</td>';
                            echo '</tr>';
                        }
                        echo '</table>';
                        
                        echo '<h3>Login Instructions</h3>';
                        echo '<p>Use the following credentials to login:</p>';
                        echo '<ul>';
                        foreach ($employees as $employee) {
                            echo '<li>Username: <strong>' . $employee->username . '</strong></li>';
                        }
                        echo '</ul>';
                        echo '<p>Password: For testing try these common passwords:</p>';
                        echo '<ul>';
                        echo '<li>admin123 (default admin password)</li>';
                        echo '<li>password123</li>';
                        echo '<li>12345678</li>';
                        echo '</ul>';
                        
                    } else {
                        echo '<p style="color: red;">No employees found. You need to initialize admin user.</p>';
                        echo '<p>Visit <a href="' . base_url('index.php?setup=init') . '">Setup Page</a> to create admin user.</p>';
                    }
                } else {
                    echo '<p style="color: red;">Employees table does not exist!</p>';
                    echo '<p>Visit <a href="' . base_url('index.php?setup=init') . '">Setup Page</a> to create necessary tables.</p>';
                }
            } else {
                echo '<p style="color: red;">Database connection failed!</p>';
                echo '<p>Error: ' . $this->db->_error_message() . '</p>';
            }
        } catch (Exception $e) {
            echo '<p style="color: red;">Error: ' . $e->getMessage() . '</p>';
        }
        
        // Test authentication functionality
        echo '<h2>Authentication Test</h2>';
        echo '<p>Try to authenticate with:</p>';
        echo '<form action="' . base_url('debug/test_auth') . '" method="post">';
        echo '<p>Username: <input type="text" name="username" value="admin"></p>';
        echo '<p>Password: <input type="password" name="password" value="admin123"></p>';
        echo '<p><input type="submit" value="Test Authentication"></p>';
        echo '</form>';
    }
    
    // Test authentication
    public function test_auth() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        
        echo '<h1>Authentication Test Results</h1>';
        
        // Load employee model
        $this->load->model('employee_model');
        
        echo '<p>Trying to authenticate with:</p>';
        echo '<p>Username: ' . $username . '</p>';
        echo '<p>Password: ' . $password . '</p>';
        
        try {
            $employee = $this->employee_model->authenticate($username, $password);
            
            if ($employee) {
                echo '<p style="color: green;">Authentication successful!</p>';
                echo '<p>Employee details:</p>';
                echo '<pre>' . print_r($employee, true) . '</pre>';
                
                // Set session data for testing
                $session_data = array(
                    'user_id' => $employee->id,
                    'user_name' => $employee->name,
                    'user_email' => $employee->email,
                    'user_role' => $employee->role_id,
                    'user_role_name' => $employee->role_name,
                    'user_permissions' => json_decode($employee->permissions, TRUE),
                    'logged_in' => TRUE
                );
                
                $this->session->set_userdata($session_data);
                echo '<p>Session data set successfully.</p>';
            } else {
                echo '<p style="color: red;">Authentication failed!</p>';
                
                // Debug: Try to find the user
                $this->db->where('username', $username);
                $query = $this->db->get('employees');
                $employee = $query->row();
                
                if ($employee) {
                    echo '<p>User exists in database, but password is incorrect.</p>';
                    echo '<p>Stored password hash: ' . $employee->password . '</p>';
                    
                    // Debug password
                    echo '<p>Testing password verification:</p>';
                    if (password_verify($password, $employee->password)) {
                        echo '<p style="color: green;">Password_verify() returns TRUE, but authenticate() failed!</p>';
                    } else {
                        echo '<p style="color: red;">Password_verify() returns FALSE. Password is incorrect.</p>';
                        
                        // Test creating a new hash
                        echo '<p>New hash for "' . $password . '": ' . password_hash($password, PASSWORD_BCRYPT) . '</p>';
                        
                        // Suggest password update
                        echo '<p>You can update the password with:</p>';
                        echo '<pre>UPDATE employees SET password = "' . password_hash($password, PASSWORD_BCRYPT) . '" WHERE username = "' . $username . '";</pre>';
                        
                        $this->db->query('UPDATE employees SET password = "' . password_hash($password, PASSWORD_BCRYPT) . '" WHERE username = "' . $username . '"');
                        if ($this->db->affected_rows() > 0) {
                            echo '<p style="color: green;">Password updated! Try logging in now.</p>';
                        } else {
                            echo '<p style="color: red;">Password update failed!</p>';
                        }
                    }
                } else {
                    echo '<p>User with username "' . $username . '" does not exist in database.</p>';
                }
            }
        } catch (Exception $e) {
            echo '<p style="color: red;">Error: ' . $e->getMessage() . '</p>';
        }
        
        echo '<p><a href="' . base_url('debug') . '">Back to Debug</a></p>';
    }
    
    // Add admin user directly
    public function add_admin() {
        echo '<h1>Adding Admin User</h1>';
        
        try {
            // Check if database is connected
            if (!$this->db->conn_id) {
                echo '<p style="color: red;">Database connection failed!</p>';
                return;
            }
            
            // Check if roles table exists and create admin role if needed
            if (!$this->db->table_exists('roles')) {
                echo '<p>Creating roles table...</p>';
                $this->db->query("CREATE TABLE IF NOT EXISTS roles (
                    id INT PRIMARY KEY AUTO_INCREMENT,
                    name VARCHAR(50) NOT NULL,
                    permissions TEXT,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )");
            }
            
            // Check if admin role exists
            $query = $this->db->query("SELECT id FROM roles WHERE name = 'Administrator' LIMIT 1");
            $adminRole = $query->row();
            
            if (!$adminRole) {
                // Create admin role
                echo '<p>Creating admin role...</p>';
                $this->db->query("INSERT INTO roles (name, permissions) VALUES ('Administrator', '{\"*\":true}')");
                $adminRoleId = $this->db->insert_id();
                echo '<p style="color: green;">Admin role created with ID: ' . $adminRoleId . '</p>';
            } else {
                $adminRoleId = $adminRole->id;
                echo '<p>Admin role already exists with ID: ' . $adminRoleId . '</p>';
            }
            
            // Check if employees table exists and create if needed
            if (!$this->db->table_exists('employees')) {
                echo '<p>Creating employees table...</p>';
                $this->db->query("CREATE TABLE IF NOT EXISTS employees (
                    id INT PRIMARY KEY AUTO_INCREMENT,
                    name VARCHAR(100) NOT NULL,
                    email VARCHAR(100) NOT NULL,
                    phone VARCHAR(20),
                    role_id INT,
                    role_type ENUM('photographer', 'editor', 'assistant', 'manager', 'admin') DEFAULT 'assistant',
                    username VARCHAR(50) NOT NULL,
                    password VARCHAR(255) NOT NULL,
                    wage DECIMAL(10, 2) DEFAULT 0,
                    availability_status ENUM('available', 'unavailable', 'on_leave') DEFAULT 'available',
                    reset_code VARCHAR(100) NULL,
                    reset_expiry DATETIME NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE SET NULL
                )");
            }
            
            // Check if admin user exists
            $query = $this->db->query("SELECT id FROM employees WHERE username = 'admin' LIMIT 1");
            $adminUser = $query->row();
            
            if (!$adminUser) {
                // Create admin user
                echo '<p>Creating admin user...</p>';
                $hashedPassword = password_hash('admin123', PASSWORD_BCRYPT);
                $this->db->query("INSERT INTO employees (name, email, phone, role_id, role_type, username, password, wage) 
                    VALUES ('Administrator', 'admin@example.com', '1234567890', $adminRoleId, 'admin', 'admin', '$hashedPassword', 0)");
                
                if ($this->db->affected_rows() > 0) {
                    echo '<p style="color: green;">Admin user created successfully!</p>';
                    echo '<p>Username: <strong>admin</strong></p>';
                    echo '<p>Password: <strong>admin123</strong></p>';
                } else {
                    echo '<p style="color: red;">Failed to create admin user!</p>';
                }
            } else {
                echo '<p>Admin user already exists. Updating password...</p>';
                $hashedPassword = password_hash('admin123', PASSWORD_BCRYPT);
                $this->db->query("UPDATE employees SET password = '$hashedPassword' WHERE username = 'admin'");
                
                if ($this->db->affected_rows() > 0) {
                    echo '<p style="color: green;">Admin password updated successfully!</p>';
                    echo '<p>Username: <strong>admin</strong></p>';
                    echo '<p>Password: <strong>admin123</strong></p>';
                } else {
                    echo '<p>Password already up to date.</p>';
                }
            }
            
            // Check for reset_code column
            $fields = $this->db->field_data('employees');
            $hasResetCode = false;
            
            foreach ($fields as $field) {
                if ($field->name == 'reset_code') {
                    $hasResetCode = true;
                    break;
                }
            }
            
            if (!$hasResetCode) {
                echo '<p>Adding reset_code and reset_expiry columns to employees table...</p>';
                $this->db->query("ALTER TABLE employees ADD COLUMN reset_code VARCHAR(100) NULL, ADD COLUMN reset_expiry DATETIME NULL");
                echo '<p style="color: green;">Columns added successfully!</p>';
            }
            
        } catch (Exception $e) {
            echo '<p style="color: red;">Error: ' . $e->getMessage() . '</p>';
        }
        
        echo '<p><a href="' . base_url('auth/login') . '">Go to Login Page</a></p>';
    }
} 