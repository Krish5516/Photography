<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Invoice</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('invoices') ?>">Invoices</a></li>
                        <li class="breadcrumb-item active">Edit Invoice</li>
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

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Invoice #<?= $invoice->invoice_number ?></h3>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('invoices/edit/' . $invoice->id) ?>" method="post" id="invoice-form">
                        <input type="hidden" name="id" value="<?= $invoice->id ?>">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="client_id">Client <span class="text-danger">*</span></label>
                                    <select name="client_id" id="client_id" class="form-control select2" required>
                                        <option value="">Select Client</option>
                                        <?php foreach ($clients as $client): ?>
                                            <option value="<?= $client->id ?>" <?= ($invoice->client_id == $client->id) ? 'selected' : '' ?>>
                                                <?= $client->name ?> (<?= $client->email ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <?php if (!empty($bookings)): ?>
                                <div class="form-group">
                                    <label for="booking_id">Related Booking</label>
                                    <select name="booking_id" id="booking_id" class="form-control select2">
                                        <option value="">None</option>
                                        <?php foreach ($bookings as $booking): ?>
                                            <option value="<?= $booking->id ?>" <?= ($invoice->booking_id == $booking->id) ? 'selected' : '' ?>>
                                                #<?= sprintf('%06d', $booking->id) ?> - <?= $booking->service_name ?> (<?= date('M d, Y', strtotime($booking->event_date)) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="issue_date">Issue Date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" id="issue_date" name="issue_date" value="<?= date('Y-m-d', strtotime($invoice->issue_date)) ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="due_date">Due Date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" id="due_date" name="due_date" value="<?= date('Y-m-d', strtotime($invoice->due_date)) ?>" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="status">Invoice Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control" required>
                                        <option value="draft" <?= ($invoice->status == 'draft') ? 'selected' : '' ?>>Draft</option>
                                        <option value="unpaid" <?= ($invoice->status == 'unpaid') ? 'selected' : '' ?>>Unpaid</option>
                                        <option value="paid" <?= ($invoice->status == 'paid') ? 'selected' : '' ?>>Paid</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <h4 class="mt-4 mb-3">Invoice Items</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered" id="invoice-items">
                                <thead>
                                    <tr>
                                        <th width="45%">Description</th>
                                        <th width="15%">Quantity</th>
                                        <th width="15%">Unit Price</th>
                                        <th width="15%">Total</th>
                                        <th width="10%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($items)): ?>
                                        <?php foreach ($items as $index => $item): ?>
                                            <tr class="item-row">
                                                <td>
                                                    <input type="text" class="form-control item-description" name="item_description[]" value="<?= htmlspecialchars($item->description) ?>" required>
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control item-quantity" name="item_quantity[]" value="<?= $item->quantity ?>" min="1" required>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" class="form-control item-price" name="item_price[]" value="<?= number_format($item->unit_price, 2, '.', '') ?>" min="0" required>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" class="form-control item-total" name="item_total[]" value="<?= number_format($item->amount, 2, '.', '') ?>" readonly>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-danger btn-sm delete-row"><i class="fas fa-trash"></i></button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr class="item-row">
                                            <td>
                                                <input type="text" class="form-control item-description" name="item_description[]" required>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control item-quantity" name="item_quantity[]" value="1" min="1" required>
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" class="form-control item-price" name="item_price[]" value="0.00" min="0" required>
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" class="form-control item-total" name="item_total[]" value="0.00" readonly>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-danger btn-sm delete-row"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5">
                                            <button type="button" class="btn btn-success btn-sm" id="add-item">
                                                <i class="fas fa-plus"></i> Add Item
                                            </button>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="notes">Notes</label>
                                    <textarea name="notes" id="notes" class="form-control" rows="5" placeholder="Payment terms, conditions, etc."><?= htmlspecialchars($invoice->notes) ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="terms">Terms & Conditions</label>
                                    <textarea name="terms" id="terms" class="form-control" rows="5"><?= htmlspecialchars($invoice->terms) ?></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="form-group row">
                                            <label class="col-sm-6 col-form-label">Subtotal:</label>
                                            <div class="col-sm-6">
                                                <input type="number" step="0.01" class="form-control" id="subtotal" name="subtotal" value="<?= number_format($invoice->subtotal, 2, '.', '') ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-sm-6 col-form-label">Tax Rate (%):</label>
                                            <div class="col-sm-6">
                                                <input type="number" class="form-control" id="tax_rate" name="tax_rate" value="<?= isset($invoice->tax_rate) ? $invoice->tax_rate : 0 ?>" min="0" max="100" step="0.01">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-sm-6 col-form-label">Tax Amount:</label>
                                            <div class="col-sm-6">
                                                <input type="number" step="0.01" class="form-control" id="tax_amount" name="tax_amount" value="<?= number_format($invoice->tax_amount, 2, '.', '') ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-sm-6 col-form-label">Discount Rate (%):</label>
                                            <div class="col-sm-6">
                                                <input type="number" class="form-control" id="discount_rate" name="discount_rate" value="<?= isset($invoice->discount_rate) ? $invoice->discount_rate : 0 ?>" min="0" max="100" step="0.01">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-sm-6 col-form-label">Discount Amount:</label>
                                            <div class="col-sm-6">
                                                <input type="number" step="0.01" class="form-control" id="discount_amount" name="discount_amount" value="<?= number_format($invoice->discount_amount, 2, '.', '') ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-sm-6 col-form-label"><strong>Total Amount:</strong></label>
                                            <div class="col-sm-6">
                                                <input type="number" step="0.01" class="form-control" id="total_amount" name="total_amount" value="<?= number_format($invoice->total_amount, 2, '.', '') ?>" readonly>
                                            </div>
                                        </div>
                                        <?php if ($invoice->paid_amount > 0): ?>
                                        <div class="form-group row">
                                            <label class="col-sm-6 col-form-label">Amount Paid:</label>
                                            <div class="col-sm-6">
                                                <input type="text" class="form-control" value="<?= number_format($invoice->paid_amount, 2, '.', '') ?>" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-sm-6 col-form-label"><strong>Balance Due:</strong></label>
                                            <div class="col-sm-6">
                                                <input type="text" class="form-control" value="<?= number_format($invoice->balance, 2, '.', '') ?>" readonly>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">Update Invoice</button>
                                <a href="<?= base_url('invoices/view/' . $invoice->id) ?>" class="btn btn-secondary">Cancel</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2();
    
    // Client change event - load client's bookings
    $('#client_id').change(function() {
        const clientId = $(this).val();
        if (clientId) {
            // Clear booking dropdown
            $('#booking_id').empty().append('<option value="">None</option>');
            
            // Load bookings via AJAX
            $.ajax({
                url: '<?= base_url('bookings/get_client_bookings') ?>/' + clientId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data.bookings && data.bookings.length > 0) {
                        $.each(data.bookings, function(i, booking) {
                            const option = new Option(
                                '#' + ('000000' + booking.id).slice(-6) + ' - ' + 
                                booking.service_name + ' (' + 
                                new Date(booking.event_date).toLocaleDateString() + ')',
                                booking.id
                            );
                            $('#booking_id').append(option);
                        });
                    }
                }
            });
        }
    });
    
    // Variables
    let itemCount = <?= !empty($items) ? count($items) : 1 ?>;
    
    // Calculate item total
    function calculateItemTotal(row) {
        const quantity = parseFloat($(row).find('.item-quantity').val()) || 0;
        const price = parseFloat($(row).find('.item-price').val()) || 0;
        const total = quantity * price;
        
        $(row).find('.item-total').val(total.toFixed(2));
        calculateInvoiceTotal();
    }
    
    // Calculate invoice total
    function calculateInvoiceTotal() {
        let subtotal = 0;
        
        // Sum up all item totals
        $('.item-total').each(function() {
            subtotal += parseFloat($(this).val()) || 0;
        });
        
        const taxRate = parseFloat($('#tax_rate').val()) || 0;
        const taxAmount = subtotal * (taxRate / 100);
        
        const discountRate = parseFloat($('#discount_rate').val()) || 0;
        const discountAmount = subtotal * (discountRate / 100);
        
        const total = subtotal + taxAmount - discountAmount;
        
        $('#subtotal').val(subtotal.toFixed(2));
        $('#tax_amount').val(taxAmount.toFixed(2));
        $('#discount_amount').val(discountAmount.toFixed(2));
        $('#total_amount').val(total.toFixed(2));
    }
    
    // Add new item row
    $('#add-item').click(function() {
        itemCount++;
        
        const newRow = `
            <tr class="item-row">
                <td>
                    <input type="text" class="form-control item-description" name="item_description[]" required>
                </td>
                <td>
                    <input type="number" class="form-control item-quantity" name="item_quantity[]" value="1" min="1" required>
                </td>
                <td>
                    <input type="number" step="0.01" class="form-control item-price" name="item_price[]" value="0.00" min="0" required>
                </td>
                <td>
                    <input type="number" step="0.01" class="form-control item-total" name="item_total[]" value="0.00" readonly>
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-danger btn-sm delete-row"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        `;
        
        $('#invoice-items tbody').append(newRow);
        calculateItemTotal($('#invoice-items tbody tr:last-child'));
    });
    
    // Delete item row
    $(document).on('click', '.delete-row', function() {
        if ($('#invoice-items tbody tr').length > 1) {
            $(this).closest('tr').remove();
            calculateInvoiceTotal();
        } else {
            alert('At least one item is required.');
        }
    });
    
    // Calculate item total on input change
    $(document).on('input', '.item-quantity, .item-price', function() {
        calculateItemTotal($(this).closest('tr'));
    });
    
    // Recalculate on tax or discount change
    $('#tax_rate, #discount_rate').on('input change', function() {
        calculateInvoiceTotal();
    });
    
    // Form validation
    function validateForm() {
        // Check if there are items
        if ($('#invoice-items tbody tr').length === 0) {
            alert('Please add at least one item.');
            return false;
        }
        
        // Check if subtotal is greater than zero
        const subtotal = parseFloat($('#subtotal').val());
        if (subtotal <= 0) {
            alert('Total amount must be greater than zero.');
            return false;
        }
        
        return true;
    }
    
    // Form validation
    $('#invoice-form').submit(function() {
        if (validateForm()) {
            return true;
        } else {
            return false;
        }
    });
    
    // Initialize calculations
    $('.item-row').each(function() {
        calculateItemTotal(this);
    });
    calculateInvoiceTotal();
});
</script> 