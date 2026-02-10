<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Packages extends MY_Controller {
    
    protected $page_title = 'Packages';
    
    public function __construct() {
        parent::__construct();
        $this->load->model('package_model');
        $this->load->model('service_type_model');
        $this->load->library('form_validation');
    }
    
    // List all packages
    public function index() {
        // Check permission
        if (!$this->has_permission('packages.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view packages');
            redirect('dashboard');
        }
        
        // Get all packages
        $data['packages'] = $this->package_model->get_all_with_service_types();
        
        // Render view
        $this->render('packages/index', $data);
    }
    
    // View package details
    public function view($id) {
        // Check permission
        if (!$this->has_permission('packages.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view packages');
            redirect('packages');
        }
        
        // Get package with service type
        $data['package'] = $this->package_model->get_with_service_type($id);
        
        if (!$data['package']) {
            show_404();
        }
        
        // Render view
        $this->render('packages/view', $data);
    }
    
    // Add new package
    public function add() {
        // Check permission
        if (!$this->has_permission('packages.add')) {
            $this->session->set_flashdata('error', 'You do not have permission to add packages');
            redirect('packages');
        }
        
        // Get service types for dropdown
        $data['service_types'] = $this->service_type_model->get_all();
        
        // Set validation rules
        $this->form_validation->set_rules('name', 'Name', 'required|is_unique[packages.name]');
        $this->form_validation->set_rules('service_type_id', 'Service Type', 'required');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('description', 'Description', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('packages/add', $data);
        } else {
            // Prepare package data
            $package_data = array(
                'name' => $this->input->post('name'),
                'service_type_id' => $this->input->post('service_type_id'),
                'price' => $this->input->post('price'),
                'description' => $this->input->post('description'),
                'features' => $this->input->post('features'),
                'status' => $this->input->post('status', TRUE) ?: 'active',
                'created_by' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            );
            
            // Insert package
            $package_id = $this->package_model->create($package_data);
            
            if ($package_id) {
                $this->session->set_flashdata('success', 'Package has been added successfully');
                redirect('packages');
            } else {
                $this->session->set_flashdata('error', 'Failed to add package');
                $this->render('packages/add', $data);
            }
        }
    }
    
    // Edit package
    public function edit($id) {
        // Check permission
        if (!$this->has_permission('packages.edit')) {
            $this->session->set_flashdata('error', 'You do not have permission to edit packages');
            redirect('packages');
        }
        
        // Get package
        $data['package'] = $this->package_model->get($id);
        
        if (!$data['package']) {
            show_404();
        }
        
        // Get service types for dropdown
        $data['service_types'] = $this->service_type_model->get_all();
        
        // Set validation rules
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('service_type_id', 'Service Type', 'required');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('description', 'Description', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('packages/edit', $data);
        } else {
            // Prepare package data
            $package_data = array(
                'name' => $this->input->post('name'),
                'service_type_id' => $this->input->post('service_type_id'),
                'price' => $this->input->post('price'),
                'description' => $this->input->post('description'),
                'features' => $this->input->post('features'),
                'status' => $this->input->post('status', TRUE),
                'updated_by' => $this->session->userdata('user_id'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            // Update package
            $result = $this->package_model->update($id, $package_data);
            
            if ($result) {
                $this->session->set_flashdata('success', 'Package has been updated successfully');
                redirect('packages');
            } else {
                $this->session->set_flashdata('error', 'No changes were made or failed to update package');
                $this->render('packages/edit', $data);
            }
        }
    }
    
    // Delete package
    public function delete($id) {
        // Check permission
        if (!$this->has_permission('packages.delete')) {
            $this->session->set_flashdata('error', 'You do not have permission to delete packages');
            redirect('packages');
        }
        
        // Check if package exists
        $package = $this->package_model->get($id);
        
        if (!$package) {
            show_404();
        }
        
        // Check if package is used in bookings or quotations
        $this->load->model('booking_model');
        $this->load->model('quotation_model');
        
        $bookings = $this->booking_model->get_by_package($id);
        $quotations = $this->quotation_model->get_by_package($id);
        
        if (!empty($bookings) || !empty($quotations)) {
            $this->session->set_flashdata('error', 'Package cannot be deleted because it is used in bookings or quotations');
            redirect('packages');
        }
        
        // Delete package
        $result = $this->package_model->delete($id);
        
        if ($result) {
            $this->session->set_flashdata('success', 'Package has been deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete package');
        }
        
        redirect('packages');
    }
} 