<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Model extends CI_Model {
    
    protected $table = '';
    protected $primary_key = 'id';
    
    public function __construct() {
        parent::__construct();
    }
    
    // Create a new record
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    // Get a record by ID
    public function get($id) {
        $this->db->where($this->primary_key, $id);
        $query = $this->db->get($this->table);
        return $query->row();
    }
    
    // Get all records
    public function get_all($where = array(), $order_by = NULL, $limit = NULL, $offset = NULL) {
        if (!empty($where)) {
            $this->db->where($where);
        }
        
        if ($order_by) {
            $this->db->order_by($order_by);
        }
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    // Update a record
    public function update($id, $data) {
        $this->db->where($this->primary_key, $id);
        $this->db->update($this->table, $data);
        return $this->db->affected_rows();
    }
    
    // Delete a record
    public function delete($id) {
        $this->db->where($this->primary_key, $id);
        $this->db->delete($this->table);
        return $this->db->affected_rows();
    }
    
    // Count records
    public function count($where = array()) {
        if (!empty($where)) {
            $this->db->where($where);
        }
        
        return $this->db->count_all_results($this->table);
    }
} 