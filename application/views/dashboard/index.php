<div class="dashboard">
<!-- <div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="card">
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->
    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-left-primary h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs text-uppercase mb-1 text-muted">Total Bookings</div>
                            <div class="h3 mb-0 font-weight-bold"><?= isset($summary->total_bookings) ? $summary->total_bookings : 0 ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-check fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-left-success h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs text-uppercase mb-1 text-muted">Total Revenue</div>
                            <div class="h3 mb-0 font-weight-bold">&#8377; <?= isset($summary->total_revenue) ? number_format($summary->total_revenue, 2) : '0.00' ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-rupee-sign fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-left-info h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs text-uppercase mb-1 text-muted">Pending Quotations</div>
                            <div class="h3 mb-0 font-weight-bold"><?= isset($summary->pending_quotations) ? $summary->pending_quotations : 0 ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-invoice-dollar fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-left-warning h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs text-uppercase mb-1 text-muted">Upcoming Shoots</div>
                            <div class="h3 mb-0 font-weight-bold"><?= isset($summary->upcoming_shoots) ? $summary->upcoming_shoots : 0 ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-camera fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row -->
<!--      
    <div class="row mb-4">
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Monthly Revenue</h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="revenueTimeDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            This Year
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="revenueTimeDropdown">
                            <li><a class="dropdown-item" href="#">This Year</a></li>
                            <li><a class="dropdown-item" href="#">Last Year</a></li>
                            <li><a class="dropdown-item" href="#">Last 6 Months</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="250"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Service Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="serviceChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div> -->
    
    <!-- Upcoming Bookings and Tasks Row -->
    <div class="row mb-4">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Upcoming Bookings</h5>
                    <a href="<?= base_url('bookings') ?>" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Client</th>
                                    <th>Service</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($upcoming_bookings) && !empty($upcoming_bookings)): ?>
                                    <?php foreach ($upcoming_bookings as $booking): ?>
                                        <tr>
                                            <td><?= $booking->client_name ?></td>
                                            <td><?= $booking->service_type_name ?></td>
                                            <td><?= date('M d, Y', strtotime($booking->event_date)) ?></td>
                                            <td>
                                                <span class="badge bg-<?= $booking->status == 'confirmed' ? 'success' : ($booking->status == 'pending' ? 'warning' : 'info') ?>">
                                                    <?= ucfirst($booking->status) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('bookings/view/' . $booking->id) ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No upcoming bookings found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Pending Tasks</h5>
                    <a href="<?= base_url('tasks') ?>" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Task</th>
                                    <th>Assigned To</th>
                                    <th>Due Date</th>
                                    <th>Priority</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($tasks) && !empty($tasks)): ?>
                                    <?php foreach ($tasks as $task): ?>
                                        <tr class="<?= strtotime($task->due_date) < time() ? 'table-danger' : '' ?>">
                                            <td><?= $task->title ?></td>
                                            <td><?= isset($task->assigned_to_name) ? $task->assigned_to_name : 'Unassigned' ?></td>
                                            <td><?= date('M d, Y', strtotime($task->due_date)) ?></td>
                                            <td>
                                                <span class="badge bg-<?= $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'info') ?>">
                                                    <?= ucfirst($task->priority) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('tasks/view/' . $task->id) ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No pending tasks found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Activities and Calendar Row -->
    <div class="row mb-4">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Quotations</h5>
                    <a href="<?= base_url('quotations') ?>" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Quotation #</th>
                                    <th>Client</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($recent_quotations) && !empty($recent_quotations)): ?>
                                    <?php foreach ($recent_quotations as $quotation): ?>
                                        <tr>
                                            <td><?= $quotation->quotation_number ?></td>
                                            <td><?= $quotation->client_name ?></td>
                                            <td>$<?= number_format($quotation->total_amount, 2) ?></td>
                                            <td>
                                                <span class="badge bg-<?= $quotation->status == 'accepted' ? 'success' : ($quotation->status == 'pending' ? 'warning' : ($quotation->status == 'declined' ? 'danger' : 'info')) ?>">
                                                    <?= ucfirst($quotation->status) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('quotations/view/' . $quotation->id) ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No recent quotations found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Outstanding Invoices</h5>
                    <a href="<?= base_url('invoices') ?>" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Invoice #</th>
                                    <th>Client</th>
                                    <th>Due Date</th>
                                    <th>Amount Due</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (isset($outstanding_invoices) && !empty($outstanding_invoices)): ?>
                                    <?php foreach ($outstanding_invoices as $invoice): ?>
                                        <?php $is_overdue = strtotime($invoice->due_date) < strtotime('today'); ?>
                                        <tr <?= $is_overdue ? 'class="table-danger"' : '' ?>>
                                            <td>INV-<?= sprintf('%06d', $invoice->id) ?></td>
                                            <td><?= $invoice->client_name ?></td>
                                            <td>
                                                <?= date('M d, Y', strtotime($invoice->due_date)) ?>
                                                <?php if ($is_overdue): ?>
                                                    <span class="badge badge-danger">Overdue</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="font-weight-bold">
                                                &#8377;<?= isset($invoice->balance) ? number_format($invoice->balance, 2) : '0.00' ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('invoices/view/' . $invoice->id) ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No outstanding invoices found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Upcoming Calendar</h5>
                    <a href="<?= base_url('bookings/calendar') ?>" class="btn btn-sm btn-primary">Full Calendar</a>
                </div>
                <div class="card-body">
                    <div id="miniCalendar"></div>
                </div>
            </div>
        </div> -->
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>

