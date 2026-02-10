<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Booking_model extends MY_Model {
    
    protected $table = 'bookings';
    
    public function __construct() {
        parent::__construct();
        $this->load->model('employee_model');
        $this->load->model('equipment_model');
    }
    
    /**
     * Count all bookings
     * 
     * @return int
     */
    public function count_all() {
        return $this->db->count_all($this->table);
    }
    
    /**
     * Count upcoming bookings with event dates in the future
     * 
     * @return int
     */
    public function count_upcoming() {
        $today = date('Y-m-d');
        $this->db->where('event_date >=', $today);
        $this->db->where('status !=', 'cancelled');
        return $this->db->count_all_results($this->table);
    }
    
    // Generate a new booking number
    public function generate_booking_number() {
        $prefix = 'B-';
        $year = date('Y');
        $month = date('m');
        
        $this->db->select('MAX(CAST(SUBSTRING(booking_number, 8) AS UNSIGNED)) as max_number', FALSE);
        $this->db->where("booking_number LIKE '$prefix$year$month%'");
        $query = $this->db->get($this->table);
        $result = $query->row();
        
        $next_number = 1;
        if ($result && $result->max_number) {
            $next_number = $result->max_number + 1;
        }
        
        return $prefix . $year . $month . str_pad($next_number, 4, '0', STR_PAD_LEFT);
    }
    
    // Create a new booking with assigned employees and equipment
    public function create_with_resources($booking_data, $employee_ids = array(), $equipment_ids = array()) {
        // Start transaction
        $this->db->trans_start();
        
        // Generate booking number if not provided
        if (empty($booking_data['booking_number'])) {
            $booking_data['booking_number'] = $this->generate_booking_number();
        }
        
        // Set payment status based on advance amount
        if (isset($booking_data['advance_amount']) && $booking_data['advance_amount'] > 0) {
            if ($booking_data['advance_amount'] >= $booking_data['total_amount']) {
                $booking_data['payment_status'] = 'completed';
                $booking_data['balance_amount'] = 0;
            } else {
                $booking_data['payment_status'] = 'partial';
                $booking_data['balance_amount'] = $booking_data['total_amount'] - $booking_data['advance_amount'];
            }
        }
        
        // Insert booking
        $booking_id = $this->create($booking_data);
        
        // Assign employees to the booking
        if (!empty($employee_ids)) {
            foreach ($employee_ids as $role_type => $ids) {
                if (!is_array($ids)) {
                    $ids = array($ids);
                }
                
                foreach ($ids as $employee_id) {
                    $employee_data = array(
                        'booking_id' => $booking_id,
                        'employee_id' => $employee_id,
                        'role_type' => $role_type
                    );
                    
                    $this->db->insert('booking_employees', $employee_data);
                }
            }
        }
        
        // Assign equipment to the booking
        if (!empty($equipment_ids)) {
            foreach ($equipment_ids as $equipment_id => $quantity) {
                $equipment_data = array(
                    'booking_id' => $booking_id,
                    'equipment_id' => $equipment_id,
                    'quantity' => $quantity,
                    'status' => 'assigned'
                );
                
                $this->db->insert('booking_equipment', $equipment_data);
                
                // Update equipment status
                $this->equipment_model->update_status($equipment_id, 'in_use');
            }
        }
        
        // Complete transaction
        $this->db->trans_complete();
        
        return ($this->db->trans_status() === FALSE) ? FALSE : $booking_id;
    }
    
    // Get booking with all related details
    public function get_complete($booking_id) {
        // Get booking details
        $booking = $this->get($booking_id);
        
        if (!$booking) {
            return NULL;
        }
        
        // Get client details
        $this->db->select('id, name, email, phone, company');
        $this->db->where('id', $booking->client_id);
        $query = $this->db->get('clients');
        $booking->client = $query->row();
        
        // Add client_name property
        if (isset($booking->client)) {
            $booking->client_name = $booking->client->name;
        } else {
            $booking->client_name = 'N/A';
        }
        
        // Get service type
        $this->db->select('id, name');
        $this->db->where('id', $booking->service_type_id);
        $query = $this->db->get('service_types');
        $booking->service_type = $query->row();
        
        // Add service_name property
        if (isset($booking->service_type)) {
            $booking->service_name = $booking->service_type->name;
        } else {
            $booking->service_name = 'N/A';
        }
        
        // Get package if selected
        if ($booking->package_id) {
            $this->db->select('id, name, price, features');
            $this->db->where('id', $booking->package_id);
            $query = $this->db->get('packages');
            $booking->package = $query->row();
            
            // Add package_name property
            if (isset($booking->package)) {
                $booking->package_name = $booking->package->name;
            } else {
                $booking->package_name = 'N/A';
            }
        } else {
            $booking->package_name = 'N/A';
        }
        
        // Get location if selected
        if ($booking->location_id) {
            $this->db->select('id, name, address, city');
            $this->db->where('id', $booking->location_id);
            $query = $this->db->get('locations');
            $booking->location = $query->row();
            
            // Add location_name property
            if (isset($booking->location)) {
                $booking->location_name = $booking->location->name;
            } else {
                $booking->location_name = 'N/A';
            }
        } else {
            $booking->location_name = 'N/A';
        }
        
        // Get assigned employees
        $booking->employees = $this->employee_model->get_booking_employees($booking_id);
        
        // Get assigned equipment
        $booking->equipment = $this->equipment_model->get_booking_equipment($booking_id);
        
        // Get payments
        $this->db->where('booking_id', $booking_id);
        $this->db->order_by('payment_date', 'DESC');
        $query = $this->db->get('payments');
        $booking->payments = $query->result();
        
        // Add amount_paid and balance_due properties
        $booking->amount_paid = isset($booking->advance_amount) ? $booking->advance_amount : 0;
        $booking->balance_due = isset($booking->total_amount) ? $booking->total_amount - $booking->amount_paid : 0;
        
        // Get tasks
        $this->db->select('t.*, e.name as assigned_to_name');
        $this->db->from('tasks t');
        $this->db->join('employees e', 't.assigned_to = e.id', 'left');
        $this->db->where('t.booking_id', $booking_id);
        $this->db->order_by('t.due_date', 'ASC');
        $query = $this->db->get();
        $booking->tasks = $query->result();
        
        // Get invoices
        $this->db->where('booking_id', $booking_id);
        $this->db->order_by('issue_date', 'DESC');
        $query = $this->db->get('invoices');
        $booking->invoices = $query->result();
        
        // Get job sheets
        $this->db->where('booking_id', $booking_id);
        $query = $this->db->get('job_sheets');
        $booking->job_sheets = $query->result();
        
        // Get deliveries
        $this->db->where('booking_id', $booking_id);
        $query = $this->db->get('deliveries');
        $booking->deliveries = $query->result();
        
        // Get quotation if created from a quotation
        if ($booking->quotation_id) {
            $this->load->model('quotation_model');
            $booking->quotation = $this->quotation_model->get($booking->quotation_id);
        }
        
        // Get created by user
        $this->db->select('id, name');
        $this->db->where('id', $booking->created_by);
        $query = $this->db->get('employees');
        $booking->created_by_user = $query->row();
        
        // Add created_by_name property
        if (isset($booking->created_by_user)) {
            $booking->created_by_name = $booking->created_by_user->name;
        } else {
            $booking->created_by_name = 'N/A';
        }
        
        return $booking;
    }
    
    // Update booking status
    public function update_status($booking_id, $status) {
        $this->db->where('id', $booking_id);
        $this->db->update($this->table, array('status' => $status));
        return $this->db->affected_rows();
    }
    
    // Update payment status and balance amount
    public function update_payment_info($booking_id, $advance_amount) {
        $booking = $this->get($booking_id);
        
        if (!$booking) {
            return FALSE;
        }
        
        $total_amount = $booking->total_amount;
        $balance_amount = $total_amount - $advance_amount;
        
        $payment_status = 'pending';
        if ($advance_amount >= $total_amount) {
            $payment_status = 'completed';
            $balance_amount = 0;
        } else if ($advance_amount > 0) {
            $payment_status = 'partial';
        }
        
        $this->db->where('id', $booking_id);
        $this->db->update($this->table, array(
            'advance_amount' => $advance_amount,
            'balance_amount' => $balance_amount,
            'payment_status' => $payment_status
        ));
        
        return $this->db->affected_rows();
    }
    
    // Add a payment
    public function add_payment($payment_data) {
        // Start transaction
        $this->db->trans_start();
        
        // Insert payment
        $this->db->insert('payments', $payment_data);
        
        // Update booking payment status
        $booking_id = $payment_data['booking_id'];
        
        // Get total payments for this booking
        $this->db->select_sum('amount');
        $this->db->where('booking_id', $booking_id);
        $query = $this->db->get('payments');
        $result = $query->row();
        $total_paid = $result->amount;
        
        // Update booking payment info
        $this->update_payment_info($booking_id, $total_paid);
        
        // Complete transaction
        $this->db->trans_complete();
        
        return ($this->db->trans_status() === FALSE) ? FALSE : $this->db->insert_id();
    }
    
    // Assign employee to booking
    public function assign_employee($booking_id, $employee_id, $role_type) {
        $data = array(
            'booking_id' => $booking_id,
            'employee_id' => $employee_id,
            'role_type' => $role_type
        );
        
        $this->db->insert('booking_employees', $data);
        return $this->db->insert_id();
    }
    
    // Remove employee from booking
    public function remove_employee($booking_id, $employee_id) {
        $this->db->where('booking_id', $booking_id);
        $this->db->where('employee_id', $employee_id);
        $this->db->delete('booking_employees');
        return $this->db->affected_rows();
    }
    
    // Update employee attendance
    public function update_attendance($booking_id, $employee_id, $status, $check_in = NULL, $check_out = NULL) {
        $data = array('attendance_status' => $status);
        
        if ($check_in) {
            $data['check_in'] = $check_in;
        }
        
        if ($check_out) {
            $data['check_out'] = $check_out;
        }
        
        $this->db->where('booking_id', $booking_id);
        $this->db->where('employee_id', $employee_id);
        $this->db->update('booking_employees', $data);
        
        return $this->db->affected_rows();
    }
    
    // Create a task for the booking
    public function create_task($task_data) {
        $this->db->insert('tasks', $task_data);
        return $this->db->insert_id();
    }
    
    // Update task status
    public function update_task_status($task_id, $status) {
        $this->db->where('id', $task_id);
        $this->db->update('tasks', array('status' => $status));
        return $this->db->affected_rows();
    }
    
    // Create a job sheet for the booking
    public function create_job_sheet($job_sheet_data, $timeline_items = array()) {
        // Start transaction
        $this->db->trans_start();
        
        // Insert job sheet
        $this->db->insert('job_sheets', $job_sheet_data);
        $job_sheet_id = $this->db->insert_id();
        
        // Insert timeline items
        if (!empty($timeline_items)) {
            foreach ($timeline_items as $item) {
                $item['job_sheet_id'] = $job_sheet_id;
                $this->db->insert('job_sheet_timelines', $item);
            }
        }
        
        // Complete transaction
        $this->db->trans_complete();
        
        return ($this->db->trans_status() === FALSE) ? FALSE : $job_sheet_id;
    }
    
    // Record delivery details
    public function record_delivery($delivery_data) {
        $this->db->insert('deliveries', $delivery_data);
        
        // If delivery is completed, update booking status
        if ($delivery_data['status'] == 'completed') {
            $this->update_status($delivery_data['booking_id'], 'completed');
        }
        
        return $this->db->insert_id();
    }
    
    /**
     * Get bookings for a specific client
     * 
     * @param int $client_id Client ID
     * @return array List of bookings
     */
    public function get_by_client($client_id) {
        $this->db->select('b.*, st.name as service_type, p.name as package_name, l.name as location_name');
        $this->db->from($this->table . ' b');
        $this->db->join('service_types st', 'b.service_type_id = st.id', 'left');
        $this->db->join('packages p', 'b.package_id = p.id', 'left');
        $this->db->join('locations l', 'b.location_id = l.id', 'left');
        $this->db->where('b.client_id', $client_id);
        $this->db->order_by('b.event_date', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get upcoming bookings
    public function get_upcoming($limit = 10) {
        $today = date('Y-m-d');
        
        $this->db->select('b.*, c.name as client_name, st.name as service_type_name');
        $this->db->from('bookings b');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->join('service_types st', 'b.service_type_id = st.id', 'left');
        $this->db->where('b.event_date >=', $today);
        $this->db->where('b.status', 'confirmed');
        $this->db->order_by('b.event_date', 'ASC');
        $this->db->limit($limit);
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Get bookings for a specific date range
    public function get_by_date_range($start_date, $end_date, $status = NULL) {
        $this->db->select('b.*, c.name as client_name, st.name as service_type_name');
        $this->db->from('bookings b');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->join('service_types st', 'b.service_type_id = st.id', 'left');
        $this->db->where('b.event_date >=', $start_date);
        $this->db->where('b.event_date <=', $end_date);
        
        if ($status) {
            $this->db->where('b.status', $status);
        }
        
        $this->db->order_by('b.event_date', 'ASC');
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Get bookings with pending payments
    public function get_pending_payments() {
        $this->db->select('b.*, c.name as client_name, c.email, c.phone');
        $this->db->from('bookings b');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->where('b.payment_status !=', 'completed');
        $this->db->where('b.balance_amount >', 0);
        $this->db->order_by('b.event_date', 'ASC');
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Get monthly booking statistics
    public function get_monthly_stats($year = NULL) {
        if (!$year) {
            $year = date('Y');
        }
        
        $this->db->select('MONTH(created_at) as month');
        $this->db->select('COUNT(*) as booking_count');
        $this->db->select('SUM(total_amount) as total_revenue');
        $this->db->from($this->table);
        $this->db->where('YEAR(created_at)', $year);
        $this->db->group_by('MONTH(created_at)');
        $this->db->order_by('MONTH(created_at)', 'ASC');
        $query = $this->db->get();
        
        $monthly_stats = array_fill(1, 12, array('booking_count' => 0, 'total_revenue' => 0));
        
        foreach ($query->result() as $row) {
            $monthly_stats[$row->month] = array(
                'booking_count' => $row->booking_count,
                'total_revenue' => $row->total_revenue
            );
        }
        
        return $monthly_stats;
    }
    
    /**
     * Get bookings for a specific employee
     * 
     * @param int $employee_id Employee ID
     * @param string $start_date Optional start date filter
     * @param string $end_date Optional end date filter
     * @return array Bookings assigned to the employee
     */
    public function get_for_employee($employee_id, $start_date = NULL, $end_date = NULL, $limit = NULL, $offset = NULL) {
        $this->db->select('b.id, b.booking_number, b.event_date, b.start_time, b.end_time, b.status, b.total_amount, 
                          c.name as client_name, c.phone as client_phone, 
                          st.name as service_name, 
                          l.name as location_name');
        $this->db->from('bookings b');
        $this->db->join('booking_employees be', 'b.id = be.booking_id', 'inner');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->join('service_types st', 'b.service_type_id = st.id', 'left');
        $this->db->join('locations l', 'b.location_id = l.id', 'left');
        $this->db->where('be.employee_id', $employee_id);
        
        // Apply date filters if provided
        if ($start_date) {
            $this->db->where('b.event_date >=', $start_date);
        }
        if ($end_date) {
            $this->db->where('b.event_date <=', $end_date);
        }
        
        // Order by upcoming events
        $this->db->order_by('b.event_date', 'ASC');
        
        // Apply pagination if provided
        if ($limit !== NULL && $offset !== NULL) {
            $this->db->limit($limit, $offset);
        } else if ($limit !== NULL) {
            $this->db->limit($limit);
        }
        
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
     * Get bookings formatted for calendar events
     * 
     * @param string $start_date Start date (YYYY-MM-DD)
     * @param string $end_date End date (YYYY-MM-DD)
     * @return array Bookings with client and service info
     */
    public function get_calendar_events($start_date = NULL, $end_date = NULL) {
        $this->db->select('b.id, b.booking_number, b.event_date, b.start_time, b.end_time, b.status, b.client_id, b.service_type_id, b.location_id, b.total_amount, c.name as client_name, st.name as service_name');
        $this->db->from('bookings b');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->join('service_types st', 'b.service_type_id = st.id', 'left');
        
        // Filter by date range if provided
        if ($start_date && $end_date) {
            $this->db->where('b.event_date >=', $start_date);
            $this->db->where('b.event_date <=', $end_date);
        }
        
        $query = $this->db->get();
        
        return $query->result();
    }
    
    /**
     * Get all bookings with client information
     * 
     * @return array List of bookings with client data
     */
    public function get_all_with_clients($limit = NULL, $offset = NULL) {
        $this->db->select('b.*, c.name as client_name, c.email as client_email, c.phone as client_phone, st.name as service_name');
        $this->db->from('bookings b');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->join('service_types st', 'b.service_type_id = st.id', 'left');
        $this->db->order_by('b.event_date', 'DESC');
        
        if ($limit && $offset) {
            $this->db->limit($limit, $offset);
        } else if ($limit) {
            $this->db->limit($limit);
        }
        
        $query = $this->db->get();
        
        return $query->result();
    }
    
    /**
     * Get employees assigned to a specific booking
     * 
     * @param int $booking_id The booking ID
     * @return array List of employees assigned to the booking
     */
    public function get_assigned_employees($booking_id) {
        $this->db->select('be.employee_id, be.role_type, e.name');
        $this->db->from('booking_employees be');
        $this->db->join('employees e', 'be.employee_id = e.id', 'left');
        $this->db->where('be.booking_id', $booking_id);
        $query = $this->db->get();
        
        return $query->result();
    }
    
    /**
     * Get equipment assigned to a specific booking
     * 
     * @param int $booking_id The booking ID
     * @return array List of equipment assigned to the booking
     */
    public function get_assigned_equipment($booking_id) {
        $this->db->select('be.equipment_id, be.quantity, be.status, e.name');
        $this->db->from('booking_equipment be');
        $this->db->join('equipment e', 'be.equipment_id = e.id', 'left');
        $this->db->where('be.booking_id', $booking_id);
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Get the booking number for a specific booking ID
    public function get_booking_number($booking_id) {
        $this->db->select('booking_number');
        $this->db->where('id', $booking_id);
        $query = $this->db->get($this->table);
        $booking = $query->row();
        
        return $booking ? $booking->booking_number : null;
    }
    
    /**
     * Check if a booking exists
     * 
     * @param int $booking_id The booking ID to check
     * @return bool True if the booking exists, false otherwise
     */
    public function exists($booking_id) {
        $this->db->where('id', $booking_id);
        $query = $this->db->get($this->table, 1);
        return ($query->num_rows() > 0);
    }
} 