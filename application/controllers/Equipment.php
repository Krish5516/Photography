<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Equipment extends MY_Controller {
    
    protected $page_title = 'Equipment';
    
    public function __construct() {
        parent::__construct();
        $this->load->model('equipment_model');
        $this->load->library('form_validation');
    }
    
    // List all equipment
    public function index() {
        // Check permission
        if (!$this->has_permission('equipment.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view equipment');
            redirect('dashboard');
        }
        
        // Get filter parameters
        $category = $this->input->get('category');
        $status = $this->input->get('status');
        
        // Get equipment based on filters
        $data['equipment'] = $this->equipment_model->get_all();
        
        // Get categories for filter dropdown
        $data['categories'] = $this->equipment_model->get_categories();
        
        // Set filter values for the view
        $data['filter_category'] = $category;
        $data['filter_status'] = $status;
        
        // Create Ion Auth compatibility for views
        $data['ion_auth'] = new class($this->session, $this->auth) {
            private $session;
            private $auth;
            
            public function __construct($session, $auth) {
                $this->session = $session;
                $this->auth = $auth;
            }
            
            public function in_group($group) {
                $role = $this->session->userdata('user_role');
                if ($group == 'admin' && $role == 'admin') {
                    return true;
                }
                if ($group == 'manager' && ($role == 'manager' || $role == 'admin')) {
                    return true;
                }
                return false;
            }
        };
        
        // Render view
        $this->render('equipment/index', $data);
    }
    
    // View equipment details
    public function view($id) {
        // Check permission
        if (!$this->has_permission('equipment.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view equipment');
            redirect('equipment');
        }
        
        // Get equipment
        $data['equipment'] = $this->equipment_model->get($id);
        
        if (!$data['equipment']) {
            show_404();
        }
        
        // Get booking history
        $this->load->model('booking_model');
        $data['bookings'] = $this->booking_model->get_by_equipment($id);
        
        // Render view
        $this->render('equipment/view', $data);
    }
    
    // Add new equipment
    public function add() {
        // Check permission
        if (!$this->has_permission('equipment.add')) {
            $this->session->set_flashdata('error', 'You do not have permission to add equipment');
            redirect('equipment');
        }
        
        // Set validation rules
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('model', 'Model', 'required');
        $this->form_validation->set_rules('category', 'Category', 'required');
        $this->form_validation->set_rules('serial_number', 'Serial Number', 'required|is_unique[equipment.serial_number]');
        $this->form_validation->set_rules('purchase_date', 'Purchase Date', 'required');
        $this->form_validation->set_rules('purchase_price', 'Purchase Price', 'required|numeric');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('equipment/add');
        } else {
            // Prepare equipment data
            $equipment_data = array(
                'name' => $this->input->post('name'),
                'model' => $this->input->post('model'),
                'category' => $this->input->post('category'),
                'description' => $this->input->post('description'),
                'serial_number' => $this->input->post('serial_number'),
                'purchase_date' => $this->input->post('purchase_date'),
                'purchase_price' => $this->input->post('purchase_price'),
                'status' => $this->input->post('status', TRUE) ?: 'available',
                'notes' => $this->input->post('notes'),
                'created_by' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            );
            
            // Upload equipment image if available
            if (!empty($_FILES['image']['name'])) {
                $config['upload_path'] = './uploads/equipment/';
                $config['allowed_types'] = 'gif|jpg|jpeg|png';
                $config['max_size'] = 2048; // 2MB
                $config['file_name'] = time() . '_' . $_FILES['image']['name'];
                
                // Create directory if it doesn't exist
                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, TRUE);
                }
                
                $this->load->library('upload', $config);
                
                if ($this->upload->do_upload('image')) {
                    $upload_data = $this->upload->data();
                    $equipment_data['image'] = 'uploads/equipment/' . $upload_data['file_name'];
                }
            }
            
            // Insert equipment
            $equipment_id = $this->equipment_model->create($equipment_data);
            
            if ($equipment_id) {
                $this->session->set_flashdata('success', 'Equipment has been added successfully');
                redirect('equipment');
            } else {
                $this->session->set_flashdata('error', 'Failed to add equipment');
                $this->render('equipment/add');
            }
        }
    }
    
    // Edit equipment
    public function edit($id) {
        // Check permission
        if (!$this->has_permission('equipment.edit')) {
            $this->session->set_flashdata('error', 'You do not have permission to edit equipment');
            redirect('equipment');
        }
        
        // Get equipment
        $data['equipment'] = $this->equipment_model->get($id);
        
        if (!$data['equipment']) {
            show_404();
        }
        
        // Set validation rules
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('model', 'Model', 'required');
        $this->form_validation->set_rules('category', 'Category', 'required');
        $this->form_validation->set_rules('serial_number', 'Serial Number', 'required');
        $this->form_validation->set_rules('purchase_date', 'Purchase Date', 'required');
        $this->form_validation->set_rules('purchase_price', 'Purchase Price', 'required|numeric');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('equipment/edit', $data);
        } else {
            // Prepare equipment data
            $equipment_data = array(
                'name' => $this->input->post('name'),
                'model' => $this->input->post('model'),
                'category' => $this->input->post('category'),
                'description' => $this->input->post('description'),
                'serial_number' => $this->input->post('serial_number'),
                'purchase_date' => $this->input->post('purchase_date'),
                'purchase_price' => $this->input->post('purchase_price'),
                'status' => $this->input->post('status', TRUE),
                'notes' => $this->input->post('notes'),
                'updated_by' => $this->session->userdata('user_id'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            // Upload equipment image if available
            if (!empty($_FILES['image']['name'])) {
                $config['upload_path'] = './uploads/equipment/';
                $config['allowed_types'] = 'gif|jpg|jpeg|png';
                $config['max_size'] = 2048; // 2MB
                $config['file_name'] = time() . '_' . $_FILES['image']['name'];
                
                // Create directory if it doesn't exist
                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, TRUE);
                }
                
                $this->load->library('upload', $config);
                
                if ($this->upload->do_upload('image')) {
                    $upload_data = $this->upload->data();
                    $equipment_data['image'] = 'uploads/equipment/' . $upload_data['file_name'];
                    
                    // Delete old image if exists
                    if (!empty($data['equipment']->image) && file_exists($data['equipment']->image)) {
                        unlink($data['equipment']->image);
                    }
                }
            }
            
            // Update equipment
            $result = $this->equipment_model->update($id, $equipment_data);
            
            if ($result) {
                $this->session->set_flashdata('success', 'Equipment has been updated successfully');
                redirect('equipment');
            } else {
                $this->session->set_flashdata('error', 'No changes were made or failed to update equipment');
                $this->render('equipment/edit', $data);
            }
        }
    }
    
    // Delete equipment
    public function delete($id) {
        // Check permission
        if (!$this->has_permission('equipment.delete')) {
            $this->session->set_flashdata('error', 'You do not have permission to delete equipment');
            redirect('equipment');
        }
        
        // Check if equipment exists
        $equipment = $this->equipment_model->get($id);
        
        if (!$equipment) {
            show_404();
        }
        
        // Check if equipment is used in bookings
        $this->load->model('booking_model');
        $bookings = $this->booking_model->get_by_equipment($id);
        
        if (!empty($bookings)) {
            $this->session->set_flashdata('error', 'Equipment cannot be deleted because it is used in bookings');
            redirect('equipment');
        }
        
        // Delete equipment
        $result = $this->equipment_model->delete($id);
        
        if ($result) {
            // Delete image if exists
            if (!empty($equipment->image) && file_exists($equipment->image)) {
                unlink($equipment->image);
            }
            
            $this->session->set_flashdata('success', 'Equipment has been deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete equipment');
        }
        
        redirect('equipment');
    }
    
    // Update equipment status (AJAX)
    public function update_status() {
        // Check permission
        if (!$this->has_permission('equipment.edit')) {
            $this->json_response(array('message' => 'You do not have permission to update equipment status'), FALSE);
            return;
        }
        
        $equipment_id = $this->input->post('equipment_id');
        $status = $this->input->post('status');
        
        if (!$equipment_id || !$status) {
            $this->json_response(array('message' => 'Equipment ID and status are required'), FALSE);
            return;
        }
        
        $result = $this->equipment_model->update_status($equipment_id, $status);
        
        if ($result) {
            $this->json_response(array('message' => 'Equipment status has been updated successfully'));
        } else {
            $this->json_response(array('message' => 'Failed to update equipment status'), FALSE);
        }
    }
    
    // Get equipment by category (AJAX)
    public function get_by_category() {
        $category = $this->input->get('category');
        
        if (!$category) {
            $this->json_response(array('message' => 'Category is required'), FALSE);
            return;
        }
        
        $equipment = $this->equipment_model->get_by_category($category);
        $this->json_response($equipment);
    }
    
    // Get equipment by status (AJAX)
    public function get_by_status() {
        $status = $this->input->get('status');
        
        if (!$status) {
            $status = 'available';
        }
        
        $equipment = $this->equipment_model->get_by_status($status);
        $this->json_response($equipment);
    }
} 