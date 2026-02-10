<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Clients extends MY_Controller {
    
    protected $page_title = 'Clients';
    
    public function __construct() {
        parent::__construct();
        $this->load->model('client_model');
        $this->load->library('form_validation');
        
        // Enable CSRF protection properly - forms include CSRF tokens
        $this->config->set_item('csrf_protection', TRUE);
    }
    
    // List all clients
    public function index() {
        // Check permission
        if (!$this->has_permission('clients.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view clients');
            redirect('dashboard');
        }
        
        // Get all clients
        $data['clients'] = $this->client_model->get_all();
        
        // Render view
        $this->render('clients/index', $data);
    }
    
    // View client details
    public function view($id) {
        // Check permission
        if (!$this->has_permission('clients.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view clients');
            redirect('clients');
        }
        
        // Get client
        $data['client'] = $this->client_model->get($id);
        
        if (!$data['client']) {
            show_404();
        }
        
        // Get client bookings
        $this->load->model('booking_model');
        $data['bookings'] = $this->booking_model->get_by_client($id);
        
        // Get client quotations
        $this->load->model('quotation_model');
        $data['quotations'] = $this->quotation_model->get_by_client($id);
        
        // Render view
        $this->render('clients/view', $data);
    }
    
    // Add new client
    public function add() {
        // Check permission
        if (!$this->has_permission('clients.add')) {
            $this->session->set_flashdata('error', 'You do not have permission to add clients');
            redirect('clients');
        }
        
        // Set validation rules
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[clients.email]');
        $this->form_validation->set_rules('phone', 'Phone', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again with errors
            $data = array();
            if ($this->input->post()) {
                $data['error'] = validation_errors();
            }
            $this->render('clients/add', $data);
        } else {
            // Prepare client data
            $client_data = array(
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'company' => $this->input->post('company'),
                'address' => $this->input->post('address'),
                'city' => $this->input->post('city'),
                'state' => $this->input->post('state'),
                'zip' => $this->input->post('zip'),
                'country' => $this->input->post('country'),
                'notes' => $this->input->post('notes'),
                'created_by' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            );
            
            // Insert client
            $client_id = $this->client_model->create($client_data);
            
            if ($client_id) {
                $this->session->set_flashdata('success', 'Client has been added successfully');
                redirect('clients');
            } else {
                $this->session->set_flashdata('error', 'Failed to add client');
                $this->render('clients/add');
            }
        }
    }
    
    // Edit client
    public function edit($id) {
        // Check permission
        if (!$this->has_permission('clients.edit')) {
            $this->session->set_flashdata('error', 'You do not have permission to edit clients');
            redirect('clients');
        }
        
        // Get client
        $data['client'] = $this->client_model->get($id);
        
        if (!$data['client']) {
            show_404();
        }
        
        // Set validation rules
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('phone', 'Phone', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again with errors
            if ($this->input->post()) {
                $data['error'] = validation_errors();
            }
            $this->render('clients/edit', $data);
        } else {
            // Prepare client data
            $client_data = array(
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'company' => $this->input->post('company'),
                'address' => $this->input->post('address'),
                'city' => $this->input->post('city'),
                'state' => $this->input->post('state'),
                'zip' => $this->input->post('zip'),
                'country' => $this->input->post('country'),
                'notes' => $this->input->post('notes'),
                'updated_by' => $this->session->userdata('user_id'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            // Update client
            $result = $this->client_model->update($id, $client_data);
            
            if ($result) {
                $this->session->set_flashdata('success', 'Client has been updated successfully');
                redirect('clients');
            } else {
                $this->session->set_flashdata('error', 'No changes were made or failed to update client');
                $this->render('clients/edit', $data);
            }
        }
    }
    
    // Delete client
    public function delete($id) {
        // Check permission
        if (!$this->has_permission('clients.delete')) {
            $this->session->set_flashdata('error', 'You do not have permission to delete clients');
            redirect('clients');
        }
        
        // Check if client exists
        $client = $this->client_model->get($id);
        
        if (!$client) {
            show_404();
        }
        
        // Check if client has bookings or quotations
        $this->load->model('booking_model');
        $this->load->model('quotation_model');
        
        $bookings = $this->booking_model->get_by_client($id);
        $quotations = $this->quotation_model->get_by_client($id);
        
        if (!empty($bookings) || !empty($quotations)) {
            $this->session->set_flashdata('error', 'Client cannot be deleted because they have bookings or quotations');
            redirect('clients');
        }
        
        // Delete client
        $result = $this->client_model->delete($id);
        
        if ($result) {
            $this->session->set_flashdata('success', 'Client has been deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete client');
        }
        
        redirect('clients');
    }
    
    // Search clients (AJAX)
    public function search() {
        $term = $this->input->get('term');
        
        if (!$term) {
            $this->json_response(array(), FALSE);
            return;
        }
        
        $clients = $this->client_model->search($term);
        $this->json_response($clients);
    }
} 