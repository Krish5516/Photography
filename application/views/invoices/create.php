<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Create New Invoice</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('invoices') ?>">Invoices</a></li>
                        <li class="breadcrumb-item active">Create Invoice</li>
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

            <?php if (validation_errors()): ?>
                <div class="alert alert-danger">
                    <?= validation_errors() ?>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Invoice Details</h3>
                        </div>
                        <form action="<?= base_url('invoices/create') ?>" method="post" id="invoiceForm">
                            <!-- CSRF token -->
                            <?php echo form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                            
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="client_id">Client <span class="text-danger">*</span></label>
                                            <select name="client_id" id="client_id" class="form-control select2" required>
                                                <option value="">Select Client</option>
                                                <?php foreach ($clients as $client): ?>
                                                    <option value="<?= $client->id ?>" <?= set_select('client_id', $client->id) ?>>
                                                        <?= $client->name ?> (<?= $client->email ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#quickAddClientModal">
                                                    <i class="fas fa-plus"></i> Add New Client
                                                </button>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="booking_id">Related Booking</label>
                                            <select name="booking_id" id="booking_id" class="form-control select2">
                                                <option value="">None (Direct Invoice)</option>
                                                <!-- Bookings will be loaded via AJAX based on client selection -->
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="issue_date">Issue Date <span class="text-danger">*</span></label>
                                                    <input type="date" name="issue_date" id="issue_date" class="form-control" 
                                                           value="<?= set_value('issue_date', date('Y-m-d')) ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="due_date">Due Date <span class="text-danger">*</span></label>
                                                    <input type="date" name="due_date" id="due_date" class="form-control" 
                                                           value="<?= set_value('due_date', date('Y-m-d', strtotime('+15 days'))) ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="status">Invoice Status</label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="draft" <?= set_select('status', 'draft', true) ?>>Draft</option>
                                                <option value="pending" <?= set_select('status', 'pending') ?>>Pending</option>
                                                <option value="paid" <?= set_select('status', 'paid') ?>>Paid</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-12">
                                        <label>Invoice Items <span class="text-danger">*</span></label>
                                        <div class="table-responsive">
                                            <table class="table table-bordered" id="invoice-items">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 40%">Description</th>
                                                        <th style="width: 15%">Quantity</th>
                                                        <th style="width: 20%">Unit Price</th>
                                                        <th style="width: 20%">Total</th>
                                                        <th style="width: 5%"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr id="item-row-1">
                                                        <td>
                                                            <input type="text" name="items[0][description]" class="form-control item-description" 
                                                                   placeholder="Item description" required>
                                                        </td>
                                                        <td>
                                                            <input type="number" name="items[0][quantity]" class="form-control item-quantity" 
                                                                   min="1" step="0.01" value="1" required>
                                                        </td>
                                                        <td>
                                                            <input type="number" name="items[0][unit_price]" class="form-control item-price" 
                                                                   min="0" step="0.01" value="0.00" required>
                                                        </td>
                                                        <td>
                                                            <input type="number" name="items[0][total]" class="form-control item-total" 
                                                                   value="0.00" readonly>
                                                        </td>
                                                        <td>
                                                            <button type="button" class="btn btn-sm btn-danger delete-row" disabled>
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td colspan="5">
                                                            <button type="button" class="btn btn-sm btn-success" id="add-row">
                                                                <i class="fas fa-plus"></i> Add Item
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="notes">Notes</label>
                                            <textarea name="notes" id="notes" class="form-control" rows="4"><?= set_value('notes') ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <tbody>
                                                    <tr>
                                                        <th style="width:50%">Subtotal:</th>
                                                        <td>
                                                            <input type="number" name="subtotal" id="subtotal" class="form-control" >
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>
                                                            Tax
                                                            <div class="input-group" style="width: 120px">
                                                                <input type="number" name="tax_rate" id="tax_rate" class="form-control" 
                                                                       min="0" step="0.01" value="<?= set_value('tax_rate', 0) ?>">
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text">%</span>
                                                                </div>
                                                            </div>
                                                        </th>
                                                        <td>
                                                            <input type="number" name="tax_amount" id="tax_amount" class="form-control" 
                                                                   min="0" step="0.01" value="<?= set_value('tax_amount', 0) ?>">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>
                                                            Discount
                                                            <select name="discount_type" id="discount_type" class="form-control" style="width: 120px">
                                                                <option value="fixed" <?= set_select('discount_type', 'fixed', true) ?>>Fixed</option>
                                                                <option value="percentage" <?= set_select('discount_type', 'percentage') ?>>Percentage</option>
                                                            </select>
                                                        </th>
                                                        <td>
                                                            <input type="number" name="discount_value" id="discount_value" class="form-control" 
                                                                   min="0" step="0.01" value="<?= set_value('discount_value', 0) ?>">
                                                            <input type="hidden" name="discount_amount" id="discount_amount" value="0">
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>Total:</th>
                                                        <td>
                                                            <input type="number" name="total_amount" id="total_amount" class="form-control" >
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Create Invoice</button>
                                <a href="<?= base_url('invoices') ?>" class="btn btn-default">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Add Client Modal -->
<div class="modal fade" id="quickAddClientModal" tabindex="-1" role="dialog" aria-labelledby="quickAddClientModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickAddClientModalLabel">Add New Client</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="quickAddClientForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="phone" name="phone" required>
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Client</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialize Select2 components if available
    if ($.fn.select2) {
        $('.select2').select2();
    }
    
    // Row counter for invoice items
    let rowCount = 1;
    
    // Function to calculate item total
    function calculateItemTotal(row) {
        let quantity = parseFloat($(row).find('.item-quantity').val()) || 0;
        let price = parseFloat($(row).find('.item-price').val()) || 0;
        let total = quantity * price;
        $(row).find('.item-total').val(total.toFixed(2));
        calculateInvoiceTotal();
    }
    
    // Function to calculate invoice totals
    function calculateInvoiceTotal() {
        let subtotal = 0;
        
        // Calculate subtotal from all items
        $('#invoice-items tbody tr').each(function() {
            subtotal += parseFloat($(this).find('.item-total').val()) || 0;
        });
        
        // Set subtotal
        $('#subtotal').val(subtotal.toFixed(2));
        
        // Calculate tax
        let taxRate = parseFloat($('#tax_rate').val()) || 0;
        let taxAmount = (subtotal * taxRate / 100);
        $('#tax_amount').val(taxAmount.toFixed(2));
        
        // Calculate discount
        let discountType = $('#discount_type').val();
        let discountValue = parseFloat($('#discount_value').val()) || 0;
        let discountAmount = 0;
        
        if (discountType === 'percentage') {
            discountAmount = subtotal * (discountValue / 100);
        } else {
            discountAmount = discountValue;
        }
        
        $('#discount_amount').val(discountAmount.toFixed(2));
        
        // Calculate total
        let total = subtotal + taxAmount - discountAmount;
        if (total < 0) total = 0; // Ensure total is not negative
        $('#total_amount').val(total.toFixed(2));
    }
    
    // Add row button click handler
    $('#add-row').click(function() {
        rowCount++;
        let newRow = `
            <tr id="item-row-${rowCount}">
                <td>
                    <input type="text" name="items[${rowCount-1}][description]" class="form-control item-description" 
                           placeholder="Item description" required>
                </td>
                <td>
                    <input type="number" name="items[${rowCount-1}][quantity]" class="form-control item-quantity" 
                           min="1" step="0.01" value="1" required>
                </td>
                <td>
                    <input type="number" name="items[${rowCount-1}][unit_price]" class="form-control item-price" 
                           min="0" step="0.01" value="0.00" required>
                </td>
                <td>
                    <input type="number" name="items[${rowCount-1}][total]" class="form-control item-total" 
                           value="0.00" readonly>
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger delete-row">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#invoice-items tbody').append(newRow);
        
        // Enable all delete buttons if we have more than one row
        if (rowCount > 1) {
            $('.delete-row').prop('disabled', false);
        }
    });
    
    // Delete row button click handler (delegated event for dynamic content)
    $('#invoice-items').on('click', '.delete-row', function() {
        if (rowCount > 1) {
            $(this).closest('tr').remove();
            rowCount--;
            calculateInvoiceTotal();
            
            // Disable delete button if only one row remains
            if (rowCount === 1) {
                $('.delete-row').prop('disabled', true);
            }
        }
    });
    
    // Item quantity and price change handlers (delegated events)
    $('#invoice-items').on('input', '.item-quantity, .item-price', function() {
        calculateItemTotal($(this).closest('tr'));
    });
    
    // Tax rate change handler
    $('#tax_rate').on('input', function() {
        let taxRate = parseFloat($(this).val()) || 0;
        let subtotal = parseFloat($('#subtotal').val()) || 0;
        let taxAmount = (subtotal * taxRate / 100);
        $('#tax_amount').val(taxAmount.toFixed(2));
        calculateInvoiceTotal();
    });
    
    // Tax amount direct change handler
    $('#tax_amount').on('input', function() {
        calculateInvoiceTotal();
    });
    
    // Discount type change handler
    $('#discount_type').change(function() {
        calculateInvoiceTotal();
    });
    
    // Discount value change handler
    $('#discount_value').on('input', function() {
        calculateInvoiceTotal();
    });
    
    // Client selection change handler - load related bookings
    $('#client_id').change(function() {
        let clientId = $(this).val();
        if (clientId) {
            $.ajax({
                url: '<?= base_url('bookings/get_client_bookings') ?>/' + clientId,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    let options = '<option value="">None (Direct Invoice)</option>';
                    if (response.bookings && response.bookings.length > 0) {
                        $.each(response.bookings, function(index, booking) {
                            options += `<option value="${booking.id}">#${booking.booking_number} - ${booking.event_date} (${booking.service_name})</option>`;
                        });
                    }
                    $('#booking_id').html(options);
                },
                error: function() {
                    console.error('Failed to load bookings');
                }
            });
        } else {
            $('#booking_id').html('<option value="">None (Direct Invoice)</option>');
        }
    });
    
    // Booking selection change handler - populate invoice items based on booking
    $('#booking_id').change(function() {
        let bookingId = $(this).val();
        if (bookingId) {
            $.ajax({
                url: '<?= base_url('bookings/get_booking_details') ?>/' + bookingId,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.booking) {
                        // Clear existing items and add booking service as the first item
                        $('#invoice-items tbody').html('');
                        
                        let description = 'Photography Service';
                        if (response.booking.service_name) {
                            description += ' - ' + response.booking.service_name;
                        }
                        if (response.booking.package_name) {
                            description += ' (' + response.booking.package_name + ')';
                        }
                        
                        let newRow = `
                            <tr id="item-row-1">
                                <td>
                                    <input type="text" name="items[0][description]" class="form-control item-description" 
                                           value="${description}" required>
                                </td>
                                <td>
                                    <input type="number" name="items[0][quantity]" class="form-control item-quantity" 
                                           min="1" step="0.01" value="1" required>
                                </td>
                                <td>
                                    <input type="number" name="items[0][unit_price]" class="form-control item-price" 
                                           min="0" step="0.01" value="${response.booking.total_amount}" required>
                                </td>
                                <td>
                                    <input type="number" name="items[0][total]" class="form-control item-total" 
                                           value="${response.booking.total_amount}" readonly>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-danger delete-row" disabled>
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                        $('#invoice-items tbody').append(newRow);
                        rowCount = 1;
                        calculateInvoiceTotal();
                    }
                },
                error: function() {
                    console.error('Failed to load booking details');
                }
            });
        }
    });
    
    // Quick add client form submission
    $('#quickAddClientForm').submit(function(e) {
        e.preventDefault();
        
        $.ajax({
            url: '<?= base_url('bookings/quick_add_client') ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Add the new client to the select dropdown
                    let newOption = new Option(response.client.name + ' (' + response.client.email + ')', response.client.id, true, true);
                    $('#client_id').append(newOption).trigger('change');
                    
                    // Close the modal and reset the form
                    $('#quickAddClientModal').modal('hide');
                    $('#quickAddClientForm')[0].reset();
                    
                    // Show success message
                    alert('Client added successfully');
                } else {
                    alert(response.message || 'Failed to add client');
                }
            },
            error: function() {
                alert('Error occurred while adding client');
            }
        });
    });
    
    // Initialize calculations
    calculateItemTotal($('#item-row-1'));
});
</script> 