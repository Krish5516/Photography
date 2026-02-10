<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Service_types extends MY_Controller {
    
    protected $page_title = 'Service Types';
    
    public function __construct() {
        parent::__construct();
        $this->load->model('service_type_model');
        $this->load->library('form_validation');
    }
    
    // List all service types
    public function index() {
        // Check permission
        if (!$this->has_permission('service_types.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view service types');
            redirect('dashboard');
        }
        
        // Get all service types
        $data['service_types'] = $this->service_type_model->get_all();
        
        // Render view
        $this->render('service_types/index', $data);
    }
    
    // Add new service type
    public function add() {
        // Check permission
        if (!$this->has_permission('service_types.add')) {
            $this->session->set_flashdata('error', 'You do not have permission to add service types');
            redirect('service_types');
        }
        
        // Set validation rules
        $this->form_validation->set_rules('name', 'Name', 'required|is_unique[service_types.name]');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('base_price', 'Base Price', 'required|numeric|greater_than[0]');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('service_types/add');
        } else {
            // Prepare service type data
            $service_type_data = array(
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'base_price' => $this->input->post('base_price'),
                'duration_hours' => $this->input->post('duration_hours'),
                'required_employees' => $this->input->post('required_employees'),
                'status' => $this->input->post('status', TRUE) ?: 'active',
                'created_by' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            );
            
            // Insert service type
            $service_type_id = $this->service_type_model->create($service_type_data);
            
            if ($service_type_id) {
                $this->session->set_flashdata('success', 'Service type has been added successfully');
                redirect('service_types');
            } else {
                $this->session->set_flashdata('error', 'Failed to add service type');
                $this->render('service_types/add');
            }
        }
    }
    
    // Edit service type
    public function edit($id) {
        // Check permission
        if (!$this->has_permission('service_types.edit')) {
            $this->session->set_flashdata('error', 'You do not have permission to edit service types');
            redirect('service_types');
        }
        
        // Get service type
        $data['service_type'] = $this->service_type_model->get($id);
        
        if (!$data['service_type']) {
            show_404();
        }
        
        // Set validation rules
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('base_price', 'Base Price', 'required|numeric|greater_than[0]');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('service_types/edit', $data);
        } else {
            // Prepare service type data
            $service_type_data = array(
                'name' => $this->input->post('name'),
                'description' => $this->input->post('description'),
                'base_price' => $this->input->post('base_price'),
                'duration_hours' => $this->input->post('duration_hours'),
                'required_employees' => $this->input->post('required_employees'),
                'status' => $this->input->post('status', TRUE),
                'updated_by' => $this->session->userdata('user_id'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            // Update service type
            $result = $this->service_type_model->update($id, $service_type_data);
            
            if ($result) {
                $this->session->set_flashdata('success', 'Service type has been updated successfully');
                redirect('service_types');
            } else {
                $this->session->set_flashdata('error', 'No changes were made or failed to update service type');
                $this->render('service_types/edit', $data);
            }
        }
    }
    
    // Delete service type
    public function delete($id) {
        // Check permission
        if (!$this->has_permission('service_types.delete')) {
            $this->session->set_flashdata('error', 'You do not have permission to delete service types');
            redirect('service_types');
        }
        
        // Check if service type exists
        $service_type = $this->service_type_model->get($id);
        
        if (!$service_type) {
            show_404();
        }
        
        // Check if service type is used in bookings or quotations
        $this->load->model('booking_model');
        $this->load->model('quotation_model');
        
        $bookings = $this->booking_model->get_by_service_type($id);
        $quotations = $this->quotation_model->get_by_service_type($id);
        
        if (!empty($bookings) || !empty($quotations)) {
            $this->session->set_flashdata('error', 'Service type cannot be deleted because it is used in bookings or quotations');
            redirect('service_types');
        }
        
        // Delete service type
        $result = $this->service_type_model->delete($id);
        
        if ($result) {
            $this->session->set_flashdata('success', 'Service type has been deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete service type');
        }
        
        redirect('service_types');
    }
} 