<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Add New Equipment</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('equipment') ?>">Equipment</a></li>
                        <li class="breadcrumb-item active">Add New</li>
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
                    <h3 class="card-title">Equipment Information</h3>
                </div>
                
                <?php echo form_open_multipart('equipment/store', ['id' => 'equipment-form']); ?>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Equipment Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?= set_value('name') ?>" required>
                                <?php echo form_error('name', '<div class="text-danger">', '</div>'); ?>
                            </div>
                            
                            <div class="form-group">
                                <label for="equipment_type_id">Equipment Type <span class="text-danger">*</span></label>
                                <select class="form-control select2" id="equipment_type_id" name="equipment_type_id" required>
                                    <option value="">Select Type</option>
                                    <?php foreach ($equipment_types as $type) : ?>
                                        <option value="<?= $type->id ?>" <?= set_select('equipment_type_id', $type->id) ?>>
                                            <?= $type->name ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php echo form_error('equipment_type_id', '<div class="text-danger">', '</div>'); ?>
                                
                                <?php if ($this->ion_auth->in_group('admin') || $this->ion_auth->in_group('manager')): ?>
                                <div class="mt-2">
                                    <a href="#" data-toggle="modal" data-target="#addTypeModal">
                                        <i class="fas fa-plus-circle"></i> Add New Type
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="form-group">
                                <label for="serial_number">Serial Number</label>
                                <input type="text" class="form-control" id="serial_number" name="serial_number" 
                                       value="<?= set_value('serial_number') ?>">
                                <?php echo form_error('serial_number', '<div class="text-danger">', '</div>'); ?>
                            </div>
                            
                            <div class="form-group">
                                <label for="model">Model</label>
                                <input type="text" class="form-control" id="model" name="model" 
                                       value="<?= set_value('model') ?>">
                                <?php echo form_error('model', '<div class="text-danger">', '</div>'); ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="status">Status <span class="text-danger">*</span></label>
                                <select class="form-control" id="status" name="status" required>
                                    <option value="available" <?= set_select('status', 'available', true) ?>>Available</option>
                                    <option value="in_use" <?= set_select('status', 'in_use') ?>>In Use</option>
                                    <option value="maintenance" <?= set_select('status', 'maintenance') ?>>Under Maintenance</option>
                                    <option value="retired" <?= set_select('status', 'retired') ?>>Retired</option>
                                </select>
                                <?php echo form_error('status', '<div class="text-danger">', '</div>'); ?>
                            </div>
                            
                            <div class="form-group">
                                <label for="purchase_date">Purchase Date</label>
                                <input type="date" class="form-control" id="purchase_date" name="purchase_date" 
                                       value="<?= set_value('purchase_date') ?>">
                                <?php echo form_error('purchase_date', '<div class="text-danger">', '</div>'); ?>
                            </div>
                            
                            <div class="form-group">
                                <label for="purchase_price">Purchase Price</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">$</span>
                                    </div>
                                    <input type="number" class="form-control" id="purchase_price" name="purchase_price" 
                                           step="0.01" min="0" value="<?= set_value('purchase_price') ?>">
                                </div>
                                <?php echo form_error('purchase_price', '<div class="text-danger">', '</div>'); ?>
                            </div>
                            
                            <div class="form-group">
                                <label for="image">Equipment Image</label>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="image" name="image" accept="image/*">
                                        <label class="custom-file-label" for="image">Choose file</label>
                                    </div>
                                </div>
                                <small class="text-muted">Upload a clear image of the equipment. Max 2MB. Supported formats: JPG, PNG.</small>
                                <?php if(isset($error)) echo $error; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="4"><?= set_value('notes') ?></textarea>
                        <?php echo form_error('notes', '<div class="text-danger">', '</div>'); ?>
                    </div>
                </div>
                
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Save Equipment</button>
                    <a href="<?= site_url('equipment') ?>" class="btn btn-default">Cancel</a>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </section>
</div>

<!-- Add Equipment Type Modal -->
<div class="modal fade" id="addTypeModal" tabindex="-1" role="dialog" aria-labelledby="addTypeModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addTypeModalLabel">Add New Equipment Type</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php echo form_open('equipment_types/store', ['id' => 'add-type-form']); ?>
            <div class="modal-body">
                <div class="form-group">
                    <label for="type_name">Type Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="type_name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="type_description">Description</label>
                    <textarea class="form-control" id="type_description" name="description" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Type</button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<script>
$(function () {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap4'
    });
    
    // Initialize bs-custom-file-input for the file upload field
    bsCustomFileInput.init();
    
    // Handle dynamic addition of equipment type
    $('#add-type-form').on('submit', function(e) {
        e.preventDefault();
        
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    // Add the new option to the select field
                    $('#equipment_type_id').append(new Option(response.type.name, response.type.id, true, true));
                    
                    // Close the modal
                    $('#addTypeModal').modal('hide');
                    
                    // Show success message
                    toastr.success(response.message);
                    
                    // Reset the form
                    $('#add-type-form')[0].reset();
                } else {
                    // Show error message
                    toastr.error(response.message);
                }
            },
            error: function() {
                toastr.error('An error occurred. Please try again.');
            }
        });
    });
});
</script> 