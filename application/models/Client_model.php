<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Client_model extends MY_Model {
    
    protected $table = 'clients';
    
    public function __construct() {
        parent::__construct();
    }
    
    // Search clients by name or email
    public function search($search_term, $limit = 10) {
        $this->db->like('name', $search_term);
        $this->db->or_like('email', $search_term);
        $this->db->or_like('phone', $search_term);
        $this->db->order_by('name', 'ASC');
        $this->db->limit($limit);
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    // Get client with their booking history
    public function get_with_bookings($client_id) {
        // Get client details
        $client = $this->get($client_id);
        
        if (!$client) {
            return NULL;
        }
        
        // Get client's bookings
        $this->db->select('b.*, st.name as service_type, p.name as package_name, l.name as location_name');
        $this->db->from('bookings b');
        $this->db->join('service_types st', 'b.service_type_id = st.id', 'left');
        $this->db->join('packages p', 'b.package_id = p.id', 'left');
        $this->db->join('locations l', 'b.location_id = l.id', 'left');
        $this->db->where('b.client_id', $client_id);
        $this->db->order_by('b.event_date', 'DESC');
        $query = $this->db->get();
        $client->bookings = $query->result();
        
        // Get client's quotations
        $this->db->select('q.*, st.name as service_type, p.name as package_name');
        $this->db->from('quotations q');
        $this->db->join('service_types st', 'q.service_type_id = st.id', 'left');
        $this->db->join('packages p', 'q.package_id = p.id', 'left');
        $this->db->where('q.client_id', $client_id);
        $this->db->order_by('q.created_at', 'DESC');
        $query = $this->db->get();
        $client->quotations = $query->result();
        
        // Get client's CRM notes
        $this->db->select('n.*, e.name as created_by_name');
        $this->db->from('crm_notes n');
        $this->db->join('employees e', 'n.created_by = e.id', 'left');
        $this->db->where('n.client_id', $client_id);
        $this->db->order_by('n.created_at', 'DESC');
        $query = $this->db->get();
        $client->notes = $query->result();
        
        return $client;
    }
    
    // Add a CRM note for a client
    public function add_note($client_id, $note, $created_by) {
        $data = array(
            'client_id' => $client_id,
            'note' => $note,
            'created_by' => $created_by
        );
        
        $this->db->insert('crm_notes', $data);
        return $this->db->insert_id();
    }
    
    // Get recent clients with their booking count
    public function get_recent_with_stats($limit = 10) {
        $this->db->select('c.*, COUNT(b.id) as booking_count, MAX(b.event_date) as last_booking_date');
        $this->db->from('clients c');
        $this->db->join('bookings b', 'c.id = b.client_id', 'left');
        $this->db->group_by('c.id');
        $this->db->order_by('c.created_at', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get client's feedback and testimonials
    public function get_feedbacks($client_id) {
        $this->db->select('cf.*, b.booking_number, st.name as service_type');
        $this->db->from('client_feedbacks cf');
        $this->db->join('bookings b', 'cf.booking_id = b.id', 'left');
        $this->db->join('service_types st', 'b.service_type_id = st.id', 'left');
        $this->db->where('cf.client_id', $client_id);
        $this->db->order_by('cf.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }
    
    // Add client feedback
    public function add_feedback($data) {
        $this->db->insert('client_feedbacks', $data);
        return $this->db->insert_id();
    }
} 