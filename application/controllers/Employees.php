<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employees extends MY_Controller {
    
    protected $page_title = 'Employees';
    
    public function __construct() {
        parent::__construct();
        $this->load->model('employee_model');
        $this->load->model('role_model');
        $this->load->model('booking_model');
        $this->load->model('task_model');
        $this->load->library('form_validation');
    }
    
    // List all employees
    public function index() {
        // Check permission
        if (!$this->has_permission('employees.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view employees');
            redirect('dashboard');
        }
        
        // Get all employees with roles
        $data['employees'] = $this->employee_model->get_all_with_roles();
        
        // Render view
        $this->render('employees/index', $data);
    }
    
    // View employee details
    public function view($id) {
        // Check permission
        if (!$this->has_permission('employees.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view employees');
            redirect('employees');
        }
        
        // Get employee with role
        $data['employee'] = $this->employee_model->get_with_role($id);
        
        if (!$data['employee']) {
            show_404();
        }
        
        // Calculate salary for current month
        $start_date = date('Y-m-01'); // First day of current month
        $end_date = date('Y-m-t'); // Last day of current month
        $data['salary'] = $this->employee_model->calculate_salary($id, $start_date, $end_date);
        
        // Get assigned bookings
        $data['bookings'] = $this->booking_model->get_for_employee($id);
        
        // Get assigned tasks
        $data['tasks'] = $this->task_model->get_by_employee($id);
        
        // Render view
        $this->render('employees/view', $data);
        
    }
    
    // Add new employee
    public function create() {
        // Check permission
        if (!$this->has_permission('employees.add')) {
            $this->session->set_flashdata('error', 'You do not have permission to add employees');
            redirect('employees');
        }
        
        // Get roles for dropdown
        $data['roles'] = $this->role_model->get_all();
        
        // Set validation rules
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[employees.email]');
        $this->form_validation->set_rules('phone', 'Phone', 'required');
        $this->form_validation->set_rules('role_id', 'Role', 'required');
        $this->form_validation->set_rules('role_type', 'Role Type', 'required');
        $this->form_validation->set_rules('wage', 'Wage', 'required|numeric');
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[employees.username]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('employees/create', $data);
        } else {
            // Prepare employee data
            $employee_data = array(
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'address' => $this->input->post('address'),
                'role_id' => $this->input->post('role_id'),
                'role_type' => $this->input->post('role_type'),
                'wage' => $this->input->post('wage'),
                'availability_status' => $this->input->post('availability_status'),
                'username' => $this->input->post('username'),
                'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT)
            );
            
            // Upload profile image if available
            if (!empty($_FILES['profile_image']['name'])) {
                $config['upload_path'] = './uploads/employees/';
                $config['allowed_types'] = 'gif|jpg|jpeg|png';
                $config['max_size'] = 2048; // 2MB
                $config['file_name'] = time() . '_' . $_FILES['profile_image']['name'];
                
                // Create directory if it doesn't exist
                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, TRUE);
                }
                
                $this->load->library('upload', $config);
                
                if ($this->upload->do_upload('profile_image')) {
                    $upload_data = $this->upload->data();
                    $employee_data['profile_image'] = 'uploads/employees/' . $upload_data['file_name'];
                }
            }
            
            // Insert employee
            $employee_id = $this->employee_model->create($employee_data);
            
            if ($employee_id) {
                $this->session->set_flashdata('success', 'Employee has been added successfully');
                redirect('employees');
            } else {
                $this->session->set_flashdata('error', 'Failed to add employee');
                $this->render('employees/create', $data);
            }
        }
    }
    
    // Edit employee
    public function edit($id) {
        // Check permission
        if (!$this->has_permission('employees.edit')) {
            $this->session->set_flashdata('error', 'You do not have permission to edit employees');
            redirect('employees');
        }
        
        // Get employee
        $data['employee'] = $this->employee_model->get($id);
        
        if (!$data['employee']) {
            show_404();
        }
        
        // Get roles for dropdown
        $data['roles'] = $this->role_model->get_all();
        
        // Set validation rules
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('phone', 'Phone', 'required');
        $this->form_validation->set_rules('role_id', 'Role', 'required');
        $this->form_validation->set_rules('role_type', 'Role Type', 'required');
        $this->form_validation->set_rules('wage', 'Wage', 'required|numeric');
        $this->form_validation->set_rules('username', 'Username', 'required');
        
        // Only validate password if it's being changed
        if ($this->input->post('password')) {
            $this->form_validation->set_rules('password', 'Password', 'min_length[6]');
            $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'matches[password]');
        }
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('employees/edit', $data);
        } else {
            // Prepare employee data
            $employee_data = array(
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'address' => $this->input->post('address'),
                'role_id' => $this->input->post('role_id'),
                'role_type' => $this->input->post('role_type'),
                'wage' => $this->input->post('wage'),
                'availability_status' => $this->input->post('availability_status'),
                'username' => $this->input->post('username')
            );
            
            // Add password if it's being changed
            if ($this->input->post('password')) {
                $employee_data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
            }
            
            // Upload profile image if available
            if (!empty($_FILES['profile_image']['name'])) {
                $config['upload_path'] = './uploads/employees/';
                $config['allowed_types'] = 'gif|jpg|jpeg|png';
                $config['max_size'] = 2048; // 2MB
                $config['file_name'] = time() . '_' . $_FILES['profile_image']['name'];
                
                // Create directory if it doesn't exist
                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, TRUE);
                }
                
                $this->load->library('upload', $config);
                
                if ($this->upload->do_upload('profile_image')) {
                    $upload_data = $this->upload->data();
                    $employee_data['profile_image'] = 'uploads/employees/' . $upload_data['file_name'];
                    
                    // Delete old profile image if exists
                    if (!empty($data['employee']->profile_image) && file_exists($data['employee']->profile_image)) {
                        unlink($data['employee']->profile_image);
                    }
                }
            }
            
            // Update employee
            $result = $this->employee_model->update($id, $employee_data);
            
            if ($result) {
                $this->session->set_flashdata('success', 'Employee has been updated successfully');
                redirect('employees');
            } else {
                $this->session->set_flashdata('error', 'No changes were made or failed to update employee');
                $this->render('employees/edit', $data);
            }
        }
    }
    
    // Delete employee
    public function delete($id) {
        // Check permission
        if (!$this->has_permission('employees.delete')) {
            $this->session->set_flashdata('error', 'You do not have permission to delete employees');
            redirect('employees');
        }
        
        // Check if employee exists
        $employee = $this->employee_model->get($id);
        
        if (!$employee) {
            show_404();
        }
        
        // Delete employee
        $result = $this->employee_model->delete($id);
        
        if ($result) {
            // Delete profile image if exists
            if (!empty($employee->profile_image) && file_exists($employee->profile_image)) {
                unlink($employee->profile_image);
            }
            
            $this->session->set_flashdata('success', 'Employee has been deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete employee');
        }
        
        redirect('employees');
    }
    
    // Update employee availability
    public function update_availability() {
        // Check permission
        if (!$this->has_permission('employees.edit')) {
            $this->json_response(array('message' => 'You do not have permission to update employee availability'), FALSE);
            return;
        }
        
        $employee_id = $this->input->post('employee_id');
        $status = $this->input->post('status');
        
        if (!$employee_id || !$status) {
            $this->json_response(array('message' => 'Employee ID and status are required'), FALSE);
            return;
        }
        
        $result = $this->employee_model->update_availability($employee_id, $status);
        
        if ($result) {
            $this->json_response(array('message' => 'Employee availability has been updated successfully'));
        } else {
            $this->json_response(array('message' => 'Failed to update employee availability'), FALSE);
        }
    }
    
    // Get employees by role type (AJAX)
    public function get_by_role_type() {
        $role_type = $this->input->get('role_type');
        
        if (!$role_type) {
            $this->json_response(array('message' => 'Role type is required'), FALSE);
            return;
        }
        
        $employees = $this->employee_model->get_by_role_type($role_type);
        $this->json_response($employees);
    }
    
    // Get employees by availability (AJAX)
    public function get_by_availability() {
        $status = $this->input->get('status');
        
        if (!$status) {
            $status = 'available';
        }
        
        $employees = $this->employee_model->get_by_availability($status);
        $this->json_response($employees);
    }
    
    // Check if employee is available on a date (AJAX)
    public function check_availability() {
        $employee_id = $this->input->get('employee_id');
        $date = $this->input->get('date');
        $start_time = $this->input->get('start_time');
        $end_time = $this->input->get('end_time');
        
        if (!$employee_id || !$date) {
            $this->json_response(array('message' => 'Employee ID and date are required'), FALSE);
            return;
        }
        
        $is_available = $this->employee_model->is_available_on_date($employee_id, $date, $start_time, $end_time);
        $this->json_response(array('is_available' => $is_available));
    }
} 