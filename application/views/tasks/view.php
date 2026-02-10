<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            Task Details
            <small>#<?= $task->id ?></small>
        </h1>
        <ol class="breadcrumb">
            <li><a href="<?= site_url('dashboard') ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
            <li><a href="<?= site_url('tasks') ?>">Tasks</a></li>
            <li class="active">View Task</li>
        </ol>
    </section>

    <section class="content">
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <?= $this->session->flashdata('success') ?>
            </div>
        <?php endif; ?>
        
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <?= $this->session->flashdata('error') ?>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><?= htmlspecialchars($task->title) ?></h3>
                        
                        <div class="box-tools pull-right">
                            <?php if (has_permission('tasks', 'edit')): ?>
                                <a href="<?= site_url('tasks/edit/'.$task->id) ?>" class="btn btn-sm btn-primary">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                            <?php endif; ?>
                            
                            <?php if (has_permission('tasks', 'delete')): ?>
                                <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#deleteModal">
                                    <i class="fa fa-trash"></i> Delete
                                </button>
                            <?php endif; ?>
                            
                            <?php if (has_permission('tasks', 'update')): ?>
                                <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#updateStatusModal">
                                    <i class="fa fa-refresh"></i> Update Status
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-striped">
                                    <tr>
                                        <th>Status</th>
                                        <td>
                                            <?php
                                            $status_class = '';
                                            switch($task->status) {
                                                case 'pending':
                                                    $status_class = 'label-warning';
                                                    break;
                                                case 'in_progress':
                                                    $status_class = 'label-info';
                                                    break;
                                                case 'completed':
                                                    $status_class = 'label-success';
                                                    break;
                                                case 'cancelled':
                                                    $status_class = 'label-danger';
                                                    break;
                                            }
                                            ?>
                                            <span class="label <?= $status_class ?>"><?= ucfirst(str_replace('_', ' ', $task->status)) ?></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Priority</th>
                                        <td>
                                            <?php
                                            $priority_class = '';
                                            switch($task->priority) {
                                                case 'low':
                                                    $priority_class = 'label-info';
                                                    break;
                                                case 'medium':
                                                    $priority_class = 'label-warning';
                                                    break;
                                                case 'high':
                                                    $priority_class = 'label-danger';
                                                    break;
                                            }
                                            ?>
                                            <span class="label <?= $priority_class ?>"><?= ucfirst($task->priority) ?></span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Due Date</th>
                                        <td><?= date('M d, Y', strtotime($task->due_date)) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Task Type</th>
                                        <td><?= ucfirst(str_replace('_', ' ', $task->task_type)) ?></td>
                                    </tr>
                                </table>
                            </div>
                            
                            <div class="col-md-6">
                                <table class="table table-striped">
                                    <tr>
                                        <th>Assigned To</th>
                                        <td><?= isset($task->assigned_to_name) ? htmlspecialchars($task->assigned_to_name) : 'N/A' ?></td>
                                    </tr>
                                    <tr>
                                        <th>Created By</th>
                                        <td><?= isset($task->created_by_name) ? htmlspecialchars($task->created_by_name) : 'N/A' ?></td>
                                    </tr>
                                    <tr>
                                        <th>Date Created</th>
                                        <td><?= date('M d, Y', strtotime($task->created_at)) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Last Updated</th>
                                        <td><?= isset($task->updated_at) ? date('M d, Y', strtotime($task->updated_at)) : 'N/A' ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <h4>Description</h4>
                                <div class="well">
                                    <?= nl2br(htmlspecialchars($task->description)) ?>
                                </div>
                            </div>
                        </div>
                        
                        <?php if(!empty($task->booking_id)): ?>
                        <div class="row">
                            <div class="col-md-12">
                                <h4>Related Booking</h4>
                                <table class="table table-bordered">
                                    <tr>
                                        <th>Booking Number</th>
                                        <th>Client</th>
                                        <th>Event Date</th>
                                        <th>Action</th>
                                    </tr>
                                    <tr>
                                        <td><?= $task->booking_number ?></td>
                                        <td><?= isset($task->client_name) ? htmlspecialchars($task->client_name) : 'N/A' ?></td>
                                        <td><?= isset($task->event_date) ? date('M d, Y', strtotime($task->event_date)) : 'N/A' ?></td>
                                        <td>
                                            <a href="<?= site_url('bookings/view/'.$task->booking_id) ?>" class="btn btn-xs btn-info">
                                                <i class="fa fa-eye"></i> View Booking
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Delete Task Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Confirm Delete</h4>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this task?</p>
                <p class="text-danger"><strong>Warning:</strong> This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a href="<?= site_url('tasks/delete/'.$task->id) ?>" class="btn btn-danger">Delete</a>
            </div>
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Update Task Status</h4>
            </div>
            <?= form_open('tasks/update_status/'.$task->id, ['id' => 'updateStatusForm']) ?>
            <div class="modal-body">
                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="">Select Status</option>
                        <option value="pending" <?= ($task->status == 'pending') ? 'selected' : '' ?>>Pending</option>
                        <option value="in_progress" <?= ($task->status == 'in_progress') ? 'selected' : '' ?>>In Progress</option>
                        <option value="completed" <?= ($task->status == 'completed') ? 'selected' : '' ?>>Completed</option>
                        <option value="cancelled" <?= ($task->status == 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Status</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Handle AJAX status update
    $('#updateStatusForm').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Refresh the page to show the updated status
                    location.reload();
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('An error occurred. Please try again.');
            }
        });
    });
});
</script> 