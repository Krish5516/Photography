<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Payment Model
 * 
 * Handles payments for bookings
 */
class Payment_model extends MY_Model {
    
    protected $table = 'payments';
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Get all payments for a booking
     * 
     * @param int $booking_id Booking ID
     * @return array List of payments
     */
    public function get_by_booking($booking_id) {
        $this->db->where('booking_id', $booking_id);
        $this->db->order_by('payment_date', 'DESC');
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    /**
     * Get total amount paid for a booking
     * 
     * @param int $booking_id Booking ID
     * @return float Total amount paid
     */
    public function get_total_by_booking($booking_id) {
        $this->db->select_sum('amount');
        $this->db->where('booking_id', $booking_id);
        $query = $this->db->get($this->table);
        $result = $query->row();
        return $result->amount ? $result->amount : 0;
    }
    
    /**
     * Create a new payment
     * 
     * @param array $data Payment data
     * @return int Payment ID
     */
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }
    
    /**
     * Update a payment
     * 
     * @param int $id Payment ID
     * @param array $data Payment data
     * @return bool Success
     */
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }
    
    /**
     * Delete a payment
     * 
     * @param int $id Payment ID
     * @return bool Success
     */
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete($this->table);
    }
    
    /**
     * Get payment by ID
     * 
     * @param int $id Payment ID
     * @return object Payment object
     */
    public function get($id) {
        $this->db->where('id', $id);
        $query = $this->db->get($this->table);
        return $query->row();
    }
    
    /**
     * Get all payments with booking and client details
     * 
     * @return array List of payments
     */
    public function get_all_with_details() {
        $this->db->select('p.*, b.booking_number, c.first_name, c.last_name, c.email');
        $this->db->from($this->table . ' p');
        $this->db->join('bookings b', 'p.booking_id = b.id', 'left');
        $this->db->join('clients c', 'b.client_id = c.id', 'left');
        $this->db->order_by('p.payment_date', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
     * Get payments by date range
     * 
     * @param string $start_date Start date (YYYY-MM-DD)
     * @param string $end_date End date (YYYY-MM-DD)
     * @return array List of payments
     */
    public function get_by_date_range($start_date, $end_date) {
        $this->db->where('payment_date >=', $start_date);
        $this->db->where('payment_date <=', $end_date);
        $this->db->order_by('payment_date', 'ASC');
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    /**
     * Get payments by payment method
     * 
     * @param string $payment_method Payment method
     * @return array List of payments
     */
    public function get_by_payment_method($payment_method) {
        $this->db->where('payment_method', $payment_method);
        $this->db->order_by('payment_date', 'DESC');
        $query = $this->db->get($this->table);
        return $query->result();
    }
    
    /**
     * Get total revenue (sum of all payments)
     * 
     * @return float Total revenue
     */
    public function get_total_revenue() {
        $this->db->select_sum('amount');
        $query = $this->db->get($this->table);
        $result = $query->row();
        return $result->amount ? $result->amount : 0;
    }
} 