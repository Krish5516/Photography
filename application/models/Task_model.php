<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task_model extends MY_Model {
    
    protected $table = 'tasks';
    
    public function __construct() {
        parent::__construct();
    }
    
    // Get task with related details
    public function get_with_details($task_id) {
        $this->db->select('t.*, b.booking_number, b.event_date, c.name as client_name');
        $this->db->select('e1.name as assigned_to_name, e2.name as created_by_name');
        $this->db->from('tasks t');
        $this->db->join('bookings b', 't.booking_id = b.id', 'left');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->join('employees e1', 't.assigned_to = e1.id', 'left');
        $this->db->join('employees e2', 't.created_by = e2.id', 'left');
        $this->db->where('t.id', $task_id);
        $query = $this->db->get();
        return $query->row();
    }
    
    // Get tasks assigned to an employee
    public function get_by_employee($employee_id, $status = NULL) {
        $this->db->select('t.*, b.booking_number, b.event_date, c.name as client_name');
        $this->db->from('tasks t');
        $this->db->join('bookings b', 't.booking_id = b.id', 'left');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->where('t.assigned_to', $employee_id);
        
        if ($status) {
            $this->db->where('t.status', $status);
        }
        
        $this->db->order_by('t.due_date', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get tasks for a booking
    public function get_by_booking($booking_id) {
        $this->db->select('t.*, e.name as assigned_to_name');
        $this->db->from('tasks t');
        $this->db->join('employees e', 't.assigned_to = e.id', 'left');
        $this->db->where('t.booking_id', $booking_id);
        $this->db->order_by('t.due_date', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
    
    // Update task status
    public function update_status($task_id, $status) {
        $this->db->where('id', $task_id);
        $this->db->update($this->table, array('status' => $status));
        return $this->db->affected_rows();
    }
    
    // Get upcoming/overdue tasks
    public function get_upcoming_overdue($limit = 10) {
        $today = date('Y-m-d');
        
        $this->db->select('t.*, b.booking_number, c.name as client_name, e.name as assigned_to_name');
        $this->db->select("CASE WHEN t.due_date < '$today' THEN 'overdue' ELSE 'upcoming' END as time_status", FALSE);
        $this->db->from('tasks t');
        $this->db->join('bookings b', 't.booking_id = b.id', 'left');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->join('employees e', 't.assigned_to = e.id', 'left');
        $this->db->where('t.status', 'pending');
        $this->db->or_where('t.status', 'in_progress');
        $this->db->order_by('t.due_date', 'ASC');
        $this->db->limit($limit);
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Get task completion statistics by type
    public function get_stats_by_type() {
        $this->db->select('task_type');
        $this->db->select('COUNT(*) as total_count');
        $this->db->select('SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed_count');
        $this->db->select('SUM(CASE WHEN status = "in_progress" THEN 1 ELSE 0 END) as in_progress_count');
        $this->db->select('SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_count');
        $this->db->select('SUM(CASE WHEN status = "cancelled" THEN 1 ELSE 0 END) as cancelled_count');
        $this->db->from($this->table);
        $this->db->group_by('task_type');
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Get task completion statistics by employee
    public function get_stats_by_employee() {
        $this->db->select('e.id, e.name');
        $this->db->select('COUNT(t.id) as total_count');
        $this->db->select('SUM(CASE WHEN t.status = "completed" THEN 1 ELSE 0 END) as completed_count');
        $this->db->select('SUM(CASE WHEN t.status = "in_progress" THEN 1 ELSE 0 END) as in_progress_count');
        $this->db->select('SUM(CASE WHEN t.status = "pending" THEN 1 ELSE 0 END) as pending_count');
        $this->db->select('SUM(CASE WHEN t.status = "cancelled" THEN 1 ELSE 0 END) as cancelled_count');
        $this->db->from('employees e');
        $this->db->join('tasks t', 'e.id = t.assigned_to', 'left');
        $this->db->group_by('e.id, e.name');
        $this->db->having('COUNT(t.id) >', 0);
        $this->db->order_by('completed_count', 'DESC');
        $query = $this->db->get();
        
        return $query->result();
    }
    
    /**
     * Get tasks assigned to a specific employee
     * 
     * @param int $employee_id Employee ID
     * @param int $limit Maximum number of tasks to return (optional)
     * @return array List of tasks
     */
    public function get_assigned_tasks($employee_id, $limit = NULL) {
        $this->db->select('t.*, b.booking_number, b.event_date, c.name as client_name');
        $this->db->from('tasks t');
        $this->db->join('bookings b', 't.booking_id = b.id', 'left');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->where('t.assigned_to', $employee_id);
        $this->db->where_in('t.status', array('pending', 'in_progress'));
        $this->db->order_by('t.due_date', 'ASC');
        
        if ($limit !== NULL) {
            $this->db->limit($limit);
        }
        
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
     * Get all tasks with related information
     * 
     * @param string $status Filter by status (optional)
     * @param int $employee_id Filter by assigned employee (optional)
     * @param string $priority Filter by priority (optional)
     * @return array List of tasks with related information
     */
    public function get_all_with_related($status = NULL, $employee_id = NULL, $priority = NULL) {
        $this->db->select('t.*, b.booking_number, b.event_date, c.name as client_name');
        $this->db->select('e1.name as assigned_to_name, e2.name as assigned_by_name');
        $this->db->from('tasks t');
        $this->db->join('bookings b', 't.booking_id = b.id', 'left');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->join('employees e1', 't.assigned_to = e1.id', 'left');
        $this->db->join('employees e2', 't.created_by = e2.id', 'left');
        
        // Apply filters if provided
        if ($status) {
            $this->db->where('t.status', $status);
        }
        
        if ($employee_id) {
            $this->db->where('t.assigned_to', $employee_id);
        }
        
        if ($priority) {
            $this->db->where('t.priority', $priority);
        }
        
        $this->db->order_by('t.due_date', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
     * Create a new task with proper handling of assigned_by field
     * 
     * @param array $data Task data
     * @return int|bool New task ID or FALSE on failure 
     */
    public function create($data) {
        // If assigned_by is not set but created_by is, use created_by value
        if (!isset($data['assigned_by']) && isset($data['created_by'])) {
            $data['assigned_by'] = $data['created_by'];
        }
        
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
} 