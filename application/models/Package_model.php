<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Package_model extends MY_Model {
    
    protected $table = 'packages';
    
    public function __construct() {
        parent::__construct();
    }
    
    // Get package with service type details
    public function get_with_service_type($id) {
        $this->db->select('p.*, st.name as service_type_name, st.description as service_type_description');
        $this->db->from('packages p');
        $this->db->join('service_types st', 'p.service_type_id = st.id', 'left');
        $this->db->where('p.id', $id);
        $query = $this->db->get();
        return $query->row();
    }
    
    // Get packages by service type
    public function get_by_service_type($service_type_id) {
        $this->db->where('service_type_id', $service_type_id);
        $this->db->order_by('price', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    // Get all packages with service type information
    public function get_all_with_service_type($where = array(), $order_by = NULL, $limit = NULL, $offset = NULL) {
        $this->db->select('p.*, st.name as service_type_name');
        $this->db->from('packages p');
        $this->db->join('service_types st', 'p.service_type_id = st.id', 'left');
        
        if (!empty($where)) {
            $this->db->where($where);
        }
        
        if ($order_by) {
            $this->db->order_by($order_by);
        } else {
            $this->db->order_by('p.service_type_id, p.price', 'ASC');
        }
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get all packages with service type names
    public function get_all_with_service_types() {
        $this->db->select('p.*, st.name as service_type_name');
        $this->db->from('packages p');
        $this->db->join('service_types st', 'p.service_type_id = st.id', 'left');
        $this->db->order_by('p.name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get packages with booking statistics
    public function get_with_booking_stats() {
        $this->db->select('p.*, st.name as service_type_name, COUNT(b.id) as booking_count');
        $this->db->from('packages p');
        $this->db->join('service_types st', 'p.service_type_id = st.id', 'left');
        $this->db->join('bookings b', 'p.id = b.package_id', 'left');
        $this->db->group_by('p.id, p.name, st.name');
        $this->db->order_by('booking_count', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }
} 