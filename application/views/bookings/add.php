<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Create New Booking
            <small>Add booking details</small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?= site_url('dashboard') ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li><a href="<?= site_url('bookings') ?>">Bookings</a></li>
            <li class="active">Add New</li>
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
                <h3 class="box-title">Booking Details</h3>
            </div>
            
            <?= form_open('bookings/add', ['id' => 'addBookingForm']) ?>
            <!-- CSRF token -->
            <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
            <div class="box-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="client_id">Client*</label>
                            <select name="client_id" id="client_id" class="form-control select2" required>
                                <option value="">Select Client</option>
                                <?php foreach($clients as $client): ?>
                                    <option value="<?= $client->id ?>"><?= $client->name ?> (<?= $client->email ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="service_id">Service Type*</label>
                            <select name="service_id" id="service_id" class="form-control select2" required>
                                <option value="">Select Service</option>
                                <?php foreach($services as $service): ?>
                                    <option value="<?= $service->id ?>"><?= $service->name ?> (<?= number_format($service->base_price, 2) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="package_id">Package</label>
                            <select name="package_id" id="package_id" class="form-control select2">
                                <option value="">Select Package (Optional)</option>
                                <?php foreach($packages as $package): ?>
                                    <option value="<?= $package->id ?>"><?= $package->name ?> (<?= number_format($package->price, 2) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="location_id">Location</label>
                            <select name="location_id" id="location_id" class="form-control select2">
                                <option value="">Select Location (Optional)</option>
                                <?php foreach($locations as $location): ?>
                                    <option value="<?= $location->id ?>"><?= $location->name ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="event_date">Event Date*</label>
                            <input type="date" class="form-control" id="event_date" name="event_date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="start_time">Start Time*</label>
                            <input type="time" class="form-control" id="start_time" name="start_time" value="09:00" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="duration">Duration (hours)*</label>
                            <input type="number" class="form-control" id="duration" name="duration" min="1" value="2" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="status">Status*</label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="pending" selected>Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="total_amount">Total Amount*</label>
                            <div class="input-group">
                                <span class="input-group-addon">$</span>
                                <input type="number" step="0.01" class="form-control" id="total_amount" name="total_amount" value="0.00" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="advance_payment">Advance Payment</label>
                            <div class="input-group">
                                <span class="input-group-addon">$</span>
                                <input type="number" step="0.01" class="form-control" id="advance_payment" name="advance_payment" value="0.00">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="5"></textarea>
                        </div>
                        
                        <!-- Assigned Employees Section -->
                        <div class="form-group">
                            <label>Assign Employees</label>
                            <div class="row">
                                <?php foreach($employees as $employee): ?>
                                    <div class="col-md-6">
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="employees[]" value="<?= $employee->id ?>">
                                                <?= $employee->name ?> (<?= $employee->role_name ?>)
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <!-- Assigned Equipment Section -->
                        <div class="form-group">
                            <label>Assign Equipment</label>
                            <div class="row">
                                <?php foreach($equipment as $item): ?>
                                    <div class="col-md-6">
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="equipment[]" value="<?= $item->id ?>">
                                                <?= $item->name ?>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="box-footer">
                <button type="submit" class="btn btn-primary">Create Booking</button>
                <a href="<?= site_url('bookings') ?>" class="btn btn-default">Cancel</a>
            </div>
            <?= form_close() ?>
        </div>
    </section>
</div>

<script>
$(function() {
    $('.select2').select2();
    
    $('[data-toggle="tooltip"]').tooltip();
    
    // Service and package price update logic
    $('#service_id, #package_id').change(function() {
        updateTotalAmount();
    });
    
    function updateTotalAmount() {
        var serviceId = $('#service_id').val();
        var packageId = $('#package_id').val();
        
        if (serviceId) {
            $.ajax({
                url: '<?= site_url('bookings/get_price_details') ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    service_id: serviceId,
                    package_id: packageId
                },
                success: function(response) {
                    $('#total_amount').val(response.total_price);
                }
            });
        }
    }
    
    // Check resource availability
    $('#event_date, #start_time, #duration').change(function() {
        checkAvailability();
    });
    
    function checkAvailability() {
        var date = $('#event_date').val();
        var time = $('#start_time').val();
        var duration = $('#duration').val();
        
        if (date && time && duration) {
            $.ajax({
                url: '<?= site_url('bookings/check_availability') ?>',
                type: 'post',
                dataType: 'json',
                data: {
                    date: date,
                    time: time,
                    duration: duration
                },
                success: function(response) {
                    // Reset all checkboxes
                    $('input[name="employees[]"], input[name="equipment[]"]').prop('disabled', false).parent().parent().removeClass('text-muted');
                    
                    if (response.unavailable_employees && response.unavailable_employees.length > 0) {
                        $.each(response.unavailable_employees, function(i, id) {
                            $('input[name="employees[]"][value="' + id + '"]').prop('disabled', true).prop('checked', false)
                                .parent().parent().addClass('text-muted');
                        });
                        
                        alert('Some employees are not available at the selected time and have been disabled.');
                    }
                    
                    if (response.unavailable_equipment && response.unavailable_equipment.length > 0) {
                        $.each(response.unavailable_equipment, function(i, id) {
                            $('input[name="equipment[]"][value="' + id + '"]').prop('disabled', true).prop('checked', false)
                                .parent().parent().addClass('text-muted');
                        });
                        
                        alert('Some equipment is not available at the selected time and has been disabled.');
                    }
                }
            });
        }
    }
});
</script> 