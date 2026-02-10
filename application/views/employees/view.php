<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Employee Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('employees') ?>">Employees</a></li>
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
                    <!-- Employee Information Card -->
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Employee Information</h3>
                            <div class="card-tools">
                                <a href="<?= site_url('employees/edit/' . $employee->id) ?>" class="btn btn-tool" title="Edit Employee">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </div>
                        <div class="card-body box-profile">
                            <div class="text-center">
                                <img class="profile-user-img img-fluid img-circle" 
                                     src="<?= base_url('assets/dist/img/user-profile.png') ?>" 
                                     alt="Employee profile picture">
                            </div>

                            <h3 class="profile-username text-center"><?= $employee->name ?></h3>
                            <p class="text-muted text-center">
                                <?php if (isset($employee->role_name)): ?>
                                    <?= $employee->role_name ?>
                                <?php else: ?>
                                    <?php foreach ($roles as $role): ?>
                                        <?php if ($role->id == $employee->role_id): ?>
                                            <?= $role->name ?>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </p>

                            <ul class="list-group list-group-unbordered mb-3">
                                <li class="list-group-item">
                                    <b><i class="fas fa-envelope mr-1"></i> Email</b> 
                                    <a class="float-right"><?= $employee->email ?></a>
                                </li>
                                <li class="list-group-item">
                                    <b><i class="fas fa-phone mr-1"></i> Phone</b> 
                                    <span class="float-right"><?= $employee->phone ? $employee->phone : 'N/A' ?></span>
                                </li>
                                <li class="list-group-item">
                                    <b><i class="fas fa-check-circle mr-1"></i> Status</b> 
                                    <span class="float-right">
                                        <?php if ($employee->availability_status == 'available'): ?>
                                            <span class="badge badge-success">Available</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger">Unavailable</span>
                                        <?php endif; ?>
                                    </span>
                                </li>
                                <li class="list-group-item">
                                    <b><i class="fas fa-tools mr-1"></i> Specialization</b> 
                                    <span class="float-right"><?= isset($employee->specialization) && $employee->specialization ? $employee->specialization : 'N/A' ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Additional Notes Card -->
                    <?php if (!empty($employee->notes)): ?>
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Additional Notes</h3>
                        </div>
                        <div class="card-body">
                            <p><?= nl2br($employee->notes) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="col-md-8">
                    <!-- Booking Assignments Tab -->
                    <div class="card">
                        <div class="card-header p-2">
                            <ul class="nav nav-pills">
                                <li class="nav-item">
                                    <a class="nav-link active" href="#bookings" data-toggle="tab">Booking Assignments</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#tasks" data-toggle="tab">Tasks</a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content">
                                <!-- Bookings Tab -->
                                <div class="tab-pane active" id="bookings">
                                    <?php if (isset($bookings) && !empty($bookings)): ?>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Booking #</th>
                                                        <th>Client</th>
                                                        <th>Service</th>
                                                        <th>Date</th>
                                                        <th>Status</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($bookings as $booking): ?>
                                                    <tr>
                                                        <td><?= $booking->booking_number ?></td>
                                                        <td>
                                                            <a href="<?= site_url('clients/view/' . $booking->client_id) ?>">
                                                                <?= $booking->client_name ?>
                                                            </a>
                                                        </td>
                                                        <td><?= $booking->service_name ?></td>
                                                        <td><?= date('M d, Y', strtotime($booking->event_date)) ?></td>
                                                        <td>
                                                            <?php if ($booking->status == 'confirmed'): ?>
                                                                <span class="badge badge-success">Confirmed</span>
                                                            <?php elseif ($booking->status == 'pending'): ?>
                                                                <span class="badge badge-warning">Pending</span>
                                                            <?php elseif ($booking->status == 'cancelled'): ?>
                                                                <span class="badge badge-danger">Cancelled</span>
                                                            <?php elseif ($booking->status == 'completed'): ?>
                                                                <span class="badge badge-info">Completed</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <a href="<?= site_url('bookings/view/' . $booking->id) ?>" class="btn btn-xs btn-info">
                                                                <i class="fas fa-eye"></i> View
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i> No bookings assigned to this employee.
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Tasks Tab -->
                                <div class="tab-pane" id="tasks">
                                    <?php if (isset($tasks) && !empty($tasks)): ?>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Task</th>
                                                        <th>Related To</th>
                                                        <th>Due Date</th>
                                                        <th>Status</th>
                                                        <th>Priority</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($tasks as $task): ?>
                                                    <tr>
                                                        <td><?= $task->title ?></td>
                                                        <td>
                                                            <?php if ($task->booking_id): ?>
                                                                <a href="<?= site_url('bookings/view/' . $task->booking_id) ?>">
                                                                    Booking #<?= $task->booking_number ?>
                                                                </a>
                                                            <?php else: ?>
                                                                N/A
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?= date('M d, Y', strtotime($task->due_date)) ?></td>
                                                        <td>
                                                            <?php if ($task->status == 'pending'): ?>
                                                                <span class="badge badge-warning">Pending</span>
                                                            <?php elseif ($task->status == 'in_progress'): ?>
                                                                <span class="badge badge-info">In Progress</span>
                                                            <?php elseif ($task->status == 'completed'): ?>
                                                                <span class="badge badge-success">Completed</span>
                                                            <?php elseif ($task->status == 'cancelled'): ?>
                                                                <span class="badge badge-danger">Cancelled</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?php if ($task->priority == 'high'): ?>
                                                                <span class="badge badge-danger">High</span>
                                                            <?php elseif ($task->priority == 'medium'): ?>
                                                                <span class="badge badge-warning">Medium</span>
                                                            <?php elseif ($task->priority == 'low'): ?>
                                                                <span class="badge badge-info">Low</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-xs btn-info view-task" 
                                                                    data-task-id="<?= $task->id ?>" 
                                                                    data-task-title="<?= $task->title ?>"
                                                                    data-task-description="<?= $task->description ?>"
                                                                    data-task-status="<?= $task->status ?>"
                                                                    data-task-priority="<?= $task->priority ?>"
                                                                    data-task-due-date="<?= date('Y-m-d', strtotime($task->due_date)) ?>">
                                                                <i class="fas fa-eye"></i> View
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle"></i> No tasks assigned to this employee.
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Task View Modal -->
<div class="modal fade" id="task-modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Task Details</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <dl class="row">
                    <dt class="col-sm-4">Title:</dt>
                    <dd class="col-sm-8" id="modal-task-title"></dd>
                    
                    <dt class="col-sm-4">Description:</dt>
                    <dd class="col-sm-8" id="modal-task-description"></dd>
                    
                    <dt class="col-sm-4">Due Date:</dt>
                    <dd class="col-sm-8" id="modal-task-due-date"></dd>
                    
                    <dt class="col-sm-4">Status:</dt>
                    <dd class="col-sm-8" id="modal-task-status"></dd>
                    
                    <dt class="col-sm-4">Priority:</dt>
                    <dd class="col-sm-8" id="modal-task-priority"></dd>
                </dl>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    // Task View Modal
    $('.view-task').on('click', function() {
        var title = $(this).data('task-title');
        var description = $(this).data('task-description') || 'No description provided';
        var dueDate = $(this).data('task-due-date');
        var status = $(this).data('task-status');
        var priority = $(this).data('task-priority');
        
        // Format status and priority for display
        var formattedStatus = status.replace('_', ' ');
        formattedStatus = formattedStatus.charAt(0).toUpperCase() + formattedStatus.slice(1);
        
        var formattedPriority = priority.charAt(0).toUpperCase() + priority.slice(1);
        
        // Set modal values
        $('#modal-task-title').text(title);
        $('#modal-task-description').text(description);
        $('#modal-task-due-date').text(formatDate(dueDate));
        $('#modal-task-status').text(formattedStatus);
        $('#modal-task-priority').text(formattedPriority);
        
        // Show modal
        $('#task-modal').modal('show');
    });
    
    // Helper function to format date
    function formatDate(dateString) {
        var options = { year: 'numeric', month: 'long', day: 'numeric' };
        return new Date(dateString).toLocaleDateString(undefined, options);
    }
});
</script> 