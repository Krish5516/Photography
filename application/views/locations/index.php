<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Locations</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Locations</li>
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
                            <h3 class="card-title">Location List</h3>
                            <div class="card-tools">
                                <?php if ($this->auth->has_permission('locations.add')): ?>
                                <a href="<?= site_url('locations/add') ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Add New Location
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php $this->load->view('templates/flash_messages'); ?>
                            
                            <table id="locations-table" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th>Name</th>
                                        <th>Address</th>
                                        <th>City</th>
                                        <th>Contact Person</th>
                                        <th>Phone</th>
                                        <th width="15%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($locations)): ?>
                                        <?php $i = 1; foreach ($locations as $location): ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td><?= $location->name ?></td>
                                                <td><?= $location->address ?></td>
                                                <td><?= $location->city ?></td>
                                                <td><?= $location->contact_person ?? '-' ?></td>
                                                <td><?= $location->phone ?? '-' ?></td>
                                                <td>
                                                    <?php if ($this->auth->has_permission('locations.view')): ?>
                                                    <a href="<?= site_url('locations/view/' . $location->id) ?>" class="btn btn-info btn-sm" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($this->auth->has_permission('locations.edit')): ?>
                                                    <a href="<?= site_url('locations/edit/' . $location->id) ?>" class="btn btn-primary btn-sm" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($this->auth->has_permission('locations.delete')): ?>
                                                    <a href="#" class="btn btn-danger btn-sm delete-location" data-id="<?= $location->id ?>" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No locations found.</td>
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
                <p>Are you sure you want to delete this location? This action cannot be undone.</p>
                <p class="text-danger">Note: You cannot delete a location that is used in bookings.</p>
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
    $('#locations-table').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
    });
    
    $('.delete-location').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#confirm-delete').attr('href', '<?= site_url('locations/delete/') ?>' + id);
        $('#delete-modal').modal('show');
    });
});
</script> 