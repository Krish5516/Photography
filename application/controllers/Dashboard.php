<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Check if user is logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        
        // Load required models
        $this->load->model('booking_model');
        $this->load->model('payment_model');
        $this->load->model('quotation_model');
        $this->load->model('task_model');
        $this->load->model('report_model');
    }
    
    public function index() {
        // Get summary data for dashboard
        $data['summary'] = new stdClass();
        $data['summary']->total_bookings = $this->booking_model->count_all();
        $data['summary']->total_revenue = $this->payment_model->get_total_revenue();
        $data['summary']->pending_quotations = $this->quotation_model->count_by_status('pending');
        $data['summary']->upcoming_shoots = $this->booking_model->count_upcoming();
        
        // Get upcoming bookings (limit to 5)
        $data['upcoming_bookings'] = $this->booking_model->get_upcoming(5);
        
        // Get recent quotations (limit to 5)
        $data['recent_quotations'] = $this->quotation_model->get_recent(5);
        
        // Get tasks assigned to current user (limit to 5)
        $data['tasks'] = $this->task_model->get_assigned_tasks($this->session->userdata('user_id'), 5);
        
        // Get outstanding invoices (limit to 5)
        $data['outstanding_invoices'] = $this->report_model->get_outstanding_invoices(5);
        
        // Get monthly revenue data for chart
        $monthly_revenue = $this->report_model->get_monthly_revenue_data();
        $data['monthly_stats'] = [];
        foreach ($monthly_revenue['data'] as $index => $revenue) {
            $month = $index + 1; // Convert 0-based index to 1-based month
            $data['monthly_stats'][$month]['total_revenue'] = $revenue;
        }
        
        // Get service distribution data for chart
        $service_distribution = $this->report_model->get_service_distribution_data();
        $data['service_stats'] = [];
        for ($i = 0; $i < count($service_distribution['labels']); $i++) {
            $service = new stdClass();
            $service->service_type_name = $service_distribution['labels'][$i];
            $service->total_amount = $service_distribution['data'][$i];
            $data['service_stats'][] = $service;
        }
        
        
        // Get calendar events for the upcoming month
        $data['calendar'] = $this->booking_model->get_calendar_events(date('Y-m-d'), date('Y-m-d', strtotime('+1 month')));
        
        // Load view
        $data['title'] = 'Dashboard';
        $data['content'] = 'dashboard/index';
        $this->load->view('templates/main', $data);
    }
} 