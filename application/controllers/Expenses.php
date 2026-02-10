<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Expenses extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Check if user is logged in
        if(!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        // Load models
        $this->load->model('expense_model');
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
           !$this->employee_model->has_permission('view_expenses', $this->session->userdata('user_id'))) {
            $this->session->set_flashdata('error', 'You do not have permission to view expenses.');
            redirect('dashboard');
        }
        
        // Set up pagination
        $config['base_url'] = site_url('expenses');
        $config['total_rows'] = $this->expense_model->count_all();
        $config['per_page'] = 10;
        $config['uri_segment'] = 2;
        
        // Bootstrap 4 pagination styling
        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tagl_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tagl_close'] = '</li>';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tagl_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tagl_close'] = '</li>';
        $config['attributes'] = array('class' => 'page-link');
        
        $this->pagination->initialize($config);
        
        // Filter params
        $category = $this->input->get('category');
        $from_date = $this->input->get('from_date');
        $to_date = $this->input->get('to_date');
        
        // Get expenses with pagination
        $page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0;
        $data['expenses'] = $this->expense_model->get_all_expenses(
            $config['per_page'], 
            $page, 
            $category, 
            $from_date, 
            $to_date
        );
        
        // Get total amount for the filtered expenses
        $data['total_amount'] = $this->expense_model->get_total_amount($category, $from_date, $to_date);
        
        // Get categories for filter dropdown
        $data['categories'] = $this->expense_category_model->get_all();
        
        $data['pagination'] = $this->pagination->create_links();
        $data['page_title'] = 'Expenses';
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('expenses/index', $data);
        $this->load->view('templates/footer');
    }
    
    public function create() {
        // Check user permission
        if(!$this->session->userdata('is_admin') && 
           !$this->employee_model->has_permission('add_expenses', $this->session->userdata('user_id'))) {
            $this->session->set_flashdata('error', 'You do not have permission to add expenses.');
            redirect('expenses');
        }
        
        if ($this->input->post()) {
            // Set validation rules
            $this->form_validation->set_rules('category_id', 'Category', 'required');
            $this->form_validation->set_rules('amount', 'Amount', 'required|numeric');
            $this->form_validation->set_rules('date', 'Date', 'required');
            $this->form_validation->set_rules('payment_method', 'Payment Method', 'required');
            $this->form_validation->set_rules('description', 'Description', 'required');
            
            if ($this->form_validation->run() === FALSE) {
                $data['error'] = validation_errors();
            } else {
                // Handle file upload for receipt
                $receipt_file = '';
                if (!empty($_FILES['receipt_file']['name'])) {
                    $config['upload_path'] = './uploads/receipts/';
                    $config['allowed_types'] = 'gif|jpg|jpeg|png|pdf';
                    $config['max_size'] = 2048; // 2MB
                    $config['file_name'] = time() . '_' . $_FILES['receipt_file']['name'];
                    
                    // Create directory if it doesn't exist
                    if (!is_dir($config['upload_path'])) {
                        mkdir($config['upload_path'], 0777, TRUE);
                    }
                    
                    $this->load->library('upload', $config);
                    
                    if (!$this->upload->do_upload('receipt_file')) {
                        $data['error'] = $this->upload->display_errors();
                    } else {
                        $upload_data = $this->upload->data();
                        $receipt_file = $upload_data['file_name'];
                    }
                }
                
                if (empty($data['error'])) {
                    // Prepare expense data
                    $expense_data = array(
                        'category_id' => $this->input->post('category_id'),
                        'description' => $this->input->post('description'),
                        'amount' => $this->input->post('amount'),
                        'date' => $this->input->post('date'),
                        'payment_method' => $this->input->post('payment_method'),
                        'reference' => $this->input->post('reference'),
                        'notes' => $this->input->post('notes'),
                        'receipt_file' => $receipt_file,
                        'created_by' => $this->session->userdata('user_id'),
                        'created_at' => date('Y-m-d H:i:s')
                    );
                    
                    // Save expense
                    $expense_id = $this->expense_model->create($expense_data);
                    
                    if ($expense_id) {
                        $this->session->set_flashdata('success', 'Expense added successfully.');
                        redirect('expenses');
                    } else {
                        $this->session->set_flashdata('error', 'Failed to add expense.');
                    }
                }
            }
        }
        
        // Get categories for dropdown
        $data['categories'] = $this->expense_category_model->get_all();
        $data['page_title'] = 'Add New Expense';
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('expenses/create', $data);
        $this->load->view('templates/footer');
    }
    
    public function view($id) {
        // Check user permission
        if(!$this->session->userdata('is_admin') && 
           !$this->employee_model->has_permission('view_expenses', $this->session->userdata('user_id'))) {
            $this->session->set_flashdata('error', 'You do not have permission to view expenses.');
            redirect('expenses');
        }
        
        // Get expense details
        $data['expense'] = $this->expense_model->get_with_category($id);
        
        if (empty($data['expense'])) {
            $this->session->set_flashdata('error', 'Expense not found.');
            redirect('expenses');
        }
        
        // Get creator details
        $data['created_by'] = $this->employee_model->get_employee($data['expense']->created_by);
        
        $data['page_title'] = 'View Expense';
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('expenses/view', $data);
        $this->load->view('templates/footer');
    }
    
    public function edit($id) {
        // Check user permission
        if(!$this->session->userdata('is_admin') && 
           !$this->employee_model->has_permission('edit_expenses', $this->session->userdata('user_id'))) {
            $this->session->set_flashdata('error', 'You do not have permission to edit expenses.');
            redirect('expenses');
        }
        
        // Get expense details
        $data['expense'] = $this->expense_model->get($id);
        
        if (empty($data['expense'])) {
            $this->session->set_flashdata('error', 'Expense not found.');
            redirect('expenses');
        }
        
        if ($this->input->post()) {
            // Set validation rules
            $this->form_validation->set_rules('category_id', 'Category', 'required');
            $this->form_validation->set_rules('amount', 'Amount', 'required|numeric');
            $this->form_validation->set_rules('date', 'Date', 'required');
            $this->form_validation->set_rules('payment_method', 'Payment Method', 'required');
            $this->form_validation->set_rules('description', 'Description', 'required');
            
            if ($this->form_validation->run() === FALSE) {
                $data['error'] = validation_errors();
            } else {
                // Handle file upload for receipt
                $receipt_file = $data['expense']->receipt_file;
                
                if (!empty($_FILES['receipt_file']['name'])) {
                    $config['upload_path'] = './uploads/receipts/';
                    $config['allowed_types'] = 'gif|jpg|jpeg|png|pdf';
                    $config['max_size'] = 2048; // 2MB
                    $config['file_name'] = time() . '_' . $_FILES['receipt_file']['name'];
                    
                    // Create directory if it doesn't exist
                    if (!is_dir($config['upload_path'])) {
                        mkdir($config['upload_path'], 0777, TRUE);
                    }
                    
                    $this->load->library('upload', $config);
                    
                    if (!$this->upload->do_upload('receipt_file')) {
                        $data['error'] = $this->upload->display_errors();
                    } else {
                        $upload_data = $this->upload->data();
                        $receipt_file = $upload_data['file_name'];
                        
                        // Delete old file if exists
                        if (!empty($data['expense']->receipt_file) && file_exists('./uploads/receipts/' . $data['expense']->receipt_file)) {
                            unlink('./uploads/receipts/' . $data['expense']->receipt_file);
                        }
                    }
                }
                
                if (empty($data['error'])) {
                    // Prepare expense data
                    $expense_data = array(
                        'category_id' => $this->input->post('category_id'),
                        'description' => $this->input->post('description'),
                        'amount' => $this->input->post('amount'),
                        'date' => $this->input->post('date'),
                        'payment_method' => $this->input->post('payment_method'),
                        'reference' => $this->input->post('reference'),
                        'notes' => $this->input->post('notes'),
                        'receipt_file' => $receipt_file,
                        'updated_at' => date('Y-m-d H:i:s')
                    );
                    
                    // Update expense
                    $updated = $this->expense_model->update($id, $expense_data);
                    
                    if ($updated) {
                        $this->session->set_flashdata('success', 'Expense updated successfully.');
                        redirect('expenses/view/' . $id);
                    } else {
                        $this->session->set_flashdata('error', 'Failed to update expense.');
                    }
                }
            }
        }
        
        // Get categories for dropdown
        $data['categories'] = $this->expense_category_model->get_all();
        $data['page_title'] = 'Edit Expense';
        
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('expenses/edit', $data);
        $this->load->view('templates/footer');
    }
    
    public function delete($id) {
        // Check user permission
        if(!$this->session->userdata('is_admin') && 
           !$this->employee_model->has_permission('delete_expenses', $this->session->userdata('user_id'))) {
            $this->session->set_flashdata('error', 'You do not have permission to delete expenses.');
            redirect('expenses');
        }
        
        // Get expense details
        $expense = $this->expense_model->get($id);
        
        if (empty($expense)) {
            $this->session->set_flashdata('error', 'Expense not found.');
            redirect('expenses');
        }
        
        // Delete expense
        $deleted = $this->expense_model->delete($id);
        
        if ($deleted) {
            // Delete receipt file if exists
            if (!empty($expense->receipt_file) && file_exists('./uploads/receipts/' . $expense->receipt_file)) {
                unlink('./uploads/receipts/' . $expense->receipt_file);
            }
            
            $this->session->set_flashdata('success', 'Expense deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete expense.');
        }
        
        redirect('expenses');
    }
} 