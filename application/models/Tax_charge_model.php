<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tax_charge_model extends MY_Model {
    
    protected $table = 'tax_charges';
    
    public function __construct() {
        parent::__construct();
    }
    
    // Get taxes/charges by type
    public function get_by_type($type) {
        $this->db->where('type', $type);
        $this->db->order_by('name', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    // Calculate tax/charge amount
    public function calculate_amount($tax_charge_id, $base_amount) {
        $tax_charge = $this->get($tax_charge_id);
        
        if (!$tax_charge) {
            return 0;
        }
        
        if ($tax_charge->is_percentage) {
            return ($base_amount * $tax_charge->value) / 100;
        } else {
            return $tax_charge->value;
        }
    }
    
    // Apply all applicable taxes/charges to an amount
    public function apply_charges($base_amount, $selected_tax_charges = array()) {
        $result = array(
            'base_amount' => $base_amount,
            'tax_amount' => 0,
            'fee_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => $base_amount,
            'applied_charges' => array()
        );
        
        if (empty($selected_tax_charges)) {
            return $result;
        }
        
        foreach ($selected_tax_charges as $tax_charge_id) {
            $tax_charge = $this->get($tax_charge_id);
            
            if (!$tax_charge) {
                continue;
            }
            
            $amount = $this->calculate_amount($tax_charge->id, $base_amount);
            
            $charge_data = array(
                'id' => $tax_charge->id,
                'name' => $tax_charge->name,
                'type' => $tax_charge->type,
                'value' => $tax_charge->value,
                'is_percentage' => $tax_charge->is_percentage,
                'amount' => $amount
            );
            
            $result['applied_charges'][] = $charge_data;
            
            switch ($tax_charge->type) {
                case 'tax':
                    $result['tax_amount'] += $amount;
                    $result['total_amount'] += $amount;
                    break;
                case 'fee':
                    $result['fee_amount'] += $amount;
                    $result['total_amount'] += $amount;
                    break;
                case 'discount':
                    $result['discount_amount'] += $amount;
                    $result['total_amount'] -= $amount;
                    break;
            }
        }
        
        // Ensure total is not negative
        $result['total_amount'] = max(0, $result['total_amount']);
        
        return $result;
    }
    
    // Get taxes/charges applied to a quotation
    public function get_quotation_charges($quotation_id) {
        $this->db->select('tc.*, qtc.amount');
        $this->db->from('tax_charges tc');
        $this->db->join('quotation_tax_charges qtc', 'tc.id = qtc.tax_charge_id', 'inner');
        $this->db->where('qtc.quotation_id', $quotation_id);
        $this->db->order_by('tc.type', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get taxes/charges applied to an invoice
    public function get_invoice_charges($invoice_id) {
        $this->db->select('tc.*, itc.amount');
        $this->db->from('tax_charges tc');
        $this->db->join('invoice_tax_charges itc', 'tc.id = itc.tax_charge_id', 'inner');
        $this->db->where('itc.invoice_id', $invoice_id);
        $this->db->order_by('tc.type', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
} 