<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoices extends MY_Controller {
    
    protected $page_title = 'Invoices';
    
    public function __construct() {
        parent::__construct();
        $this->load->model('invoice_model');
        $this->load->model('booking_model');
        $this->load->model('client_model');
        $this->load->library('form_validation');
        $this->load->library('pdf');
        $this->load->library('pagination');
        
        // Enable CSRF protection properly
        $this->config->set_item('csrf_protection', TRUE);
        
        // Custom ion_auth compatibility for this controller
        $this->ion_auth = new class($this->session, $this->auth) {
            private $session;
            private $auth;
            
            public function __construct($session, $auth) {
                $this->session = $session;
                $this->auth = $auth;
            }
            
            public function logged_in() {
                return $this->session->userdata('user_id') ? true : false;
            }
            
            public function in_group($group) {
                $role = $this->session->userdata('user_role');
                if (is_array($group)) {
                    return in_array($role, $group) || $role == 'admin';
                }
                if ($group == 'admin' && $role == 'admin') {
                    return true;
                }
                if ($group == 'manager' && ($role == 'manager' || $role == 'admin')) {
                    return true;
                }
                return false;
            }
            
            public function has_permission($permission) {
                return $this->auth->has_permission($permission);
            }
        };
    }
    
    // List all invoices
    public function index() {
        // Check if user is logged in
        if (!$this->ion_auth->logged_in()) {
            redirect('auth/login');
        }
        
        // Check if user has permission to view invoices
        if (!$this->ion_auth->in_group('admin') && !$this->has_permission('invoices.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view invoices.');
            redirect('dashboard');
        }
        
        // Configure pagination
        $config['base_url'] = site_url('invoices/index');
        $config['total_rows'] = $this->invoice_model->count_all();
        $config['per_page'] = 10;
        $config['uri_segment'] = 3;
        
        // Bootstrap 4 pagination style
        $config['full_tag_open'] = '<nav><ul class="pagination">';
        $config['full_tag_close'] = '</ul></nav>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
        $config['cur_tag_close'] = '</a></li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tagl_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tagl_close'] = '</li>';
        $config['first_tag_open'] = '<li class="page-item">';
        $config['first_tagl_close'] = '</li>';
        $config['last_tag_open'] = '<li class="page-item">';
        $config['last_tagl_close'] = '</li>';
        $config['attributes'] = array('class' => 'page-link');
        
        $this->pagination->initialize($config);
        
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        
        // Get invoices with client info using pagination
        $data['invoices'] = $this->invoice_model->get_all_with_clients($config['per_page'], $page);
        $data['pagination'] = $this->pagination->create_links();
        
        // Load views
        $data['title'] = 'Invoices';
        $this->render('invoices/index', $data);
    }
    
    // View invoice details
    public function view($id) {
        // Check permission
        if (!$this->has_permission('invoices.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view invoices');
            redirect('invoices');
        }
        
        // Get invoice with related data
        $data['invoice'] = $this->invoice_model->get_with_related($id);
        
        if (!$data['invoice']) {
            show_404();
        }
        
        // Get client details
        $this->load->model('client_model');
        $data['client'] = $this->client_model->get($data['invoice']->client_id);
        
        // Get booking details if exists
        if (!empty($data['invoice']->booking_id)) {
            $this->load->model('booking_model');
            $data['booking'] = $this->booking_model->get($data['invoice']->booking_id);
        }
        
        // Get invoice items
        $data['invoice_items'] = $this->invoice_model->get_items($id);
        
        // Get payments for this invoice
        $data['payments'] = $this->invoice_model->get_payments($id);
        
        // Calculate amount paid
        $data['amount_paid'] = 0;
        foreach ($data['payments'] as $payment) {
            $data['amount_paid'] += $payment->amount;
        }
        
        // Load company information from settings
        $this->load->model('settings_model');
        $data['company_info'] = $this->settings_model->get_company_info();
        
        // Render view
        $this->render('invoices/view', $data);
    }
    
    // Generate invoice from booking
    public function generate($booking_id) {
        // Check permission
        if (!$this->has_permission('invoices.add')) {
            $this->session->set_flashdata('error', 'You do not have permission to generate invoices');
            redirect('bookings/view/' . $booking_id);
        }
        
        // Get booking
        $booking = $this->booking_model->get_complete($booking_id);
        
        if (!$booking) {
            show_404();
        }
        
        // Prepare data for the invoice generation form
        $data['booking'] = $booking;
        $data['client'] = $this->client_model->get($booking->client_id);
        
        // Set validation rules
        $this->form_validation->set_rules('issue_date', 'Issue Date', 'required');
        $this->form_validation->set_rules('due_date', 'Due Date', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('invoices/generate', $data);
        } else {
            // Prepare invoice data
            $invoice_data = array(
                'booking_id' => $booking_id,
                'client_id' => $booking->client_id,
                'invoice_number' => $this->invoice_model->generate_invoice_number(),
                'issue_date' => $this->input->post('issue_date'),
                'due_date' => $this->input->post('due_date'),
                'subtotal' => $booking->total_amount,
                'tax_amount' => $this->input->post('tax_amount') ?: 0,
                'discount_amount' => $this->input->post('discount_amount') ?: 0,
                'total_amount' => $booking->total_amount + ($this->input->post('tax_amount') ?: 0) - ($this->input->post('discount_amount') ?: 0),
                'notes' => $this->input->post('notes'),
                'terms' => $this->input->post('terms'),
                'status' => 'unpaid',
                'created_by' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            );
            
            // Create invoice
            $invoice_id = $this->invoice_model->create($invoice_data);
            
            if ($invoice_id) {
                // Add invoice items based on booking details
                $invoice_items = array(
                    array(
                        'invoice_id' => $invoice_id,
                        'description' => 'Photography Services - ' . $booking->service_type->name,
                        'quantity' => 1,
                        'unit_price' => $booking->total_amount,
                        'amount' => $booking->total_amount
                    )
                );
                
                foreach ($invoice_items as $item) {
                    $this->invoice_model->add_item($item);
                }
                
                // Update booking with invoice reference
                $this->booking_model->update($booking_id, array('invoice_id' => $invoice_id));
                
                // Update booking if applicable
                if (!empty($invoice_data['booking_id'])) {
                    $this->load->model('booking_model');
                    $this->booking_model->update($invoice_data['booking_id'], array(
                        'invoice_id' => $invoice_id,
                        'invoice_status' => 'invoiced'
                    ));
                }
                
                $this->session->set_flashdata('success', 'Invoice has been generated successfully');
                redirect('invoices/view/' . $invoice_id);
            } else {
                $this->session->set_flashdata('error', 'Failed to generate invoice');
                $this->render('invoices/generate', $data);
            }
        }
    }
    
    // Edit invoice
    public function edit($id) {
        // Check permission
        if (!$this->has_permission('invoices.edit')) {
            $this->session->set_flashdata('error', 'You do not have permission to edit invoices');
            redirect('invoices');
        }
        
        // Get invoice with related data
        $data['invoice'] = $this->invoice_model->get_with_related($id);
        
        if (!$data['invoice']) {
            show_404();
        }
        
        // Check if invoice is already paid
        if ($data['invoice']->status == 'paid') {
            $this->session->set_flashdata('error', 'Paid invoices cannot be edited');
            redirect('invoices/view/' . $id);
        }
        
        // Get invoice items
        $data['items'] = $this->invoice_model->get_items($id);
        
        // Get clients for dropdown
        $data['clients'] = $this->client_model->get_all();
        
        // Get bookings for this client
        if ($data['invoice']->client_id) {
            $data['bookings'] = $this->booking_model->get_by_client($data['invoice']->client_id);
        } else {
            $data['bookings'] = array();
        }
        
        // Set validation rules
        $this->form_validation->set_rules('client_id', 'Client', 'required');
        $this->form_validation->set_rules('issue_date', 'Issue Date', 'required');
        $this->form_validation->set_rules('due_date', 'Due Date', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            // Validation failed, show form again
            $this->render('invoices/edit', $data);
        } else {
            // Process invoice items
            $items = array();
            $item_descriptions = $this->input->post('item_description');
            $item_quantities = $this->input->post('item_quantity');
            $item_prices = $this->input->post('item_price');
            $item_totals = $this->input->post('item_total');
            
            if ($item_descriptions && is_array($item_descriptions)) {
                for ($i = 0; $i < count($item_descriptions); $i++) {
                    if (!empty($item_descriptions[$i])) {
                        $items[] = array(
                            'description' => $item_descriptions[$i],
                            'quantity' => $item_quantities[$i],
                            'unit_price' => $item_prices[$i],
                            'amount' => $item_totals[$i]
                        );
                    }
                }
            }
            
            // Calculate totals
            $subtotal = $this->input->post('subtotal') ?: 0;
            $tax_rate = $this->input->post('tax_rate') ?: 0;
            $tax_amount = $this->input->post('tax_amount') ?: 0;
            $discount_rate = $this->input->post('discount_rate') ?: 0;
            $discount_amount = $this->input->post('discount_amount') ?: 0;
            $total_amount = $this->input->post('total_amount') ?: 0;
            
            // Update booking association if changed
            $booking_id = $this->input->post('booking_id');
            if ($booking_id != $data['invoice']->booking_id) {
                // If previously associated with a booking, remove the association
                if ($data['invoice']->booking_id) {
                    $this->booking_model->update($data['invoice']->booking_id, array('invoice_id' => NULL));
                }
                
                // If now associated with a booking, update the booking
                if ($booking_id) {
                    $this->booking_model->update($booking_id, array('invoice_id' => $id));
                }
            }
            
            // Prepare invoice data
            $invoice_data = array(
                'client_id' => $this->input->post('client_id'),
                'booking_id' => $booking_id ?: null,
                'issue_date' => $this->input->post('issue_date'),
                'due_date' => $this->input->post('due_date'),
                'subtotal' => $subtotal,
                'tax_rate' => $tax_rate,
                'tax_amount' => $tax_amount,
                'discount_rate' => $discount_rate,
                'discount_amount' => $discount_amount,
                'total_amount' => $total_amount,
                'balance' => $total_amount - $data['invoice']->paid_amount,
                'notes' => $this->input->post('notes'),
                'terms' => $this->input->post('terms'),
                'status' => $this->input->post('status'),
                'updated_by' => $this->session->userdata('user_id'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            // Update invoice and its items
            $result = $this->invoice_model->update_with_items($id, $invoice_data, $items);
            
            if ($result) {
                $this->session->set_flashdata('success', 'Invoice has been updated successfully');
                redirect('invoices/view/' . $id);
            } else {
                $this->session->set_flashdata('error', 'Failed to update invoice');
                $this->render('invoices/edit', $data);
            }
        }
    }
    
    // Delete invoice
    public function delete($id) {
        // Check permission
        if (!$this->has_permission('invoices.delete')) {
            $this->session->set_flashdata('error', 'You do not have permission to delete invoices');
            redirect('invoices');
        }
        
        // Get invoice
        $invoice = $this->invoice_model->get($id);
        
        if (!$invoice) {
            show_404();
        }
        
        // Check if invoice has payments
        $payments = $this->invoice_model->get_payments($id);
        
        if (!empty($payments)) {
            $this->session->set_flashdata('error', 'Invoice cannot be deleted because it has payments');
            redirect('invoices/view/' . $id);
        }
        
        // Delete invoice
        $result = $this->invoice_model->delete($id);
        
        if ($result) {
            // Remove invoice reference from booking
            if ($invoice->booking_id) {
                $this->booking_model->update($invoice->booking_id, array('invoice_id' => NULL));
            }
            
            $this->session->set_flashdata('success', 'Invoice has been deleted successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete invoice');
        }
        
        redirect('invoices');
    }
    
    // Record payment for invoice
    public function record_payment($id) {
        // Check permission
        if (!$this->has_permission('invoices.edit')) {
            $this->session->set_flashdata('error', 'You do not have permission to record payments');
            redirect('invoices/view/' . $id);
        }
        
        // Get invoice
        $invoice = $this->invoice_model->get($id);
        
        if (!$invoice) {
            show_404();
        }
        
        // Set validation rules
        $this->form_validation->set_rules('payment_date', 'Payment Date', 'required');
        $this->form_validation->set_rules('amount', 'Amount', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('payment_method', 'Payment Method', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('invoices/view/' . $id);
        } else {
            // Get payment data
            $payment_data = array(
                'invoice_id' => $id,
                'payment_date' => $this->input->post('payment_date'),
                'amount' => $this->input->post('amount'),
                'payment_method' => $this->input->post('payment_method'),
                'transaction_id' => $this->input->post('transaction_id'),
                'notes' => $this->input->post('notes'),
                'created_by' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            );
            
            // Add payment
            $payment_id = $this->invoice_model->add_payment($payment_data);
            
            if ($payment_id) {
                // Update invoice payment status
                $payments = $this->invoice_model->get_payments($id);
                $total_paid = 0;
                
                foreach ($payments as $payment) {
                    $total_paid += $payment->amount;
                }
                
                // Update invoice paid amount and status
                $this->invoice_model->update_payment($id, $total_paid);
                
                // If it's a booking invoice, update booking payment status too
                if ($invoice->booking_id) {
                    $this->load->model('booking_model');
                    $booking = $this->booking_model->get($invoice->booking_id);
                    
                    if ($booking) {
                        $payment_status = ($total_paid >= $invoice->total_amount) ? 'paid' : 
                                         (($total_paid > 0) ? 'partial' : 'unpaid');
                                         
                        $this->booking_model->update($invoice->booking_id, array(
                            'payment_status' => $payment_status,
                            'advance_amount' => $total_paid
                        ));
                    }
                }
                
                $this->session->set_flashdata('success', 'Payment has been recorded successfully');
            } else {
                $this->session->set_flashdata('error', 'Failed to record payment');
            }
            
            redirect('invoices/view/' . $id);
        }
    }
    
    // Mark invoice as paid
    public function mark_as_paid($id) {
        // Check permission
        if (!$this->has_permission('invoices.edit')) {
            $this->session->set_flashdata('error', 'You do not have permission to update invoices');
            redirect('invoices/view/' . $id);
        }
        
        // Get invoice
        $invoice = $this->invoice_model->get($id);
        
        if (!$invoice) {
            show_404();
        }
        
        // Update invoice status
        $result = $this->invoice_model->update($id, array(
            'status' => 'paid',
            'paid_amount' => $invoice->total_amount,
            'balance' => 0,
            'updated_by' => $this->session->userdata('user_id'),
            'updated_at' => date('Y-m-d H:i:s'),
            'notes' => $invoice->notes . "\n\n" . 'Marked as paid on ' . date('Y-m-d H:i:s') . '. ' . $this->input->post('notes')
        ));
        
        if ($result) {
            // If it's a booking invoice, update booking payment status too
            if ($invoice->booking_id) {
                $this->load->model('booking_model');
                $this->booking_model->update($invoice->booking_id, array(
                    'payment_status' => 'paid',
                    'advance_amount' => $invoice->total_amount
                ));
            }
            
            $this->session->set_flashdata('success', 'Invoice has been marked as paid successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to update invoice status');
        }
        
        redirect('invoices/view/' . $id);
    }
    
    // Generate PDF invoice
    public function generate_pdf($id) {
        // Check permission
        if (!$this->has_permission('invoices.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view invoices');
            redirect('invoices');
        }
        
        // Get invoice data
        $invoice = $this->invoice_model->get_with_related($id);
        
        if (!$invoice) {
            show_404();
        }
        
        // Load client details
        $this->load->model('client_model');
        $client = $this->client_model->get($invoice->client_id);
        
        // Get invoice items
        $invoice_items = $this->invoice_model->get_items($id);
        
        // Load company information
        $this->load->model('settings_model');
        $company_info = $this->settings_model->get_company_info();
        
        // Get payments
        $payments = $this->invoice_model->get_payments($id);
        
        // Calculate amount paid
        $amount_paid = 0;
        foreach ($payments as $payment) {
            $amount_paid += $payment->amount;
        }
        
        // Prepare data for the PDF
        $data = [
            'invoice' => $invoice,
            'client' => $client,
            'invoice_items' => $invoice_items,
            'company_info' => $company_info,
            'payments' => $payments,
            'amount_paid' => $amount_paid
        ];
        
        // Load PDF library
        $this->load->library('pdf');
        
        // Generate PDF
        $this->pdf->generate('invoices/pdf_template', $data, 'Invoice_' . $invoice->invoice_number, 'A4', 'portrait');
    }
    
    // Send invoice via email
    public function send_email($id) {
        // Check permission
        if (!$this->has_permission('invoices.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to send invoices');
            redirect('invoices');
        }
        
        // Get invoice with related data
        $invoice = $this->invoice_model->get_with_related($id);
        
        if (!$invoice) {
            show_404();
        }
        
        // Load client details
        $this->load->model('client_model');
        $client = $this->client_model->get($invoice->client_id);
        
        if (!$client->email) {
            $this->session->set_flashdata('error', 'Client email address not available');
            redirect('invoices/view/' . $id);
        }
        
        // Generate PDF and save to temp file
        $this->load->library('pdf');
        
        // Get invoice items
        $invoice_items = $this->invoice_model->get_items($id);
        
        // Load company information
        $this->load->model('settings_model');
        $company_info = $this->settings_model->get_company_info();
        
        // Get payments
        $payments = $this->invoice_model->get_payments($id);
        
        // Calculate amount paid
        $amount_paid = 0;
        foreach ($payments as $payment) {
            $amount_paid += $payment->amount;
        }
        
        // Prepare data for the PDF
        $data = [
            'invoice' => $invoice,
            'client' => $client,
            'invoice_items' => $invoice_items,
            'company_info' => $company_info,
            'payments' => $payments,
            'amount_paid' => $amount_paid
        ];
        
        // Generate PDF and save to temp file
        $pdf_file = FCPATH . 'uploads/invoices/Invoice_' . $invoice->invoice_number . '.pdf';
        $this->pdf->generate('invoices/pdf_template', $data, '', 'A4', 'portrait', $pdf_file);
        
        // Configure email
        $this->load->library('email');
        
        $config = [
            'protocol' => 'smtp',
            'smtp_host' => $this->settings_model->get('smtp_host', 'localhost'),
            'smtp_port' => $this->settings_model->get('smtp_port', '25'),
            'smtp_user' => $this->settings_model->get('smtp_user', ''),
            'smtp_pass' => $this->settings_model->get('smtp_pass', ''),
            'mailtype' => 'html',
            'charset' => 'utf-8'
        ];
        
        $this->email->initialize($config);
        
        $this->email->from($company_info->email, $company_info->company_name);
        $this->email->to($client->email);
        $this->email->subject('Invoice #' . $invoice->invoice_number);
        
        // Email message
        $message = "
        <p>Dear {$client->name},</p>
        <p>Please find attached your invoice #{$invoice->invoice_number} dated " . date('F j, Y', strtotime($invoice->issue_date)) . ".</p>
        <p>Invoice Details:</p>
        <ul>
            <li>Invoice Number: {$invoice->invoice_number}</li>
            <li>Issue Date: " . date('F j, Y', strtotime($invoice->issue_date)) . "</li>
            <li>Due Date: " . date('F j, Y', strtotime($invoice->due_date)) . "</li>
            <li>Amount Due: $" . number_format($invoice->total_amount - $amount_paid, 2) . "</li>
        </ul>
        <p>If you have any questions about this invoice, please contact us.</p>
        <p>Thank you for your business.</p>
        <p>Regards,<br>{$company_info->company_name}</p>
        ";
        
        $this->email->message($message);
        
        // Attach PDF
        $this->email->attach($pdf_file);
        
        // Send email
        if ($this->email->send()) {
            // Update invoice status if it was in draft
            if ($invoice->status == 'draft') {
                $this->invoice_model->update_status($id, 'sent');
            }
            
            $this->session->set_flashdata('success', 'Invoice sent successfully to ' . $client->email);
        } else {
            $this->session->set_flashdata('error', 'Failed to send email: ' . $this->email->print_debugger());
        }
        
        // Clean up - delete temp file
        if (file_exists($pdf_file)) {
            unlink($pdf_file);
        }
        
        redirect('invoices/view/' . $id);
    }
    
    // Create new invoice
    public function create() {
        // Check login - using the user_id from session instead of is_logged_in
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }

        // Check permissions - use a simpler check since this might not be implemented
        if (!$this->has_permission('invoices.create')) {
            $this->session->set_flashdata('error', 'You do not have permission to create invoices');
            redirect('invoices');
        }

        $this->load->helper('form');
        $this->load->library('form_validation');

        // Set validation rules
        $this->form_validation->set_rules('client_id', 'Client', 'required');
        $this->form_validation->set_rules('issue_date', 'Issue Date', 'required');
        $this->form_validation->set_rules('due_date', 'Due Date', 'required');
        $this->form_validation->set_rules('subtotal', 'Subtotal', 'required|numeric');
        $this->form_validation->set_rules('total_amount', 'Total Amount', 'required|numeric');
        
        if ($this->form_validation->run() === FALSE) {
            // Get clients for dropdown
            $this->load->model('client_model');
            $data['clients'] = $this->client_model->get_all();
            
            // Load view
            $data['title'] = 'Create New Invoice';
            $this->render('invoices/create', $data);
        } else {
            // Process the form data
            $invoice_data = array(
                'client_id' => $this->input->post('client_id'),
                'booking_id' => $this->input->post('booking_id') ? $this->input->post('booking_id') : null,
                'invoice_number' => $this->invoice_model->generate_invoice_number(),
                'issue_date' => $this->input->post('issue_date'),
                'due_date' => $this->input->post('due_date'),
                'status' => 'unpaid',
                'notes' => $this->input->post('notes'),
                'terms' => $this->input->post('terms'),
                'subtotal' => $this->input->post('subtotal'),
                'tax_rate' => $this->input->post('tax_rate'),
                'tax_amount' => $this->input->post('tax_amount'),
                'discount_type' => $this->input->post('discount_type'),
                'discount_value' => $this->input->post('discount_value'),
                'discount_amount' => $this->input->post('discount_amount'),
                'total_amount' => $this->input->post('total_amount'),
                'paid_amount' => 0,
                'balance' => $this->input->post('total_amount'),
                'created_by' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            );
            
            // Process invoice items
            $items = array();
            $descriptions = $this->input->post('description');
            $quantities = $this->input->post('quantity');
            $unit_prices = $this->input->post('unit_price');
            $totals = $this->input->post('total');
            
            // Validate that we have at least one item
            if (!empty($descriptions)) {
                for ($i = 0; $i < count($descriptions); $i++) {
                    if (!empty($descriptions[$i])) {
                        $items[] = array(
                            'description' => $descriptions[$i],
                            'quantity' => $quantities[$i],
                            'unit_price' => $unit_prices[$i],
                            'total' => $totals[$i]
                        );
                    }
                }
            }
            
            // Create the invoice and get the new invoice ID
            $invoice_id = $this->invoice_model->create_with_items($invoice_data, $items);
            
            if ($invoice_id) {
                // Update booking if applicable
                if (!empty($invoice_data['booking_id'])) {
                    $this->load->model('booking_model');
                    $this->booking_model->update($invoice_data['booking_id'], array(
                        'invoice_id' => $invoice_id,
                        'invoice_status' => 'invoiced'
                    ));
                }
                
                $this->session->set_flashdata('success', 'Invoice created successfully.');
                redirect('invoices/view/' . $invoice_id);
            } else {
                $this->session->set_flashdata('error', 'Failed to create invoice.');
                redirect('invoices/create');
            }
        }
    }
    
    // Cancel invoice
    public function cancel($id) {
        // Check permission
        if (!$this->has_permission('invoices.edit')) {
            $this->session->set_flashdata('error', 'You do not have permission to cancel invoices');
            redirect('invoices');
        }
        
        // Get invoice
        $invoice = $this->invoice_model->get($id);
        
        if (!$invoice) {
            show_404();
        }
        
        // Check if invoice can be cancelled (only pending or partial invoices can be cancelled)
        if ($invoice->status == 'paid' || $invoice->status == 'cancelled') {
            $this->session->set_flashdata('error', 'Only pending or partially paid invoices can be cancelled');
            redirect('invoices/view/' . $id);
        }
        
        // Update invoice status
        $result = $this->invoice_model->update($id, array(
            'status' => 'cancelled',
            'updated_by' => $this->session->userdata('user_id'),
            'updated_at' => date('Y-m-d H:i:s'),
            'notes' => $invoice->notes . "\n\n" . 'Cancelled on ' . date('Y-m-d H:i:s') . '. ' . $this->input->post('cancel_reason')
        ));
        
        if ($result) {
            // If it's a booking invoice, update booking invoice reference
            if ($invoice->booking_id) {
                $this->load->model('booking_model');
                $this->booking_model->update($invoice->booking_id, array(
                    'invoice_status' => 'cancelled'
                ));
            }
            
            $this->session->set_flashdata('success', 'Invoice has been cancelled successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to cancel invoice');
        }
        
        redirect('invoices/view/' . $id);
    }
} 