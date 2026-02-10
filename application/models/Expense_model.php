<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Expense_model extends CI_Model {
    
    private $table = 'expenses';
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    public function get($id) {
        $query = $this->db->get_where($this->table, array('id' => $id));
        return $query->row();
    }
    
    public function get_with_category($id) {
        $this->db->select('expenses.*, expense_categories.name as category_name');
        $this->db->from($this->table);
        $this->db->join('expense_categories', 'expense_categories.id = expenses.category_id', 'left');
        $this->db->where('expenses.id', $id);
        $query = $this->db->get();
        return $query->row();
    }
    
    public function get_all() {
        $this->db->order_by('date', 'DESC');
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    public function get_all_expenses($limit = NULL, $offset = NULL, $category_id = NULL, $from_date = NULL, $to_date = NULL) {
        $this->db->select('expenses.*, expense_categories.name as category_name');
        $this->db->from($this->table);
        $this->db->join('expense_categories', 'expense_categories.id = expenses.category_id', 'left');
        
        // Apply filters if provided
        if ($category_id) {
            $this->db->where('expenses.category_id', $category_id);
        }
        
        if ($from_date) {
            $this->db->where('expenses.date >=', $from_date);
        }
        
        if ($to_date) {
            $this->db->where('expenses.date <=', $to_date);
        }
        
        $this->db->order_by('expenses.date', 'DESC');
        
        if ($limit && $offset) {
            $this->db->limit($limit, $offset);
        } else if ($limit) {
            $this->db->limit($limit);
        }
        
        $query = $this->db->get();
        return $query->result();
    }
    
    public function count_all($category_id = NULL, $from_date = NULL, $to_date = NULL) {
        // Apply filters if provided
        if ($category_id) {
            $this->db->where('category_id', $category_id);
        }
        
        if ($from_date) {
            $this->db->where('date >=', $from_date);
        }
        
        if ($to_date) {
            $this->db->where('date <=', $to_date);
        }
        
        return $this->db->count_all_results($this->table);
    }
    
    public function get_total_amount($category_id = NULL, $from_date = NULL, $to_date = NULL) {
        $this->db->select_sum('amount');
        
        // Apply filters if provided
        if ($category_id) {
            $this->db->where('category_id', $category_id);
        }
        
        if ($from_date) {
            $this->db->where('date >=', $from_date);
        }
        
        if ($to_date) {
            $this->db->where('date <=', $to_date);
        }
        
        $query = $this->db->get($this->table);
        $result = $query->row();
        return $result->amount ?? 0;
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
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
    
    public function get_monthly_expenses($year = NULL) {
        if (!$year) {
            $year = date('Y');
        }
        
        $this->db->select('MONTH(date) as month, SUM(amount) as total');
        $this->db->from($this->table);
        $this->db->where('YEAR(date)', $year);
        $this->db->group_by('MONTH(date)');
        $this->db->order_by('MONTH(date)', 'ASC');
        
        $query = $this->db->get();
        $results = $query->result();
        
        // Initialize array with all months
        $monthly_data = array();
        for ($i = 1; $i <= 12; $i++) {
            $monthly_data[$i] = 0;
        }
        
        // Fill in data from results
        foreach ($results as $row) {
            $monthly_data[$row->month] = $row->total;
        }
        
        return $monthly_data;
    }
    
    public function get_expenses_by_category($year = NULL) {
        if (!$year) {
            $year = date('Y');
        }
        
        $this->db->select('expense_categories.name as category, SUM(expenses.amount) as total');
        $this->db->from($this->table);
        $this->db->join('expense_categories', 'expense_categories.id = expenses.category_id', 'left');
        $this->db->where('YEAR(expenses.date)', $year);
        $this->db->group_by('expenses.category_id');
        $this->db->order_by('total', 'DESC');
        
        $query = $this->db->get();
        return $query->result();
    }
    
    public function get_recent_expenses($limit = 10) {
        $this->db->select('expenses.*, expense_categories.name as category_name');
        $this->db->from($this->table);
        $this->db->join('expense_categories', 'expense_categories.id = expenses.category_id', 'left');
        $this->db->order_by('expenses.date', 'DESC');
        $this->db->limit($limit);
        
        $query = $this->db->get();
        return $query->result();
    }
} 