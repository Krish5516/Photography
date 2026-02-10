<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?= isset($invoice) ? 'Edit Invoice' : 'Create Invoice' ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('invoices') ?>">Invoices</a></li>
                        <li class="breadcrumb-item active"><?= isset($invoice) ? 'Edit Invoice' : 'Create Invoice' ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success">
                    <?= $this->session->flashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= $this->session->flashdata('error') ?>
                </div>
            <?php endif; ?>

            <form id="invoice-form" action="<?= isset($invoice) ? base_url('invoices/update/' . $invoice->id) : base_url('invoices/store') ?>" method="post">
                <div class="row">
                    <!-- Invoice Details Section -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Invoice Details</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="client_id">Client <span class="text-danger">*</span></label>
                                    <select class="form-control select2" id="client_id" name="client_id" required>
                                        <option value="">Select Client</option>
                                        <?php foreach ($clients as $client): ?>
                                            <option value="<?= $client->id ?>" <?= isset($invoice) && $invoice->client_id == $client->id ? 'selected' : '' ?>>
                                                <?= $client->name ?> (<?= $client->email ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <?php if (!empty($bookings)): ?>
                                <div class="form-group">
                                    <label for="booking_id">Related Booking</label>
                                    <select class="form-control select2" id="booking_id" name="booking_id">
                                        <option value="">No Related Booking</option>
                                        <?php foreach ($bookings as $booking): ?>
                                            <option value="<?= $booking->id ?>" <?= isset($invoice) && $invoice->booking_id == $booking->id ? 'selected' : '' ?>>
                                                #BK-<?= sprintf('%06d', $booking->id) ?> - <?= date('M d, Y', strtotime($booking->event_date)) ?> - <?= $booking->service_name ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <?php endif; ?>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="issue_date">Issue Date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" id="issue_date" name="issue_date" 
                                                value="<?= isset($invoice) ? date('Y-m-d', strtotime($invoice->issue_date)) : date('Y-m-d') ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="due_date">Due Date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" id="due_date" name="due_date" 
                                                value="<?= isset($invoice) ? date('Y-m-d', strtotime($invoice->due_date)) : date('Y-m-d', strtotime('+30 days')) ?>" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="status">Status <span class="text-danger">*</span></label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="draft" <?= isset($invoice) && $invoice->status == 'draft' ? 'selected' : '' ?>>Draft</option>
                                        <option value="unpaid" <?= isset($invoice) && $invoice->status == 'unpaid' ? 'selected' : '' ?>>Unpaid</option>
                                        <option value="paid" <?= isset($invoice) && $invoice->status == 'paid' ? 'selected' : '' ?>>Paid</option>
                                        <option value="cancelled" <?= isset($invoice) && $invoice->status == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="notes">Notes</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="4"><?= isset($invoice) ? $invoice->notes : '' ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tax and Discounts Section -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Tax & Discounts</h3>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="tax_rate">Tax Rate (%)</label>
                                    <input type="number" step="0.01" min="0" max="100" class="form-control" id="tax_rate" name="tax_rate" 
                                        value="<?= isset($invoice) ? $invoice->tax_rate : $default_tax_rate ?>">
                                </div>

                                <div class="form-group">
                                    <label for="discount_type">Discount Type</label>
                                    <select class="form-control" id="discount_type" name="discount_type">
                                        <option value="fixed" <?= isset($invoice) && $invoice->discount_type == 'fixed' ? 'selected' : '' ?>>Fixed Amount</option>
                                        <option value="percentage" <?= isset($invoice) && $invoice->discount_type == 'percentage' ? 'selected' : '' ?>>Percentage</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="discount_value">Discount Value</label>
                                    <input type="number" step="0.01" min="0" class="form-control" id="discount_value" name="discount_value" 
                                        value="<?= isset($invoice) ? $invoice->discount_value : 0 ?>">
                                    <small class="form-text text-muted">
                                        Enter percentage (0-100) or fixed amount depending on discount type
                                    </small>
                                </div>
                            </div>
                        </div>

                        <?php if (isset($invoice) && !empty($invoice->amount_paid)): ?>
                        <div class="card mt-3">
                            <div class="card-header bg-info">
                                <h3 class="card-title">Payment Information</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Amount Paid:</strong></p>
                                        <h3><?= number_format($invoice->amount_paid, 2) ?></h3>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Balance:</strong></p>
                                        <h3 class="<?= ($invoice->total_amount - $invoice->amount_paid) > 0 ? 'text-danger' : 'text-success' ?>">
                                            <?= number_format($invoice->total_amount - $invoice->amount_paid, 2) ?>
                                        </h3>
                                    </div>
                                </div>
                                <div class="alert alert-info mt-3 mb-0">
                                    <i class="fas fa-info-circle"></i> Payments can be managed on the invoice view page after saving.
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Invoice Items Section -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h3 class="card-title">Invoice Items</h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-primary btn-sm" id="add-item">
                                <i class="fas fa-plus"></i> Add Item
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="items-table">
                                <thead>
                                    <tr>
                                        <th style="width: 35%">Item Name</th>
                                        <th style="width: 35%">Description</th>
                                        <th style="width: 10%">Quantity</th>
                                        <th style="width: 10%">Unit Price</th>
                                        <th style="width: 10%">Total</th>
                                        <th style="width: 5%">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if (isset($invoice_items) && !empty($invoice_items)):
                                        foreach ($invoice_items as $index => $item):
                                    ?>
                                    <tr class="item-row">
                                        <td>
                                            <input type="hidden" name="item_id[]" value="<?= $item->id ?>">
                                            <input type="text" class="form-control" name="item_name[]" value="<?= $item->name ?>" required>
                                        </td>
                                        <td>
                                            <textarea class="form-control" name="item_description[]" rows="1"><?= $item->description ?></textarea>
                                        </td>
                                        <td>
                                            <input type="number" step="1" min="1" class="form-control item-quantity" name="item_quantity[]" value="<?= $item->quantity ?>" required>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" min="0" class="form-control item-price" name="item_price[]" value="<?= $item->unit_price ?>" required>
                                        </td>
                                        <td>
                                            <span class="item-total"><?= number_format($item->quantity * $item->unit_price, 2) ?></span>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-item">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php 
                                        endforeach;
                                    else:
                                    ?>
                                    <tr class="item-row">
                                        <td>
                                            <input type="hidden" name="item_id[]" value="">
                                            <input type="text" class="form-control" name="item_name[]" required>
                                        </td>
                                        <td>
                                            <textarea class="form-control" name="item_description[]" rows="1"></textarea>
                                        </td>
                                        <td>
                                            <input type="number" step="1" min="1" class="form-control item-quantity" name="item_quantity[]" value="1" required>
                                        </td>
                                        <td>
                                            <input type="number" step="0.01" min="0" class="form-control item-price" name="item_price[]" value="0.00" required>
                                        </td>
                                        <td>
                                            <span class="item-total">0.00</span>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-danger btn-sm remove-item">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4" class="text-right"><strong>Subtotal:</strong></td>
                                        <td colspan="2"><span id="subtotal">0.00</span></td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-right"><strong>Tax:</strong></td>
                                        <td colspan="2"><span id="tax-amount">0.00</span></td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-right"><strong>Discount:</strong></td>
                                        <td colspan="2"><span id="discount-amount">0.00</span></td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-right"><strong>Total:</strong></td>
                                        <td colspan="2"><strong><span id="grand-total">0.00</span></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row mt-3 mb-5">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> <?= isset($invoice) ? 'Update' : 'Create' ?> Invoice
                        </button>
                        <a href="<?= base_url('invoices') ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(function() {
    // Initialize Select2
    $('.select2').select2({
        width: '100%'
    });
    
    // Template for new item row
    function getItemRowTemplate() {
        return `<tr class="item-row">
            <td>
                <input type="hidden" name="item_id[]" value="">
                <input type="text" class="form-control" name="item_name[]" required>
            </td>
            <td>
                <textarea class="form-control" name="item_description[]" rows="1"></textarea>
            </td>
            <td>
                <input type="number" step="1" min="1" class="form-control item-quantity" name="item_quantity[]" value="1" required>
            </td>
            <td>
                <input type="number" step="0.01" min="0" class="form-control item-price" name="item_price[]" value="0.00" required>
            </td>
            <td>
                <span class="item-total">0.00</span>
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-item">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>`;
    }
    
    // Add new item row
    $('#add-item').on('click', function() {
        $('#items-table tbody').append(getItemRowTemplate());
        calculateTotals();
    });
    
    // Remove item row
    $(document).on('click', '.remove-item', function() {
        if ($('.item-row').length > 1) {
            $(this).closest('tr').remove();
            calculateTotals();
        } else {
            alert('Invoice must have at least one item');
        }
    });
    
    // Calculate row total when quantity or price changes
    $(document).on('input', '.item-quantity, .item-price', function() {
        calculateRowTotal($(this).closest('tr'));
        calculateTotals();
    });
    
    // Calculate discount when type or value changes
    $('#discount_type, #discount_value, #tax_rate').on('input', function() {
        calculateTotals();
    });
    
    // Calculate row total
    function calculateRowTotal(row) {
        var quantity = parseFloat(row.find('.item-quantity').val()) || 0;
        var price = parseFloat(row.find('.item-price').val()) || 0;
        var total = quantity * price;
        row.find('.item-total').text(total.toFixed(2));
        return total;
    }
    
    // Calculate all totals
    function calculateTotals() {
        // Calculate subtotal
        var subtotal = 0;
        $('.item-row').each(function() {
            subtotal += calculateRowTotal($(this));
        });
        
        // Calculate tax
        var taxRate = parseFloat($('#tax_rate').val()) || 0;
        var taxAmount = subtotal * (taxRate / 100);
        
        // Calculate discount
        var discountType = $('#discount_type').val();
        var discountValue = parseFloat($('#discount_value').val()) || 0;
        var discountAmount = 0;
        
        if (discountType === 'percentage') {
            discountAmount = subtotal * (discountValue / 100);
        } else { // fixed
            discountAmount = discountValue;
        }
        
        // Calculate grand total
        var grandTotal = subtotal + taxAmount - discountAmount;
        
        // Update display
        $('#subtotal').text(subtotal.toFixed(2));
        $('#tax-amount').text(taxAmount.toFixed(2));
        $('#discount-amount').text(discountAmount.toFixed(2));
        $('#grand-total').text(grandTotal.toFixed(2));
    }
    
    // Initial calculation
    calculateTotals();
    
    // Populate from booking if selected
    $('#booking_id').on('change', function() {
        var bookingId = $(this).val();
        if (bookingId) {
            $.ajax({
                url: base_url + 'bookings/get_booking_details/' + bookingId,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Clear existing items
                        if (confirm('Do you want to populate invoice items from this booking?')) {
                            $('#items-table tbody').empty();
                            
                            // Add service as an item
                            var serviceRow = getItemRowTemplate();
                            var $serviceRow = $(serviceRow);
                            $serviceRow.find('input[name="item_name[]"]').val(response.data.service_name);
                            $serviceRow.find('textarea[name="item_description[]"]').val('Photography service: ' + response.data.service_name);
                            $serviceRow.find('input[name="item_price[]"]').val(response.data.total_amount);
                            $('#items-table tbody').append($serviceRow);
                            
                            // Add additional items if any
                            if (response.data.extras && response.data.extras.length > 0) {
                                response.data.extras.forEach(function(extra) {
                                    var extraRow = getItemRowTemplate();
                                    var $extraRow = $(extraRow);
                                    $extraRow.find('input[name="item_name[]"]').val(extra.name);
                                    $extraRow.find('textarea[name="item_description[]"]').val(extra.description);
                                    $extraRow.find('input[name="item_price[]"]').val(extra.price);
                                    $('#items-table tbody').append($extraRow);
                                });
                            }
                            
                            calculateTotals();
                        }
                    }
                }
            });
        }
    });
});
</script> 