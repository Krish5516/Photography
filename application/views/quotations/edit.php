<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Quotation</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('quotations') ?>">Quotations</a></li>
                        <li class="breadcrumb-item active">Edit Quotation</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>
            
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                    <?= $this->session->flashdata('success') ?>
                </div>
            <?php endif; ?>
            
            <?php echo validation_errors('<div class="alert alert-danger alert-dismissible"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>', '</div>'); ?>
            
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Quotation #<?= $quotation->quotation_number ?></h3>
                    <div class="card-tools">
                        <span class="badge badge-info">Status: <?= ucfirst($quotation->status) ?></span>
                    </div>
                </div>
                
                <?php echo form_open('quotations/update/' . $quotation->id); ?>
                <div class="card-body">
                    <div class="row">
                        <!-- Client Selection - Read-only if already accepted -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Client *</label>
                                <select name="client_id" id="client_id" class="form-control select2" <?= $quotation->status != 'draft' ? 'disabled' : '' ?> required>
                                    <option value="">Select Client</option>
                                    <?php foreach ($clients as $client): ?>
                                        <option value="<?= $client->id ?>" <?= ($client->id == $quotation->client_id) ? 'selected' : '' ?>>
                                            <?= $client->name ?> (<?= $client->email ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if ($quotation->status != 'draft'): ?>
                                    <input type="hidden" name="client_id" value="<?= $quotation->client_id ?>">
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Valid Until *</label>
                                <div class="input-group date" id="valid_until" data-target-input="nearest">
                                    <input type="text" name="valid_until" class="form-control datetimepicker-input" data-target="#valid_until" value="<?= date('Y-m-d', strtotime($quotation->valid_until)) ?>" required/>
                                    <div class="input-group-append" data-target="#valid_until" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Service Type *</label>
                                <select name="service_id" id="service_id" class="form-control select2" <?= $quotation->status != 'draft' ? 'disabled' : '' ?> required>
                                    <option value="">Select Service</option>
                                    <?php foreach ($services as $service): ?>
                                        <option value="<?= $service->id ?>" data-rate="<?= $service->rate ?>" <?= ($service->id == $quotation->service_id) ? 'selected' : '' ?>>
                                            <?= $service->name ?> - <?= $this->config->item('currency_symbol') . number_format($service->rate, 2) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if ($quotation->status != 'draft'): ?>
                                    <input type="hidden" name="service_id" value="<?= $quotation->service_id ?>">
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Package (Optional)</label>
                                <select name="package_id" id="package_id" class="form-control select2" <?= $quotation->status != 'draft' ? 'disabled' : '' ?>>
                                    <option value="">Select Package</option>
                                    <?php foreach ($packages as $package): ?>
                                        <option value="<?= $package->id ?>" data-price="<?= $package->price ?>" <?= ($package->id == $quotation->package_id) ? 'selected' : '' ?>>
                                            <?= $package->name ?> - <?= $this->config->item('currency_symbol') . number_format($package->price, 2) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if ($quotation->status != 'draft' && $quotation->package_id): ?>
                                    <input type="hidden" name="package_id" value="<?= $quotation->package_id ?>">
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Event Date</label>
                                <div class="input-group date" id="event_date" data-target-input="nearest">
                                    <input type="text" name="event_date" class="form-control datetimepicker-input" data-target="#event_date" value="<?= $quotation->event_date ? date('Y-m-d', strtotime($quotation->event_date)) : '' ?>"/>
                                    <div class="input-group-append" data-target="#event_date" data-toggle="datetimepicker">
                                        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Duration (hours)</label>
                                <input type="number" name="duration" class="form-control" min="0" step="0.5" value="<?= $quotation->duration ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Location</label>
                                <input type="text" name="location" class="form-control" value="<?= $quotation->location ?>" placeholder="Event location">
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    <h4>Quote Items</h4>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered" id="quote_items">
                            <thead>
                                <tr>
                                    <th width="45%">Description</th>
                                    <th width="15%">Quantity</th>
                                    <th width="20%">Unit Price</th>
                                    <th width="20%">Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($quotation_items)): ?>
                                    <?php foreach ($quotation_items as $index => $item): ?>
                                        <tr>
                                            <td>
                                                <input type="text" name="item_description[]" class="form-control" required value="<?= $item->description ?>">
                                            </td>
                                            <td>
                                                <input type="number" name="item_quantity[]" class="form-control item-quantity" min="1" value="<?= $item->quantity ?>" required>
                                            </td>
                                            <td>
                                                <input type="number" name="item_unit_price[]" class="form-control item-price" min="0" step="0.01" value="<?= $item->unit_price ?>" required>
                                            </td>
                                            <td>
                                                <input type="number" name="item_total[]" class="form-control item-total" value="<?= $item->total ?>" readonly>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm delete-row">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td>
                                            <input type="text" name="item_description[]" class="form-control" required>
                                        </td>
                                        <td>
                                            <input type="number" name="item_quantity[]" class="form-control item-quantity" min="1" value="1" required>
                                        </td>
                                        <td>
                                            <input type="number" name="item_unit_price[]" class="form-control item-price" min="0" step="0.01" value="0.00" required>
                                        </td>
                                        <td>
                                            <input type="number" name="item_total[]" class="form-control item-total" value="0.00" readonly>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm delete-row">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5">
                                        <button type="button" class="btn btn-primary btn-sm" id="add_row">
                                            <i class="fas fa-plus"></i> Add Item
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Subtotal:</strong></td>
                                    <td>
                                        <input type="number" name="subtotal" id="subtotal" class="form-control" value="<?= $quotation->subtotal ?>" readonly>
                                    </td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Tax (%):</strong></td>
                                    <td>
                                        <input type="number" name="tax_rate" id="tax_rate" class="form-control" min="0" max="100" step="0.01" value="<?= $quotation->tax_rate ?>">
                                    </td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Tax Amount:</strong></td>
                                    <td>
                                        <input type="number" name="tax_amount" id="tax_amount" class="form-control" value="<?= $quotation->tax_amount ?>" readonly>
                                    </td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Discount (%):</strong></td>
                                    <td>
                                        <input type="number" name="discount_rate" id="discount_rate" class="form-control" min="0" max="100" step="0.01" value="<?= $quotation->discount_rate ?>">
                                    </td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Discount Amount:</strong></td>
                                    <td>
                                        <input type="number" name="discount_amount" id="discount_amount" class="form-control" value="<?= $quotation->discount_amount ?>" readonly>
                                    </td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Total:</strong></td>
                                    <td>
                                        <input type="number" name="total_amount" id="total_amount" class="form-control" value="<?= $quotation->total_amount ?>" readonly>
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="Additional notes or terms"><?= $quotation->notes ?></textarea>
                    </div>
                </div>
                
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Update Quotation</button>
                    <a href="<?= site_url('quotations/view/' . $quotation->id) ?>" class="btn btn-default">Cancel</a>
                    
                    <?php if ($quotation->status == 'draft'): ?>
                    <div class="float-right">
                        <a href="<?= site_url('quotations/send/' . $quotation->id) ?>" class="btn btn-info">
                            <i class="far fa-envelope"></i> Send to Client
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </section>
</div>

