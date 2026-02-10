<!-- Begin Page Content -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><?= $title ?></h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url('bookings') ?>">Bookings</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url('bookings/view/' . $booking->id) ?>">Booking #<?= $booking->booking_number ?></a></li>
                    <li class="breadcrumb-item active">Add Payment</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Add Payment for Booking #<?= $booking->booking_number ?></h3>
            </div>
            <div class="card-body">
                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        <?= $this->session->flashdata('error') ?>
                    </div>
                <?php endif; ?>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-header">
                                <h5 class="card-title">Booking Summary</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr>
                                        <th>Client:</th>
                                        <td><?= $booking->client_name ?></td>
                                    </tr>
                                    <tr>
                                        <th>Service:</th>
                                        <td><?= $booking->service_name ?></td>
                                    </tr>
                                    <tr>
                                        <th>Event Date:</th>
                                        <td><?= date('d M Y', strtotime($booking->event_date)) ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-header">
                                <h5 class="card-title">Payment Information</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr>
                                        <th>Total Amount:</th>
                                        <td><?= number_format($booking->total_amount, 2) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Paid Amount:</th>
                                        <td><?= number_format($booking->paid_amount, 2) ?></td>
                                    </tr>
                                    <tr>
                                        <th>Balance Due:</th>
                                        <td><strong><?= number_format($booking->total_amount - $booking->paid_amount, 2) ?></strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <?php echo form_open('bookings/save_payment/' . $booking->id, ['id' => 'payment-form']); ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="amount">Payment Amount</label>
                                <input type="number" class="form-control" id="amount" name="amount" min="0.01" step="0.01" max="<?= $booking->total_amount - $booking->paid_amount ?>" required>
                                <small class="form-text text-muted">Maximum allowed: <?= number_format($booking->total_amount - $booking->paid_amount, 2) ?></small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_date">Payment Date</label>
                                <input type="date" class="form-control" id="payment_date" name="payment_date" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_method">Payment Method</label>
                                <select name="payment_method" id="payment_method" class="form-control" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="cash">Cash</option>
                                    <option value="credit_card">Credit Card</option>
                                    <option value="debit_card">Debit Card</option>
                                    <option value="bank_transfer">Bank Transfer</option>
                                    <option value="online_payment">Online Payment</option>
                                    <option value="check">Check</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="transaction_id">Transaction ID / Reference</label>
                                <input type="text" class="form-control" id="transaction_id" name="transaction_id">
                                <small class="form-text text-muted">Optional: Enter check number, transaction ID, or other reference</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="send_receipt" name="send_receipt" value="1">
                            <label class="custom-control-label" for="send_receipt">Send Payment Receipt to Client</label>
                        </div>
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary">Add Payment</button>
                        <a href="<?= site_url('bookings/view/' . $booking->id) ?>" class="btn btn-default">Cancel</a>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Set max payment amount to balance due
    var maxPayment = <?= $booking->total_amount - $booking->paid_amount ?>;
    $('#amount').attr('max', maxPayment);
    
    // Validate payment amount on form submit
    $('#payment-form').submit(function(e) {
        var amount = parseFloat($('#amount').val()) || 0;
        if (amount <= 0) {
            e.preventDefault();
            alert('Payment amount must be greater than zero.');
            return false;
        }
        
        if (amount > maxPayment) {
            e.preventDefault();
            alert('Payment amount cannot exceed the balance due of ' + maxPayment.toFixed(2));
            return false;
        }
    });
});
</script> 