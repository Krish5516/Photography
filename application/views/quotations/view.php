<!-- Quotation View Page -->
<div class="row">
    <div class="col-md-12">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('quotations') ?>">Quotations</a></li>
                <li class="breadcrumb-item active" aria-current="page">View Quotation</li>
            </ol>
        </nav>

        <!-- Alert Messages -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Main Card -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Quotation #<?= $quotation->quotation_number ?></h5>
                <div class="btn-group" role="group">
                    <?php if ($quotation->status == 'draft'): ?>
                        <a href="<?= base_url('quotations/send/' . $quotation->id) ?>" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Send to Client
                        </a>
                    <?php endif; ?>
                    
                    <?php if ($quotation->status == 'accepted' && !$quotation->is_converted): ?>
                        <a href="<?= base_url('quotations/convert_to_booking/' . $quotation->id) ?>" class="btn btn-success">
                            <i class="fas fa-check-circle"></i> Convert to Booking
                        </a>
                    <?php endif; ?>
                    
                    <?php if ($quotation->status == 'draft' || $quotation->status == 'sent'): ?>
                        <a href="<?= base_url('quotations/edit/' . $quotation->id) ?>" class="btn btn-info">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    <?php endif; ?>
                    
                    <a href="<?= base_url('quotations/print/' . $quotation->id) ?>" class="btn btn-secondary" target="_blank">
                        <i class="fas fa-print"></i> Print
                    </a>
                    
                    <a href="<?= base_url('quotations/download/' . $quotation->id) ?>" class="btn btn-dark">
                        <i class="fas fa-download"></i> Download PDF
                    </a>
                    
                    <?php if ($quotation->status != 'converted'): ?>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Client Information</h6>
                            </div>
                            <div class="card-body">
                                <p><strong>Name:</strong> <a href="<?= base_url('clients/view/' . $quotation->client_id) ?>"><?= $quotation->client_name ?></a></p>
                                <p><strong>Email:</strong> <?= $quotation->client_email ?></p>
                                <p><strong>Phone:</strong> <?= $quotation->client_phone ?></p>
                                <p><strong>Address:</strong> <?= $quotation->client_address ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Quotation Details</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Quotation #:</strong> <?= $quotation->quotation_number ?></p>
                                        <p><strong>Created Date:</strong> <?= date('M d, Y', strtotime($quotation->created_at)) ?></p>
                                        <p><strong>Valid Until:</strong> <?= date('M d, Y', strtotime($quotation->valid_until)) ?></p>
                                        
                                        <?php if ($quotation->package_id): ?>
                                            <p><strong>Package:</strong> <?= $quotation->package_name ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-6">
                                        <p>
                                            <strong>Status:</strong>
                                            <?php
                                            $status_class = '';
                                            switch ($quotation->status) {
                                                case 'draft':
                                                    $status_class = 'badge bg-secondary';
                                                    break;
                                                case 'sent':
                                                    $status_class = 'badge bg-info';
                                                    break;
                                                case 'accepted':
                                                    $status_class = 'badge bg-success';
                                                    break;
                                                case 'declined':
                                                    $status_class = 'badge bg-danger';
                                                    break;
                                                case 'expired':
                                                    $status_class = 'badge bg-warning text-dark';
                                                    break;
                                                case 'converted':
                                                    $status_class = 'badge bg-primary';
                                                    break;
                                            }
                                            ?>
                                            <span class="<?= $status_class ?>"><?= ucfirst($quotation->status) ?></span>
                                        </p>
                                        <p><strong>Service Type:</strong> <?= $quotation->service_name ?></p>
                                        
                                        <?php if ($quotation->event_date): ?>
                                            <p><strong>Event Date:</strong> <?= date('M d, Y', strtotime($quotation->event_date)) ?></p>
                                        <?php endif; ?>
                                        
                                        <?php if ($quotation->event_location): ?>
                                            <p><strong>Event Location:</strong> <?= $quotation->event_location ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Quotation Items -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0">Quotation Items</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Description</th>
                                        <th class="text-end">Quantity</th>
                                        <th class="text-end">Price</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; foreach ($quotation_items as $item): ?>
                                        <tr>
                                            <td><?= $i++ ?></td>
                                            <td><?= $item->description ?></td>
                                            <td class="text-end"><?= $item->quantity ?></td>
                                            <td class="text-end"><?= number_format($item->price, 2) ?></td>
                                            <td class="text-end"><?= number_format($item->total, 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4" class="text-end"><strong>Subtotal:</strong></td>
                                        <td class="text-end"><?= number_format($quotation->subtotal, 2) ?></td>
                                    </tr>
                                    <?php if ($quotation->tax_rate > 0): ?>
                                    <tr>
                                        <td colspan="4" class="text-end"><strong>Tax (<?= $quotation->tax_rate ?>%):</strong></td>
                                        <td class="text-end"><?= number_format($quotation->tax_amount, 2) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <?php if ($quotation->discount > 0): ?>
                                    <tr>
                                        <td colspan="4" class="text-end"><strong>Discount:</strong></td>
                                        <td class="text-end"><?= number_format($quotation->discount, 2) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <td colspan="4" class="text-end"><strong>Total:</strong></td>
                                        <td class="text-end"><strong><?= number_format($quotation->total_amount, 2) ?></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
                
                <!-- Notes and Terms -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Notes</h6>
                            </div>
                            <div class="card-body">
                                <?php if ($quotation->notes): ?>
                                    <p><?= nl2br($quotation->notes) ?></p>
                                <?php else: ?>
                                    <p class="text-muted">No notes provided</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">Terms & Conditions</h6>
                            </div>
                            <div class="card-body">
                                <?php if ($quotation->terms): ?>
                                    <p><?= nl2br($quotation->terms) ?></p>
                                <?php else: ?>
                                    <p class="text-muted">No terms provided</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Conversion History -->
                <?php if ($quotation->status == 'converted' && isset($booking)): ?>
                <div class="mt-4">
                    <div class="card">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">Conversion Information</h6>
                        </div>
                        <div class="card-body">
                            <p>This quotation was converted to booking <a href="<?= base_url('bookings/view/' . $booking->id) ?>">#<?= $booking->booking_number ?></a> on <?= date('M d, Y', strtotime($booking->created_at)) ?>.</p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this quotation? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a href="<?= base_url('quotations/delete/' . $quotation->id) ?>" class="btn btn-danger">Delete</a>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="statusModalLabel">Update Quotation Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?= form_open('quotations/update_status/' . $quotation->id) ?>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <label for="status">Status:</label>
                    <select name="status" id="status" class="form-select" required>
                        <option value="draft" <?= ($quotation->status == 'draft') ? 'selected' : '' ?>>Draft</option>
                        <option value="sent" <?= ($quotation->status == 'sent') ? 'selected' : '' ?>>Sent</option>
                        <option value="accepted" <?= ($quotation->status == 'accepted') ? 'selected' : '' ?>>Accepted</option>
                        <option value="declined" <?= ($quotation->status == 'declined') ? 'selected' : '' ?>>Declined</option>
                        <option value="expired" <?= ($quotation->status == 'expired') ? 'selected' : '' ?>>Expired</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Status</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div> 