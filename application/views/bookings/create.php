<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Create New Booking</h1>
        <a href="<?php echo site_url('bookings'); ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Bookings
        </a>
    </div>

    <!-- Content Row -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Booking Form</h6>
                </div>
                <div class="card-body">
                    <?php if(validation_errors()): ?>
                        <div class="alert alert-danger">
                            <?php echo validation_errors(); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php echo form_open('bookings/create', ['id' => 'booking-form']); ?>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-dark mb-3">Booking Details</h5>
                            
                            <div class="form-group">
                                <label for="client_id">Client <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <select name="client_id" id="client_id" class="form-control selectpicker" data-live-search="true" required>
                                        <option value="">Select Client</option>
                                        <?php foreach($clients as $client): ?>
                                            <option value="<?php echo $client->id; ?>" <?php echo set_select('client_id', $client->id); ?>>
                                                <?php echo $client->name . ' (' . $client->email . ')'; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#quickAddClientModal">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="service_id">Service Type <span class="text-danger">*</span></label>
                                <select name="service_id" id="service_id" class="form-control" required>
                                    <option value="">Select Service Type</option>
                                    <?php foreach($services as $service): ?>
                                        <option value="<?php echo $service->id; ?>" <?php echo set_select('service_id', $service->id); ?>>
                                            <?php echo $service->name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="package_id">Package</label>
                                <select name="package_id" id="package_id" class="form-control">
                                    <option value="">Select Package</option>
                                    <?php foreach($packages as $package): ?>
                                        <option value="<?php echo $package->id; ?>" 
                                                data-service="<?php echo $package->service_type_id; ?>"
                                                data-price="<?php echo $package->price; ?>"
                                                <?php echo set_select('package_id', $package->id); ?>>
                                            <?php echo $package->name . ' ($' . number_format($package->price, 2) . ')'; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="event_date">Event Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="event_date" name="event_date" 
                                       value="<?php echo set_value('event_date', date('Y-m-d')); ?>" required>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="start_time">Start Time <span class="text-danger">*</span></label>
                                    <input type="time" class="form-control" id="start_time" name="start_time" 
                                           value="<?php echo set_value('start_time', '09:00'); ?>" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="end_time">End Time <span class="text-danger">*</span></label>
                                    <input type="time" class="form-control" id="end_time" name="end_time" 
                                           value="<?php echo set_value('end_time', '11:00'); ?>" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="location">Location</label>
                                <input type="text" class="form-control" id="location" name="location" 
                                       value="<?php echo set_value('location'); ?>" placeholder="Event Location">
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h5 class="text-dark mb-3">Booking Status & Payment</h5>
                            
                            <div class="form-group">
                                <label for="status">Booking Status <span class="text-danger">*</span></label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="pending" <?php echo set_select('status', 'pending', true); ?>>Pending</option>
                                    <option value="confirmed" <?php echo set_select('status', 'confirmed'); ?>>Confirmed</option>
                                    <option value="cancelled" <?php echo set_select('status', 'cancelled'); ?>>Cancelled</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="total_amount">Total Amount ($) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="total_amount" name="total_amount" 
                                       value="<?php echo set_value('total_amount', '0.00'); ?>" step="0.01" min="0" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="advance_amount">Advance Payment ($)</label>
                                <input type="number" class="form-control" id="advance_amount" name="advance_amount" 
                                       value="<?php echo set_value('advance_amount', '0.00'); ?>" step="0.01" min="0">
                            </div>
                            
                            <div class="form-group">
                                <label for="payment_status">Payment Status <span class="text-danger">*</span></label>
                                <select name="payment_status" id="payment_status" class="form-control" required>
                                    <option value="unpaid" <?php echo set_select('payment_status', 'unpaid', true); ?>>Unpaid</option>
                                    <option value="partially_paid" <?php echo set_select('payment_status', 'partially_paid'); ?>>Partially Paid</option>
                                    <option value="paid" <?php echo set_select('payment_status', 'paid'); ?>>Paid</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="description">Notes/Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3"><?php echo set_value('description'); ?></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-dark mb-3">Assign Employees</h5>
                            <div class="form-group">
                                <select multiple class="form-control" id="employee_ids" name="employee_ids[]">
                                    <?php foreach($employees as $employee): ?>
                                        <option value="<?php echo $employee->id; ?>" <?php echo set_select('employee_ids[]', $employee->id); ?>>
                                            <?php echo $employee->name . ' (' . $employee->role_name . ')'; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple employees</small>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <h5 class="text-dark mb-3">Assign Equipment</h5>
                            <div id="equipment-container">
                                <!-- Default empty row -->
                                <div class="form-row mb-2 equipment-row">
                                    <div class="col-md-7">
                                        <select name="equipment_ids[]" class="form-control equipment-select">
                                            <option value="">Select Equipment</option>
                                            <?php foreach($equipment as $equip): ?>
                                                <option value="<?php echo $equip->id; ?>">
                                                    <?php echo $equip->name; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="number" class="form-control" name="equipment_quantities[]" value="1" min="1" placeholder="Qty">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger remove-equipment"><i class="fas fa-times"></i></button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-2">
                                <button type="button" id="add-equipment" class="btn btn-sm btn-info">Add More Equipment</button>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary px-5">Create Booking</button>
                        <a href="<?php echo site_url('bookings'); ?>" class="btn btn-secondary px-5">Cancel</a>
                    </div>
                    
                    <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Add Client Modal -->
    <div class="modal fade" id="quickAddClientModal" tabindex="-1" role="dialog" aria-labelledby="quickAddClientModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="quickAddClientModalLabel">Quick Add Client</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="quick-add-client-form">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="first_name">First Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="first_name" name="first_name" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="last_name">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="last_name" name="last_name" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="phone" name="phone" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" class="form-control" id="address" name="address">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="city">City</label>
                                    <input type="text" class="form-control" id="city" name="city">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="state">State</label>
                                    <input type="text" class="form-control" id="state" name="state">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="zip">ZIP Code</label>
                                    <input type="text" class="form-control" id="zip" name="zip">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" id="save-quick-client" class="btn btn-primary">Save Client</button>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<script>
