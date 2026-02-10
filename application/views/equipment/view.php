<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Equipment Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('equipment') ?>">Equipment</a></li>
                        <li class="breadcrumb-item active">View</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php $this->load->view('templates/flash_messages'); ?>
            
            <div class="row">
                <div class="col-md-4">
                    <!-- Equipment Image Card -->
                    <div class="card">
                        <div class="card-body text-center">
                            <?php if (!empty($equipment->image_path)): ?>
                                <img src="<?= base_url('uploads/equipment/' . $equipment->image_path) ?>" alt="<?= $equipment->name ?>" class="img-fluid rounded" style="max-height: 250px;">
                            <?php else: ?>
                                <img src="<?= base_url('assets/img/equipment-placeholder.jpg') ?>" alt="No Image" class="img-fluid rounded" style="max-height: 250px;">
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Status Card -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Status</h3>
                        </div>
                        <div class="card-body">
                            <?php
                            $status_badge = '';
                            switch ($equipment->status) {
                                case 'available':
                                    $status_badge = '<span class="badge badge-success">Available</span>';
                                    break;
                                case 'in_use':
                                    $status_badge = '<span class="badge badge-primary">In Use</span>';
                                    break;
                                case 'maintenance':
                                    $status_badge = '<span class="badge badge-warning">Under Maintenance</span>';
                                    break;
                                case 'retired':
                                    $status_badge = '<span class="badge badge-danger">Retired</span>';
                                    break;
                                default:
                                    $status_badge = '<span class="badge badge-secondary">Unknown</span>';
                            }
                            ?>
                            <div class="mb-3">
                                <h5>Current Status</h5>
                                <div class="h4"><?= $status_badge ?></div>
                            </div>
                            
                            <?php if ($this->ion_auth->in_group(array('admin', 'manager'))): ?>
                            <div class="text-center mt-3">
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#updateStatusModal">
                                    <i class="fas fa-edit"></i> Update Status
                                </button>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Current Assignment Card (if in use) -->
                    <?php if ($equipment->status == 'in_use' && isset($current_assignment)): ?>
                    <div class="card">
                        <div class="card-header bg-primary">
                            <h3 class="card-title">Current Assignment</h3>
                        </div>
                        <div class="card-body">
                            <p><strong>Booking:</strong> <a href="<?= site_url('bookings/view/' . $current_assignment->booking_id) ?>">#<?= $current_assignment->booking_number ?></a></p>
                            <p><strong>Client:</strong> <?= $current_assignment->client_name ?></p>
                            <p><strong>Event Date:</strong> <?= date('M d, Y', strtotime($current_assignment->event_date)) ?></p>
                            <p><strong>Assigned by:</strong> <?= $current_assignment->assigned_by ?></p>
                            <p><strong>Assigned on:</strong> <?= date('M d, Y', strtotime($current_assignment->assigned_date)) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="col-md-8">
                    <!-- Equipment Information Card -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Equipment Information</h3>
                            <div class="card-tools">
                                <a href="<?= site_url('equipment/edit/' . $equipment->id) ?>" class="btn btn-info btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <?php if ($this->ion_auth->in_group('admin')): ?>
                                <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th style="width: 30%">Name</th>
                                        <td><?= $equipment->name ?></td>
                                    </tr>
                                    <tr>
                                        <th>Type</th>
                                        <td><?= $equipment->type_name ?></td>
                                    </tr>
                                    <tr>
                                        <th>Serial Number</th>
                                        <td><?= !empty($equipment->serial_number) ? $equipment->serial_number : '<span class="text-muted">Not specified</span>' ?></td>
                                    </tr>
                                    <tr>
                                        <th>Model</th>
                                        <td><?= !empty($equipment->model) ? $equipment->model : '<span class="text-muted">Not specified</span>' ?></td>
                                    </tr>
                                    <tr>
                                        <th>Purchase Date</th>
                                        <td><?= !empty($equipment->purchase_date) ? date('M d, Y', strtotime($equipment->purchase_date)) : '<span class="text-muted">Not specified</span>' ?></td>
                                    </tr>
                                    <tr>
                                        <th>Purchase Price</th>
                                        <td><?= !empty($equipment->purchase_price) ? '$' . number_format($equipment->purchase_price, 2) : '<span class="text-muted">Not specified</span>' ?></td>
                                    </tr>
                                    <?php if (!empty($equipment->last_maintenance_date)): ?>
                                    <tr>
                                        <th>Last Maintenance</th>
                                        <td><?= date('M d, Y', strtotime($equipment->last_maintenance_date)) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <th>Added On</th>
                                        <td><?= date('M d, Y', strtotime($equipment->created_at)) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Notes</th>
                                        <td><?= !empty($equipment->notes) ? nl2br($equipment->notes) : '<span class="text-muted">No notes</span>' ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Usage History Card -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Usage History</h3>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($usage_history)): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Booking</th>
                                            <th>Client</th>
                                            <th>Event Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($usage_history as $history): ?>
                                        <tr>
                                            <td><a href="<?= site_url('bookings/view/' . $history->booking_id) ?>">#<?= $history->booking_number ?></a></td>
                                            <td><?= $history->client_name ?></td>
                                            <td><?= date('M d, Y', strtotime($history->event_date)) ?></td>
                                            <td>
                                                <?php if ($history->is_returned): ?>
                                                <span class="badge badge-success">Returned</span>
                                                <?php else: ?>
                                                <span class="badge badge-primary">Assigned</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="<?= site_url('bookings/view/' . $history->booking_id) ?>" class="btn btn-info btn-sm">
                                                    <i class="fas fa-eye"></i> View Booking
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php else: ?>
                            <p class="text-center text-muted">No usage history available.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Maintenance History Card -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Maintenance History</h3>
                            <div class="card-tools">
                                <?php if ($this->ion_auth->in_group(array('admin', 'manager'))): ?>
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addMaintenanceModal">
                                    <i class="fas fa-plus"></i> Add Maintenance Record
                                </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($maintenance_history)): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th>Cost</th>
                                            <th>Performed By</th>
                                            <th>Description</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($maintenance_history as $maintenance): ?>
                                        <tr>
                                            <td><?= date('M d, Y', strtotime($maintenance->maintenance_date)) ?></td>
                                            <td><?= $maintenance->maintenance_type ?></td>
                                            <td><?= !empty($maintenance->cost) ? '$' . number_format($maintenance->cost, 2) : '-' ?></td>
                                            <td><?= $maintenance->performed_by ?></td>
                                            <td><?= $maintenance->description ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <?php else: ?>
                            <p class="text-center text-muted">No maintenance records available.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" role="dialog" aria-labelledby="updateStatusModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateStatusModalLabel">Update Equipment Status</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php echo form_open('equipment/update_status/' . $equipment->id); ?>
            <div class="modal-body">
                <div class="form-group">
                    <label for="status">New Status</label>
                    <select class="form-control" id="status" name="status" required>
                        <option value="available" <?= ($equipment->status == 'available') ? 'selected' : '' ?>>Available</option>
                        <option value="in_use" <?= ($equipment->status == 'in_use') ? 'selected' : '' ?>>In Use</option>
                        <option value="maintenance" <?= ($equipment->status == 'maintenance') ? 'selected' : '' ?>>Under Maintenance</option>
                        <option value="retired" <?= ($equipment->status == 'retired') ? 'selected' : '' ?>>Retired</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="status_notes">Notes (Optional)</label>
                    <textarea class="form-control" id="status_notes" name="status_notes" rows="3"></textarea>
                    <small class="text-muted">Explain why you're changing the status (optional).</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Status</button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<!-- Add Maintenance Modal -->
