<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Locations extends MY_Controller {
    
    protected $page_title = 'Locations';
    
    public function __construct() {
        parent::__construct();
        $this->load->model('location_model');
        $this->load->library('form_validation');
    }
    
    // List all locations
    public function index() {
        // Check permission
        if (!$this->has_permission('locations.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view locations');
            redirect('dashboard');
        }
        
        // Get all locations
        $data['locations'] = $this->location_model->get_all();
        
        // Render view
        $this->render('locations/index', $data);
    }
    
    // View location details
    public function view($id) {
        // Check permission
        if (!$this->has_permission('locations.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view locations');
            redirect('locations');
        }
        
        // Get location
        $data['locations'] = $this->location_model->get($id);
        
        if (!$data['locations']) {
            show_404();
        }
        
        // Get bookings at this location
        $this->load->model('booking_model');
        $data['bookings'] = $this->booking_model->get_by_location($id);
        
        // Render view
        $this->render('locations/view', $data);
    }
    
    // Add new location
    public function add() {
        // Check permission
        if (!$this->has_permission('locations.add')) {
            $this->session->set_flashdata('error', 'You do not have permission to add locations');
            redirect('locations');
        }
        
        // Set validation rules
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('address', 'Address', 'required');
        $this->form_validation->set_rules('city', 'City', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('locations/add');
        } else {
            // Prepare location data
            $location_data = array(
                'name' => $this->input->post('name'),
                'address' => $this->input->post('address'),
                'city' => $this->input->post('city'),
                'state' => $this->input->post('state'),
                'zip' => $this->input->post('zip'),
                'country' => $this->input->post('country'),
                'phone' => $this->input->post('phone'),
                'email' => $this->input->post('email'),
                'website' => $this->input->post('website'),
                'contact_person' => $this->input->post('contact_person'),
                'notes' => $this->input->post('notes'),
                'created_by' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            );
            
            // Insert location
            $location_id = $this->location_model->create($location_data);
            
            if ($location_id) {
                $this->session->set_flashdata('success', 'Location has been added successfully');
                redirect('locations');
            } else {
                $this->session->set_flashdata('error', 'Failed to add location');
                $this->render('locations/add');
            }
        }
    }
    
    // Edit location
    public function edit($id) {
        // Check permission
        if (!$this->has_permission('locations.edit')) {
            $this->session->set_flashdata('error', 'You do not have permission to edit locations');
            redirect('locations');
        }
        
        // Get location
        $data['location'] = $this->location_model->get($id);
        
        if (!$data['location']) {
            show_404();
        }
        
        // Set validation rules
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('address', 'Address', 'required');
        $this->form_validation->set_rules('city', 'City', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('locations/edit', $data);
        } else {
            // Prepare location data
            $location_data = array(
                'name' => $this->input->post('name'),
                'address' => $this->input->post('address'),
                'city' => $this->input->post('city'),
                'state' => $this->input->post('state'),
                'zip' => $this->input->post('zip'),
                'country' => $this->input->post('country'),
                'phone' => $this->input->post('phone'),
                'email' => $this->input->post('email'),
                'website' => $this->input->post('website'),
                'contact_person' => $this->input->post('contact_person'),
                'notes' => $this->input->post('notes'),
                'updated_by' => $this->session->userdata('user_id'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            // Update location
            $result = $this->location_model->update($id, $location_data);
            
            if ($result) {
                $this->session->set_flashdata('success', 'Location has been updated successfully');
                redirect('locations');
            } else {
                $this->session->set_flashdata('error', 'No changes were made or failed to update location');
                $this->render('locations/edit', $data);
            }
        }
    }
    
    // Delete location
    public function delete($id) {
        // Check permission
        if (!$this->has_permission('locations.delete')) {
            $this->session->set_flashdata('error', 'You do not have permission to delete locations');
            redirect('locations');
        }
        
        // Check if location exists
        $location = $this->location_model->get($id);
        
        if (!$location) {
            show_404();
        }
        
        // Check if location is used in bookings
        $this->load->model('booking_model');
        $bookings = $this->booking_model->get_by_location($id);
        
        if (!empty($bookings)) {
            $this->session->set_flashdata('error', 'Location cannot be deleted because it is used in bookings');
            redirect('locations');
        }
        
        // Delete location
        $result = $this->location_model->delete($id);
        
        if ($result) {
            $this->session->set_flashdata('success', 'Location has been deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete location');
        }
        
        redirect('locations');
    }
    
    // Search locations (AJAX)
    public function search() {
        $term = $this->input->get('term');
        
        if (!$term) {
            $this->json_response(array(), FALSE);
            return;
        }
        
        $locations = $this->location_model->search($term);
        $this->json_response($locations);
    }
} 