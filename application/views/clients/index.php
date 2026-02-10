<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Clients</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Clients</li>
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
                            <h3 class="card-title">Client List</h3>
                            <div class="card-tools">
                                <?php if (isset($auth) && $auth->has_permission('clients.add')): ?>
                                <a href="<?= site_url('clients/add') ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Add New Client
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php $this->load->view('templates/flash_messages'); ?>
                            
                            <table id="clients-table" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Company</th>
                                        <th>Total Bookings</th>
                                        <th width="15%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($clients)): ?>
                                        <?php $i = 1; foreach ($clients as $client): ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td><?= $client->name ?></td>
                                                <td><?= $client->email ?></td>
                                                <td><?= $client->phone ?></td>
                                                <td><?= $client->company ?? '-' ?></td>
                                                <td>
                                                    <?php 
                                                    $booking_count = isset($client->booking_count) ? $client->booking_count : 0; 
                                                    echo $booking_count;
                                                    ?> 
                                                </td>
                                                <td>
                                                    <?php if (isset($auth) && $auth->has_permission('clients.view')): ?>
                                                    <a href="<?= site_url('clients/view/' . $client->id) ?>" class="btn btn-info btn-sm" title="View">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if (isset($auth) && $auth->has_permission('clients.edit')): ?>
                                                    <a href="<?= site_url('clients/edit/' . $client->id) ?>" class="btn btn-primary btn-sm" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if (isset($auth) && $auth->has_permission('clients.delete')): ?>
                                                    <a href="#" class="btn btn-danger btn-sm delete-client" data-id="<?= $client->id ?>" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No clients found.</td>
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
                <p>Are you sure you want to delete this client? This action cannot be undone.</p>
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
    $('#clients-table').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
    });
    
    $('.delete-client').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#confirm-delete').attr('href', '<?= site_url('clients/delete/') ?>' + id);
        $('#delete-modal').modal('show');
    });
});
</script> 