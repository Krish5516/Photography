<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Begin Page Content -->
<section class="content-header">
    <h1>
        Add Task
        <small>Booking #<?= $booking->booking_number ?></small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="<?= site_url('dashboard') ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
        <li><a href="<?= site_url('bookings') ?>">Bookings</a></li>
        <li><a href="<?= site_url('bookings/view/'.$booking->id) ?>">Booking #<?= $booking->booking_number ?></a></li>
        <li class="active">Add Task</li>
    </ol>
</section>

<section class="content">
    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Task Details</h3>
        </div>
        
        <?= form_open('bookings/add_task/'.$booking->id, ['id' => 'addTaskForm']) ?>
        <div class="box-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="title">Task Title*</label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="Enter task title" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Task description"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="priority">Priority*</label>
                        <select name="priority" id="priority" class="form-control" required>
                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="due_date">Due Date*</label>
                        <input type="date" class="form-control" id="due_date" name="due_date" value="<?= date('Y-m-d', strtotime('+3 days')) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="assigned_to">Assign To*</label>
                        <select name="assigned_to[]" id="assigned_to" class="form-control select2" multiple required>
                            <?php foreach($employees as $employee): ?>
                            <option value="<?= $employee->id ?>"><?= $employee->first_name . ' ' . $employee->last_name ?> (<?= $employee->role_name ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Status*</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="pending" selected>Pending</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Related To</label>
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                            <input type="text" class="form-control" value="Booking #<?= $booking->booking_number ?>" readonly>
                            <input type="hidden" name="booking_id" value="<?= $booking->id ?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="box-footer">
            <button type="submit" class="btn btn-primary">Save Task</button>
            <a href="<?= site_url('bookings/view/'.$booking->id) ?>" class="btn btn-default">Cancel</a>
        </div>
        <?= form_close() ?>
    </div>
</section>

<script>
$(function() {
    // Initialize Select2 for employee assignment
    $('.select2').select2({
        placeholder: "Select employee(s)",
        allowClear: true
    });
    
    // Set minimum due date as today
    var today = new Date().toISOString().split('T')[0];
    document.getElementById('due_date').setAttribute('min', today);
});
</script> 