<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Begin Page Content -->
<section class="content-header">
    <h1>
        Add Payment
        <small>Booking #<?= $booking->booking_number ?></small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="<?= site_url('dashboard') ?>"><i class="fa fa-dashboard"></i> Dashboard</a></li>
        <li><a href="<?= site_url('bookings') ?>">Bookings</a></li>
        <li><a href="<?= site_url('bookings/view/'.$booking->id) ?>">Booking #<?= $booking->booking_number ?></a></li>
        <li class="active">Add Payment</li>
    </ol>
</section>

<section class="content">
    <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="box box-primary">
        <div class="box-header with-border">
            <h3 class="box-title">Payment Details</h3>
        </div>
        
        <?= form_open('bookings/add_payment/'.$booking->id, ['id' => 'addPaymentForm']) ?>
        <div class="box-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th style="width: 150px;">Booking Number:</th>
                            <td><?= $booking->booking_number ?></td>
                        </tr>
                        <tr>
                            <th>Client:</th>
                            <td><?= $booking->client_name ?></td>
                        </tr>
                        <tr>
                            <th>Total Amount:</th>
                            <td><?= number_format($booking->total_amount, 2) ?></td>
                        </tr>
                        <tr>
                            <th>Amount Paid:</th>
                            <td><?= number_format($booking->amount_paid, 2) ?></td>
                        </tr>
                        <tr>
                            <th>Balance Due:</th>
                            <td><?= number_format($booking->total_amount - $booking->amount_paid, 2) ?></td>
                        </tr>
                        <tr>
                            <th>Payment Status:</th>
                            <td>
                                <?php if($booking->payment_status == 'paid'): ?>
                                    <span class="label label-success">Paid</span>
                                <?php elseif($booking->payment_status == 'partially_paid'): ?>
                                    <span class="label label-warning">Partially Paid</span>
                                <?php else: ?>
                                    <span class="label label-danger">Unpaid</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="amount">Payment Amount*</label>
                        <div class="input-group">
                            <span class="input-group-addon">$</span>
                            <input type="number" step="0.01" class="form-control" id="amount" name="amount" value="<?= number_format($booking->total_amount - $booking->amount_paid, 2) ?>" max="<?= $booking->total_amount - $booking->amount_paid ?>" required>
                        </div>
                        <small class="text-muted">Maximum payable amount: $<?= number_format($booking->total_amount - $booking->amount_paid, 2) ?></small>
                    </div>
                    
                    <div class="form-group">
                        <label for="payment_date">Payment Date*</label>
                        <input type="date" class="form-control" id="payment_date" name="payment_date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="payment_method">Payment Method*</label>
                        <select name="payment_method" id="payment_method" class="form-control" required>
                            <option value="cash">Cash</option>
                            <option value="credit_card">Credit Card</option>
                            <option value="debit_card">Debit Card</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="check">Check</option>
                            <option value="paypal">PayPal</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="transaction_id">Transaction ID</label>
                        <input type="text" class="form-control" id="transaction_id" name="transaction_id" placeholder="Optional transaction reference">
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Optional payment notes"></textarea>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="box-footer">
            <button type="submit" class="btn btn-primary">Save Payment</button>
            <a href="<?= site_url('bookings/view/'.$booking->id) ?>" class="btn btn-default">Cancel</a>
        </div>
        <?= form_close() ?>
    </div>
</section>

<script>
$(function() {
    // Validate amount doesn't exceed balance due
    $('#amount').on('input', function() {
        var amount = parseFloat($(this).val()) || 0;
        var balanceDue = <?= $booking->total_amount - $booking->amount_paid ?>;
        
        if (amount > balanceDue) {
            $(this).val(balanceDue.toFixed(2));
        }
    });
});
</script> 