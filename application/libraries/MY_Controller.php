<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
    
    protected $data = array();
    protected $page_title = '';
    protected $template = 'default';
    
    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('url');
        
        // Set some debug info
        $this->data['debug_info'] = array(
            'session_data' => $this->session->userdata(),
            'is_logged_in' => $this->session->userdata('logged_in'),
            'user_id' => $this->session->userdata('user_id'),
            'user_name' => $this->session->userdata('user_name'),
            'user_role' => $this->session->userdata('user_role'),
            'user_role_name' => $this->session->userdata('user_role_name')
        );
        
        // Check if user is logged in
        if (!$this->session->userdata('logged_in')) {
            // Add a debug message
            $this->session->set_flashdata('debug', 'You are not logged in. Session data: ' . json_encode($this->session->userdata()));
            
            // Only redirect if not already on auth controller
            if ($this->router->class != 'auth') {
                redirect('auth/login');
            }
        }
        
        // Set page title
        $this->data['page_title'] = $this->page_title;
    }
    
    // Render the view with template
    protected function render($view, $data = array()) {
        $this->data = array_merge($this->data, $data);
        
        // Load the view inside the template
        $this->load->view('templates/header', $this->data);
        $this->load->view('templates/sidebar', $this->data);
        $this->load->view($view, $this->data);
        $this->load->view('templates/footer', $this->data);
    }
    
    // Check if user has permission
    protected function has_permission($permission) {
        $permissions = $this->session->userdata('user_permissions');
        
        // Admin has all permissions
        if (isset($permissions['*']) && $permissions['*'] === true) {
            return true;
        }
        
        return isset($permissions[$permission]) && $permissions[$permission] === true;
    }
} 