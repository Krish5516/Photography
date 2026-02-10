<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Report_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }
    
    // Employee Salary Report
    public function employee_salary_report($start_date, $end_date, $employee_id = NULL) {
        $this->db->select('
            e.id, e.name, e.role_type, e.wage,
            COUNT(DISTINCT be.booking_id) as total_bookings,
            SUM(TIMESTAMPDIFF(HOUR, b.start_time, b.end_time)) as total_hours,
            SUM(e.wage * TIMESTAMPDIFF(HOUR, b.start_time, b.end_time)) as total_salary
        ');
        $this->db->from('employees e');
        $this->db->join('booking_employees be', 'e.id = be.employee_id', 'left');
        $this->db->join('bookings b', 'be.booking_id = b.id', 'left');
        $this->db->where('be.attendance_status', 'present');
        $this->db->where('b.event_date >=', $start_date);
        $this->db->where('b.event_date <=', $end_date);
        
        if ($employee_id) {
            $this->db->where('e.id', $employee_id);
        }
        
        $this->db->group_by('e.id, e.name, e.role_type, e.wage');
        $this->db->order_by('total_salary', 'DESC');
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Quotation vs Booking Conversion Report
    public function quotation_conversion_report($start_date, $end_date) {
        $this->db->select('
            st.name as service_type,
            COUNT(q.id) as total_quotations,
            SUM(CASE WHEN b.id IS NOT NULL THEN 1 ELSE 0 END) as converted_bookings,
            ROUND((SUM(CASE WHEN b.id IS NOT NULL THEN 1 ELSE 0 END) / COUNT(q.id)) * 100, 2) as conversion_rate,
            SUM(q.total_amount) as total_quoted_amount,
            SUM(CASE WHEN b.id IS NOT NULL THEN b.total_amount ELSE 0 END) as total_booked_amount
        ');
        $this->db->from('quotations q');
        $this->db->join('bookings b', 'q.id = b.quotation_id', 'left');
        $this->db->join('service_types st', 'q.service_type_id = st.id', 'inner');
        $this->db->where('q.created_at >=', $start_date);
        $this->db->where('q.created_at <=', $end_date);
        $this->db->group_by('st.name');
        $this->db->order_by('conversion_rate', 'DESC');
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Client History Report
    public function client_history_report($client_id = NULL) {
        $this->db->select('
            c.id, c.name, c.email, c.phone, c.company,
            COUNT(DISTINCT b.id) as total_bookings,
            SUM(b.total_amount) as total_spent,
            MAX(b.event_date) as last_booking_date,
            COUNT(DISTINCT q.id) as total_quotations,
            SUM(CASE WHEN q.status = "accepted" THEN 1 ELSE 0 END) as accepted_quotations
        ');
        $this->db->from('clients c');
        $this->db->join('bookings b', 'c.id = b.client_id', 'left');
        $this->db->join('quotations q', 'c.id = q.client_id', 'left');
        
        if ($client_id) {
            $this->db->where('c.id', $client_id);
        }
        
        $this->db->group_by('c.id, c.name, c.email, c.phone, c.company');
        $this->db->order_by('total_spent', 'DESC');
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Monthly/Quarterly Earnings Report
    public function earnings_report($start_date, $end_date, $group_by = 'month') {
        if ($group_by == 'month') {
            $this->db->select('DATE_FORMAT(b.event_date, "%Y-%m") as period');
        } else {
            $this->db->select('CONCAT(YEAR(b.event_date), "-Q", QUARTER(b.event_date)) as period');
        }
        
        $this->db->select('
            COUNT(b.id) as total_bookings,
            SUM(b.total_amount) as total_revenue,
            SUM(p.amount) as total_payments,
            SUM(e.amount) as total_expenses,
            SUM(p.amount) - SUM(e.amount) as net_profit
        ');
        $this->db->from('bookings b');
        $this->db->join('payments p', 'b.id = p.booking_id', 'left');
        $this->db->join('expenses e', 'b.id = e.booking_id', 'left');
        $this->db->where('b.event_date >=', $start_date);
        $this->db->where('b.event_date <=', $end_date);
        
        if ($group_by == 'month') {
            $this->db->group_by('DATE_FORMAT(b.event_date, "%Y-%m")');
            $this->db->order_by('DATE_FORMAT(b.event_date, "%Y-%m")');
        } else {
            $this->db->group_by('CONCAT(YEAR(b.event_date), "-Q", QUARTER(b.event_date))');
            $this->db->order_by('CONCAT(YEAR(b.event_date), "-Q", QUARTER(b.event_date))');
        }
        
        $query = $this->db->get();
        return $query->result();
    }
    
    // Service-wise Revenue Report
    public function service_revenue_report($start_date, $end_date) {
        $this->db->select('
            st.id, st.name as service_type,
            COUNT(b.id) as total_bookings,
            SUM(b.total_amount) as total_revenue,
            AVG(b.total_amount) as average_revenue,
            MIN(b.total_amount) as min_revenue,
            MAX(b.total_amount) as max_revenue
        ');
        $this->db->from('service_types st');
        $this->db->join('bookings b', 'st.id = b.service_type_id', 'left');
        $this->db->where('b.event_date >=', $start_date);
        $this->db->where('b.event_date <=', $end_date);
        $this->db->group_by('st.id, st.name');
        $this->db->order_by('total_revenue', 'DESC');
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Pending Payments Report
    public function pending_payments_report() {
        $this->db->select('
            b.id, b.booking_number, b.event_date, b.total_amount, b.advance_amount, b.balance_amount,
            c.name as client_name, c.email, c.phone,
            st.name as service_type,
            MAX(p.payment_date) as last_payment_date
        ');
        $this->db->from('bookings b');
        $this->db->join('clients c', 'b.client_id = c.id', 'inner');
        $this->db->join('service_types st', 'b.service_type_id = st.id', 'inner');
        $this->db->join('payments p', 'b.id = p.booking_id', 'left');
        $this->db->where('b.payment_status !=', 'completed');
        $this->db->where('b.balance_amount >', 0);
        $this->db->group_by('b.id, b.booking_number, b.event_date, b.total_amount, b.advance_amount, b.balance_amount, c.name, c.email, c.phone, st.name');
        $this->db->order_by('b.event_date', 'ASC');
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Equipment Usage Report
    public function equipment_usage_report($start_date, $end_date) {
        $this->db->select('
            e.id, e.name, e.category, e.model,
            COUNT(be.booking_id) as usage_count,
            COUNT(DISTINCT be.booking_id) as booking_count
        ');
        $this->db->from('equipment e');
        $this->db->join('booking_equipment be', 'e.id = be.equipment_id', 'left');
        $this->db->join('bookings b', 'be.booking_id = b.id', 'left');
        $this->db->where('b.event_date >=', $start_date);
        $this->db->where('b.event_date <=', $end_date);
        $this->db->group_by('e.id, e.name, e.category, e.model');
        $this->db->order_by('usage_count', 'DESC');
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Employee Assignment Statistics
    public function employee_assignment_stats($start_date, $end_date) {
        $this->db->select('
            e.id, e.name, e.role_type,
            COUNT(DISTINCT be.booking_id) as assignment_count,
            SUM(CASE WHEN be.attendance_status = "present" THEN 1 ELSE 0 END) as completed_count,
            ROUND((SUM(CASE WHEN be.attendance_status = "present" THEN 1 ELSE 0 END) / COUNT(DISTINCT be.booking_id)) * 100, 2) as completion_rate
        ');
        $this->db->from('employees e');
        $this->db->join('booking_employees be', 'e.id = be.employee_id', 'left');
        $this->db->join('bookings b', 'be.booking_id = b.id', 'left');
        $this->db->where('b.event_date >=', $start_date);
        $this->db->where('b.event_date <=', $end_date);
        $this->db->group_by('e.id, e.name, e.role_type');
        $this->db->having('assignment_count >', 0);
        $this->db->order_by('assignment_count', 'DESC');
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Expense Tracking Report
    public function expense_report($start_date, $end_date, $category = NULL) {
        $this->db->select('
            e.category,
            COUNT(e.id) as expense_count,
            SUM(e.amount) as total_amount,
            AVG(e.amount) as average_amount
        ');
        $this->db->from('expenses e');
        $this->db->where('e.expense_date >=', $start_date);
        $this->db->where('e.expense_date <=', $end_date);
        
        if ($category) {
            $this->db->where('e.category', $category);
        }
        
        $this->db->group_by('e.category');
        $this->db->order_by('total_amount', 'DESC');
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Booking Calendar Data
    public function booking_calendar_data($start_date, $end_date) {
        $this->db->select('
            b.id, b.booking_number, b.event_date, b.start_time, b.end_time, b.status,
            c.name as client_name,
            st.name as service_type,
            l.name as location_name,
            GROUP_CONCAT(DISTINCT e.name SEPARATOR ", ") as employees
        ');
        $this->db->from('bookings b');
        $this->db->join('clients c', 'b.client_id = c.id', 'inner');
        $this->db->join('service_types st', 'b.service_type_id = st.id', 'inner');
        $this->db->join('locations l', 'b.location_id = l.id', 'left');
        $this->db->join('booking_employees be', 'b.id = be.booking_id', 'left');
        $this->db->join('employees e', 'be.employee_id = e.id', 'left');
        $this->db->where('b.event_date >=', $start_date);
        $this->db->where('b.event_date <=', $end_date);
        $this->db->group_by('b.id, b.booking_number, b.event_date, b.start_time, b.end_time, b.status, c.name, st.name, l.name');
        $this->db->order_by('b.event_date', 'ASC');
        $this->db->order_by('b.start_time', 'ASC');
        $query = $this->db->get();
        
        return $query->result();
    }
    
    // Dashboard Summary Statistics
    public function dashboard_summary() {
        $today = date('Y-m-d');
        $first_day_month = date('Y-m-01');
        $last_day_month = date('Y-m-t');
        $first_day_year = date('Y-01-01');
        $last_day_year = date('Y-12-31');
        
        // Bookings summary
        $this->db->select('
            COUNT(CASE WHEN event_date = "'.$today.'" THEN id END) as today_bookings,
            COUNT(CASE WHEN event_date BETWEEN "'.$first_day_month.'" AND "'.$last_day_month.'" THEN id END) as month_bookings,
            COUNT(CASE WHEN event_date BETWEEN "'.$first_day_year.'" AND "'.$last_day_year.'" THEN id END) as year_bookings,
            SUM(CASE WHEN event_date BETWEEN "'.$first_day_month.'" AND "'.$last_day_month.'" THEN total_amount ELSE 0 END) as month_revenue,
            SUM(CASE WHEN event_date BETWEEN "'.$first_day_year.'" AND "'.$last_day_year.'" THEN total_amount ELSE 0 END) as year_revenue
        ');
        $this->db->from('bookings');
        $booking_stats = $this->db->get()->row();
        
        // Payments summary
        $this->db->select('
            SUM(CASE WHEN payment_date = "'.$today.'" THEN amount ELSE 0 END) as today_payments,
            SUM(CASE WHEN payment_date BETWEEN "'.$first_day_month.'" AND "'.$last_day_month.'" THEN amount ELSE 0 END) as month_payments,
            SUM(CASE WHEN payment_date BETWEEN "'.$first_day_year.'" AND "'.$last_day_year.'" THEN amount ELSE 0 END) as year_payments
        ');
        $this->db->from('payments');
        $payment_stats = $this->db->get()->row();
        
        // Tasks summary
        $this->db->select('
            COUNT(CASE WHEN status = "pending" THEN id END) as pending_tasks,
            COUNT(CASE WHEN status = "in_progress" THEN id END) as in_progress_tasks,
            COUNT(CASE WHEN status = "completed" AND DATE(updated_at) = "'.$today.'" THEN id END) as completed_today
        ');
        $this->db->from('tasks');
        $task_stats = $this->db->get()->row();
        
        // Expenses summary
        $this->db->select('
            SUM(CASE WHEN expense_date = "'.$today.'" THEN amount ELSE 0 END) as today_expenses,
            SUM(CASE WHEN expense_date BETWEEN "'.$first_day_month.'" AND "'.$last_day_month.'" THEN amount ELSE 0 END) as month_expenses,
            SUM(CASE WHEN expense_date BETWEEN "'.$first_day_year.'" AND "'.$last_day_year.'" THEN amount ELSE 0 END) as year_expenses
        ');
        $this->db->from('expenses');
        $expense_stats = $this->db->get()->row();
        
        // Combine all summaries
        $summary = array(
            'bookings' => $booking_stats,
            'payments' => $payment_stats,
            'tasks' => $task_stats,
            'expenses' => $expense_stats
        );
        
        return $summary;
    }
    
    // Get Outstanding Invoices
    public function get_outstanding_invoices($limit = NULL) {
        $this->db->select('
            i.id, i.invoice_number, i.total_amount, i.balance, i.issue_date, i.due_date, i.status,
            c.id as client_id, c.name as client_name, c.email, c.phone
        ');
        $this->db->from('invoices i');
        $this->db->join('clients c', 'i.client_id = c.id', 'inner');
        $this->db->where('i.status !=', 'paid');
        $this->db->where('i.balance >', 0);
        $this->db->order_by('i.due_date', 'ASC');
        
        if ($limit !== NULL) {
            $this->db->limit($limit);
        }
        
        $query = $this->db->get();
        return $query->result();
    }
    
    // Get Monthly Revenue Data for Chart
    public function get_monthly_revenue_data() {
        $year = date('Y');
        $months = array(
            'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 
            'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
        );
        
        $this->db->select('MONTH(payment_date) as month, SUM(amount) as amount');
        $this->db->from('payments');
        $this->db->where('YEAR(payment_date)', $year);
        $this->db->group_by('MONTH(payment_date)');
        $this->db->order_by('MONTH(payment_date)', 'ASC');
        
        $query = $this->db->get();
        $results = $query->result();
        
        // Initialize data with zero values for all months
        $data = array(
            'labels' => $months,
            'data' => array_fill(0, 12, 0)
        );
        
        // Fill in data from database results
        foreach ($results as $result) {
            // Month is 1-based in database but 0-based in our array
            $data['data'][$result->month - 1] = (float) $result->amount;
        }
        
        return $data;
    }
    
    // Get Service Distribution Data for Chart
    public function get_service_distribution_data() {
        $year = date('Y');
        
        $this->db->select('st.name, COUNT(b.id) as count');
        $this->db->from('bookings b');
        $this->db->join('service_types st', 'b.service_type_id = st.id', 'inner');
        $this->db->where('YEAR(b.event_date)', $year);
        $this->db->group_by('st.name');
        $this->db->order_by('count', 'DESC');
        $this->db->limit(6); // Limit to top 6 services
        
        $query = $this->db->get();
        $results = $query->result();
        
        $data = array(
            'labels' => array(),
            'data' => array()
        );
        
        foreach ($results as $result) {
            $data['labels'][] = $result->name;
            $data['data'][] = (int) $result->count;
        }
        
        return $data;
    }
} 