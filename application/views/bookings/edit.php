<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Edit Booking #<?= $booking->booking_number; ?></h6>
            <div class="dropdown no-arrow">
                <a class="btn btn-sm btn-secondary" href="<?= base_url('bookings/view/' . $booking->id); ?>">
                    <i class="fas fa-arrow-left fa-sm"></i> Back to Booking
                </a>
            </div>
        </div>
        <div class="card-body">
            <?php if(validation_errors()): ?>
                <div class="alert alert-danger">
                    <?= validation_errors(); ?>
                </div>
            <?php endif; ?>
            
            <?php if($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= $this->session->flashdata('error'); ?>
                </div>
            <?php endif; ?>
            
            <?= form_open('bookings/edit/' . $booking->id, 'id="booking-form"'); ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="client_id">Client *</label>
                            <select name="client_id" id="client_id" class="form-control" required>
                                <option value="">Select Client</option>
                                <?php foreach($clients as $client): ?>
                                    <option value="<?= $client->id; ?>" <?= ($booking->client_id == $client->id) ? 'selected' : ''; ?>><?= $client->name; ?> (<?= $client->email; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="service_id">Service Type *</label>
                            <select name="service_id" id="service_id" class="form-control" required>
                                <option value="">Select Service Type</option>
                                <?php foreach($services as $service): ?>
                                    <?php if (isset($service->id)): ?>
                                        <option value="<?= htmlspecialchars($service->id, ENT_QUOTES, 'UTF-8'); ?>" <?= ($booking->service_id == $service->id) ? 'selected' : ''; ?>><?= htmlspecialchars($service->name, ENT_QUOTES, 'UTF-8'); ?></option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="package_id">Package</label>
                            <select name="package_id" id="package_id" class="form-control">
                                <option value="">Select Package</option>
                                <?php foreach($packages as $package): ?>
                                    <option value="<?= $package->id; ?>" data-service="<?= $package->service_id; ?>" data-price="<?= $package->price; ?>" <?= ($booking->package_id == $package->id) ? 'selected' : ''; ?>><?= $package->name; ?> ($<?= number_format($package->price, 2); ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="event_date">Event Date *</label>
                            <input type="date" name="event_date" id="event_date" class="form-control" value="<?= set_value('event_date', date('Y-m-d', strtotime($booking->event_date))); ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="start_time">Start Time *</label>
                                    <input type="time" name="start_time" id="start_time" class="form-control" value="<?= set_value('start_time', date('H:i', strtotime($booking->start_time))); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="end_time">End Time *</label>
                                    <input type="time" name="end_time" id="end_time" class="form-control" value="<?= set_value('end_time', date('H:i', strtotime($booking->end_time))); ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="location_id">Location</label>
                            <select name="location_id" id="location_id" class="form-control">
                                <option value="">Select Location</option>
                                <?php foreach($locations as $location): ?>
                                    <option value="<?= $location->id; ?>" <?= ($booking->location_id == $location->id) ? 'selected' : ''; ?>><?= $location->name; ?> (<?= $location->address; ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="status">Booking Status *</label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="pending" <?= ($booking->status == 'pending') ? 'selected' : ''; ?>>Pending</option>
                                <option value="confirmed" <?= ($booking->status == 'confirmed') ? 'selected' : ''; ?>>Confirmed</option>
                                <option value="completed" <?= ($booking->status == 'completed') ? 'selected' : ''; ?>>Completed</option>
                                <option value="cancelled" <?= ($booking->status == 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="total_amount">Total Amount ($) *</label>
                            <input type="number" name="total_amount" id="total_amount" class="form-control" min="0" step="0.01" value="<?= set_value('total_amount', number_format($booking->total_amount, 2, '.', '')); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="payment_status">Payment Status *</label>
                            <select name="payment_status" id="payment_status" class="form-control" required>
                                <option value="unpaid" <?= ($booking->payment_status == 'unpaid') ? 'selected' : ''; ?>>Unpaid</option>
                                <option value="partial" <?= ($booking->payment_status == 'partial') ? 'selected' : ''; ?>>Partially Paid</option>
                                <option value="paid" <?= ($booking->payment_status == 'paid') ? 'selected' : ''; ?>>Fully Paid</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Total Paid Amount</label>
                            <?php $safe_total_paid = isset($total_paid) ? $total_paid : 0; ?>
<input type="text" class="form-control" value="<?php echo number_format((float) $safe_total_paid, 2); ?>" readonly>

                            <!-- <input type="text" class="form-control" value="$<?= number_format($total_paid, 2); ?>" readonly> -->
                            <small class="form-text text-muted">This amount has been collected through payments and cannot be directly edited.</small>
                        </div>
                        
                        <div class="form-group">
                            <label for="notes">Notes / Description</label>
                            <textarea name="notes" id="notes" class="form-control" rows="4"><?= set_value('notes', $booking->notes); ?></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Assign Employees</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <div class="row">
                                        <?php foreach($employees as $employee): ?>
                                            <div class="col-md-6">
                                                <div class="custom-control custom-checkbox mb-2">
                                                    <input type="checkbox" class="custom-control-input" id="employee_<?= $employee->id; ?>" name="employees[]" value="<?= $employee->id; ?>" <?= in_array($employee->id, $assigned_employees) ? 'checked' : ''; ?>>
                                                    <label class="custom-control-label" for="employee_<?= $employee->id; ?>"><?= $employee->name; ?> (<?= $employee->role_name; ?>)</label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Assign Equipment</h6>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <div class="row">
                                        <?php foreach($equipment as $item): ?>
                                            <div class="col-md-6">
                                                <div class="custom-control custom-checkbox mb-2">
                                                    <input type="checkbox" class="custom-control-input" id="equipment_<?= $item->id; ?>" name="equipment[]" value="<?= $item->id; ?>" <?= in_array($item->id, $assigned_equipment) ? 'checked' : ''; ?>>
                                                    <label class="custom-control-label" for="equipment_<?= $item->id; ?>"><?= $item->name; ?> (<?= $item->model; ?>)</label>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Update Booking</button>
                    <a href="<?= base_url('bookings/view/' . $booking->id); ?>" class="btn btn-secondary">Cancel</a>
                </div>
            <?= form_close(); ?>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Show/hide packages based on service selection
    function filterPackages() {
        var serviceId = $('#service_id').val();
        
        // Hide all packages initially
        $('#package_id option[data-service]').hide();
        
        if (serviceId) {
            // Show packages for selected service
            $('#package_id option[data-service="' + serviceId + '"]').show();
        }
    }
    
    // Initial filtering
    filterPackages();
    
    // Filter when service changes
    $('#service_id').change(function() {
        filterPackages();
        
        // Reset package selection if current package not in service
        var currentPackage = $('#package_id').val();
        var currentPackageService = $('#package_id option:selected').data('service');
        
        if (currentPackageService && currentPackageService != $(this).val()) {
            $('#package_id').val('');
        }
    });
    
    // Update total amount when package changes
    $('#package_id').change(function() {
        var selectedOption = $(this).find('option:selected');
        var price = selectedOption.data('price');
        
        if (price) {
            $('#total_amount').val(price.toFixed(2));
        }
    });
    
    // Form validation
    $('#booking-form').submit(function() {
        var totalAmount = parseFloat($('#total_amount').val()) || 0;
        var totalPaid = <?= $total_paid; ?>;
        
        if (totalPaid > totalAmount) {
            alert('Total amount cannot be less than the already paid amount ($' + totalPaid.toFixed(2) + ')');
            return false;
        }
        
        return true;
    });
});
</script> 