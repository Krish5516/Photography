<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tasks extends MY_Controller {
    
    protected $page_title = 'Tasks';
    
    public function __construct() {
        parent::__construct();
        $this->load->model('task_model');
        $this->load->model('employee_model');
        $this->load->model('booking_model');
        $this->load->library('form_validation');
    }
    
    // List all tasks
    public function index() {
        // Check permission
        if (!$this->has_permission('tasks.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view tasks');
            redirect('dashboard');
        }
        
        // Get filter parameters
        $status = $this->input->get('status');
        $employee_id = $this->input->get('employee_id');
        $priority = $this->input->get('priority');
        
        // Get tasks based on filters
        $data['tasks'] = $this->task_model->get_all_with_related($status, $employee_id, $priority);
        
        // Get employees for filter dropdown
        $data['employees'] = $this->employee_model->get_all();
        
        // Set filter values for the view
        $data['filter_status'] = $status;
        $data['filter_employee'] = $employee_id;
        $data['filter_priority'] = $priority;
        
        // Render view
        $this->render('tasks/index', $data);
    }
    
    // View task details
    public function view($id) {
        // Check permission
        if (!$this->has_permission('tasks.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view tasks');
            redirect('tasks');
        }
        
        // Get task with related data
        $data['task'] = $this->task_model->get_with_details($id);
        
        if (!$data['task']) {
            show_404();
        }
        
        // Render view
        $this->render('tasks/view', $data);
    }
    
    // Add new task
    public function add() {
        // Check permission
        if (!$this->has_permission('tasks.add')) {
            $this->session->set_flashdata('error', 'You do not have permission to add tasks');
            redirect('tasks');
        }
        
        // Get data for dropdowns
        $data['employees'] = $this->employee_model->get_all();
        $data['bookings'] = $this->booking_model->get_all_with_clients();
        
        // Set validation rules
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('assigned_to', 'Assigned To', 'required');
        $this->form_validation->set_rules('due_date', 'Due Date', 'required');
        $this->form_validation->set_rules('priority', 'Priority', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('tasks/add', $data);
        } else {
            // Prepare task data
            $task_data = array(
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'booking_id' => $this->input->post('booking_id') ?: NULL,
                'assigned_to' => $this->input->post('assigned_to'),
                'created_by' => $this->session->userdata('user_id'),
                'due_date' => $this->input->post('due_date'),
                'priority' => $this->input->post('priority'),
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s')
            );
            
            // Insert task
            $task_id = $this->task_model->create($task_data);
            
            if ($task_id) {
                $this->session->set_flashdata('success', 'Task has been added successfully');
                redirect('tasks');
            } else {
                $this->session->set_flashdata('error', 'Failed to add task');
                $this->render('tasks/add', $data);
            }
        }
    }
    
    // Edit task
    public function edit($id) {
        // Check permission
        if (!$this->has_permission('tasks.edit')) {
            $this->session->set_flashdata('error', 'You do not have permission to edit tasks');
            redirect('tasks');
        }
        
        // Get task
        $data['task'] = $this->task_model->get($id);
        
        if (!$data['task']) {
            show_404();
        }
        
        // Get data for dropdowns
        $data['employees'] = $this->employee_model->get_all();
        $data['bookings'] = $this->booking_model->get_all_with_clients();
        
        // Set validation rules
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
        $this->form_validation->set_rules('assigned_to', 'Assigned To', 'required');
        $this->form_validation->set_rules('due_date', 'Due Date', 'required');
        $this->form_validation->set_rules('priority', 'Priority', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('tasks/edit', $data);
        } else {
            // Prepare task data
            $task_data = array(
                'title' => $this->input->post('title'),
                'description' => $this->input->post('description'),
                'booking_id' => $this->input->post('booking_id') ?: NULL,
                'assigned_to' => $this->input->post('assigned_to'),
                'due_date' => $this->input->post('due_date'),
                'priority' => $this->input->post('priority'),
                'status' => $this->input->post('status'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            // Add completion details if status is completed
            if ($this->input->post('status') == 'completed' && $data['task']->status != 'completed') {
                $task_data['completed_at'] = date('Y-m-d H:i:s');
                $task_data['completed_by'] = $this->session->userdata('user_id');
            }
            
            // Update task
            $result = $this->task_model->update($id, $task_data);
            
            if ($result) {
                $this->session->set_flashdata('success', 'Task has been updated successfully');
                redirect('tasks');
            } else {
                $this->session->set_flashdata('error', 'No changes were made or failed to update task');
                $this->render('tasks/edit', $data);
            }
        }
    }
    
    // Delete task
    public function delete($id) {
        // Check permission
        if (!$this->has_permission('tasks.delete')) {
            $this->session->set_flashdata('error', 'You do not have permission to delete tasks');
            redirect('tasks');
        }
        
        // Check if task exists
        $task = $this->task_model->get($id);
        
        if (!$task) {
            show_404();
        }
        
        // Delete task
        $result = $this->task_model->delete($id);
        
        if ($result) {
            $this->session->set_flashdata('success', 'Task has been deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete task');
        }
        
        redirect('tasks');
    }
    
    // Update task status (AJAX)
    public function update_status() {
        // Check permission
        if (!$this->has_permission('tasks.edit')) {
            $this->json_response(array('message' => 'You do not have permission to update task status'), FALSE);
            return;
        }
        
        $task_id = $this->input->post('task_id');
        $status = $this->input->post('status');
        
        if (!$task_id || !$status) {
            $this->json_response(array('message' => 'Task ID and status are required'), FALSE);
            return;
        }
        
        $task_data = array('status' => $status);
        
        // Add completion details if status is completed
        if ($status == 'completed') {
            $task_data['completed_at'] = date('Y-m-d H:i:s');
            $task_data['completed_by'] = $this->session->userdata('user_id');
        }
        
        $result = $this->task_model->update($task_id, $task_data);
        
        if ($result) {
            $this->json_response(array('message' => 'Task status has been updated successfully'));
        } else {
            $this->json_response(array('message' => 'Failed to update task status'), FALSE);
        }
    }
    
    // Get tasks for calendar (AJAX)
    public function get_calendar_tasks() {
        $start_date = $this->input->get('start');
        $end_date = $this->input->get('end');
        
        if (!$start_date || !$end_date) {
            $this->json_response(array(), FALSE);
            return;
        }
        
        $tasks = $this->task_model->get_by_date_range($start_date, $end_date);
        $events = array();
        
        foreach ($tasks as $task) {
            $color = '#3788d8'; // Default blue
            
            if ($task->priority == 'high') {
                $color = '#dc3545'; // Red for high priority
            } else if ($task->priority == 'medium') {
                $color = '#fd7e14'; // Orange for medium priority
            }
            
            if ($task->status == 'completed') {
                $color = '#28a745'; // Green for completed
            }
            
            $events[] = array(
                'id' => $task->id,
                'title' => $task->title,
                'start' => $task->due_date,
                'url' => site_url('tasks/view/' . $task->id),
                'backgroundColor' => $color,
                'borderColor' => $color
            );
        }
        
        $this->json_response($events);
    }
} 