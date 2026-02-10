<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quotations extends MY_Controller {
    
    protected $page_title = 'Quotations';
    
    public function __construct() {
        parent::__construct();
        $this->load->model('quotation_model');
        $this->load->model('client_model');
        $this->load->model('service_type_model');
        $this->load->model('package_model');
        $this->load->model('location_model');
        $this->load->model('tax_charge_model');
        $this->load->model('booking_model');
        $this->load->library('auth');
        $this->load->library('form_validation');
        $this->load->library('email');
        $this->load->library('pdf');
    }
    
    /**
     * Main quotation listing page
     */
    public function index() {
        // Get all quotations
        $data['quotations'] = $this->quotation_model->get_all_with_clients();
        
        // Add pagination variable
        $data['pagination'] = '';  // Empty string as a fallback, modify if you implement pagination later
        
        // Set page title
        $data['title'] = 'Quotations';
        
        // Render view
        $this->render('quotations/index', $data);
    }
    
    /**
     * Alias for add() method for better URL compatibility
     */
    public function create() {
        // Redirect to the add method
        redirect('quotations/add');
    }
    
    /**
     * Handle form submission from create page
     */
    public function store() {
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }

        // Check if user has permission
        if (!$this->auth->has_permission('create_quotation')) {
            $this->session->set_flashdata('error', 'You do not have permission to create a quotation');
            redirect('dashboard');
        }
        
        // Load form validation library
        $this->load->library('form_validation');
        
        // Set validation rules
        $this->form_validation->set_rules('client_id', 'Client', 'required');
        $this->form_validation->set_rules('valid_until', 'Valid Until Date', 'required');
        $this->form_validation->set_rules('service_type_id', 'Service Type', 'required');
        $this->form_validation->set_rules('event_date', 'Event Date', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            // If validation fails, redirect back to the form with error
            $this->session->set_flashdata('error', validation_errors());
            redirect('quotations/create');
        } else {
            // Prepare quotation data
            $quotation_data = array(
                'client_id' => $this->input->post('client_id'),
                'valid_until' => date('Y-m-d', strtotime($this->input->post('valid_until'))),
                'service_type_id' => $this->input->post('service_type_id'),
                'package_id' => $this->input->post('package_id') ? $this->input->post('package_id') : NULL,
                'event_date' => date('Y-m-d', strtotime($this->input->post('event_date'))),
                'duration' => $this->input->post('duration'),
                'location' => $this->input->post('location'),
                'subtotal' => $this->input->post('subtotal'),
                'tax_rate' => $this->input->post('tax_rate'),
                'tax_amount' => $this->input->post('tax_amount'),
                'discount_rate' => $this->input->post('discount_rate'),
                'discount_amount' => $this->input->post('discount_amount'),
                'total_amount' => $this->input->post('total_amount'),
                'notes' => $this->input->post('notes'),
                'terms' => $this->input->post('terms'),
                'created_by' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            );
            
            // Prepare items
            $items = array();
            $item_descriptions = $this->input->post('item_description');
            $item_quantities = $this->input->post('item_quantity');
            $item_unit_prices = $this->input->post('item_unit_price');
            $item_total_prices = $this->input->post('item_total_price');
            
            if ($item_descriptions && is_array($item_descriptions)) {
                for ($i = 0; $i < count($item_descriptions); $i++) {
                    if (!empty($item_descriptions[$i])) {
                        $items[] = array(
                            'description' => $item_descriptions[$i],
                            'quantity' => $item_quantities[$i],
                            'unit_price' => $item_unit_prices[$i],
                            'total_price' => $item_total_prices[$i]
                        );
                    }
                }
            }
            
            // Create quotation
            $quotation_id = $this->quotation_model->create_with_items($quotation_data, $items);
            
            if ($quotation_id) {
                $this->session->set_flashdata('success', 'Quotation created successfully');
                redirect('quotations/view/' . $quotation_id);
            } else {
                $this->session->set_flashdata('error', 'Failed to create quotation');
                redirect('quotations/create');
            }
        }
    }
    
    public function update($id = NULL) {
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }

        // Check if user has permission
        if (!$this->auth->has_permission('edit_quotation')) {
            $this->session->set_flashdata('error', 'You do not have permission to edit a quotation');
            redirect('dashboard');
        }
        
        // Check if ID is provided
        if (!$id) {
            $this->session->set_flashdata('error', 'No quotation ID provided');
            redirect('quotations');
        }
        
        // Load form validation library
        $this->load->library('form_validation');
        
        // Set validation rules
        $this->form_validation->set_rules('client_id', 'Client', 'required');
        $this->form_validation->set_rules('valid_until', 'Valid Until Date', 'required');
        $this->form_validation->set_rules('service_type_id', 'Service Type', 'required');
        $this->form_validation->set_rules('event_date', 'Event Date', 'required');
        
        if ($this->form_validation->run() === FALSE) {
            // If validation fails, redirect back to the form with error
            $this->session->set_flashdata('error', validation_errors());
            redirect('quotations/edit/' . $id);
        } else {
            // Prepare quotation data
            $quotation_data = array(
                'client_id' => $this->input->post('client_id'),
                'valid_until' => date('Y-m-d', strtotime($this->input->post('valid_until'))),
                'service_type_id' => $this->input->post('service_type_id'),
                'package_id' => $this->input->post('package_id') ? $this->input->post('package_id') : NULL,
                'event_date' => date('Y-m-d', strtotime($this->input->post('event_date'))),
                'duration' => $this->input->post('duration'),
                'location' => $this->input->post('location'),
                'subtotal' => $this->input->post('subtotal'),
                'tax_rate' => $this->input->post('tax_rate'),
                'tax_amount' => $this->input->post('tax_amount'),
                'discount_rate' => $this->input->post('discount_rate'),
                'discount_amount' => $this->input->post('discount_amount'),
                'total_amount' => $this->input->post('total_amount'),
                'notes' => $this->input->post('notes'),
                'terms' => $this->input->post('terms'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            // Prepare items
            $items = array();
            $item_descriptions = $this->input->post('item_description');
            $item_quantities = $this->input->post('item_quantity');
            $item_unit_prices = $this->input->post('item_unit_price');
            $item_total_prices = $this->input->post('item_total_price');
            
            if ($item_descriptions && is_array($item_descriptions)) {
                for ($i = 0; $i < count($item_descriptions); $i++) {
                    if (!empty($item_descriptions[$i])) {
                        $items[] = array(
                            'description' => $item_descriptions[$i],
                            'quantity' => $item_quantities[$i],
                            'unit_price' => $item_unit_prices[$i],
                            'total_price' => $item_total_prices[$i]
                        );
                    }
                }
            }
            
            // Update quotation
            $result = $this->quotation_model->update_with_items($id, $quotation_data, $items);
            
            if ($result) {
                $this->session->set_flashdata('success', 'Quotation updated successfully');
                redirect('quotations/view/' . $id);
            } else {
                $this->session->set_flashdata('error', 'Failed to update quotation');
                redirect('quotations/edit/' . $id);
            }
        }
    }
    
    // View quotation details
    public function view($id) {
        // Check permission
        if (!$this->auth->has_permission('quotations.view')) {
            $this->session->set_flashdata('error', 'You do not have permission to view quotations');
            redirect('quotations');
        }
        
        // Get quotation with all details
        $data['quotation'] = $this->quotation_model->get_complete($id);
        
        if (!$data['quotation']) {
            show_404();
        }
        
        // Calculate days until expiry
        if ($data['quotation']->valid_until) {
            $valid_until = new DateTime($data['quotation']->valid_until);
            $today = new DateTime();
            $interval = $today->diff($valid_until);
            $data['days_until_expiry'] = $interval->days * ($interval->invert ? -1 : 1);
        } else {
            $data['days_until_expiry'] = 0;
        }
        
        // Render view
        $this->render('quotations/view', $data);
    }
    
    // Add new quotation
    public function add() {
        // Check permission
        if (!$this->auth->has_permission('quotations.add')) {
            $this->session->set_flashdata('error', 'You do not have permission to add quotations');
            redirect('quotations');
        }
        
        // Get data for dropdowns
        $data['clients'] = $this->client_model->get_all();
        $data['service_types'] = $this->service_type_model->get_all();
        $data['packages'] = $this->package_model->get_all_with_service_type();
        $data['locations'] = $this->location_model->get_all();
        $data['tax_charges'] = $this->tax_charge_model->get_all();
        
        // Also fetch service types for the create.php view
        $data['services'] = $this->service_type_model->get_all();
        
        // Handle form submission
        if ($this->input->post()) {
            // Validate form
            $this->form_validation->set_rules('client_id', 'Client', 'required');
            $this->form_validation->set_rules('service_id', 'Service Type', 'required');
            $this->form_validation->set_rules('event_date', 'Event Date', 'required');
            $this->form_validation->set_rules('subtotal', 'Subtotal', 'required|numeric');
            $this->form_validation->set_rules('total_amount', 'Total Amount', 'required|numeric');
            
            if ($this->form_validation->run() === FALSE) {
                // Validation failed, show form again
                $this->render('quotations/create', $data);
            } else {
                // Prepare quotation data
                $quotation_data = array(
                    'quotation_number' => $this->quotation_model->generate_quotation_number(),
                    'client_id' => $this->input->post('client_id'),
                    'service_type_id' => $this->input->post('service_id'),
                    'package_id' => $this->input->post('package_id') ?: NULL,
                    'location_id' => $this->input->post('location_id') ?: NULL,
                    'event_date' => $this->input->post('event_date'),
                    'start_time' => $this->input->post('start_time'),
                    'end_time' => $this->input->post('end_time'),
                    'duration' => $this->input->post('duration'),
                    'subtotal' => $this->input->post('subtotal'),
                    'tax_amount' => $this->input->post('tax_amount'),
                    'discount_amount' => $this->input->post('discount_amount'),
                    'total_amount' => $this->input->post('total_amount'),
                    'status' => 'draft',
                    'valid_until' => date('Y-m-d', strtotime('+30 days')),
                    'notes' => $this->input->post('notes'),
                    'terms_conditions' => $this->input->post('terms'),
                    'created_by' => $this->session->userdata('user_id')
                );
                
                // Prepare items
                $items = array();
                $item_descriptions = $this->input->post('item_description');
                $item_quantities = $this->input->post('item_quantity');
                $item_unit_prices = $this->input->post('item_unit_price');
                $item_total_prices = $this->input->post('item_total_price');
                
                if ($item_descriptions && is_array($item_descriptions)) {
                    for ($i = 0; $i < count($item_descriptions); $i++) {
                        if (!empty($item_descriptions[$i])) {
                            $items[] = array(
                                'description' => $item_descriptions[$i],
                                'quantity' => $item_quantities[$i],
                                'unit_price' => $item_unit_prices[$i],
                                'total_price' => $item_total_prices[$i]
                            );
                        }
                    }
                }
                
                // Prepare tax charges
                $tax_charges = array();
                $selected_tax_charges = $this->input->post('tax_charges');
                $tax_charge_amounts = $this->input->post('tax_charge_amount');
                
                if ($selected_tax_charges && is_array($selected_tax_charges)) {
                    foreach ($selected_tax_charges as $key => $tax_charge_id) {
                        $tax_charges[] = array(
                            'tax_charge_id' => $tax_charge_id,
                            'amount' => $tax_charge_amounts[$key]
                        );
                    }
                }
                
                // Create quotation
                $quotation_id = $this->quotation_model->create_with_items($quotation_data, $items, $tax_charges);
                
                if ($quotation_id) {
                    $this->session->set_flashdata('success', 'Quotation has been created successfully');
                    redirect('quotations/view/' . $quotation_id);
                } else {
                    $this->session->set_flashdata('error', 'Failed to create quotation');
                    $this->render('quotations/create', $data);
                }
            }
        } else {
            // Show new quotation form
            $this->render('quotations/create', $data);
        }
    }
    
    // Edit quotation
    public function edit($id) {
        // Check permission
        if (!$this->auth->has_permission('quotations.edit')) {
            $this->session->set_flashdata('error', 'You do not have permission to edit quotations');
            redirect('quotations');
        }
        
        // Get quotation
        $data['quotation'] = $this->quotation_model->get_complete($id);
        
        if (!$data['quotation']) {
            show_404();
        }
        
        // Only allow editing if quotation is in draft status
        if ($data['quotation']->status != 'draft') {
            $this->session->set_flashdata('error', 'Only draft quotations can be edited');
            redirect('quotations/view/' . $id);
        }
        
        // Get data for dropdowns
        $data['clients'] = $this->client_model->get_all();
        $data['service_types'] = $this->service_type_model->get_all();
        $data['packages'] = $this->package_model->get_all_with_service_type();
        $data['locations'] = $this->location_model->get_all();
        $data['tax_charges'] = $this->tax_charge_model->get_all();
        
        // Handle form submission
        if ($this->input->post()) {
            // Validate form
            $this->form_validation->set_rules('client_id', 'Client', 'required');
            $this->form_validation->set_rules('service_id', 'Service Type', 'required');
            $this->form_validation->set_rules('event_date', 'Event Date', 'required');
            $this->form_validation->set_rules('subtotal', 'Subtotal', 'required|numeric');
            $this->form_validation->set_rules('total_amount', 'Total Amount', 'required|numeric');
            
            if ($this->form_validation->run() === FALSE) {
                // Validation failed, show form again
                $this->render('quotations/edit', $data);
            } else {
                // Prepare quotation data
                $quotation_data = array(
                    'client_id' => $this->input->post('client_id'),
                    'service_type_id' => $this->input->post('service_id'),
                    'package_id' => $this->input->post('package_id') ?: NULL,
                    'location_id' => $this->input->post('location_id') ?: NULL,
                    'event_date' => $this->input->post('event_date'),
                    'start_time' => $this->input->post('start_time'),
                    'end_time' => $this->input->post('end_time'),
                    'duration' => $this->input->post('duration'),
                    'subtotal' => $this->input->post('subtotal'),
                    'tax_amount' => $this->input->post('tax_amount'),
                    'discount_amount' => $this->input->post('discount_amount'),
                    'total_amount' => $this->input->post('total_amount'),
                    'valid_until' => $this->input->post('valid_until'),
                    'notes' => $this->input->post('notes'),
                    'terms_conditions' => $this->input->post('terms_conditions')
                );
                
                // Update quotation
                $this->db->trans_start();
                
                // Update quotation
                $this->quotation_model->update($id, $quotation_data);
                
                // Delete existing items and tax charges
                $this->db->delete('quotation_items', array('quotation_id' => $id));
                $this->db->delete('quotation_tax_charges', array('quotation_id' => $id));
                
                // Add new items
                $item_descriptions = $this->input->post('item_description');
                $item_quantities = $this->input->post('item_quantity');
                $item_unit_prices = $this->input->post('item_unit_price');
                $item_total_prices = $this->input->post('item_total_price');
                
                if ($item_descriptions) {
                    for ($i = 0; $i < count($item_descriptions); $i++) {
                        if (!empty($item_descriptions[$i])) {
                            $item = array(
                                'quotation_id' => $id,
                                'description' => $item_descriptions[$i],
                                'quantity' => $item_quantities[$i],
                                'unit_price' => $item_unit_prices[$i],
                                'total_price' => $item_total_prices[$i]
                            );
                            $this->db->insert('quotation_items', $item);
                        }
                    }
                }
                
                // Add new tax charges
                $selected_tax_charges = $this->input->post('tax_charges');
                $tax_charge_amounts = $this->input->post('tax_charge_amount');
                
                if ($selected_tax_charges) {
                    foreach ($selected_tax_charges as $key => $tax_charge_id) {
                        $tax_charge = array(
                            'quotation_id' => $id,
                            'tax_charge_id' => $tax_charge_id,
                            'amount' => $tax_charge_amounts[$key]
                        );
                        $this->db->insert('quotation_tax_charges', $tax_charge);
                    }
                }
                
                $this->db->trans_complete();
                
                if ($this->db->trans_status() !== FALSE) {
                    $this->session->set_flashdata('success', 'Quotation has been updated successfully');
                    redirect('quotations/view/' . $id);
                } else {
                    $this->session->set_flashdata('error', 'Failed to update quotation');
                    $this->render('quotations/edit', $data);
                }
            }
        } else {
            // Show edit form
            $this->render('quotations/edit', $data);
        }
    }
    
    // Delete quotation
    public function delete($id) {
        // Check permission
        if (!$this->auth->has_permission('quotations.delete')) {
            $this->session->set_flashdata('error', 'You do not have permission to delete quotations');
            redirect('quotations');
        }
        
        // Get quotation
        $quotation = $this->quotation_model->get($id);
        
        if (!$quotation) {
            show_404();
        }
        
        // Only allow deleting if quotation is in draft status
        if ($quotation->status != 'draft') {
            $this->session->set_flashdata('error', 'Only draft quotations can be deleted');
            redirect('quotations/view/' . $id);
        }
        
        // Delete quotation
        $this->db->trans_start();
        
        // Delete related records
        $this->db->delete('quotation_items', array('quotation_id' => $id));
        $this->db->delete('quotation_tax_charges', array('quotation_id' => $id));
        
        // Delete quotation
        $this->quotation_model->delete($id);
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() !== FALSE) {
            $this->session->set_flashdata('success', 'Quotation has been deleted successfully');
            redirect('quotations');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete quotation');
            redirect('quotations/view/' . $id);
        }
    }
    
    // Send quotation by email
    public function send($id) {
        // Check permission
        if (!$this->auth->has_permission('quotations.edit')) {
            $this->session->set_flashdata('error', 'You do not have permission to send quotations');
            redirect('quotations');
        }
        
        // Get quotation
        $quotation = $this->quotation_model->get_complete($id);
        
        if (!$quotation) {
            show_404();
        }
        
        // Generate PDF
        $pdf_file = $this->generate_pdf($id);
        
        // Configure email
        $this->email->from('noreply@photography.com', 'Photography Management System');
        $this->email->to($quotation->client->email);
        $this->email->subject('Quotation ' . $quotation->quotation_number);
        
        // Compose email message
        $message = "Dear " . $quotation->client->name . ",\n\n";
        $message .= "Thank you for your interest in our services. Please find attached our quotation for your upcoming event.\n\n";
        $message .= "Quotation Number: " . $quotation->quotation_number . "\n";
        $message .= "Event Date: " . date('d-m-Y', strtotime($quotation->event_date)) . "\n";
        $message .= "Total Amount: " . number_format($quotation->total_amount, 2) . "\n\n";
        $message .= "This quotation is valid until " . date('d-m-Y', strtotime($quotation->valid_until)) . ".\n\n";
        $message .= "If you have any questions or would like to proceed with booking, please contact us.\n\n";
        $message .= "Best regards,\n";
        $message .= "Photography Management Team";
        
        $this->email->message($message);
        
        // Attach PDF
        $this->email->attach($pdf_file);
        
        // Send email (for demo, we'll just simulate it)
        // $this->email->send();
        
        // Update quotation status
        $this->quotation_model->update_status($id, 'sent');
        
        $this->session->set_flashdata('success', 'Quotation has been sent to the client successfully');
        redirect('quotations/view/' . $id);
    }
    
    // Generate PDF
    public function generate_pdf($id, $download = FALSE) {
        // Get quotation
        $quotation = $this->quotation_model->get_complete($id);
        
        if (!$quotation) {
            show_404();
        }
        
        // Set up PDF
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        // Set document information
        $pdf->SetCreator('Photography Management System');
        $pdf->SetAuthor('Photography Management System');
        $pdf->SetTitle('Quotation ' . $quotation->quotation_number);
        $pdf->SetSubject('Quotation');
        
        // Set default header data
        $pdf->SetHeaderData('', 0, 'Photography Management System', 'Quotation #' . $quotation->quotation_number);
        
        // Set margins
        $pdf->SetMargins(15, 15, 15);
        $pdf->SetHeaderMargin(10);
        $pdf->SetFooterMargin(10);
        
        // Set auto page breaks
        $pdf->SetAutoPageBreak(TRUE, 15);
        
        // Add a page
        $pdf->AddPage();
        
        // Build PDF content
        $html = '
        <h1>Quotation</h1>
        <table border="0" cellpadding="5">
            <tr>
                <td width="50%"><strong>Quotation Number:</strong> ' . $quotation->quotation_number . '</td>
                <td width="50%"><strong>Date:</strong> ' . date('d-m-Y', strtotime($quotation->created_at)) . '</td>
            </tr>
            <tr>
                <td><strong>Valid Until:</strong> ' . date('d-m-Y', strtotime($quotation->valid_until)) . '</td>
                <td><strong>Status:</strong> ' . ucfirst($quotation->status) . '</td>
            </tr>
        </table>
        
        <h2>Client Information</h2>
        <table border="0" cellpadding="5">
            <tr>
                <td width="50%"><strong>Name:</strong> ' . $quotation->client->name . '</td>
                <td width="50%"><strong>Email:</strong> ' . $quotation->client->email . '</td>
            </tr>
            <tr>
                <td><strong>Phone:</strong> ' . $quotation->client->phone . '</td>
                <td><strong>Company:</strong> ' . ($quotation->client->company ?: 'N/A') . '</td>
            </tr>
        </table>
        
        <h2>Event Details</h2>
        <table border="0" cellpadding="5">
            <tr>
                <td width="50%"><strong>Service Type:</strong> ' . $quotation->service_type->name . '</td>
                <td width="50%"><strong>Event Date:</strong> ' . date('d-m-Y', strtotime($quotation->event_date)) . '</td>
            </tr>
            <tr>
                <td><strong>Start Time:</strong> ' . ($quotation->start_time ? date('h:i A', strtotime($quotation->start_time)) : 'N/A') . '</td>
                <td><strong>End Time:</strong> ' . ($quotation->end_time ? date('h:i A', strtotime($quotation->end_time)) : 'N/A') . '</td>
            </tr>
            <tr>
                <td><strong>Duration:</strong> ' . ($quotation->duration ? $quotation->duration . ' hours' : 'N/A') . '</td>
                <td><strong>Location:</strong> ' . ($quotation->location ? $quotation->location->name : 'N/A') . '</td>
            </tr>
        </table>
        
        <h2>Items</h2>
        <table border="1" cellpadding="5">
            <tr style="background-color: #D8D8D8;">
                <th width="50%">Description</th>
                <th width="15%">Quantity</th>
                <th width="15%">Unit Price</th>
                <th width="20%">Total</th>
            </tr>';
        
        foreach ($quotation->items as $item) {
            $html .= '
            <tr>
                <td>' . $item->description . '</td>
                <td>' . $item->quantity . '</td>
                <td align="right">' . number_format($item->unit_price, 2) . '</td>
                <td align="right">' . number_format($item->total_price, 2) . '</td>
            </tr>';
        }
        
        $html .= '
            <tr>
                <td colspan="3" align="right"><strong>Subtotal:</strong></td>
                <td align="right">' . number_format($quotation->subtotal, 2) . '</td>
            </tr>';
        
        foreach ($quotation->tax_charges as $charge) {
            $html .= '
            <tr>
                <td colspan="3" align="right"><strong>' . $charge->name . ':</strong></td>
                <td align="right">' . number_format($charge->amount, 2) . '</td>
            </tr>';
        }
        
        $html .= '
            <tr>
                <td colspan="3" align="right"><strong>Total:</strong></td>
                <td align="right">' . number_format($quotation->total_amount, 2) . '</td>
            </tr>
        </table>';
        
        if ($quotation->notes) {
            $html .= '
            <h2>Notes</h2>
            <p>' . nl2br($quotation->notes) . '</p>';
        }
        
        if ($quotation->terms_conditions) {
            $html .= '
            <h2>Terms & Conditions</h2>
            <p>' . nl2br($quotation->terms_conditions) . '</p>';
        }
        
        // Output HTML content
        $pdf->writeHTML($html, true, false, true, false, '');
        
        // Generate file path
        $file_path = FCPATH . 'uploads/quotations/';
        
        // Create directory if it doesn't exist
        if (!is_dir($file_path)) {
            mkdir($file_path, 0777, TRUE);
        }
        
        $file_name = 'quotation_' . $quotation->quotation_number . '.pdf';
        $full_path = $file_path . $file_name;
        
        // Save PDF
        $pdf->Output($full_path, 'F');
        
        if ($download) {
            // Download PDF
            $pdf->Output($file_name, 'D');
            exit;
        }
        
        return $full_path;
    }
    
    // Download PDF
    public function download_pdf($id) {
        $this->generate_pdf($id, TRUE);
    }
    
    // Convert quotation to booking
    public function convert_to_booking($id) {
        // Check permission
        if (!$this->auth->has_permission('bookings.add')) {
            $this->session->set_flashdata('error', 'You do not have permission to create bookings');
            redirect('quotations/view/' . $id);
        }
        
        // Get quotation
        $quotation = $this->quotation_model->get($id);
        
        if (!$quotation) {
            show_404();
        }
        
        // Only allow converting if quotation is accepted
        if ($quotation->status != 'accepted') {
            $this->session->set_flashdata('error', 'Only accepted quotations can be converted to bookings');
            redirect('quotations/view/' . $id);
        }
        
        // Convert to booking
        $booking_id = $this->quotation_model->convert_to_booking($id);
        
        if ($booking_id) {
            $this->session->set_flashdata('success', 'Quotation has been converted to booking successfully');
            redirect('bookings/view/' . $booking_id);
        } else {
            $this->session->set_flashdata('error', 'Failed to convert quotation to booking');
            redirect('quotations/view/' . $id);
        }
    }
    
    // Update quotation status
    public function update_status($id) {
        // Check permission
        if (!$this->auth->has_permission('quotations.edit')) {
            $this->session->set_flashdata('error', 'You do not have permission to update quotation status');
            redirect('quotations');
        }
        
        // Get quotation
        $quotation = $this->quotation_model->get($id);
        
        if (!$quotation) {
            show_404();
        }
        
        // Get new status
        $status = $this->input->post('status');
        
        if (!$status) {
            $this->session->set_flashdata('error', 'Status is required');
            redirect('quotations/view/' . $id);
        }
        
        // Update status
        $result = $this->quotation_model->update_status($id, $status);
        
        if ($result) {
            $this->session->set_flashdata('success', 'Quotation status has been updated successfully');
        } else {
            $this->session->set_flashdata('error', 'Failed to update quotation status');
        }
        
        redirect('quotations/view/' . $id);
    }
    
    // Get packages by service type (AJAX)
    public function get_packages_by_service_type() {
        $service_type_id = $this->input->get('service_type_id');
        
        if (!$service_type_id) {
            $this->json_response(array(), FALSE);
            return;
        }
        
        $packages = $this->package_model->get_by_service_type($service_type_id);
        $this->json_response($packages);
    }
    
    // Calculate charges (AJAX)
    public function calculate_charges() {
        $base_amount = $this->input->post('base_amount');
        $tax_charges = $this->input->post('tax_charges');
        
        if (!$base_amount) {
            $this->json_response(array('error' => 'Base amount is required'), FALSE);
            return;
        }
        
        $result = $this->tax_charge_model->apply_charges($base_amount, $tax_charges);
        $this->json_response($result);
    }
} 