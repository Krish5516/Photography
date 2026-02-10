<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quotation_model extends MY_Model {
    
    protected $table = 'quotations';
    
    public function __construct() {
        parent::__construct();
        $this->load->model('tax_charge_model');
    }
    
    // Generate a new quotation number
    public function generate_quotation_number() {
        $prefix = 'Q-';
        $year = date('Y');
        $month = date('m');
        
        $this->db->select('MAX(CAST(SUBSTRING(quotation_number, 8) AS UNSIGNED)) as max_number', FALSE);
        $this->db->where("quotation_number LIKE '$prefix$year$month%'");
        $query = $this->db->get($this->table);
        $result = $query->row();
        
        $next_number = 1;
        if ($result && $result->max_number) {
            $next_number = $result->max_number + 1;
        }
        
        return $prefix . $year . $month . str_pad($next_number, 4, '0', STR_PAD_LEFT);
    }
    
    // Create a new quotation with items and taxes/charges
    public function create_with_items($quotation_data, $items = array(), $tax_charges = array()) {
        // Start transaction
        $this->db->trans_start();
        
        // Generate quotation number if not provided
        if (empty($quotation_data['quotation_number'])) {
            $quotation_data['quotation_number'] = $this->generate_quotation_number();
        }
        
        // Set valid_until date if not provided
        if (empty($quotation_data['valid_until'])) {
            $quotation_data['valid_until'] = date('Y-m-d', strtotime('+30 days'));
        }
        
        // Insert quotation
        $quotation_id = $this->create($quotation_data);
        
        // Insert quotation items
        if (!empty($items)) {
            foreach ($items as $item) {
                $item['quotation_id'] = $quotation_id;
                $this->db->insert('quotation_items', $item);
            }
        }
        
        // Insert quotation tax charges
        if (!empty($tax_charges)) {
            foreach ($tax_charges as $tax_charge) {
                $tax_charge['quotation_id'] = $quotation_id;
                $this->db->insert('quotation_tax_charges', $tax_charge);
            }
        }
        
        // Complete transaction
        $this->db->trans_complete();
        
        return ($this->db->trans_status() === FALSE) ? FALSE : $quotation_id;
    }
    
    // Get quotation with all related details
    public function get_complete($quotation_id) {
        // Get quotation details
        $quotation = $this->get($quotation_id);
        
        if (!$quotation) {
            return NULL;
        }
        
        // Get client details
        $this->db->select('id, name, email, phone, company');
        $this->db->where('id', $quotation->client_id);
        $query = $this->db->get('clients');
        $quotation->client = $query->row();
        
        // Get service type
        $this->db->select('id, name');
        $this->db->where('id', $quotation->service_type_id);
        $query = $this->db->get('service_types');
        $quotation->service_type = $query->row();
        
        // Get package if selected
        if ($quotation->package_id) {
            $this->db->select('id, name, price, features');
            $this->db->where('id', $quotation->package_id);
            $query = $this->db->get('packages');
            $quotation->package = $query->row();
        }
        
        // Get location if selected
        if ($quotation->location_id) {
            $this->db->select('id, name, address, city');
            $this->db->where('id', $quotation->location_id);
            $query = $this->db->get('locations');
            $quotation->location = $query->row();
        }
        
        // Get quotation items
        $this->db->where('quotation_id', $quotation_id);
        $query = $this->db->get('quotation_items');
        $quotation->items = $query->result();
        
        // Get taxes and charges
        $quotation->tax_charges = $this->tax_charge_model->get_quotation_charges($quotation_id);
        
        // Get created by user
        $this->db->select('id, name');
        $this->db->where('id', $quotation->created_by);
        $query = $this->db->get('employees');
        $quotation->created_by_user = $query->row();
        
        return $quotation;
    }
    
    // Update quotation status
    public function update_status($quotation_id, $status) {
        $this->db->where('id', $quotation_id);
        $this->db->update($this->table, array('status' => $status));
        return $this->db->affected_rows();
    }
    
    // Convert quotation to booking
    public function convert_to_booking($quotation_id, $booking_data = array(), $employee_ids = array(), $equipment_ids = array()) {
        // Load booking model
        $this->load->model('booking_model');
        
        // Get quotation details
        $quotation = $this->get_complete($quotation_id);
        
        if (!$quotation) {
            return FALSE;
        }
        
        // Prepare booking data
        $default_booking_data = array(
            'quotation_id' => $quotation_id,
            'client_id' => $quotation->client_id,
            'service_type_id' => $quotation->service_type_id,
            'package_id' => $quotation->package_id,
            'location_id' => $quotation->location_id,
            'event_date' => $quotation->event_date,
            'start_time' => $quotation->start_time,
            'end_time' => $quotation->end_time,
            'total_amount' => $quotation->total_amount,
            'balance_amount' => $quotation->total_amount, // Initially, balance is the full amount
            'notes' => $quotation->notes,
            'created_by' => $quotation->created_by
        );
        
        // Merge with provided booking data
        $booking_data = array_merge($default_booking_data, $booking_data);
        
        // Create booking
        $booking_id = $this->booking_model->create_with_resources($booking_data, $employee_ids, $equipment_ids);
        
        if ($booking_id) {
            // Update quotation status
            $this->update_status($quotation_id, 'accepted');
            return $booking_id;
        }
        
        return FALSE;
    }
    
    // Get recent quotations with client and service details
    public function get_recent($limit = 10) {
        $this->db->select('q.*, c.name as client_name, st.name as service_type_name');
        $this->db->from('quotations q');
        $this->db->join('clients c', 'q.client_id = c.id', 'left');
        $this->db->join('service_types st', 'q.service_type_id = st.id', 'left');
        $this->db->order_by('q.created_at', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get quotations by status
    public function get_by_status($status, $limit = NULL) {
        $this->db->select('q.*, c.name as client_name, st.name as service_type_name');
        $this->db->from('quotations q');
        $this->db->join('clients c', 'q.client_id = c.id', 'left');
        $this->db->join('service_types st', 'q.service_type_id = st.id', 'left');
        $this->db->where('q.status', $status);
        $this->db->order_by('q.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit);
        }
        
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
     * Count quotations by status
     * 
     * @param string $status Status to count (pending, accepted, declined, expired)
     * @return int Number of quotations with specified status
     */
    public function count_by_status($status) {
        $this->db->where('status', $status);
        return $this->db->count_all_results($this->table);
    }
    
    // Get quotation conversion statistics
    public function get_conversion_stats($start_date = NULL, $end_date = NULL) {
        $this->db->select('COUNT(*) as total_quotations');
        $this->db->select('SUM(CASE WHEN status = "accepted" THEN 1 ELSE 0 END) as accepted_count');
        $this->db->select('SUM(CASE WHEN status = "declined" THEN 1 ELSE 0 END) as declined_count');
        $this->db->select('SUM(CASE WHEN status = "expired" THEN 1 ELSE 0 END) as expired_count');
        $this->db->select('SUM(CASE WHEN status = "draft" OR status = "sent" THEN 1 ELSE 0 END) as pending_count');
        
        if ($start_date) {
            $this->db->where('created_at >=', $start_date);
        }
        
        if ($end_date) {
            $this->db->where('created_at <=', $end_date);
        }
        
        $query = $this->db->get($this->table);
        return $query->row();
    }
    
    // Get all quotations with client information
    public function get_all_with_clients() {
        $this->db->select('q.*, c.name as client_name, st.name as service_type_name');
        $this->db->from('quotations q');
        $this->db->join('clients c', 'q.client_id = c.id', 'left');
        $this->db->join('service_types st', 'q.service_type_id = st.id', 'left');
        $this->db->order_by('q.created_at', 'DESC');
        
        // Apply filters if any
        if ($this->input->get('status')) {
            $this->db->where('q.status', $this->input->get('status'));
        }
        
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
     * Update quotation with items and tax charges
     * 
     * @param int $quotation_id ID of quotation to update
     * @param array $quotation_data Data for quotation
     * @param array $items Array of quotation items
     * @param array $tax_charges Array of tax charges
     * @return boolean True on success, false on failure
     */
    public function update_with_items($quotation_id, $quotation_data, $items = array(), $tax_charges = array()) {
        // Start transaction
        $this->db->trans_start();
        
        // Update quotation
        $this->db->where('id', $quotation_id);
        $this->db->update($this->table, $quotation_data);
        
        // Delete existing items
        $this->db->where('quotation_id', $quotation_id);
        $this->db->delete('quotation_items');
        
        // Add new items
        if (!empty($items)) {
            foreach ($items as $item) {
                $item['quotation_id'] = $quotation_id;
                $this->db->insert('quotation_items', $item);
            }
        }
        
        // Delete existing tax charges
        $this->db->where('quotation_id', $quotation_id);
        $this->db->delete('quotation_tax_charges');
        
        // Add new tax charges
        if (!empty($tax_charges)) {
            foreach ($tax_charges as $tax) {
                $tax['quotation_id'] = $quotation_id;
                $this->db->insert('quotation_tax_charges', $tax);
            }
        }
        
        // Commit transaction
        $this->db->trans_complete();
        
        return $this->db->trans_status();
    }
    
    /**
     * Get the latest quotation number from the database
     * 
     * @return string|null Returns latest quotation number or null if no quotations exist
     */
    public function get_latest_quotation_number() {
        $this->db->select('quotation_number');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get($this->table);
        
        $result = $query->row();
        return ($result) ? $result->quotation_number : null;
    }
} 