<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Job Sheet Model
 * 
 * Handles job sheets for bookings
 */
class Job_sheet_model extends MY_Model {
    
    protected $table = 'job_sheets';
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Get all job sheets for a booking
     * 
     * @param int $booking_id Booking ID
     * @return array List of job sheets
     */
    public function get_by_booking($booking_id) {
        $this->db->where('booking_id', $booking_id);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    /**
     * Create a new job sheet
     * 
     * @param array $data Job sheet data
     * @return int Job sheet ID
     */
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update a job sheet
     * 
     * @param int $id Job sheet ID
     * @param array $data Job sheet data
     * @return bool Success
     */
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }
    
    /**
     * Delete a job sheet
     * 
     * @param int $id Job sheet ID
     * @return bool Success
     */
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
    
    /**
     * Get job sheet by ID
     * 
     * @param int $id Job sheet ID
     * @return object Job sheet object
     */
    public function get($id) {
        $this->db->where('id', $id);
        $query = $this->db->get($this->table);
        return $query->row();
    }
    
    /**
     * Get job sheet with booking details
     * 
     * @param int $id Job sheet ID
     * @return object Job sheet with booking details
     */
    public function get_with_booking($id) {
        $this->db->select('js.*, b.booking_number, b.event_date, b.start_time, b.end_time, c.first_name, c.last_name, c.email, c.phone');
        $this->db->from($this->table . ' js');
        $this->db->join('bookings b', 'js.booking_id = b.id', 'left');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->where('js.id', $id);
        $query = $this->db->get();
        return $query->row();
    }
    
    /**
     * Get all job sheets with booking details
     * 
     * @return array List of job sheets with booking details
     */
    public function get_all_with_bookings() {
        $this->db->select('js.*, b.booking_number, b.event_date, c.first_name, c.last_name');
        $this->db->from($this->table . ' js');
        $this->db->join('bookings b', 'js.booking_id = b.id', 'left');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->order_by('js.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
     * Get job sheets by date range
     * 
     * @param string $start_date Start date (YYYY-MM-DD)
     * @param string $end_date End date (YYYY-MM-DD)
     * @return array List of job sheets
     */
    public function get_by_date_range($start_date, $end_date) {
        $this->db->select('js.*, b.booking_number, b.event_date, c.first_name, c.last_name');
        $this->db->from($this->table . ' js');
        $this->db->join('bookings b', 'js.booking_id = b.id', 'left');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->where('b.event_date >=', $start_date);
        $this->db->where('b.event_date <=', $end_date);
        $this->db->order_by('b.event_date', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
     * Get job sheets by employee
     * 
     * @param int $employee_id Employee ID
     * @return array List of job sheets
     */
    public function get_by_employee($employee_id) {
        $this->db->select('js.*, b.booking_number, b.event_date, c.first_name, c.last_name');
        $this->db->from($this->table . ' js');
        $this->db->join('bookings b', 'js.booking_id = b.id', 'left');
        $this->db->join('booking_employees be', 'b.id = be.booking_id', 'left');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->where('be.employee_id', $employee_id);
        $this->db->group_by('js.id');
        $this->db->order_by('b.event_date', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }
} 