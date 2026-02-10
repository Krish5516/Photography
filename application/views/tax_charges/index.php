<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tax & Charges</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Tax & Charges</li>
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
                            <h3 class="card-title">Tax & Charges List</h3>
                            <div class="card-tools">
                                <?php if ($this->auth->has_permission('tax_charges.add')): ?>
                                <a href="<?= site_url('tax_charges/add') ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Add New Tax/Charge
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php $this->load->view('templates/flash_messages'); ?>
                            
                            <table id="tax-charges-table" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Rate</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th width="15%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($tax_charges)): ?>
                                        <?php $i = 1; foreach ($tax_charges as $tax_charge): ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td><?= $tax_charge->name ?></td>
                                                <td><?= ucfirst($tax_charge->type) ?></td>
                                                <td>
                                                    <?= $tax_charge->rate ?>
                                                    <?= $tax_charge->is_percentage ? '%' : '' ?>
                                                </td>
                                                <td><?= substr($tax_charge->description, 0, 50) . (strlen($tax_charge->description) > 50 ? '...' : '') ?></td>
                                                <td>
                                                    <?php
                                                    $status_class = $tax_charge->status == 'active' ? 'badge-success' : 'badge-danger';
                                                    $status_text = ucfirst($tax_charge->status);
                                                    ?>
                                                    <span class="badge <?= $status_class ?>"><?= $status_text ?></span>
                                                </td>
                                                <td>
                                                    <?php if ($this->auth->has_permission('tax_charges.edit')): ?>
                                                    <a href="<?= site_url('tax_charges/edit/' . $tax_charge->id) ?>" class="btn btn-primary btn-sm" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($this->auth->has_permission('tax_charges.delete')): ?>
                                                    <a href="#" class="btn btn-danger btn-sm delete-tax-charge" data-id="<?= $tax_charge->id ?>" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center">No tax & charges found.</td>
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
                <p>Are you sure you want to delete this tax/charge? This action cannot be undone.</p>
                <p class="text-danger">Note: You cannot delete a tax/charge that is used in bookings or quotations.</p>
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
    $('#tax-charges-table').DataTable({
        "paging": true,
        "lengthChange": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
    });
    
    $('.delete-tax-charge').click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        $('#confirm-delete').attr('href', '<?= site_url('tax_charges/delete/') ?>' + id);
        $('#delete-modal').modal('show');
    });
});
</script> 