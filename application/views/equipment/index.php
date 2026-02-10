<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Equipment Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Equipment</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php $this->load->view('templates/flash_messages'); ?>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Equipment List</h3>
                    <div class="card-tools">
                        <?php if ($this->ion_auth->in_group('admin') || $this->ion_auth->in_group('manager')): ?>
                        <a href="<?= site_url('equipment/create') ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Add New Equipment
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-8">
                            <form action="<?= site_url('equipment') ?>" method="get" class="form-inline">
                                <div class="input-group mr-2">
                                    <input type="text" class="form-control" name="search" placeholder="Search equipment..." 
                                           value="<?= $this->input->get('search') ?>">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <select name="status" class="form-control mr-2" onchange="this.form.submit()">
                                    <option value="">All Statuses</option>
                                    <option value="available" <?= $this->input->get('status') == 'available' ? 'selected' : '' ?>>
                                        Available
                                    </option>
                                    <option value="in_use" <?= $this->input->get('status') == 'in_use' ? 'selected' : '' ?>>
                                        In Use
                                    </option>
                                    <option value="maintenance" <?= $this->input->get('status') == 'maintenance' ? 'selected' : '' ?>>
                                        Under Maintenance
                                    </option>
                                    <option value="retired" <?= $this->input->get('status') == 'retired' ? 'selected' : '' ?>>
                                        Retired
                                    </option>
                                </select>
                                
                                <select name="type" class="form-control mr-2" onchange="this.form.submit()">
                                    <option value="">All Types</option>
                                    <?php foreach ($equipment_types as $type): ?>
                                    <option value="<?= $type->id ?>" <?= $this->input->get('type') == $type->id ? 'selected' : '' ?>>
                                        <?= $type->name ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                
                                <?php if ($this->input->get('search') || $this->input->get('status') || $this->input->get('type')): ?>
                                <a href="<?= site_url('equipment') ?>" class="btn btn-default">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                                <?php endif; ?>
                            </form>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="float-right">
                                <button type="button" class="btn btn-info btn-sm mr-1" data-toggle="modal" data-target="#filterModal">
                                    <i class="fas fa-filter"></i> Advanced Filters
                                </button>
                                <?php if ($this->ion_auth->in_group('admin')): ?>
                                <a href="<?= site_url('equipment/export') ?>" class="btn btn-success btn-sm">
                                    <i class="fas fa-file-excel"></i> Export
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (empty($equipment)): ?>
                        <div class="alert alert-info">
                            No equipment found. <?php if ($this->ion_auth->in_group('admin') || $this->ion_auth->in_group('manager')): ?>
                            <a href="<?= site_url('equipment/create') ?>">Add your first equipment</a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th width="60">ID</th>
                                        <th width="80">Image</th>
                                        <th>Name</th>
                                        <th>Type</th>
                                        <th>Serial Number</th>
                                        <th>Status</th>
                                        <th>Last Maintenance</th>
                                        <th width="150">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($equipment as $item): ?>
                                    <tr>
                                        <td><?= $item->id ?></td>
                                        <td>
                                            <?php if (!empty($item->image)): ?>
                                                <img src="<?= base_url($item->image) ?>" alt="<?= $item->name ?>" class="img-thumbnail" width="50">
                                            <?php else: ?>
                                                <img src="<?= base_url('assets/img/no-image.png') ?>" alt="No Image" class="img-thumbnail" width="50">
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $item->name ?></td>
                                        <td><?= $item->type_name ?></td>
                                        <td><?= $item->serial_number ?: 'N/A' ?></td>
                                        <td>
                                            <?php
                                            $status_badges = [
                                                'available' => 'badge-success',
                                                'in_use' => 'badge-primary',
                                                'maintenance' => 'badge-warning',
                                                'retired' => 'badge-danger'
                                            ];
                                            $status_labels = [
                                                'available' => 'Available',
                                                'in_use' => 'In Use',
                                                'maintenance' => 'Maintenance',
                                                'retired' => 'Retired'
                                            ];
                                            $badge_class = isset($status_badges[$item->status]) ? $status_badges[$item->status] : 'badge-secondary';
                                            $status_label = isset($status_labels[$item->status]) ? $status_labels[$item->status] : ucfirst($item->status);
                                            ?>
                                            <span class="badge <?= $badge_class ?>"><?= $status_label ?></span>
                                        </td>
                                        <td>
                                            <?= !empty($item->last_maintenance_date) ? date('M d, Y', strtotime($item->last_maintenance_date)) : 'Never' ?>
                                        </td>
                                        <td>
                                            <a href="<?= site_url('equipment/view/' . $item->id) ?>" class="btn btn-info btn-xs" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <?php if ($this->ion_auth->in_group('admin') || $this->ion_auth->in_group('manager')): ?>
                                            <a href="<?= site_url('equipment/edit/' . $item->id) ?>" class="btn btn-primary btn-xs" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            <button type="button" class="btn btn-danger btn-xs btn-delete" 
                                                    data-toggle="modal" data-target="#deleteModal" 
                                                    data-id="<?= $item->id ?>" 
                                                    data-name="<?= $item->name ?>" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <?php if (isset($pagination) && !empty($pagination)): ?>
                        <div class="mt-3 d-flex justify-content-center">
                            <?= $pagination ?>
                        </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this equipment: <span id="equipment-name" class="font-weight-bold"></span>?
                <p class="text-danger mt-2">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <form id="delete-form" action="" method="post">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Advanced Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1" role="dialog" aria-labelledby="filterModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="filterModalLabel">Advanced Filters</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= site_url('equipment') ?>" method="get">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="filter-purchase-date-from">Purchase Date Range</label>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="date" class="form-control" id="filter-purchase-date-from" name="purchase_date_from" 
                                       placeholder="From" value="<?= $this->input->get('purchase_date_from') ?>">
                            </div>
                            <div class="col-md-6">
                                <input type="date" class="form-control" id="filter-purchase-date-to" name="purchase_date_to" 
                                       placeholder="To" value="<?= $this->input->get('purchase_date_to') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="filter-price-from">Purchase Price Range</label>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="number" class="form-control" id="filter-price-from" name="price_from" 
                                       placeholder="From" step="0.01" min="0" value="<?= $this->input->get('price_from') ?>">
                            </div>
                            <div class="col-md-6">
                                <input type="number" class="form-control" id="filter-price-to" name="price_to" 
                                       placeholder="To" step="0.01" min="0" value="<?= $this->input->get('price_to') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="filter-maintenance-date">Last Maintenance Date</label>
                        <div class="row">
                            <div class="col-md-6">
                                <input type="date" class="form-control" id="filter-maintenance-date-from" name="maintenance_date_from" 
                                       placeholder="From" value="<?= $this->input->get('maintenance_date_from') ?>">
                            </div>
                            <div class="col-md-6">
                                <input type="date" class="form-control" id="filter-maintenance-date-to" name="maintenance_date_to" 
                                       placeholder="To" value="<?= $this->input->get('maintenance_date_to') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="filter-model">Model</label>
                        <input type="text" class="form-control" id="filter-model" name="model" 
                               placeholder="Filter by model" value="<?= $this->input->get('model') ?>">
                    </div>
                    
                    <!-- Hidden fields to preserve basic filters -->
                    <input type="hidden" name="search" value="<?= $this->input->get('search') ?>">
                    <input type="hidden" name="status" value="<?= $this->input->get('status') ?>">
                    <input type="hidden" name="type" value="<?= $this->input->get('type') ?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <a href="<?= site_url('equipment') ?>" class="btn btn-default">Reset All Filters</a>
                    <button type="submit" class="btn btn-primary">Apply Filters</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(function () {
    // Handle delete modal
    $('.btn-delete').on('click', function() {
        var id = $(this).data('id');
        var name = $(this).data('name');
        
        $('#equipment-name').text(name);
        $('#delete-form').attr('action', '<?= site_url('equipment/delete/') ?>' + id);
    });
});
</script> 