<script>
$(function () {
    // Initialize Select2
    $('.select2').select2();
    
    // Initialize date pickers
    $('#valid_until, #event_date').datetimepicker({
        format: 'YYYY-MM-DD'
    });
    
    // Handle service selection to populate rate
    $('#service_id').on('change', function() {
        var selectedOption = $(this).find('option:selected');
        var rate = selectedOption.data('rate') || 0;
        
        // Update the first item's unit price
        if ($('#quote_items tbody tr').length > 0) {
            $('#quote_items tbody tr:first').find('.item-price').val(rate).trigger('change');
            $('#quote_items tbody tr:first').find('input[name="item_description[]"]').val(selectedOption.text());
        }
    });
    
    // Handle package selection
    $('#package_id').on('change', function() {
        var selectedOption = $(this).find('option:selected');
        var price = selectedOption.data('price') || 0;
        
        if (selectedOption.val()) {
            // If there's an existing row, update it
            if ($('#quote_items tbody tr').length > 0) {
                $('#quote_items tbody tr:first').find('.item-price').val(price).trigger('change');
                $('#quote_items tbody tr:first').find('input[name="item_description[]"]').val(selectedOption.text());
            }
        }
    });
    
    // Add row
    $('#add_row').click(function() {
        var newRow = `
            <tr>
                <td>
                    <input type="text" name="item_description[]" class="form-control" required>
                </td>
                <td>
                    <input type="number" name="item_quantity[]" class="form-control item-quantity" min="1" value="1" required>
                </td>
                <td>
                    <input type="number" name="item_unit_price[]" class="form-control item-price" min="0" step="0.01" value="0.00" required>
                </td>
                <td>
                    <input type="number" name="item_total[]" class="form-control item-total" value="0.00" readonly>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm delete-row">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#quote_items tbody').append(newRow);
    });
    
    // Delete row
    $(document).on('click', '.delete-row', function() {
        if ($('#quote_items tbody tr').length > 1) {
            $(this).closest('tr').remove();
            calculateTotals();
        } else {
            alert('Cannot delete the last row.');
        }
    });
    
    // Calculate row total
    $(document).on('change keyup', '.item-quantity, .item-price', function() {
        var row = $(this).closest('tr');
        var quantity = parseFloat(row.find('.item-quantity').val()) || 0;
        var price = parseFloat(row.find('.item-price').val()) || 0;
        var total = quantity * price;
        
        row.find('.item-total').val(total.toFixed(2));
        calculateTotals();
    });
    
    // Calculate all totals
    function calculateTotals() {
        var subtotal = 0;
        
        // Sum all line totals
        $('#quote_items tbody tr').each(function() {
            subtotal += parseFloat($(this).find('.item-total').val()) || 0;
        });
        
        // Update subtotal
        $('#subtotal').val(subtotal.toFixed(2));
        
        // Calculate tax
        var taxRate = parseFloat($('#tax_rate').val()) || 0;
        var taxAmount = subtotal * (taxRate / 100);
        $('#tax_amount').val(taxAmount.toFixed(2));
        
        // Calculate discount
        var discountRate = parseFloat($('#discount_rate').val()) || 0;
        var discountAmount = subtotal * (discountRate / 100);
        $('#discount_amount').val(discountAmount.toFixed(2));
        
        // Calculate total
        var total = subtotal + taxAmount - discountAmount;
        $('#total_amount').val(total.toFixed(2));
    }
    
    // Recalculate when tax or discount changes
    $('#tax_rate, #discount_rate').on('change keyup', function() {
        calculateTotals();
    });
    
    // Initialize calculations
    calculateTotals();
});
</script> 