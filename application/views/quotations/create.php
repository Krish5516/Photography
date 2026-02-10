<!-- Create Quotation Page -->
<div class="row">
    <div class="col-md-12">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('quotations') ?>">Quotations</a></li>
                <li class="breadcrumb-item active" aria-current="page">Create Quotation</li>
            </ol>
        </nav>

        <!-- Alert Messages -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Form Card -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Create New Quotation</h5>
            </div>
            <div class="card-body">
                <?= form_open('quotations/store', ['id' => 'quotationForm']) ?>
                    <!-- CSRF token -->
                    <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                    <!-- Client Selection -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="client_id" class="form-label">Client<span class="text-danger">*</span></label>
                            <select name="client_id" id="client_id" class="form-select" required>
                                <option value="">Select Client</option>
                                <?php foreach ($clients as $client): ?>
                                    <option value="<?= $client->id ?>"><?= $client->name ?> (<?= $client->email ?>)</option>
                                <?php endforeach; ?>
                            </select>
                            <div class="mt-2">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#quickAddClientModal">
                                    <i class="fas fa-plus-circle"></i> Quick Add Client
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="valid_until" class="form-label">Valid Until<span class="text-danger">*</span></label>
                            <input type="date" name="valid_until" id="valid_until" class="form-control" 
                                   value="<?= date('Y-m-d', strtotime('+30 days')) ?>" required>
                        </div>
                    </div>

                    <!-- Service and Package Selection -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="service_id" class="form-label">Service Type<span class="text-danger">*</span></label>
                            <select name="service_id" id="service_id" class="form-select" required>
                                <option value="">Select Service</option>
                                <?php foreach ($services as $service): ?>
                                    <option value="<?= $service->id ?>" data-rate="<?= $service->rate ?>">
                                        <?= $service->name ?> - $<?= number_format($service->rate, 2) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="package_id" class="form-label">Package (Optional)</label>
                            <select name="package_id" id="package_id" class="form-select">
                                <option value="">Select Package</option>
                                <option value="" disabled>Select a service type first</option>
                            </select>
                        </div>
                    </div>

                    <!-- Event Details -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="event_date" class="form-label">Event Date</label>
                            <input type="date" name="event_date" id="event_date" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label for="duration" class="form-label">Duration (hours)</label>
                            <input type="number" name="duration" id="duration" class="form-control" min="0.5" step="0.5" value="1">
                        </div>
                        <div class="col-md-4">
                            <label for="location" class="form-label">Location</label>
                            <input type="text" name="location" id="location" class="form-control" placeholder="Event location">
                        </div>
                    </div>

                    <!-- Quotation Items -->
                    <h5 class="mt-4 mb-3">Quotation Items</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="items_table">
                            <thead class="table-light">
                                <tr>
                                    <th width="45%">Description</th>
                                    <th width="15%">Quantity</th>
                                    <th width="20%">Unit Price</th>
                                    <th width="20%">Total</th>
                                    <th width="5%"></th>
                                </tr>
                            </thead>
                            <tbody>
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
                                        <input type="number" name="item_total_price[]" class="form-control item-total" value="0.00" readonly>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm delete-row">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5">
                                        <button type="button" class="btn btn-primary btn-sm" id="add_row">
                                            <i class="fas fa-plus"></i> Add Item
                                        </button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Calculations -->
                    <div class="row mt-3">
                        <div class="col-md-6 offset-md-6">
                            <table class="table table-bordered">
                                <tr>
                                    <td><strong>Subtotal:</strong></td>
                                    <td>
                                        <input type="number" name="subtotal" id="subtotal" class="form-control" value="0.00" readonly>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Tax Rate (%):</strong></td>
                                    <td>
                                        <input type="number" name="tax_rate" id="tax_rate" class="form-control" min="0" max="100" step="0.01" value="0">
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Tax Amount:</strong></td>
                                    <td>
                                        <input type="number" name="tax_amount" id="tax_amount" class="form-control" value="0.00" readonly>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Discount:</strong></td>
                                    <td>
                                        <input type="number" name="discount" id="discount" class="form-control" min="0" step="0.01" value="0.00">
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Total Amount:</strong></td>
                                    <td>
                                        <input type="number" name="total_amount" id="total_amount" class="form-control" value="0.00" >
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Notes and Terms -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea name="notes" id="notes" class="form-control" rows="3" placeholder="Add any notes about this quotation"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="terms" class="form-label">Terms & Conditions</label>
                            <textarea name="terms" id="terms" class="form-control" rows="3" placeholder="Terms and conditions that apply to this quotation"><?= $default_terms ?? '' ?></textarea>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="mt-4">
                        <button type="submit" name="status" value="draft" class="btn btn-secondary me-2">
                            <i class="fas fa-save"></i> Save as Draft
                        </button>
                        <button type="submit" name="status" value="sent" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Create and Send
                        </button>
                        <a href="<?= base_url('quotations') ?>" class="btn btn-outline-secondary ms-2">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Add Client Modal -->
<div class="modal fade" id="quickAddClientModal" tabindex="-1" aria-labelledby="quickAddClientModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickAddClientModalLabel">Quick Add Client</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="quickAddClientForm">
                    <div class="mb-3">
                        <label for="quick_name" class="form-label">Name<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="quick_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="quick_email" class="form-label">Email<span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="quick_email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="quick_phone" class="form-label">Phone<span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="quick_phone" name="phone" required>
                    </div>
                    <div class="mb-3">
                        <label for="quick_address" class="form-label">Address</label>
                        <textarea class="form-control" id="quick_address" name="address" rows="2"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <div class="form-group">
                    <label>Name *</label>
                    <input type="text" id="quick_client_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" id="quick_client_email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Phone *</label>
                    <input type="text" id="quick_client_phone" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveQuickClient">Save Client</button>
            </div>
        </div>
    </div>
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
                    <input type="number" name="item_total_price[]" class="form-control item-total" value="0.00" readonly>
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
    
    // Quick Add Client
    $('#saveQuickClient').click(function() {
        var name = $('#quick_client_name').val();
        var email = $('#quick_client_email').val();
        var phone = $('#quick_client_phone').val();
        
        if (!name || !email || !phone) {
            alert('Please fill all required fields.');
            return;
        }
        
        $.ajax({
            url: '<?= site_url('clients/quick_add') ?>',
            type: 'POST',
            data: {
                name: name,
                email: email,
                phone: phone
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Add new option to select and select it
                    var newOption = new Option(name + ' (' + email + ')', response.client_id, true, true);
                    $('#client_id').append(newOption).trigger('change');
                    
                    // Close modal and reset fields
                    $('#quickAddClientModal').modal('hide');
                    $('#quick_client_name, #quick_client_email, #quick_client_phone').val('');
                } else {
                    alert(response.message || 'Failed to add client.');
                }
            },
            error: function() {
                alert('Error occurred while adding client.');
            }
        });
    });
});
</script> 