$(document).ready(function() {
    // Initialize - Hide all packages except the empty option
    $('#package_id option:not([value=""])').hide();
    
    // Filter packages based on selected service
    $('#service_id').change(function() {
        var serviceId = $(this).val();
        
        // Hide all packages
        $('#package_id option').hide();
        $('#package_id option[value=""]').show();
        
        if (serviceId) {
            // Show packages for selected service
            $('#package_id option[data-service="' + serviceId + '"]').show();
            
            // If no packages are visible after filtering, show a message
            if ($('#package_id option[data-service="' + serviceId + '"]').length === 0) {
                console.log('No packages found for service ID: ' + serviceId);
            } else {
                console.log('Found packages for service ID: ' + serviceId);
            }
        }
        
        // Reset package selection
        $('#package_id').val('');
    });
    
    // Set total amount when package is selected
    $('#package_id').change(function() {
        var price = $('option:selected', this).data('price');
        if (price) {
            $('#total_amount').val(price);
        }
    });
    
    // Update payment status based on advance amount
    $('#advance_amount').on('input', function() {
        var total = parseFloat($('#total_amount').val()) || 0;
        var advance = parseFloat($(this).val()) || 0;
        
        if (advance >= total && total > 0) {
            $('#payment_status').val('paid');
        } else if (advance > 0 && advance < total) {
            $('#payment_status').val('partially_paid');
        } else {
            $('#payment_status').val('unpaid');
        }
    });
    
    // Add more equipment rows
    $('#add-equipment').click(function() {
        var newRow = $('.equipment-row:first').clone();
        newRow.find('select').val('');
        newRow.find('input').val(1);
        $('#equipment-container').append(newRow);
    });
    
    // Remove equipment row
    $(document).on('click', '.remove-equipment', function() {
        // Don't remove if it's the only row
        if ($('.equipment-row').length > 1) {
            $(this).closest('.equipment-row').remove();
        } else {
            // Just clear values
            $(this).closest('.equipment-row').find('select').val('');
            $(this).closest('.equipment-row').find('input').val(1);
        }
    });
    
    // Quick add client
    $('#save-quick-client').click(function() {
        var formData = $('#quick-add-client-form').serialize();
        
        $.ajax({
            url: '<?php echo site_url('bookings/quick_add_client'); ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Add new client to dropdown
                    var newOption = new Option(
                        response.client.name + ' (' + response.client.email + ')',
                        response.client.id
                    );
                    $('#client_id').append(newOption).val(response.client.id).trigger('change');
                    
                    // Close modal
                    $('#quickAddClientModal').modal('hide');
                    
                    // Show success message
                    alert(response.message);
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('Error adding client. Please try again.');
            }
        });
    });
    
    // Form validation before submit
    $('#booking-form').submit(function(e) {
        var total = parseFloat($('#total_amount').val()) || 0;
        var advance = parseFloat($('#advance_amount').val()) || 0;
        
        if (advance > total) {
            e.preventDefault();
            alert('Advance payment cannot be greater than the total amount.');
            return false;
        }
        
        return true;
    });
});
</script> 