<div class="modal fade" id="addMaintenanceModal" tabindex="-1" role="dialog" aria-labelledby="addMaintenanceModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addMaintenanceModalLabel">Add Maintenance Record</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php echo form_open('equipment/add_maintenance/' . $equipment->id); ?>
            <div class="modal-body">
                <div class="form-group">
                    <label for="maintenance_date">Maintenance Date</label>
                    <input type="date" class="form-control" id="maintenance_date" name="maintenance_date" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="form-group">
                    <label for="maintenance_type">Maintenance Type</label>
                    <select class="form-control" id="maintenance_type" name="maintenance_type" required>
                        <option value="routine">Routine Maintenance</option>
                        <option value="repair">Repair</option>
                        <option value="upgrade">Upgrade</option>
                        <option value="inspection">Inspection</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="performed_by">Performed By</label>
                    <input type="text" class="form-control" id="performed_by" name="performed_by" required>
                </div>
                <div class="form-group">
                    <label for="cost">Cost (Optional)</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">$</span>
                        </div>
                        <input type="number" class="form-control" id="cost" name="cost" step="0.01" min="0">
                    </div>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Record</button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this equipment: <strong><?= $equipment->name ?></strong>?</p>
                <p class="text-danger"><strong>Warning:</strong> This action cannot be undone. All associated data including usage history and maintenance records will be permanently deleted.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="<?= site_url('equipment/delete/' . $equipment->id) ?>" class="btn btn-danger">Yes, Delete</a>
            </div>
        </div>
    </div>
</div> 