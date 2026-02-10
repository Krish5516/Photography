<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Expense_categories extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Check if user is logged in
        if(!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        // Load models
        $this->load->model('expense_category_model');
        $this->load->model('employee_model');
        
        // Load helpers
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->library('pagination');
    }
    
    public function index() {
        // Check user permission
        if(!$this->session->userdata('is_admin') && 
           !$this->employee_model->has_permission('view_expense_categories', $this->session->userdata('user_id'))) {
            $this->session->set_flashdata('error', 'You do not have permission to view expense categories.');
            redirect('dashboard');
        }
        
        // Get all categories with expense count
        $data['categories'] = $this->expense_category_model->get_with_count();
        $data['page_title'] = 'Expense Categories';
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('expense_categories/index', $data);
        $this->load->view('templates/footer');
    }
    
    public function create() {
        // Check user permission
        if(!$this->session->userdata('is_admin') && 
           !$this->employee_model->has_permission('add_expense_categories', $this->session->userdata('user_id'))) {
            $this->session->set_flashdata('error', 'You do not have permission to add expense categories.');
            redirect('expense_categories');
        }
        
        if ($this->input->post()) {
            // Set validation rules
            $this->form_validation->set_rules('name', 'Category Name', 'required|trim');
            $this->form_validation->set_rules('description', 'Description', 'trim');
            
            if ($this->form_validation->run() === FALSE) {
                $data['error'] = validation_errors();
            } else {
                // Prepare category data
                $category_data = array(
                    'name' => $this->input->post('name'),
                    'description' => $this->input->post('description'),
                    'created_by' => $this->session->userdata('user_id'),
                    'created_at' => date('Y-m-d H:i:s')
                );
                
                // Save category
                $category_id = $this->expense_category_model->create($category_data);
                
                if ($category_id) {
                    $this->session->set_flashdata('success', 'Expense category added successfully.');
                    redirect('expense_categories');
                } else {
                    $this->session->set_flashdata('error', 'Failed to add expense category.');
                }
            }
        }
        
        $data['page_title'] = 'Add New Expense Category';
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('expense_categories/create', $data);
        $this->load->view('templates/footer');
    }
    
    public function edit($id) {
        // Check user permission
        if(!$this->session->userdata('is_admin') && 
           !$this->employee_model->has_permission('edit_expense_categories', $this->session->userdata('user_id'))) {
            $this->session->set_flashdata('error', 'You do not have permission to edit expense categories.');
            redirect('expense_categories');
        }
        
        // Get category details
        $data['category'] = $this->expense_category_model->get($id);
        
        if (empty($data['category'])) {
            $this->session->set_flashdata('error', 'Expense category not found.');
            redirect('expense_categories');
        }
        
        if ($this->input->post()) {
            // Set validation rules
            $this->form_validation->set_rules('name', 'Category Name', 'required|trim');
            $this->form_validation->set_rules('description', 'Description', 'trim');
            
            if ($this->form_validation->run() === FALSE) {
                $data['error'] = validation_errors();
            } else {
                // Prepare category data
                $category_data = array(
                    'name' => $this->input->post('name'),
                    'description' => $this->input->post('description'),
                    'updated_at' => date('Y-m-d H:i:s')
                );
                
                // Update category
                $updated = $this->expense_category_model->update($id, $category_data);
                
                if ($updated) {
                    $this->session->set_flashdata('success', 'Expense category updated successfully.');
                    redirect('expense_categories');
                } else {
                    $this->session->set_flashdata('error', 'Failed to update expense category.');
                }
            }
        }
        
        $data['page_title'] = 'Edit Expense Category';
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('expense_categories/edit', $data);
        $this->load->view('templates/footer');
    }
    
    public function delete($id) {
        // Check user permission
        if(!$this->session->userdata('is_admin') && 
           !$this->employee_model->has_permission('delete_expense_categories', $this->session->userdata('user_id'))) {
            $this->session->set_flashdata('error', 'You do not have permission to delete expense categories.');
            redirect('expense_categories');
        }
        
        // Get category details
        $category = $this->expense_category_model->get($id);
        
        if (empty($category)) {
            $this->session->set_flashdata('error', 'Expense category not found.');
            redirect('expense_categories');
        }
        
        // Delete category
        $deleted = $this->expense_category_model->delete($id);
        
        if ($deleted) {
            $this->session->set_flashdata('success', 'Expense category deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'This category cannot be deleted because it is in use.');
        }
        
        redirect('expense_categories');
    }
} 