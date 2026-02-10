<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Booking Calendar</h1>
        <div>
            <a href="<?php echo site_url('bookings/create'); ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50"></i> New Booking
            </a>
            <a href="<?php echo site_url('bookings'); ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-list fa-sm text-white-50"></i> List View
            </a>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Booking Calendar</h6>
                    <div class="dropdown no-arrow">
                        <a class="btn btn-sm btn-success" href="<?= base_url('bookings/create'); ?>">
                            <i class="fas fa-plus fa-sm"></i> New Booking
                        </a>
                        <a class="btn btn-sm btn-secondary" href="<?= base_url('bookings'); ?>">
                            <i class="fas fa-list fa-sm"></i> List View
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if($this->session->flashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show">
                            <?= $this->session->flashdata('success'); ?>
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    <?php endif; ?>
                    
                    <div class="row mb-3">
                        <div class="col-md-9">
                            <div class="btn-group">
                                <button type="button" id="today-btn" class="btn btn-sm btn-outline-primary">Today</button>
                                <button type="button" id="prev-btn" class="btn btn-sm btn-outline-secondary"><i class="fas fa-chevron-left"></i></button>
                                <button type="button" id="next-btn" class="btn btn-sm btn-outline-secondary"><i class="fas fa-chevron-right"></i></button>
                            </div>
                            <span id="current-view-title" class="ml-2 font-weight-bold"></span>
                        </div>
                        <div class="col-md-3">
                            <div class="btn-group float-right">
                                <button type="button" id="month-view" class="btn btn-sm btn-outline-primary active">Month</button>
                                <button type="button" id="week-view" class="btn btn-sm btn-outline-primary">Week</button>
                                <button type="button" id="day-view" class="btn btn-sm btn-outline-primary">Day</button>
                                <button type="button" id="list-view" class="btn btn-sm btn-outline-primary">List</button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div id="booking-calendar"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Modal -->
    <div class="modal fade" id="bookingDetailsModal" tabindex="-1" role="dialog" aria-labelledby="bookingDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bookingDetailsModalLabel">Booking Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="text-center" id="loading-spinner">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="mt-2">Loading booking details...</p>
                    </div>
                    <div id="booking-details-content" style="display: none;">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="font-weight-bold">Booking Information</h6>
                                <table class="table table-sm">
                                    <tr>
                                <p><strong>Booking #:</strong> <span id="modal-booking-number"></span></p>
                                <p><strong>Client:</strong> <span id="modal-client-name"></span></p>
                                <p><strong>Service:</strong> <span id="modal-service-type"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Date & Time:</strong> <span id="modal-date-time"></span></p>
                                <p><strong>Location:</strong> <span id="modal-location"></span></p>
                                <p><strong>Status:</strong> <span id="modal-status" class="badge"></span></p>
                            </div>
                        </div>
                        <p><strong>Description:</strong></p>
                        <p id="modal-description" class="mb-3"></p>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-header py-2">
                                        <h6 class="m-0 font-weight-bold text-primary">Assigned Staff</h6>
                                    </div>
                                    <div class="card-body py-2">
                                        <ul id="modal-staff" class="list-group list-group-flush">
                                            <!-- Staff list will be populated by JavaScript -->
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-header py-2">
                                        <h6 class="m-0 font-weight-bold text-primary">Equipment</h6>
                                    </div>
                                    <div class="card-body py-2">
                                        <ul id="modal-equipment" class="list-group list-group-flush">
                                            <!-- Equipment list will be populated by JavaScript -->
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a id="view-booking-btn" href="#" class="btn btn-primary">View Full Details</a>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

<script>
$(document).ready(function() {
    var currentStatusFilter = 'all';
    
    // Initialize the FullCalendar
    var calendar = new FullCalendar.Calendar(document.getElementById('booking-calendar'), {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
        },
        events: function(info, successCallback, failureCallback) {
            $.ajax({
                url: '<?php echo site_url('bookings/get_calendar_events'); ?>',
                type: 'GET',
                data: {
                    status: currentStatusFilter
                },
                success: function(response) {
                    var events = [];
                    if (response.success) {
                        events = response.events;
                    }
                    successCallback(events);
                },
                error: function() {
                    failureCallback();
                }
            });
        },
        eventClick: function(info) {
            var bookingId = info.event.id;
            showBookingDetails(bookingId);
        },
        eventTimeFormat: {
            hour: '2-digit',
            minute: '2-digit',
            meridiem: 'short'
        },
        height: 'auto'
    });
    
    calendar.render();
    
    // Filter events by status
    $('.filter-status').on('click', function(e) {
        e.preventDefault();
        currentStatusFilter = $(this).data('status');
        calendar.refetchEvents();
    });
    
    // Show booking details in modal
    function showBookingDetails(bookingId) {
        $('#booking-content').hide();
        $('#booking-loading').show();
        $('#bookingDetailsModal').modal('show');
        
        $.ajax({
            url: '<?php echo site_url('bookings/view/'); ?>' + bookingId,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    var booking = response.booking;
                    
                    // Set booking details
                    $('#modal-booking-number').text(booking.booking_number);
                    $('#modal-client-name').text(booking.client_name);
                    $('#modal-service-type').text(booking.service_type);
                    $('#modal-date-time').text(booking.formatted_date_time);
                    $('#modal-location').text(booking.location);
                    $('#modal-description').text(booking.description);
                    
                    // Set status with appropriate color
                    var statusClass = 'badge-secondary';
                    if (booking.status === 'confirmed') statusClass = 'badge-success';
                    if (booking.status === 'pending') statusClass = 'badge-warning';
                    if (booking.status === 'cancelled') statusClass = 'badge-danger';
                    if (booking.status === 'completed') statusClass = 'badge-info';
                    
                    $('#modal-status').removeClass().addClass('badge ' + statusClass).text(booking.status.toUpperCase());
                    
                    // Set view booking button URL
                    $('#view-booking-btn').attr('href', '<?php echo site_url('bookings/view/'); ?>' + bookingId);
                    
                    // Populate staff list
                    $('#modal-staff').empty();
                    if (booking.staff && booking.staff.length > 0) {
                        booking.staff.forEach(function(staff) {
                            $('#modal-staff').append('<li class="list-group-item py-1">' + staff.name + ' - ' + staff.role + '</li>');
                        });
                    } else {
                        $('#modal-staff').append('<li class="list-group-item py-1">No staff assigned</li>');
                    }
                    
                    // Populate equipment list
                    $('#modal-equipment').empty();
                    if (booking.equipment && booking.equipment.length > 0) {
                        booking.equipment.forEach(function(equipment) {
                            $('#modal-equipment').append('<li class="list-group-item py-1">' + equipment.name + ' x' + equipment.quantity + '</li>');
                        });
                    } else {
                        $('#modal-equipment').append('<li class="list-group-item py-1">No equipment assigned</li>');
                    }
                    
                    $('#booking-loading').hide();
                    $('#booking-content').show();
                }
            },
            error: function() {
                $('#bookingDetailsModal').modal('hide');
                alert('Error loading booking details');
            }
        });
    }
});
</script> 