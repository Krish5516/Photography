<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tax_charges extends MY_Controller {
    
    protected $page_title = 'Tax & Charges';
    
    public function __construct() {
        parent::__construct();
        $this->load->model('tax_charge_model');
        $this->load->library('form_validation');
    }
    
    // List all tax & charges
    public function index() {
        // Check permission
        if (!$this->has_permission('tax_charges.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view tax & charges');
            redirect('dashboard');
        }
        
        // Get all tax & charges
        $data['tax_charges'] = $this->tax_charge_model->get_all();
        
        // Render view
        $this->render('tax_charges/index', $data);
    }
    
    // Add new tax/charge
    public function add() {
        // Check permission
        if (!$this->has_permission('tax_charges.add')) {
            $this->session->set_flashdata('error', 'You do not have permission to add tax & charges');
            redirect('tax_charges');
        }
        
        // Set validation rules
        $this->form_validation->set_rules('name', 'Name', 'required|is_unique[tax_charges.name]');
        $this->form_validation->set_rules('type', 'Type', 'required');
        $this->form_validation->set_rules('rate', 'Rate', 'required|numeric|greater_than[0]');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('tax_charges/add');
        } else {
            // Prepare tax/charge data
            $tax_charge_data = array(
                'name' => $this->input->post('name'),
                'type' => $this->input->post('type'),
                'rate' => $this->input->post('rate'),
                'description' => $this->input->post('description'),
                'is_percentage' => $this->input->post('is_percentage') ? 1 : 0,
                'status' => $this->input->post('status', TRUE) ?: 'active',
                'created_by' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            );
            
            // Insert tax/charge
            $tax_charge_id = $this->tax_charge_model->create($tax_charge_data);
            
            if ($tax_charge_id) {
                $this->session->set_flashdata('success', 'Tax/Charge has been added successfully');
                redirect('tax_charges');
            } else {
                $this->session->set_flashdata('error', 'Failed to add tax/charge');
                $this->render('tax_charges/add');
            }
        }
    }
    
    // Edit tax/charge
    public function edit($id) {
        // Check permission
        if (!$this->has_permission('tax_charges.edit')) {
            $this->session->set_flashdata('error', 'You do not have permission to edit tax & charges');
            redirect('tax_charges');
        }
        
        // Get tax/charge
        $data['tax_charge'] = $this->tax_charge_model->get($id);
        
        if (!$data['tax_charge']) {
            show_404();
        }
        
        // Set validation rules
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('type', 'Type', 'required');
        $this->form_validation->set_rules('rate', 'Rate', 'required|numeric|greater_than[0]');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('tax_charges/edit', $data);
        } else {
            // Prepare tax/charge data
            $tax_charge_data = array(
                'name' => $this->input->post('name'),
                'type' => $this->input->post('type'),
                'rate' => $this->input->post('rate'),
                'description' => $this->input->post('description'),
                'is_percentage' => $this->input->post('is_percentage') ? 1 : 0,
                'status' => $this->input->post('status', TRUE),
                'updated_by' => $this->session->userdata('user_id'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            // Update tax/charge
            $result = $this->tax_charge_model->update($id, $tax_charge_data);
            
            if ($result) {
                $this->session->set_flashdata('success', 'Tax/Charge has been updated successfully');
                redirect('tax_charges');
            } else {
                $this->session->set_flashdata('error', 'No changes were made or failed to update tax/charge');
                $this->render('tax_charges/edit', $data);
            }
        }
    }
    
    // Delete tax/charge
    public function delete($id) {
        // Check permission
        if (!$this->has_permission('tax_charges.delete')) {
            $this->session->set_flashdata('error', 'You do not have permission to delete tax & charges');
            redirect('tax_charges');
        }
        
        // Check if tax/charge exists
        $tax_charge = $this->tax_charge_model->get($id);
        
        if (!$tax_charge) {
            show_404();
        }
        
        // Check if tax/charge is used in bookings or quotations
        $this->load->model('booking_model');
        $this->load->model('quotation_model');
        
        $bookings = $this->booking_model->get_by_tax_charge($id);
        $quotations = $this->quotation_model->get_by_tax_charge($id);
        
        if (!empty($bookings) || !empty($quotations)) {
            $this->session->set_flashdata('error', 'Tax/Charge cannot be deleted because it is used in bookings or quotations');
            redirect('tax_charges');
        }
        
        // Delete tax/charge
        $result = $this->tax_charge_model->delete($id);
        
        if ($result) {
            $this->session->set_flashdata('success', 'Tax/Charge has been deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete tax/charge');
        }
        
        redirect('tax_charges');
    }
} 