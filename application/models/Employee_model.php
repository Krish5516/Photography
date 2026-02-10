<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee_model extends MY_Model {
    
    protected $table = 'employees';
    
    public function __construct() {
        parent::__construct();
    }
    
    // Get employee with role details
    public function get_with_role($id) {
        $this->db->select('e.*, r.name as role_name, r.permissions');
        $this->db->from('employees e');
        $this->db->join('roles r', 'e.role_id = r.id', 'left');
        $this->db->where('e.id', $id);
        $query = $this->db->get();
        return $query->row();
    }
    
    // Get all employees with role details
    public function get_all_with_roles($where = array(), $order_by = NULL, $limit = NULL, $offset = NULL) {
        $this->db->select('e.*, r.name as role_name');
        $this->db->from('employees e');
        $this->db->join('roles r', 'e.role_id = r.id', 'left');
        
        if (!empty($where)) {
            $this->db->where($where);
        }
        
        if ($order_by) {
            $this->db->order_by($order_by);
        } else {
            $this->db->order_by('e.name', 'ASC');
        }
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get employees by role type (photographer, editor, assistant)
    public function get_by_role_type($role_type) {
        $this->db->where('role_type', $role_type);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    // Get employees by availability status
    public function get_by_availability($status = 'available') {
        $this->db->where('availability_status', $status);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    // Check if employee is available on a specific date
    public function is_available_on_date($employee_id, $date, $start_time = NULL, $end_time = NULL) {
        // First check employee's availability status
        $employee = $this->get($employee_id);
        if (!$employee || $employee->availability_status != 'available') {
            return FALSE;
        }
        
        // Then check if employee is assigned to any booking on that date
        $this->db->select('b.*');
        $this->db->from('bookings b');
        $this->db->join('booking_employees be', 'b.id = be.booking_id', 'inner');
        $this->db->where('be.employee_id', $employee_id);
        $this->db->where('b.event_date', $date);
        $this->db->where('b.status !=', 'cancelled');
        
        // If specific times provided, check for overlaps
        if ($start_time && $end_time) {
            $this->db->where("(b.start_time < '$end_time' AND b.end_time > '$start_time')");
        }
        
        $query = $this->db->get();
        
        // If no bookings found, employee is available
        return ($query->num_rows() == 0);
    }
    
    // Authenticate employee login
    public function authenticate($username, $password) {
        $this->db->where('username', $username);
        $query = $this->db->get($this->table);
        
        if ($query->num_rows() == 1) {
            $employee = $query->row();
            if (password_verify($password, $employee->password)) {
                return $this->get_with_role($employee->id);
            }
        }
        
        return FALSE;
    }
    
    // Update employee's availability
    public function update_availability($employee_id, $status) {
        $this->db->where('id', $employee_id);
        $this->db->update($this->table, array('availability_status' => $status));
        return $this->db->affected_rows();
    }
    
    // Get employees assigned to a booking
    public function get_booking_employees($booking_id) {
        $this->db->select('e.*, be.role_type as assigned_role, be.check_in, be.check_out, be.attendance_status');
        $this->db->from('employees e');
        $this->db->join('booking_employees be', 'e.id = be.employee_id', 'inner');
        $this->db->where('be.booking_id', $booking_id);
        $this->db->order_by('e.name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
    
    // Calculate salary for an employee for a given period
    public function calculate_salary($employee_id, $start_date, $end_date) {
        $this->db->select('e.name, e.wage, COUNT(DISTINCT be.booking_id) as total_bookings');
        $this->db->select('SUM(TIMESTAMPDIFF(HOUR, b.start_time, b.end_time)) as total_hours');
        $this->db->select('SUM(e.wage * TIMESTAMPDIFF(HOUR, b.start_time, b.end_time)) as total_salary');
        $this->db->from('employees e');
        $this->db->join('booking_employees be', 'e.id = be.employee_id', 'inner');
        $this->db->join('bookings b', 'be.booking_id = b.id', 'inner');
        $this->db->where('e.id', $employee_id);
        $this->db->where('be.attendance_status', 'present');
        $this->db->where('b.event_date >=', $start_date);
        $this->db->where('b.event_date <=', $end_date);
        $this->db->group_by('e.id, e.name, e.wage');
        
        $query = $this->db->get();
        return $query->row();
    }
} 