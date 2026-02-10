<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Service_type_model extends MY_Model {
    
    protected $table = 'service_types';
    
    public function __construct() {
        parent::__construct();
    }
    
    // Get service type with its packages
    public function get_with_packages($id) {
        // Get service type details
        $service_type = $this->get($id);
        
        if (!$service_type) {
            return NULL;
        }
        
        // Get packages for this service type
        $this->db->where('service_type_id', $id);
        $this->db->order_by('price', 'ASC');
        $query = $this->db->get('packages');
        $service_type->packages = $query->result();
        
        return $service_type;
    }
    
    // Get all service types with their package counts
    public function get_all_with_package_counts() {
        $this->db->select('st.*, COUNT(p.id) as package_count');
        $this->db->from('service_types st');
        $this->db->join('packages p', 'st.id = p.service_type_id', 'left');
        $this->db->group_by('st.id');
        $this->db->order_by('st.name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get service types with booking stats
    public function get_with_booking_stats() {
        $this->db->select('st.*, COUNT(b.id) as booking_count, SUM(b.total_amount) as total_revenue');
        $this->db->from('service_types st');
        $this->db->join('bookings b', 'st.id = b.service_type_id', 'left');
        $this->db->group_by('st.id');
        $this->db->order_by('booking_count', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }
} 