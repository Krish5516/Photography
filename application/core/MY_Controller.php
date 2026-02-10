<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
    
    protected $data = array();
    protected $user_id = NULL;
    protected $user_role = NULL;
    protected $page_title = '';
    protected $require_login = TRUE;
    
    public function __construct() {
        parent::__construct();
        
        // Load auth library
        $this->load->library('auth');
        
        // Set common view data
        $this->data['page_title'] = $this->page_title;
        $this->data['auth'] = $this->auth; // Pass auth library to views
        
        // Create Ion Auth compatibility for views
        $this->data['ion_auth'] = new class($this->session, $this->auth) {
            private $session;
            private $auth;
            
            public function __construct($session, $auth) {
                $this->session = $session;
                $this->auth = $auth;
            }
            
            public function in_group($group) {
                $role = $this->session->userdata('user_role');
                if (is_array($group)) {
                    return in_array($role, $group) || $role == 'admin';
                }
                if ($group == 'admin' && $role == 'admin') {
                    return true;
                }
                if ($group == 'manager' && ($role == 'manager' || $role == 'admin')) {
                    return true;
                }
                return false;
            }
            
            public function is_admin() {
                return $this->session->userdata('user_role') == 'admin';
            }
        };
        
        // Check for user login if required
        if ($this->require_login && !$this->session->userdata('user_id')) {
            redirect('auth/login');
        } else if ($this->session->userdata('user_id')) {
            $this->user_id = $this->session->userdata('user_id');
            $this->user_role = $this->session->userdata('user_role');
            $this->data['user_id'] = $this->user_id;
            $this->data['user_role'] = $this->user_role;
            $this->data['user_name'] = $this->session->userdata('user_name');
        }
    }
    
    // Method to render a view with the common template
    protected function render($view, $data = array()) {
        $this->data = array_merge($this->data, $data);
        
        // Load the template parts
        $this->load->view('templates/header', $this->data);
        $this->load->view('templates/sidebar', $this->data);
        $this->load->view($view, $this->data);
        $this->load->view('templates/footer', $this->data);
    }
    
    // Method to render without the template (for login, PDF generation, etc.)
    protected function render_plain($view, $data = array()) {
        $this->data = array_merge($this->data, $data);
        $this->load->view($view, $this->data);
    }
    
    // Check if user has a specific permission
    protected function has_permission($permission) {
        // Use auth library to check permissions
        return $this->auth->has_permission($permission);
    }
    
    // Display JSON response
    protected function json_response($data, $status = TRUE) {
        $response = array(
            'status' => $status,
            'data' => $data
        );
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
} 