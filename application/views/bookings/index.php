<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Bookings</h5>
                <div>
                    <a href="<?= base_url('bookings/calendar') ?>" class="btn btn-outline-primary btn-sm me-2">
                        <i class="fas fa-calendar"></i> Calendar View
                    </a>
                    <div class="btn-group">
                        <a href="<?= base_url('bookings/create') ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> New Booking
                        </a>
                        <button type="button" class="btn btn-primary btn-sm dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="visually-hidden">Toggle Dropdown</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= base_url('bookings/export_csv') ?>"><i class="fas fa-file-csv me-2"></i> Export to CSV</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter controls -->
                <!-- <div class="row mb-4"> -->
                    <!-- <div class="col-md-8">
                        <div class="btn-group" role="group">
                            <a href="<?= base_url('bookings') ?>" class="btn <?= (!$this->input->get('status') ? 'btn-primary' : 'btn-outline-primary') ?>">All</a>
                            <a href="<?= base_url('bookings?status=confirmed') ?>" class="btn <?= ($this->input->get('status') == 'confirmed' ? 'btn-primary' : 'btn-outline-primary') ?>">Confirmed</a>
                            <a href="<?= base_url('bookings?status=pending') ?>" class="btn <?= ($this->input->get('status') == 'pending' ? 'btn-primary' : 'btn-outline-primary') ?>">Pending</a>
                            <a href="<?= base_url('bookings?status=completed') ?>" class="btn <?= ($this->input->get('status') == 'completed' ? 'btn-primary' : 'btn-outline-primary') ?>">Completed</a>
                            <a href="<?= base_url('bookings?status=cancelled') ?>" class="btn <?= ($this->input->get('status') == 'cancelled' ? 'btn-primary' : 'btn-outline-primary') ?>">Cancelled</a>
                        </div>
                    </div> -->
                    <!-- <div class="col-md-4">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Search bookings..." id="searchInput">
                            <button class="btn btn-outline-secondary" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                 -->
                <!-- Bookings table -->
                <div class="table-responsive">
                    <table class="table table-hover" id="bookingsTable">
                        <thead>
                            <tr>
                                <th>Booking #</th>
                                <th>Client</th>
                                <th>Service Type</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Total Amount</th>
                                <th>Payment Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($bookings)): ?>
                                <?php foreach ($bookings as $booking): ?>
                                    <tr>
                                        <td><?= $booking->booking_number ?></td>
                                        <td><?= $booking->client_name ?></td>
                                        <td><?= $booking->service_name ?></td>
                                        <td>
                                            <?= date('M d, Y', strtotime($booking->event_date)) ?><br>
                                            <small class="text-muted"><?= date('h:i A', strtotime($booking->start_time)) ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= 
                                                $booking->status == 'confirmed' ? 'success' : 
                                                ($booking->status == 'pending' ? 'warning' : 
                                                ($booking->status == 'completed' ? 'info' : 
                                                ($booking->status == 'cancelled' ? 'danger' : 'secondary'))) 
                                            ?>">
                                                <?= ucfirst($booking->status) ?>
                                            </span>
                                        </td>
                                        <td><?= number_format($booking->total_amount, 2) ?></td>
                                        <td>
                                            <span class="badge bg-<?= 
                                                $booking->payment_status == 'paid' ? 'success' : 
                                                ($booking->payment_status == 'partially_paid' ? 'warning' : 
                                                ($booking->payment_status == 'unpaid' ? 'danger' : 'secondary')) 
                                            ?>">
                                                <?= str_replace('_', ' ', ucfirst($booking->payment_status)) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="<?= base_url('bookings/view/' . $booking->id) ?>" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?= base_url('bookings/edit/' . $booking->id) ?>" class="btn btn-sm btn-outline-secondary" data-bs-toggle="tooltip" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteBookingModal<?= $booking->id ?>" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                            
                                            <!-- Delete Modal -->
                                            <div class="modal fade" id="deleteBookingModal<?= $booking->id ?>" tabindex="-1" aria-labelledby="deleteBookingModalLabel<?= $booking->id ?>" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="deleteBookingModalLabel<?= $booking->id ?>">Confirm Delete</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p>Are you sure you want to delete booking <strong><?= $booking->booking_number ?></strong> for <strong><?= $booking->client_name ?></strong>?</p>
                                                            <p class="text-danger">This action cannot be undone.</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <a href="<?= base_url('bookings/delete/' . $booking->id) ?>" class="btn btn-danger">Delete</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No bookings found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    <?php if (isset($pagination) && !empty($pagination)): ?>
                        <?= $pagination ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialize DataTable with search but no pagination (we use CI pagination)
    var table = $('#bookingsTable').DataTable({
        "paging": false,
        "ordering": true,
        "info": false,
        "searching": true,
        "language": {
            "emptyTable": "No bookings found"
        }
    });
    
    // Custom search box
    $('#searchInput').on('keyup', function() {
        table.search(this.value).draw();
    });
});
</script> 