<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Location_model extends MY_Model {
    
    protected $table = 'locations';
    
    public function __construct() {
        parent::__construct();
    }
    
    // Search locations by name or city
    public function search($search_term, $limit = 10) {
        $this->db->like('name', $search_term);
        $this->db->or_like('city', $search_term);
        $this->db->or_like('address', $search_term);
        $this->db->order_by('name', 'ASC');
        $this->db->limit($limit);
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    // Get locations with booking statistics
    public function get_with_booking_stats() {
        $this->db->select('l.*, COUNT(b.id) as booking_count');
        $this->db->from('locations l');
        $this->db->join('bookings b', 'l.id = b.location_id', 'left');
        $this->db->group_by('l.id');
        $this->db->order_by('booking_count', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get locations by city
    public function get_by_city($city) {
        $this->db->where('city', $city);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    // Get unique cities
    public function get_unique_cities() {
        $this->db->select('city');
        $this->db->distinct();
        $this->db->where('city IS NOT NULL');
        $this->db->where('city !=', '');
        $this->db->order_by('city', 'ASC');
        $query = $this->db->get($this->table);
        
        $cities = array();
        foreach ($query->result() as $row) {
            $cities[] = $row->city;
        }
        
        return $cities;
    }
} 