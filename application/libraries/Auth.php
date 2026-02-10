<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Simple Auth Library for Permission Management
 */
class Auth {
    protected $CI;
    protected $user_id;
    protected $user_role;
    
    /**
     * Constructor
     */
    public function __construct() {
        // Get the CI instance
        $this->CI =& get_instance();
        
        // Load necessary models
        $this->CI->load->model('role_model');
        
        // Get user data from session
        $this->user_id = $this->CI->session->userdata('user_id');
        $this->user_role = $this->CI->session->userdata('user_role');
    }
    
    /**
     * Check if the user has a specific permission
     * 
     * @param string $permission Permission code to check
     * @return bool Whether the user has the permission
     */
    public function has_permission($permission) {
        // If no user is logged in, no permissions
        if (!$this->user_id || !$this->user_role) {
            return FALSE;
        }
        
        // For admin role (assuming role_id 1 is admin), grant all permissions
        if ($this->user_role == 1) {
            return TRUE;
        }
        
        // Check permission via role model
        return $this->CI->role_model->has_permission($this->user_role, $permission);
    }
    
    /**
     * Check if the user is logged in
     * 
     * @return bool Whether the user is logged in
     */
    public function is_logged_in() {
        return ($this->user_id !== NULL);
    }
    
    /**
     * Get current user ID
     * 
     * @return int|null User ID or NULL if not logged in
     */
    public function get_user_id() {
        return $this->user_id;
    }
    
    /**
     * Get current user role
     * 
     * @return int|null User role ID or NULL if not logged in
     */
    public function get_user_role() {
        return $this->user_role;
    }
    
    /**
     * Check if the current user is an admin
     * 
     * @return bool Whether the user is an admin
     */
    public function is_admin() {
        // Admin is typically role 1 or 'admin'
        return ($this->user_role == 1 || $this->user_role == 'admin');
    }
} 