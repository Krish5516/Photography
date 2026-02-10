<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoice_model extends MY_Model {
    
    protected $table = 'invoices';
    
    public function __construct() {
        parent::__construct();
        $this->load->model('tax_charge_model');
    }
    
    /**
     * Get all invoices with client info
     * 
     * @param int $limit Number of records to retrieve
     * @param int $offset Starting point for retrieval
     * @return array
     */
    public function get_all_with_clients($limit = NULL, $offset = NULL) {
        $this->db->select('invoices.*, clients.name as client_name, bookings.booking_number');
        $this->db->from('invoices');
        $this->db->join('clients', 'clients.id = invoices.client_id', 'left');
        $this->db->join('bookings', 'bookings.id = invoices.booking_id', 'left');
        $this->db->order_by('invoices.created_at', 'DESC');
        
        if ($limit && $offset !== NULL) {
            $this->db->limit($limit, $offset);
        } else if ($limit) {
            $this->db->limit($limit);
        }
        
        return $this->db->get()->result();
    }
    
    /**
     * Count all invoices
     * 
     * @return int
     */
    public function count_all() {
        return $this->db->count_all('invoices');
    }
    
    // Generate a new invoice number
    public function generate_invoice_number() {
        $prefix = 'INV-';
        $year = date('Y');
        $month = date('m');
        
        $this->db->select('MAX(CAST(SUBSTRING(invoice_number, 9) AS UNSIGNED)) as max_number', FALSE);
        $this->db->where("invoice_number LIKE '$prefix$year$month%'");
        $query = $this->db->get($this->table);
        $result = $query->row();
        
        $next_number = 1;
        if ($result && $result->max_number) {
            $next_number = $result->max_number + 1;
        }
        
        return $prefix . $year . $month . str_pad($next_number, 4, '0', STR_PAD_LEFT);
    }
    
    // Create a new invoice with items and taxes/charges
    public function create_with_items($invoice_data, $items = array(), $tax_charges = array()) {
        // Start transaction
        $this->db->trans_start();
        
        // Generate invoice number if not provided
        if (empty($invoice_data['invoice_number'])) {
            $invoice_data['invoice_number'] = $this->generate_invoice_number();
        }
        
        // Set default paid_amount if not provided
        if (!isset($invoice_data['paid_amount'])) {
            $invoice_data['paid_amount'] = 0;
        }
        
        // Set balance amount
        if (isset($invoice_data['paid_amount'])) {
            $invoice_data['balance'] = $invoice_data['total_amount'] - $invoice_data['paid_amount'];
        } else {
            $invoice_data['balance'] = $invoice_data['total_amount'];
        }
        
        // Set status based on payment
        if ($invoice_data['balance'] <= 0) {
            $invoice_data['status'] = 'paid';
        } else if ($invoice_data['paid_amount'] > 0) {
            $invoice_data['status'] = 'partial';
        } else {
            $invoice_data['status'] = 'pending';
        }
        
        // Insert invoice
        $invoice_id = $this->create($invoice_data);
        
        // Insert invoice items
        if (!empty($items)) {
            foreach ($items as $item) {
                $item['invoice_id'] = $invoice_id;
                $this->db->insert('invoice_items', $item);
            }
        }
        
        // Insert invoice tax charges
        if (!empty($tax_charges)) {
            foreach ($tax_charges as $tax_charge) {
                $tax_charge['invoice_id'] = $invoice_id;
                $this->db->insert('invoice_tax_charges', $tax_charge);
            }
        }
        
        // Complete transaction
        $this->db->trans_complete();
        
        return ($this->db->trans_status() === FALSE) ? FALSE : $invoice_id;
    }
    
    // Get invoice with all related details
    public function get_complete($invoice_id) {
        // Get invoice details
        $invoice = $this->get($invoice_id);
        
        if (!$invoice) {
            return NULL;
        }
        
        // Get client details
        $this->db->select('id, name, email, phone, company, address');
        $this->db->where('id', $invoice->client_id);
        $query = $this->db->get('clients');
        $invoice->client = $query->row();
        
        // Get booking details
        $this->db->select('id, booking_number, event_date, service_type_id, package_id');
        $this->db->where('id', $invoice->booking_id);
        $query = $this->db->get('bookings');
        $invoice->booking = $query->row();
        
        if ($invoice->booking) {
            // Get service type
            $this->db->select('id, name');
            $this->db->where('id', $invoice->booking->service_type_id);
            $query = $this->db->get('service_types');
            $invoice->service_type = $query->row();
            
            // Get package if selected
            if ($invoice->booking->package_id) {
                $this->db->select('id, name, price');
                $this->db->where('id', $invoice->booking->package_id);
                $query = $this->db->get('packages');
                $invoice->package = $query->row();
            }
        }
        
        // Get invoice items
        $this->db->where('invoice_id', $invoice_id);
        $query = $this->db->get('invoice_items');
        $invoice->items = $query->result();
        
        // Get taxes and charges
        $invoice->tax_charges = $this->tax_charge_model->get_invoice_charges($invoice_id);
        
        // Get created by user
        $this->db->select('id, name');
        $this->db->where('id', $invoice->created_by);
        $query = $this->db->get('employees');
        $invoice->created_by_user = $query->row();
        
        return $invoice;
    }
    
    // Update invoice status
    public function update_status($invoice_id, $status) {
        $this->db->where('id', $invoice_id);
        $this->db->update($this->table, array('status' => $status));
        return $this->db->affected_rows();
    }
    
    // Update invoice payment status
    public function update_payment($invoice_id, $paid_amount) {
        $invoice = $this->get($invoice_id);
        
        if (!$invoice) {
            return FALSE;
        }
        
        $balance = $invoice->total_amount - $paid_amount;
        
        $status = 'pending';
        if ($balance <= 0) {
            $status = 'paid';
            $balance = 0;
        } else if ($paid_amount > 0) {
            $status = 'partial';
        } else if ($invoice->due_date < date('Y-m-d')) {
            $status = 'overdue';
        }
        
        $this->db->where('id', $invoice_id);
        $this->db->update($this->table, array(
            'paid_amount' => $paid_amount,
            'balance' => $balance,
            'status' => $status
        ));
        
        return $this->db->affected_rows();
    }
    
    // Generate invoice from booking
    public function generate_from_booking($booking_id, $created_by) {
        // Load booking model
        $this->load->model('booking_model');
        
        // Get booking details
        $booking = $this->booking_model->get_complete($booking_id);
        
        if (!$booking) {
            return FALSE;
        }
        
        // Prepare invoice data
        $invoice_data = array(
            'invoice_number' => $this->generate_invoice_number(),
            'booking_id' => $booking_id,
            'client_id' => $booking->client_id,
            'issue_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+15 days')),
            'subtotal' => $booking->total_amount,
            'tax_amount' => 0, // Will calculate based on selected tax charges
            'discount_amount' => 0, // Will calculate based on selected tax charges
            'total_amount' => $booking->total_amount,
            'paid_amount' => $booking->advance_amount,
            'balance' => $booking->balance_amount,
            'status' => $booking->payment_status,
            'notes' => "Invoice for booking {$booking->booking_number}",
            'created_by' => $created_by
        );
        
        // Prepare items based on package or generic service
        $items = array();
        if ($booking->package) {
            $items[] = array(
                'description' => "Package: {$booking->package->name}",
                'quantity' => 1,
                'unit_price' => $booking->package->price,
                'total_price' => $booking->package->price
            );
        } else {
            $items[] = array(
                'description' => "Service: {$booking->service_type->name}",
                'quantity' => 1,
                'unit_price' => $booking->total_amount,
                'total_price' => $booking->total_amount
            );
        }
        
        // Create invoice
        $invoice_id = $this->create_with_items($invoice_data, $items);
        
        return $invoice_id;
    }
    
    // Get recent invoices
    public function get_recent($limit = 10) {
        $this->db->select('i.*, c.name as client_name, b.booking_number');
        $this->db->from('invoices i');
        $this->db->join('clients c', 'i.client_id = c.id', 'left');
        $this->db->join('bookings b', 'i.booking_id = b.id', 'left');
        $this->db->order_by('i.issue_date', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get overdue invoices
    public function get_overdue() {
        $today = date('Y-m-d');
        
        $this->db->select('i.*, c.name as client_name, c.email, c.phone, b.booking_number');
        $this->db->from('invoices i');
        $this->db->join('clients c', 'i.client_id = c.id', 'left');
        $this->db->join('bookings b', 'i.booking_id = b.id', 'left');
        $this->db->where('i.due_date <', $today);
        $this->db->where('i.status !=', 'paid');
        $this->db->order_by('i.due_date', 'ASC');
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Get monthly invoice statistics
    public function get_monthly_stats($year = NULL) {
        if (!$year) {
            $year = date('Y');
        }
        
        $this->db->select('MONTH(issue_date) as month');
        $this->db->select('COUNT(*) as invoice_count');
        $this->db->select('SUM(total_amount) as total_amount');
        $this->db->select('SUM(paid_amount) as paid_amount');
        $this->db->from($this->table);
        $this->db->where('YEAR(issue_date)', $year);
        $this->db->group_by('MONTH(issue_date)');
        $this->db->order_by('MONTH(issue_date)', 'ASC');
        $query = $this->db->get();
        
        $monthly_stats = array_fill(1, 12, array(
            'invoice_count' => 0,
            'total_amount' => 0,
            'paid_amount' => 0
        ));
        
        foreach ($query->result() as $row) {
            $monthly_stats[$row->month] = array(
                'invoice_count' => $row->invoice_count,
                'total_amount' => $row->total_amount,
                'paid_amount' => $row->paid_amount
            );
        }
        
        return $monthly_stats;
    }
    
    /**
     * Get outstanding balance for a client
     * 
     * @param int $client_id Client ID
     * @return float Outstanding balance amount
     */
    public function get_client_outstanding($client_id) {
        $this->db->select_sum('balance');
        $this->db->where('client_id', $client_id);
        $this->db->where('status !=', 'paid');
        $query = $this->db->get($this->table);
        return $query->row()->balance ?? 0;
    }
    
    /**
     * Get latest invoice number
     * 
     * @return string|null Latest invoice number or null if no invoices exist
     */
    public function get_latest_invoice_number() {
        $this->db->select('invoice_number');
        $this->db->order_by('id', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get($this->table);
        
        if ($query->num_rows() > 0) {
            return $query->row()->invoice_number;
        }
        
        return null;
    }
    
    /**
     * Update an invoice with its items and tax charges
     * 
     * @param int $invoice_id Invoice ID to update
     * @param array $invoice_data Invoice data
     * @param array $items Invoice items
     * @param array $tax_charges Tax charges (optional)
     * @return bool Success or failure
     */
    public function update_with_items($invoice_id, $invoice_data, $items = array(), $tax_charges = array()) {
        // Start transaction
        $this->db->trans_start();
        
        // Update invoice
        $this->db->where('id', $invoice_id);
        $this->db->update($this->table, $invoice_data);
        
        // Delete existing items
        $this->db->where('invoice_id', $invoice_id);
        $this->db->delete('invoice_items');
        
        // Add new items
        if (!empty($items)) {
            foreach ($items as $item) {
                $item['invoice_id'] = $invoice_id;
                $this->db->insert('invoice_items', $item);
            }
        }
        
        // Delete existing tax charges
        $this->db->where('invoice_id', $invoice_id);
        $this->db->delete('invoice_tax_charges');
        
        // Add new tax charges
        if (!empty($tax_charges)) {
            foreach ($tax_charges as $tax) {
                $tax['invoice_id'] = $invoice_id;
                $this->db->insert('invoice_tax_charges', $tax);
            }
        }
        
        // Commit transaction
        $this->db->trans_complete();
        
        return $this->db->trans_status();
    }
    
    // Get invoice with related information (client, booking)
    public function get_with_related($invoice_id) {
        // Get invoice details
        $this->db->select('invoices.*, clients.name as client_name, clients.email as client_email, 
                           clients.phone as client_phone, clients.address as client_address,
                           bookings.booking_number, bookings.event_date, 
                           employees.name as created_by_name');
        $this->db->from('invoices');
        $this->db->join('clients', 'clients.id = invoices.client_id', 'left');
        $this->db->join('bookings', 'bookings.id = invoices.booking_id', 'left');
        $this->db->join('employees', 'employees.id = invoices.created_by', 'left');
        $this->db->where('invoices.id', $invoice_id);
        $query = $this->db->get();
        
        $invoice = $query->row();
        
        if ($invoice) {
            // Get invoice items
            $this->db->where('invoice_id', $invoice_id);
            $query = $this->db->get('invoice_items');
            $invoice->items = $query->result();
            
            // Calculate totals
            $invoice->subtotal = isset($invoice->subtotal) ? $invoice->subtotal : 0;
            $invoice->tax_amount = isset($invoice->tax_amount) ? $invoice->tax_amount : 0;
            $invoice->discount_amount = isset($invoice->discount_amount) ? $invoice->discount_amount : 0;
            $invoice->total_amount = isset($invoice->total_amount) ? $invoice->total_amount : 0;
            $invoice->paid_amount = isset($invoice->paid_amount) ? $invoice->paid_amount : 0;
            $invoice->balance = isset($invoice->balance) ? $invoice->balance : 0;
        }
        
        return $invoice;
    }
    
    // Get payments associated with an invoice
    public function get_payments($invoice_id) {
        $this->db->select('payments.*, employees.name as recorded_by_name');
        $this->db->from('payments');
        $this->db->join('employees', 'employees.id = payments.recorded_by', 'left');
        $this->db->where('payments.invoice_id', $invoice_id);
        $this->db->order_by('payments.payment_date', 'DESC');
        return $this->db->get()->result();
    }
    
    // Get invoice items
    public function get_items($invoice_id) {
        $this->db->where('invoice_id', $invoice_id);
        return $this->db->get('invoice_items')->result();
    }
    
    // Add an invoice item
    public function add_item($item_data) {
        return $this->db->insert('invoice_items', $item_data);
    }
} 