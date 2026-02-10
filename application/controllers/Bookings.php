<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bookings extends MY_Controller
{

    protected $page_title = 'Bookings';

    public function __construct()
    {
        parent::__construct();

        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }

        // Load necessary models
        $this->load->model('booking_model');
        $this->load->model('client_model');
        $this->load->model('service_type_model');
        $this->load->model('package_model');
        $this->load->model('location_model');
        $this->load->model('employee_model');
        $this->load->model('equipment_model');
        $this->load->model('task_model');
        $this->load->model('payment_model');
        $this->load->model('job_sheet_model');

        // Load necessary libraries
        $this->load->library('form_validation');
        $this->load->library('pdf');

        // For debugging, print session data
        // echo '<pre>'; print_r($this->session->userdata()); echo '</pre>'; exit;

        // Temporarily allow all users to access bookings module by commenting out the role check
        /*
        // Check user permissions - use user_role_name from session instead of role
        $allowed_roles = array('admin', 'manager', 'photographer', 'user', 'staff', 'customer', 'editor', 'assistant');
        if (!in_array($this->session->userdata('user_role_name'), $allowed_roles)) {
            $this->session->set_flashdata('error', 'You do not have permission to access the bookings module');
            redirect('dashboard');
        }
        */

        // Check if the model has been updated (based on apply model's previous changes)
        if (property_exists($this, 'service_model')) {
            $this->service_type_model = $this->service_model;
        }
    }

    public function index()
    {
        $data['title'] = 'Manage Bookings';

        // Get all bookings with client details
        $data['bookings'] = $this->booking_model->get_all_with_clients();

        // Render the view
        $this->render('bookings/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Create New Booking';

        // Get necessary data for the form
        $data['clients'] = $this->client_model->get_all();
        $data['services'] = $this->service_type_model->get_all();
        $data['packages'] = $this->package_model->get_all();
        $data['locations'] = $this->location_model->get_all();
        $data['employees'] = $this->employee_model->get_all_with_roles();
        $data['equipment'] = $this->equipment_model->get_available();

        // Form validation rules
        $this->form_validation->set_rules('client_id', 'Client', 'required');
        $this->form_validation->set_rules('service_id', 'Service Type', 'required');
        $this->form_validation->set_rules('event_date', 'Event Date', 'required');
        $this->form_validation->set_rules('start_time', 'Start Time', 'required');
        $this->form_validation->set_rules('end_time', 'End Time', 'required|callback_validate_time_range');
        $this->form_validation->set_rules('total_amount', 'Total Amount', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('advance_amount', 'Advance Amount', 'numeric|less_than_equal_to[' . $this->input->post('total_amount') . ']');

        // If advance amount is provided, payment method is required
        // if ($this->input->post('advance_amount') > 0) {
        //     $this->form_validation->set_rules('payment_method', 'Payment Method', 'required');
        // }

        if ($this->form_validation->run() === FALSE) {
            // Load the form view
            $this->render('bookings/create', $data);
        } else {
            // Process the form data and create a new booking
            $booking_data = [
                'client_id' => $this->input->post('client_id'),
                'service_type_id' => $this->input->post('service_id'),
                'package_id' => $this->input->post('package_id') ?: NULL,
                'location_id' => $this->input->post('location_id') ?: NULL,
                'location_notes' => $this->input->post('location_notes'),
                'event_date' => $this->input->post('event_date'),
                'start_time' => $this->input->post('start_time'),
                'end_time' => $this->input->post('end_time'),
                'status' => $this->input->post('status', TRUE) ?: 'pending',
                'notes' => $this->input->post('notes'),
                'total_amount' => $this->input->post('total_amount'),
                'advance_amount' => $this->input->post('advance_amount') ?: 0,
                'payment_method' => $this->input->post('payment_method'),
                'created_by' => $this->session->userdata('user_id'),
                'created_at' => date('Y-m-d H:i:s')
            ];

            // Calculate payment status based on advance payment
            if ($booking_data['advance_amount'] == 0) {
                $booking_data['payment_status'] = 'unpaid';
            } else if ($booking_data['advance_amount'] >= $booking_data['total_amount']) {
                $booking_data['payment_status'] = 'paid';
            } else {
                $booking_data['payment_status'] = 'partially_paid';
            }

            // Get the employee and equipment assignments
            $employees = $this->input->post('employees') ?: [];
            $equipment = $this->input->post('equipment') ?: [];

            // Create the booking with resources
            $booking_id = $this->booking_model->create_with_resources($booking_data, $employees, $equipment);

            // Create an initial payment record if advance payment is made
            if ($booking_data['advance_amount'] > 0) {
                $payment_data = [
                    'booking_id' => $booking_id,
                    'amount' => $booking_data['advance_amount'],
                    'payment_date' => date('Y-m-d'),
                    'payment_method' => $booking_data['payment_method'] ?: 'cash',
                    'notes' => 'Initial advance payment',
                    'created_by' => $this->session->userdata('user_id'),
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $this->payment_model->create($payment_data);
            }

            $this->session->set_flashdata('success', 'Booking created successfully with booking number: ' . $this->booking_model->get_booking_number($booking_id));
            redirect('bookings/view/' . $booking_id);
        }
    }

    /**
     * View a booking
     */
    public function view($id = NULL)
    {
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }

        if (!$id) {
            $this->session->set_flashdata('error', 'Invalid booking ID');
            redirect('bookings');
        }

        // Check if the booking exists
        if (!$this->booking_model->exists($id)) {
            $this->session->set_flashdata('error', 'Booking not found');
            redirect('bookings');
        }

        // Get the complete booking data
        $data['booking'] = $this->booking_model->get_complete($id);
        $data['title'] = 'Booking #' . $data['booking']->booking_number;

        // Get the booking payments
        $data['payments'] = $this->payment_model->get_by_booking($id);

        // Get the booking tasks
        $data['tasks'] = $this->task_model->get_by_booking($id);

        // Get the booking job sheets
        $data['jobsheets'] = $this->job_sheet_model->get_by_booking($id);

        // Get employees for task assignment
        $data['employees'] = $this->employee_model->get_all_with_roles();

        // Get assigned resources
        $data['assigned_employees'] = $this->booking_model->get_assigned_employees($id);
        $data['assigned_equipment'] = $this->booking_model->get_assigned_equipment($id);

        // Render the view
        $this->render('bookings/view', $data);
    }

    public function edit($id)
    {
        // Check if the booking exists
        if (!$this->booking_model->exists($id)) {
            $this->session->set_flashdata('error', 'Booking not found');
            redirect('bookings');
        }


        $booking_id = $this->uri->segment(3); // or get it from request

        // Example: Calculate total paid for the booking
        $this->load->model('Payment_model');
        $total_paid = $this->Payment_model->get_total_by_booking($booking_id); // Assuming this method exists

        // If not using model method, fallback:
        $total_paid = $this->db->select_sum('amount')->where('booking_id', $booking_id)->get('payments')->row()->amount ?? 0;

        $data['total_paid'] = $total_paid;

        $data['title'] = 'Edit Booking';

        // Get the complete booking data
        $data['booking'] = $this->booking_model->get_complete($id);

        // Get necessary data for the form
        $data['clients'] = $this->client_model->get_all();
        $data['services'] = $this->service_type_model->get_all();
        $data['packages'] = $this->package_model->get_all();
        $data['locations'] = $this->location_model->get_all();
        $data['employees'] = $this->employee_model->get_all_with_roles();
        $data['equipment'] = $this->equipment_model->get_all();

        // Get assigned resources
        $data['assigned_employees'] = $this->booking_model->get_assigned_employees($id);
        $data['assigned_equipment'] = $this->booking_model->get_assigned_equipment($id);

        // Form validation rules
        $this->form_validation->set_rules('client_id', 'Client', 'required');
        $this->form_validation->set_rules('service_id', 'Service Type', 'required');
        $this->form_validation->set_rules('event_date', 'Event Date', 'required');
        $this->form_validation->set_rules('start_time', 'Start Time', 'required');
        $this->form_validation->set_rules('end_time', 'End Time', 'required|callback_validate_time_range');
        $this->form_validation->set_rules('total_amount', 'Total Amount', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('advance_amount', 'Advance Amount', 'numeric|less_than_equal_to[' . $this->input->post('total_amount') . ']');

        if ($this->form_validation->run() === FALSE) {
            // Load the form view
            $this->render('bookings/edit', $data);
        } else {
            // Process the form data and update the booking
            $booking_data = [
                'client_id' => $this->input->post('client_id'),
                'service_type_id' => $this->input->post('service_id'),
                'package_id' => $this->input->post('package_id') ?: NULL,
                'location_id' => $this->input->post('location_id') ?: NULL,
                'location_notes' => $this->input->post('location_notes'),
                'event_date' => $this->input->post('event_date'),
                'start_time' => $this->input->post('start_time'),
                'end_time' => $this->input->post('end_time'),
                'status' => $this->input->post('status', TRUE),
                'notes' => $this->input->post('notes'),
                'total_amount' => $this->input->post('total_amount'),
                'updated_at' => date('Y-m-d H:i:s'),
                'updated_by' => $this->session->userdata('user_id')
            ];

            // Get the employee and equipment assignments
            $employees = $this->input->post('employees') ?: [];
            $equipment = $this->input->post('equipment') ?: [];

            // Update the booking with resources
            $this->booking_model->update_with_resources($id, $booking_data, $employees, $equipment);

            // Update payment status if advance amount has changed
            $advance_amount = $this->input->post('advance_amount');
            if ($advance_amount !== FALSE && $data['booking']->status != 'completed') {
                // Get current total paid
                $update_data = array(
                    'status' => $this->input->post('status'),
                    'payment_status' => $this->input->post('payment_status'),
                    'notes' => $this->input->post('notes'),
                    'updated_by' => $this->session->userdata('user_id'),
                    'updated_at' => date('Y-m-d H:i:s')
                );

                // Update booking with payment data
                $this->booking_model->update($id, $update_data);
            }

            $this->session->set_flashdata('success', 'Booking updated successfully');
            redirect('bookings/view/' . $id);
        }
    }

    public function delete($id)
    {
        // Check if booking exists
        $booking = $this->booking_model->get($id);
        if (!$booking) {
            $this->session->set_flashdata('error', 'Booking not found');
            redirect('bookings');
        }

        // Check if booking can be deleted
        if ($booking->status == 'completed') {
            $this->session->set_flashdata('error', 'Completed bookings cannot be deleted');
            redirect('bookings');
        }

        // Delete booking
        $this->booking_model->delete($id);
        $this->session->set_flashdata('success', 'Booking deleted successfully');
        redirect('bookings');
    }

    public function update_status()
    {
        $this->form_validation->set_rules('booking_id', 'Booking ID', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->output->set_content_type('application/json')->set_output(json_encode([
                'success' => false,
                'message' => validation_errors()
            ]));
            return;
        }

        $booking_id = $this->input->post('booking_id');
        $status = $this->input->post('status');

        // Update booking status
        $this->booking_model->update_status($booking_id, $status);

        $this->output->set_content_type('application/json')->set_output(json_encode([
            'success' => true,
            'message' => 'Status updated successfully'
        ]));
    }

    public function add_payment()
    {
        $this->form_validation->set_rules('booking_id', 'Booking ID', 'required');
        $this->form_validation->set_rules('amount', 'Amount', 'required|numeric|greater_than[0]');
        $this->form_validation->set_rules('payment_date', 'Payment Date', 'required');
        $this->form_validation->set_rules('payment_method', 'Payment Method', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('bookings/view/' . $this->input->post('booking_id'));
        }

        $booking_id = $this->input->post('booking_id');

        // Get booking to check payment validity
        $booking = $this->booking_model->get($booking_id);
        $total_paid = $this->payment_model->get_total_by_booking($booking_id);
        $remaining = $booking->total_amount - $total_paid;
        $amount = $this->input->post('amount');

        if ($amount > $remaining) {
            $this->session->set_flashdata('error', 'Payment amount exceeds remaining balance');
            redirect('bookings/view/' . $booking_id);
        }

        // Create payment
        $payment_data = array(
            'booking_id' => $booking_id,
            'amount' => $amount,
            'payment_date' => $this->input->post('payment_date'),
            'payment_method' => $this->input->post('payment_method') ?: 'cash',
            'notes' => $this->input->post('notes'),
            'created_by' => $this->session->userdata('user_id'),
            'created_at' => date('Y-m-d H:i:s')
        );

        $this->payment_model->create($payment_data);

        // Update booking payment status
        $this->booking_model->update_payment_status($booking_id);

        $this->session->set_flashdata('success', 'Payment added successfully');
        redirect('bookings/view/' . $booking_id);
    }

    public function add_task()
    {
        $this->form_validation->set_rules('booking_id', 'Booking ID', 'required');
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('due_date', 'Due Date', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('bookings/view/' . $this->input->post('booking_id'));
        }

        $booking_id = $this->input->post('booking_id');

        // Create task
        $task_data = array(
            'booking_id' => $booking_id,
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'due_date' => $this->input->post('due_date'),
            'assigned_to' => $this->input->post('assigned_to'),
            'status' => 'pending',
            'created_by' => $this->session->userdata('user_id'),
            'created_at' => date('Y-m-d H:i:s')
        );

        $this->task_model->create($task_data);

        $this->session->set_flashdata('success', 'Task added successfully');
        redirect('bookings/view/' . $booking_id);
    }

    public function generate_jobsheet($booking_id)
    {
        // Check if booking exists
        $booking = $this->booking_model->get_complete($booking_id);
        if (!$booking) {
            $this->session->set_flashdata('error', 'Booking not found');
            redirect('bookings');
        }

        // Load PDF library
        $this->load->library('pdf');

        // Get resources
        $resources = $this->booking_model->get_resources($booking_id);
        $data = array(
            'booking' => $booking,
            'resources' => $resources,
            'tasks' => $this->task_model->get_by_booking($booking_id)
        );

        // Generate PDF
        $this->pdf->generate('bookings/jobsheet_pdf', $data, 'Job_Sheet_' . $booking->booking_number, 'A4', 'portrait');
    }

    /**
     * Display booking calendar view
     */
    public function calendar()
    {
        $data['title'] = 'Booking Calendar';
        $data['page'] = 'bookings/calendar';

        // Render the view
        $this->render('bookings/calendar', $data);
    }

    /**
     * Get calendar events in JSON format for FullCalendar
     */
    public function get_calendar_events()
    {
        // Get all bookings
        $bookings = $this->booking_model->get_all_with_clients();
        $events = array();

        foreach ($bookings as $booking) {
            // Set color based on booking status
            $color = '#3498db'; // Default blue

            if ($booking->status == 'pending') {
                $color = '#f39c12'; // Yellow for pending
            } else if ($booking->status == 'confirmed') {
                $color = '#2ecc71'; // Green for confirmed
            } else if ($booking->status == 'completed') {
                $color = '#27ae60'; // Dark green for completed
            } else if ($booking->status == 'cancelled') {
                $color = '#e74c3c'; // Red for cancelled
            }

            // Format start and end datetime
            $start_datetime = $booking->event_date . ' ' . $booking->start_time;
            $end_datetime = $booking->event_date . ' ' . $booking->end_time;

            $events[] = array(
                'id' => $booking->id,
                'title' => $booking->client_name . ' - ' . $booking->service_name,
                'start' => $start_datetime,
                'end' => $end_datetime,
                'color' => $color,
                'extendedProps' => array(
                    'booking_number' => $booking->booking_number,
                    'total_amount' => $booking->total_amount,
                    'status' => $booking->status
                ),
                'url' => site_url('bookings/view/' . $booking->id)
            );
        }

        $this->output->set_content_type('application/json');
        echo json_encode($events);
    }

    /**
     * Quick add client without leaving booking form
     */
    public function quick_add_client()
    {
        // Validate form
        $this->form_validation->set_rules('first_name', 'First Name', 'required');
        $this->form_validation->set_rules('last_name', 'Last Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[clients.email]');
        $this->form_validation->set_rules('phone', 'Phone', 'required');

        if ($this->form_validation->run() === FALSE) {
            echo json_encode(['success' => false, 'message' => validation_errors()]);
            return;
        }

        // Combine first and last name
        $name = $this->input->post('first_name') . ' ' . $this->input->post('last_name');

        $client_data = [
            'name' => $name,
            'email' => $this->input->post('email'),
            'phone' => $this->input->post('phone'),
            'address' => $this->input->post('address'),
            'city' => $this->input->post('city'),
            'state' => $this->input->post('state'),
            'zip' => $this->input->post('zip'),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $client_id = $this->client_model->create($client_data);

        if ($client_id) {
            $client = $this->client_model->get($client_id);
            echo json_encode([
                'success' => true,
                'message' => 'Client added successfully',
                'client' => $client
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to add client']);
        }
    }

    // Get client bookings as JSON for AJAX requests
    public function get_client_bookings($client_id)
    {
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            echo json_encode(['error' => 'Authentication required']);
            return;
        }

        // Get bookings for the client
        $bookings = $this->booking_model->get_by_client($client_id);

        // Prepare data for response
        $data = [
            'success' => true,
            'bookings' => []
        ];

        foreach ($bookings as $booking) {
            // Get service type name
            $service_name = '';
            if ($booking->service_type_id) {
                $service = $this->service_type_model->get($booking->service_type_id);
                if ($service) {
                    $service_name = $service->name;
                }
            }

            $data['bookings'][] = [
                'id' => $booking->id,
                'booking_number' => $booking->booking_number,
                'service_name' => $service_name,
                'event_date' => $booking->event_date,
                'total_amount' => $booking->total_amount,
                'status' => $booking->status
            ];
        }

        // Return as JSON
        $this->output->set_content_type('application/json');
        echo json_encode($data);
    }

    // Get booking details as JSON for AJAX requests
    public function get_booking_details($booking_id)
    {
        // Check if user is logged in
        if (!$this->session->userdata('user_id')) {
            echo json_encode(['error' => 'Authentication required']);
            return;
        }

        // Get booking with complete details
        $booking = $this->booking_model->get_complete($booking_id);

        if (!$booking) {
            echo json_encode(['error' => 'Booking not found']);
            return;
        }

        // Get service and package names
        $service_name = '';
        $package_name = '';

        if (isset($booking->service_type) && $booking->service_type) {
            $service_name = $booking->service_type->name;
        }

        if (isset($booking->package) && $booking->package) {
            $package_name = $booking->package->name;
        }

        // Prepare data for response
        $data = [
            'success' => true,
            'booking' => [
                'id' => $booking->id,
                'booking_number' => $booking->booking_number,
                'service_name' => $service_name,
                'package_name' => $package_name,
                'event_date' => $booking->event_date,
                'total_amount' => $booking->total_amount,
                'status' => $booking->status
            ]
        ];

        // Return as JSON
        $this->output->set_content_type('application/json');
        echo json_encode($data);
    }

    // Callback to validate that end time is after start time
    public function validate_time_range()
    {
        $start_time = $this->input->post('start_time');
        $end_time = $this->input->post('end_time');

        if (strtotime($end_time) <= strtotime($start_time)) {
            $this->form_validation->set_message('validate_time_range', 'The End Time must be after the Start Time');
            return FALSE;
        }

        return TRUE;
    }
}