<?php 
// Prepare data for revenue chart
$months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
$revenue_data = array_fill(0, 12, 0);

if (isset($monthly_stats)) {
    foreach ($monthly_stats as $month => $stat) {
        // Month index is 0-based in array, but 1-based in data
        if (is_numeric($month)) {
            $month_index = $month - 1;
            if (isset($stat['total_revenue'])) {
                $revenue_data[$month_index] = $stat['total_revenue'];
            }
        }
    }
}

// Prepare data for service chart
$service_labels = [];
$service_data = [];
$service_colors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#6f42c1', '#5a5c69'];

if (isset($service_stats)) {
    $color_index = 0;
    foreach ($service_stats as $stat) {
        if (isset($stat->service_type_name) && isset($stat->total_amount)) {
            $service_labels[] = $stat->service_type_name;
            $service_data[] = $stat->total_amount;
            $color_index++;
        }
    }
}

// Prepare calendar events
$calendar_events = [];
if (isset($calendar)) {
    foreach ($calendar as $event) {
        $calendar_events[] = [
            'title' => $event->client_name . ' - ' . $event->service_type_name,
            'start' => $event->event_date,
            'url' => base_url('bookings/view/' . $event->id)
        ];
    }
}
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Revenue Chart
    var revenueCtx = document.getElementById('revenueChart').getContext('2d');
    var revenueChart = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: <?= json_encode($months) ?>,
            datasets: [{
                label: 'Revenue',
                data: <?= json_encode($revenue_data) ?>,
                backgroundColor: 'rgba(78, 115, 223, 0.05)',
                borderColor: '#4e73df',
                pointBackgroundColor: '#4e73df',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: '#4e73df',
                lineTension: 0.3,
                pointRadius: 3,
                pointHoverRadius: 5,
                fill: true
            }]
        },
        options: {
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value;
                        }
                    }
                }
            }
        }
    });
    
    // Service Chart
    var serviceCtx = document.getElementById('serviceChart').getContext('2d');
    var serviceChart = new Chart(serviceCtx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode($service_labels) ?>,
            datasets: [{
                data: <?= json_encode($service_data) ?>,
                backgroundColor: <?= json_encode($service_colors) ?>,
                hoverOffset: 4
            }]
        },
        options: {
            plugins: {
                legend: {
                    position: 'bottom'
                }
            },
            cutout: '60%'
        }
    });
    
    // Mini Calendar
    var calendarEl = document.getElementById('miniCalendar');
    if (calendarEl) {
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridWeek',
            headerToolbar: {
                left: '',
                center: 'title',
                right: ''
            },
            events: <?= json_encode($calendar_events) ?>,
            height: 'auto',
            contentHeight: 'auto'
        });
        calendar.render();
    }
});
</script> 