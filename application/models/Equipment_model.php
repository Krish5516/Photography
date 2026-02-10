<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Equipment_model extends MY_Model {
    
    protected $table = 'equipment';
    
    public function __construct() {
        parent::__construct();
    }
    
    // Get equipment by category
    public function get_by_category($category) {
        $this->db->where('category', $category);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    // Get equipment categories
    public function get_categories() {
        $this->db->distinct();
        $this->db->select('category');
        $this->db->from($this->table);
        $this->db->where('category IS NOT NULL');
        $this->db->order_by('category', 'ASC');
        $query = $this->db->get();
        
        $categories = array();
        foreach ($query->result() as $row) {
            $categories[] = (object)array('id' => $row->category, 'name' => $row->category);
        }
        
        return $categories;
    }
    
    // Get equipment by status
    public function get_by_status($status = 'available') {
        $this->db->where('status', $status);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    // Get all available equipment
    public function get_available() {
        return $this->get_by_status('available');
    }
    
    // Get equipment assigned to a booking
    public function get_booking_equipment($booking_id) {
        $this->db->select('e.*, be.quantity, be.status as assignment_status, be.checkout_time, be.checkin_time');
        $this->db->from('equipment e');
        $this->db->join('booking_equipment be', 'e.id = be.equipment_id', 'inner');
        $this->db->where('be.booking_id', $booking_id);
        $this->db->order_by('e.name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
    
    // Check if equipment is available on a specific date
    public function is_available_on_date($equipment_id, $date, $quantity = 1) {
        // First check equipment's status
        $equipment = $this->get($equipment_id);
        if (!$equipment || $equipment->status != 'available') {
            return FALSE;
        }
        
        // Then check if equipment is assigned to any booking on that date
        $this->db->select('SUM(be.quantity) as total_assigned');
        $this->db->from('booking_equipment be');
        $this->db->join('bookings b', 'be.booking_id = b.id', 'inner');
        $this->db->where('be.equipment_id', $equipment_id);
        $this->db->where('b.event_date', $date);
        $this->db->where('b.status !=', 'cancelled');
        $query = $this->db->get();
        $result = $query->row();
        
        // Check if the remaining quantity is sufficient
        if ($result && $result->total_assigned) {
            return ($quantity <= 1); // Assuming we have only one of each equipment
        }
        
        return TRUE;
    }
    
    // Update equipment status
    public function update_status($equipment_id, $status) {
        $this->db->where('id', $equipment_id);
        $this->db->update($this->table, array('status' => $status));
        return $this->db->affected_rows();
    }
    
    // Assign equipment to a booking
    public function assign_to_booking($booking_id, $equipment_id, $quantity = 1) {
        $data = array(
            'booking_id' => $booking_id,
            'equipment_id' => $equipment_id,
            'quantity' => $quantity,
            'status' => 'assigned'
        );
        
        $this->db->insert('booking_equipment', $data);
        
        // Update equipment status to in_use
        $this->update_status($equipment_id, 'in_use');
        
        return $this->db->insert_id();
    }
    
    // Check out equipment
    public function checkout($booking_id, $equipment_id) {
        $this->db->where('booking_id', $booking_id);
        $this->db->where('equipment_id', $equipment_id);
        $this->db->update('booking_equipment', array(
            'status' => 'checked_out',
            'checkout_time' => date('Y-m-d H:i:s')
        ));
        
        return $this->db->affected_rows();
    }
    
    // Check in equipment
    public function checkin($booking_id, $equipment_id) {
        $this->db->where('booking_id', $booking_id);
        $this->db->where('equipment_id', $equipment_id);
        $this->db->update('booking_equipment', array(
            'status' => 'checked_in',
            'checkin_time' => date('Y-m-d H:i:s')
        ));
        
        // Update equipment status back to available
        $this->update_status($equipment_id, 'available');
        
        return $this->db->affected_rows();
    }
    
    // Get equipment usage report
    public function get_usage_report($start_date, $end_date) {
        $this->db->select('e.id, e.name, e.category, COUNT(be.booking_id) as usage_count');
        $this->db->from('equipment e');
        $this->db->join('booking_equipment be', 'e.id = be.equipment_id', 'left');
        $this->db->join('bookings b', 'be.booking_id = b.id', 'left');
        $this->db->where('b.event_date >=', $start_date);
        $this->db->where('b.event_date <=', $end_date);
        $this->db->group_by('e.id, e.name, e.category');
        $this->db->order_by('usage_count', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }
} 