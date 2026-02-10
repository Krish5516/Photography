<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Expense_category_model extends CI_Model {
    
    private $table = 'expense_categories';
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    public function get($id) {
        $query = $this->db->get_where($this->table, array('id' => $id));
        return $query->row();
    }
    
    public function get_all() {
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    public function count_all() {
        return $this->db->count_all($this->table);
    }
    
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }
    
    public function delete($id) {
        // First check if any expenses are using this category
        $this->db->where('category_id', $id);
        $count = $this->db->count_all_results('expenses');
        
        if ($count > 0) {
            // Category is in use, don't delete
            return false;
        }
        
        // Safe to delete
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
    
    public function get_with_count() {
        $this->db->select('expense_categories.*, COUNT(expenses.id) as expense_count');
        $this->db->from($this->table);
        $this->db->join('expenses', 'expenses.category_id = expense_categories.id', 'left');
        $this->db->group_by('expense_categories.id');
        $this->db->order_by('expense_categories.name', 'ASC');
        
        $query = $this->db->get();
        return $query->result();
    }
} 