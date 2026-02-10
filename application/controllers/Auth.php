<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('employee_model');
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->helper('form');
        
        // Disable CSRF for login (temporary for debugging)
        $this->config->set_item('csrf_protection', FALSE);
    }
    
    // Login page
    public function index() {
        $this->login();
    }
    
    // Login page and process
    public function login() {
        // Check if user is already logged in
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }
        
        // Set validation rules
        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');
        
        // Process login form
        if ($this->form_validation->run() === TRUE) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            
            $employee = $this->employee_model->authenticate($username, $password);
            
            if ($employee) {
                // Set user session data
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
                
                // Redirect to dashboard
                redirect('dashboard');
            } else {
                // Login failed
                $this->session->set_flashdata('error', 'Invalid username or password');
                redirect('auth/login');
            }
        }
        
        // Load login view
        $data['title'] = 'Login';
        $this->load->view('auth/login', $data);
    }
    
    // Logout
    public function logout() {
        // Unset user session data
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('user_name');
        $this->session->unset_userdata('user_email');
        $this->session->unset_userdata('user_role');
        $this->session->unset_userdata('user_role_name');
        $this->session->unset_userdata('user_permissions');
        $this->session->unset_userdata('logged_in');
        
        // Destroy session
        $this->session->sess_destroy();
        
        // Redirect to login page
        redirect('auth/login');
    }
    
    // Forgot password page and process
    public function forgot_password() {
        // Set validation rules
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        
        // Process forgot password form
        if ($this->form_validation->run() === TRUE) {
            $email = $this->input->post('email');
            
            // Check if email exists in the database
            $this->db->where('email', $email);
            $query = $this->db->get('employees');
            $employee = $query->row();
            
            if ($employee) {
                // Generate a random reset code
                $reset_code = md5(uniqid(rand(), true));
                $reset_expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
                
                // Save reset code to database
                $this->db->where('id', $employee->id);
                $this->db->update('employees', array(
                    'reset_code' => $reset_code,
                    'reset_expiry' => $reset_expiry
                ));
                
                // Send email with reset link (this is a simplified version)
                $reset_link = base_url('auth/reset_password/' . $reset_code);
                
                // For demo purposes, we'll just show the reset link
                $this->session->set_flashdata('success', 'A password reset link has been sent to your email. (Demo: ' . $reset_link . ')');
                redirect('auth/login');
            } else {
                $this->session->set_flashdata('error', 'Email not found');
                redirect('auth/forgot_password');
            }
        }
        
        // Load forgot password view
        $data['title'] = 'Forgot Password';
        $this->load->view('auth/forgot_password', $data);
    }
    
    // Reset password page and process
    public function reset_password($reset_code = NULL) {
        if (!$reset_code) {
            redirect('auth/login');
        }
        
        // Check if reset code exists and is valid
        $this->db->where('reset_code', $reset_code);
        $this->db->where('reset_expiry >', date('Y-m-d H:i:s'));
        $query = $this->db->get('employees');
        $employee = $query->row();
        
        if (!$employee) {
            $this->session->set_flashdata('error', 'Invalid or expired reset code');
            redirect('auth/login');
        }
        
        // Set validation rules
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');
        
        // Process reset password form
        if ($this->form_validation->run() === TRUE) {
            $password = $this->input->post('password');
            
            // Hash the new password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            
            // Update employee password and clear reset code
            $this->db->where('id', $employee->id);
            $this->db->update('employees', array(
                'password' => $hashed_password,
                'reset_code' => NULL,
                'reset_expiry' => NULL
            ));
            
            $this->session->set_flashdata('success', 'Password has been reset successfully. You can now login with your new password.');
            redirect('auth/login');
        }
        
        // Load reset password view
        $data['title'] = 'Reset Password';
        $data['reset_code'] = $reset_code;
        $this->load->view('auth/reset_password', $data);
    }
    
    // Change password for logged-in user
    public function change_password() {
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
        
        // Set validation rules
        $this->form_validation->set_rules('current_password', 'Current Password', 'required');
        $this->form_validation->set_rules('new_password', 'New Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[new_password]');
        
        // Process change password form
        if ($this->form_validation->run() === TRUE) {
            $user_id = $this->session->userdata('user_id');
            $current_password = $this->input->post('current_password');
            $new_password = $this->input->post('new_password');
            
            // Verify current password
            $employee = $this->employee_model->get($user_id);
            
            if (password_verify($current_password, $employee->password)) {
                // Hash the new password
                $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
                
                // Update employee password
                $this->db->where('id', $user_id);
                $this->db->update('employees', array('password' => $hashed_password));
                
                $this->session->set_flashdata('success', 'Password has been changed successfully.');
                redirect('profile');
            } else {
                $this->session->set_flashdata('error', 'Current password is incorrect');
                redirect('auth/change_password');
            }
        }
        
        // Load change password view
        $data['title'] = 'Change Password';
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('auth/change_password');
        $this->load->view('templates/footer');
    }
    
    // Temporary function to create an admin user
    public function create_admin() {
        // This is a temporary function for testing purposes only - should be removed in production
        $admin_data = array(
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'username' => 'admin',
            'password' => password_hash('admin123', PASSWORD_BCRYPT),
            'role_id' => 1, // Assuming 1 is the admin role
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:s')
        );
        
        // Check if admin already exists
        $this->db->where('username', 'admin');
        $query = $this->db->get('employees');
        
        if ($query->num_rows() == 0) {
            // Create admin user
            $this->db->insert('employees', $admin_data);
            echo "Admin user created successfully. Username: admin, Password: admin123";
        } else {
            echo "Admin user already exists. Username: admin";
        }
    }
} 