<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tasks</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Tasks</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Task List</h3>
                            <div class="card-tools">
                                <?php if ($this->auth->has_permission('tasks.add')): ?>
                                    <a href="<?= site_url('tasks/add') ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> Add New Task
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php $this->load->view('templates/flash_messages'); ?>

                            <!-- Filter options -->
                            <div class="row mb-3">
                                <div class="col-md-12">
                                    <div class="filters">
                                        <div class="btn-group btn-group-sm filter-status" role="group"
                                            aria-label="Status filter">
                                            <a href="<?= site_url('tasks') ?>"
                                                class="btn <?= empty($filter_status) ? 'btn-primary' : 'btn-default' ?>">All</a>
                                            <a href="<?= site_url('tasks?status=pending') ?>"
                                                class="btn <?= $filter_status == 'pending' ? 'btn-primary' : 'btn-default' ?>">Pending</a>
                                            <a href="<?= site_url('tasks?status=in_progress') ?>"
                                                class="btn <?= $filter_status == 'in_progress' ? 'btn-primary' : 'btn-default' ?>">In
                                                Progress</a>
                                            <a href="<?= site_url('tasks?status=completed') ?>"
                                                class="btn <?= $filter_status == 'completed' ? 'btn-primary' : 'btn-default' ?>">Completed</a>
                                        </div>

                                        <!-- <div class="btn-group btn-group-sm filter-priority ml-2" role="group" aria-label="Priority filter">
                                            <a href="<?= site_url('tasks' . (empty($filter_status) ? '' : '?status=' . $filter_status)) ?>" class="btn <?= empty($filter_priority) ? 'btn-primary' : 'btn-default' ?>">All Priorities</a>
                                            <a href="<?= site_url('tasks?priority=high' . (empty($filter_status) ? '' : '&status=' . $filter_status)) ?>" class="btn <?= $filter_priority == 'high' ? 'btn-primary' : 'btn-default' ?>">High</a>
                                            <a href="<?= site_url('tasks?priority=medium' . (empty($filter_status) ? '' : '&status=' . $filter_status)) ?>" class="btn <?= $filter_priority == 'medium' ? 'btn-primary' : 'btn-default' ?>">Medium</a>
                                            <a href="<?= site_url('tasks?priority=low' . (empty($filter_status) ? '' : '&status=' . $filter_status)) ?>" class="btn <?= $filter_priority == 'low' ? 'btn-primary' : 'btn-default' ?>">Low</a>
                                        </div>
                                         -->
                                        <?php if (!empty($employees)): ?>
                                            <div class="dropdown d-inline-block ml-2">
                                                <button class="btn btn-sm btn-default dropdown-toggle" type="button"
                                                    id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">
                                                    <?= empty($filter_employee) ? 'All Employees' : 'Assigned to: ' . $filter_employee ?>
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item"
                                                        href="<?= site_url('tasks' . (empty($filter_status) ? '' : '?status=' . $filter_status) . (empty($filter_priority) ? '' : '&priority=' . $filter_priority)) ?>">All
                                                        Employees</a>
                                                    <?php foreach ($employees as $employee): ?>
                                                        <a class="dropdown-item"
                                                            href="<?= site_url('tasks?employee_id=' . $employee->id . (empty($filter_status) ? '' : '&status=' . $filter_status) . (empty($filter_priority) ? '' : '&priority=' . $filter_priority)) ?>"><?= $employee->name ?></a>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <table id="tasks-table" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th>Title</th>
                                        <th>Assigned To</th>
                                        <th>Assigned By</th>
                                        <th>Due Date</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th width="15%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($tasks)): ?>
                                        <?php $i = 1;
                                        foreach ($tasks as $task): ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td>
                                                    <?= $task->title ?>
                                                    <?php if (!empty($task->booking_id)): ?>
                                                        <small class="d-block text-muted">
                                                            <a href="<?= site_url('bookings/view/' . $task->booking_id) ?>">
                                                                Booking: <?= $task->booking_number ?? $task->booking_id ?>
                                                            </a>
                                                        </small>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= $task->assigned_to_name ?></td>
                                                <td><?= $task->assigned_by_name ?? 'N/A' ?></td>
                                                <td>
                                                    <?= date('M d, Y', strtotime($task->due_date)) ?>
                                                    <?php
                                                    $due_date = new DateTime($task->due_date);
                                                    $today = new DateTime();
                                                    $interval = $today->diff($due_date);
                                                    $days_diff = $interval->days;
                                                    $is_overdue = $today > $due_date && $task->status != 'completed';

                                                    if ($is_overdue):
                                                        ?>
                                                        <span class="badge badge-danger text-dark">Overdue</span>
                                                    <?php elseif ($days_diff <= 1 && $task->status != 'completed'): ?>
                                                        <span class="badge badge-warning text-dark">Due soon</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $priority_class = '';
                                                    $priority_text = ucfirst($task->priority);

                                                    switch ($task->priority) {
                                                        case 'high':
                                                            $priority_class = 'badge-danger text-dark';
                                                            break;
                                                        case 'medium':
                                                            $priority_class = 'badge-warning text-dark';
                                                            break;
                                                        case 'low':
                                                            $priority_class = 'badge-info text-dark';
                                                            break;
                                                    }
                                                    ?>
                                                    <span class="badge <?= $priority_class ?>"><?= $priority_text ?></span>
                                                </td>

                                                <td>
                                                    <?php
                                                    $status_class = '';
                                                    $status_text = str_replace('_', ' ', ucfirst($task->status));

                                                    switch ($task->status) {
                                                        case 'pending':
                                                            $status_class = 'badge-secondary text-dark';
                                                            break;
                                                        case 'in_progress':
                                                            $status_class = 'badge-primary';
                                                            break;
                                                        case 'completed':
                                                            $status_class = 'badge-success';
                                                            break;
                                                    }
                                                    ?>
                                                    <span class="badge <?= $status_class ?>"><?= $status_text ?></span>
                                                </td>

                                                <td>
                                                    <?php if ($this->auth->has_permission('tasks.view')): ?>
                                                        <a href="<?= site_url('tasks/view/' . $task->id) ?>"
                                                            class="btn btn-info btn-sm" title="View">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    <?php endif; ?>

                                                    <?php if ($this->auth->has_permission('tasks.edit')): ?>
                                                        <a href="<?= site_url('tasks/edit/' . $task->id) ?>"
                                                            class="btn btn-primary btn-sm" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    <?php endif; ?>

                                                    <?php if ($this->auth->has_permission('tasks.delete')): ?>
                                                        <a href="#" class="btn btn-danger btn-sm delete-task"
                                                            data-id="<?= $task->id ?>" title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No tasks found.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="delete-modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Confirm Delete</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this task? This action cannot be undone.</p>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a href="#" id="confirm-delete" class="btn btn-danger">Delete</a>
            </div>
        </div>
    </div>
</div>

<script>
    $(function () {
        $('#tasks-table').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
        });

        $('.delete-task').click(function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            $('#confirm-delete').attr('href', '<?= site_url('tasks/delete/') ?>' + id);
            $('#delete-modal').modal('show');
        });
    });
</script>