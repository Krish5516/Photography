<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Employees</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Employees</li>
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
                            <h3 class="card-title">Employee List</h3>
                            <div class="card-tools">
                                <?php if ($this->auth->has_permission('employees.add')): ?>
                                <a href="<?= site_url('employees/create') ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Add New Employee
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php $this->load->view('templates/flash_messages'); ?>
                            
                            <table id="employees-table" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Role</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th width="15%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($employees)): ?>
                                        <?php $i = 1; foreach ($employees as $employee): ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td><?= $employee->name ?></td>
                                                <td><?= $employee->email ?></td>
                                                <td><?= $employee->phone ?></td>
                                                <td><?= $employee->role_name ?? 'Not Assigned' ?></td>
                                                <td><?= ucfirst($employee->role_type ?? 'N/A') ?></td>
                                                <td>
                                                    <?php
                                                    $status = isset($employee->availability_status) ? $employee->availability_status : 'available';
                                                    $status_class = $status == 'available' ? 'badge-success' : 'badge-danger';
                                                    $status_text = ucfirst($status);
                                                    ?>
                                                    <span class="badge text-dark <?= $status_class ?>"><?= $status_text ?></span>
                                                </td>
                                                <td>
                                                    <?php if ($this->auth->has_permission('employees.view')): ?>
                                                    <a href="<?= site_url('employees/view/' . $employee->id) ?>" class="btn btn-info btn-sm" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($this->auth->has_permission('employees.edit')): ?>
                                                    <a href="<?= site_url('employees/edit/' . $employee->id) ?>" class="btn btn-primary btn-sm" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($this->auth->has_permission('employees.delete')): ?>
                                                    <a href="#" class="btn btn-danger btn-sm delete-employee" data-id="<?= $employee->id ?>" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center">No employees found.</td>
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
                <p>Are you sure you want to delete this employee? This action cannot be undone.</p>
                <p class="text-danger">Note: Deleting an employee will not delete any associated bookings or tasks.</p>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <a href="#" id="confirm-delete" class="btn btn-danger">Delete</a>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    $('#employees-table').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
    });
    
    $('.delete-employee').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#confirm-delete').attr('href', '<?= site_url('employees/delete/') ?>' + id);
        $('#delete-modal').modal('show');
    });
});
</script> 