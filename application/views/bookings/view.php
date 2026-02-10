<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Begin Page Content -->
<section class="content-header">
    <h1>
        Booking Details
        <small>View complete booking information</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="<?= site_url('dashboard') ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
        <li><a href="<?= site_url('bookings') ?>">Bookings</a></li>
        <li class="active">View</li>
    </ol>
</section>

<section class="content">
    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <?= $this->session->flashdata('success') ?>
        </div>
    <?php endif; ?>
    
    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Booking #<?= $booking->booking_number ?></h3>
                    <div class="box-tools pull-right">
                        <a href="<?= site_url('bookings/edit/'.$booking->id) ?>" class="btn btn-sm btn-primary">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                        <a href="<?= site_url('bookings/generate_jobsheet/'.$booking->id) ?>" class="btn btn-sm btn-info">
                            <i class="fa fa-file-text-o"></i> Generate Job Sheet
                        </a>
                        <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#addPaymentModal">
                            <i class="fa fa-money"></i> Add Payment
                        </button>
                        <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#addTaskModal">
                            <i class="fa fa-tasks"></i> Add Task
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteBookingModal">
                            <i class="fa fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <!-- Status Pills -->
                            <span class="label label-lg <?= isset($booking->status) ? ($booking->status == 'pending' ? 'label-warning' : ($booking->status == 'confirmed' ? 'label-success' : ($booking->status == 'completed' ? 'label-info' : 'label-danger'))) : 'label-default' ?>">
                                <?= isset($booking->status) ? ucfirst($booking->status) : 'Unknown' ?>
                            </span>
                            <button type="button" class="btn btn-xs btn-default" data-toggle="modal" data-target="#updateStatusModal">
                                <i class="fa fa-refresh"></i> Update Status
                            </button>
                            &nbsp;&nbsp;
                            <span class="label label-lg <?= isset($booking->payment_status) ? ($booking->payment_status == 'paid' ? 'label-success' : ($booking->payment_status == 'partial' ? 'label-warning' : 'label-danger')) : 'label-default' ?>">
                                <?= isset($booking->payment_status) ? ucfirst($booking->payment_status) : 'Unknown' ?>
                            </span>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="box box-info">
                                <div class="box-header with-border">
                                    <h3 class="box-title">Booking Details</h3>
                                </div>
                                <div class="box-body">
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Booking Number</th>
                                            <td><?= $booking->booking_number ?? 'N/A' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Client</th>
                                            <td><a href="<?= site_url('clients/view/'.(isset($booking->client_id) ? $booking->client_id : '')) ?>"><?= isset($booking->client_name) ? $booking->client_name : 'N/A' ?></a></td>
                                        </tr>
                                        <tr>
                                            <th>Service Type</th>
                                            <td><?= isset($booking->service_name) ? $booking->service_name : 'N/A' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Package</th>
                                            <td><?= isset($booking->package_name) ? $booking->package_name : 'N/A' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Event Date & Time</th>
                                            <td><?= isset($booking->event_date) ? date('M d, Y', strtotime($booking->event_date)) : 'N/A' ?> 
                                                <?php if(isset($booking->start_time)): ?>
                                                    <?= date('h:i A', strtotime($booking->start_time)) ?>
                                                    <?php if(isset($booking->end_time)): ?> 
                                                        - <?= date('h:i A', strtotime($booking->end_time)) ?>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Duration</th>
                                            <td><?= isset($booking->duration) ? $booking->duration . ' hours' : 'N/A' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Location</th>
                                            <td><?= isset($booking->location_name) ? $booking->location_name : 'N/A' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Created By</th>
                                            <td><?= isset($booking->created_by_name) ? $booking->created_by_name : 'N/A' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Created Date</th>
                                            <td><?= isset($booking->created_at) ? date('M d, Y', strtotime($booking->created_at)) : 'N/A' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <td>
                                                <?php if (isset($booking->status)): ?>
                                                    <?php if ($booking->status == 'pending'): ?>
                                                        <span class="label label-warning">Pending</span>
                                                    <?php elseif ($booking->status == 'confirmed'): ?>
                                                        <span class="label label-primary">Confirmed</span>
                                                    <?php elseif ($booking->status == 'in_progress'): ?>
                                                        <span class="label label-info">In Progress</span>
                                                    <?php elseif ($booking->status == 'completed'): ?>
                                                        <span class="label label-success">Completed</span>
                                                    <?php elseif ($booking->status == 'cancelled'): ?>
                                                        <span class="label label-danger">Cancelled</span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="label label-default">Unknown</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="box box-success">
                                <div class="box-header with-border">
                                    <h3 class="box-title">Financial Details</h3>
                                </div>
                                <div class="box-body">
                                    <table class="table table-striped">
                                        <tr>
                                            <th>Total Amount</th>
                                            <td><?= isset($booking->total_amount) ? number_format($booking->total_amount, 2) : '0.00' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Advance Paid</th>
                                            <td><?= isset($booking->advance_paid) ? number_format($booking->advance_paid, 2) : '0.00' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Additional Payments</th>
                                            <td><?= (isset($booking->amount_paid) && isset($booking->advance_paid)) ? ((isset($booking->advance_paid) && $booking->amount_paid > $booking->advance_paid) ? number_format($booking->amount_paid - $booking->advance_paid, 2) : '0.00') : '0.00' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Total Paid</th>
                                            <td><?= isset($booking->amount_paid) ? number_format($booking->amount_paid, 2) : '0.00' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Balance Due</th>
                                            <td><?= isset($booking->balance_due) ? number_format($booking->balance_due, 2) : '0.00' ?></td>
                                        </tr>
                                        <tr>
                                            <th>Payment Status</th>
                                            <td>
                                                <?php if (isset($booking->payment_status)): ?>
                                                    <?php if ($booking->payment_status == 'unpaid'): ?>
                                                        <span class="label label-danger">Unpaid</span>
                                                    <?php elseif ($booking->payment_status == 'partially_paid' || $booking->payment_status == 'partial'): ?>
                                                        <span class="label label-warning">Partially Paid</span>
                                                    <?php elseif ($booking->payment_status == 'paid' || $booking->payment_status == 'completed'): ?>
                                                        <span class="label label-success">Paid</span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="label label-default">Unknown</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="box box-solid">
                                <div class="box-header with-border">
                                    <h3 class="box-title">Assigned Resources</h3>
                                </div>
                                <div class="box-body">
                                    <?php if(!empty($assigned_employees)): ?>
                                    <h4>Employees</h4>
                                    <ul class="list-group">
                                        <?php foreach($assigned_employees as $employee): ?>
                                        <li class="list-group-item">
                                            <?= $employee->name ?> 
                                            <span class="label label-info pull-right"><?= $employee->role_name ?></span>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <?php else: ?>
                                    <p class="text-muted">No employees assigned to this booking.</p>
                                    <?php endif; ?>
                                    
                                    <?php if(!empty($assigned_equipment)): ?>
                                    <h4>Equipment</h4>
                                    <ul class="list-group">
                                        <?php foreach($assigned_equipment as $equipment): ?>
                                        <li class="list-group-item">
                                            <?= $equipment->name ?> 
                                            <span class="label label-success pull-right"><?= $equipment->status ?></span>
                                        </li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <?php else: ?>
                                    <p class="text-muted">No equipment assigned to this booking.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="box box-solid">
                                <div class="box-header with-border">
                                    <h3 class="box-title">Tasks</h3>
                                    <div class="box-tools pull-right">
                                        <button type="button" class="btn btn-xs btn-primary" data-toggle="modal" data-target="#addTaskModal">
                                            <i class="fa fa-plus"></i> Add Task
                                        </button>
                                    </div>
                                </div>
                                <div class="box-body">
                                    <?php if(!empty($tasks)): ?>
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Task</th>
                                                <th>Assigned To</th>
                                                <th>Due Date</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($tasks as $task): ?>
                                            <tr>
                                                <td><?= $task->title ?></td>
                                                <td><?= $task->assigned_to_name ?></td>
                                                <td><?= date('d M Y', strtotime($task->due_date)) ?></td>
                                                <td>
                                                    <span class="label <?= $task->status == 'completed' ? 'label-success' : ($task->status == 'in_progress' ? 'label-info' : 'label-warning') ?>">
                                                        <?= ucfirst(str_replace('_', ' ', $task->status)) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="<?= site_url('tasks/view/'.$task->id) ?>" class="btn btn-xs btn-info">
                                                        <i class="fa fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                    <?php else: ?>
                                    <p class="text-muted">No tasks created for this booking yet.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box box-solid">
                                <div class="box-header with-border">
                                    <h3 class="box-title">Description</h3>
                                </div>
                                <div class="box-body">
                                    <?php if (isset($booking->description) && !empty($booking->description)): ?>
                                        <?= nl2br(htmlspecialchars($booking->description)) ?>
                                    <?php else: ?>
                                        <p class="text-muted">No description available.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if(!empty($jobsheets)): ?>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box box-solid">
                                <div class="box-header with-border">
                                    <h3 class="box-title">Job Sheets</h3>
                                </div>
                                <div class="box-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Generated On</th>
                                                <th>Generated By</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($jobsheets as $jobsheet): ?>
                                            <tr>
                                                <td><?= $jobsheet->id ?></td>
                                                <td><?= date('d M Y h:i A', strtotime($jobsheet->created_at)) ?></td>
                                                <td><?= $jobsheet->created_by_name ?></td>
                                                <td>
                                                    <a href="<?= site_url('jobsheets/view/'.$jobsheet->id) ?>" class="btn btn-xs btn-info" target="_blank">
                                                        <i class="fa fa-eye"></i> View
                                                    </a>
                                                    <a href="<?= site_url('jobsheets/print/'.$jobsheet->id) ?>" class="btn btn-xs btn-default" target="_blank">
                                                        <i class="fa fa-print"></i> Print
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Add Payment Modal -->
<div class="modal fade" id="addPaymentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?= site_url('bookings/add_payment/'.($booking->id ?? '')) ?>" method="post">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Add Payment</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="amount">Amount*</label>
                        <input type="number" class="form-control" id="amount" name="amount" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="payment_date">Payment Date*</label>
                        <input type="date" class="form-control" id="payment_date" name="payment_date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="payment_method">Payment Method*</label>
                        <select class="form-control" id="payment_method" name="payment_method" required>
                            <option value="cash">Cash</option>
                            <option value="credit_card">Credit Card</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="check">Check</option>
                            <option value="online">Online Payment</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="transaction_id">Transaction ID</label>
                        <input type="text" class="form-control" id="transaction_id" name="transaction_id">
                    </div>
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Task Modal -->
<div class="modal fade" id="addTaskModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?= site_url('bookings/add_task/'.($booking->id ?? '')) ?>" method="post">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Add Task</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="title">Task Title*</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="due_date">Due Date*</label>
                        <input type="date" class="form-control" id="due_date" name="due_date" required>
                    </div>
                    <div class="form-group">
                        <label for="assigned_to">Assigned To*</label>
                        <select class="form-control" id="assigned_to" name="assigned_to" required>
                            <?php foreach($employees as $employee): ?>
                            <option value="<?= $employee->id ?>"><?= $employee->name ?> (<?= $employee->role_name ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="priority">Priority</label>
                        <select class="form-control" id="priority" name="priority">
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Task</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="<?= site_url('bookings/update_status/'.($booking->id ?? '')) ?>" method="post">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h4 class="modal-title">Update Booking Status</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="status">Status*</label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="pending" <?= isset($booking->status) && $booking->status == 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="confirmed" <?= isset($booking->status) && $booking->status == 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                            <option value="in_progress" <?= isset($booking->status) && $booking->status == 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                            <option value="completed" <?= isset($booking->status) && $booking->status == 'completed' ? 'selected' : '' ?>>Completed</option>
                            <option value="cancelled" <?= isset($booking->status) && $booking->status == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Booking Modal -->
<div class="modal fade" id="deleteBookingModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Confirm Delete</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this booking? This action cannot be undone.</p>
                <p><strong>Warning:</strong> All related data (payments, tasks, job sheets) will also be deleted.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a href="<?= site_url('bookings/delete/'.($booking->id ?? '')) ?>" class="btn btn-danger">Delete Booking</a>
            </div>
        </div>
    </div>
</div> 