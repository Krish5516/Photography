<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Service Types</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Service Types</li>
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
                            <h3 class="card-title">Service Type List</h3>
                            <div class="card-tools">
                                <?php if ($this->auth->has_permission('service_types.add')): ?>
                                <a href="<?= site_url('service_types/add') ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Add New Service Type
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php $this->load->view('templates/flash_messages'); ?>
                            
                            <table id="service-types-table" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Base Price</th>
                                        <th>Duration (Hours)</th>
                                        <th>Status</th>
                                        <th width="15%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($service_types)): ?>
                                        <?php $i = 1; foreach ($service_types as $service_type): ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td><?= $service_type->name ?></td>
                                                <td><?= substr($service_type->description, 0, 50) . (strlen($service_type->description) > 50 ? '...' : '') ?></td>
                                                <td><?= number_format($service_type->base_price, 2) ?></td>
                                                <td><?= $service_type->duration_hours ?? '-' ?></td>
                                                <td>
                                                    <?php
                                                    $status = isset($service_type->status) ? $service_type->status : 'active';
                                                    $status_class = $status == 'active' ? 'badge-success' : 'badge-danger';
                                                    $status_text = ucfirst($status);
                                                    ?>
                                                    <span class="badge text-dark <?= $status_class ?>"><?= $status_text ?></span>
                                                </td>
                                                <td>
                                                    <?php if ($this->auth->has_permission('service_types.edit')): ?>
                                                    <a href="<?= site_url('service_types/edit/' . $service_type->id) ?>" class="btn btn-primary btn-sm" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($this->auth->has_permission('service_types.delete')): ?>
                                                    <a href="#" class="btn btn-danger btn-sm delete-service-type" data-id="<?= $service_type->id ?>" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No service types found.</td>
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
                <p>Are you sure you want to delete this service type? This action cannot be undone.</p>
                <p class="text-danger">Note: You cannot delete a service type that is used in bookings or quotations.</p>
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
    $('#service-types-table').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
    });
    
    $('.delete-service-type').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#confirm-delete').attr('href', '<?= site_url('service_types/delete/') ?>' + id);
        $('#delete-modal').modal('show');
    });
});
</script> 