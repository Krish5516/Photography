<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Invoice #<?= $invoice->invoice_number ?></h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('invoices') ?>">Invoices</a></li>
                        <li class="breadcrumb-item active">View</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php $this->load->view('templates/flash_messages'); ?>
            
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <?php
                                $status_badge = '';
                                switch ($invoice->status) {
                                    case 'draft':
                                        $status_badge = '<span class="badge badge-secondary">Draft</span>';
                                        break;
                                    case 'sent':
                                        $status_badge = '<span class="badge badge-info">Sent</span>';
                                        break;
                                    case 'paid':
                                        $status_badge = '<span class="badge badge-success">Paid</span>';
                                        break;
                                    case 'partial':
                                        $status_badge = '<span class="badge badge-warning">Partially Paid</span>';
                                        break;
                                    case 'overdue':
                                        $status_badge = '<span class="badge badge-danger">Overdue</span>';
                                        break;
                                    case 'cancelled':
                                        $status_badge = '<span class="badge badge-danger">Cancelled</span>';
                                        break;
                                    default:
                                        $status_badge = '<span class="badge badge-secondary">Unknown</span>';
                                }
                                ?>
                                Invoice Status: <?= $status_badge ?>
                            </h3>
                            <div class="card-tools">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-cog"></i> Actions
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        <a href="<?= site_url('invoices/edit/' . $invoice->id) ?>" class="dropdown-item">
                                            <i class="fas fa-edit"></i> Edit Invoice
                                        </a>
                                        <a href="<?= site_url('invoices/generate_pdf/' . $invoice->id) ?>" target="_blank" class="dropdown-item">
                                            <i class="fas fa-file-pdf"></i> Download PDF
                                        </a>
                                        <a href="<?= site_url('invoices/print/' . $invoice->id) ?>" target="_blank" class="dropdown-item">
                                            <i class="fas fa-print"></i> Print Invoice
                                        </a>
                                        <?php if ($invoice->status != 'paid' && $invoice->status != 'cancelled'): ?>
                                        <a href="#" class="dropdown-item" data-toggle="modal" data-target="#recordPaymentModal">
                                            <i class="fas fa-money-bill"></i> Record Payment
                                        </a>
                                        <a href="<?= site_url('invoices/send_email/' . $invoice->id) ?>" class="dropdown-item">
                                            <i class="fas fa-envelope"></i> Send to Client
                                        </a>
                                        <?php endif; ?>
                                        <?php if ($invoice->status != 'cancelled'): ?>
                                        <div class="dropdown-divider"></div>
                                        <a href="#" class="dropdown-item text-danger" data-toggle="modal" data-target="#cancelInvoiceModal">
                                            <i class="fas fa-ban"></i> Cancel Invoice
                                        </a>
                                        <?php endif; ?>
                                        <?php if ($this->auth->is_admin()): ?>
                                        <a href="#" class="dropdown-item text-danger" data-toggle="modal" data-target="#deleteInvoiceModal">
                                            <i class="fas fa-trash"></i> Delete Invoice
                                        </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row invoice-info">
                                <div class="col-sm-4 invoice-col">
                                    <h5>From</h5>
                                    <address>
                                        <strong><?= $company_info->company_name ?></strong><br>
                                        <?= nl2br($company_info->address) ?><br>
                                        Phone: <?= $company_info->phone ?><br>
                                        Email: <?= $company_info->email ?>
                                    </address>
                                </div>
                                <div class="col-sm-4 invoice-col">
                                    <h5>To</h5>
                                    <address>
                                        <strong><?= $invoice->client_name ?></strong><br>
                                        <?= !empty($client->address) ? nl2br($client->address) . '<br>' : '' ?>
                                        Phone: <?= $client->phone ?><br>
                                        Email: <?= $client->email ?>
                                    </address>
                                </div>
                                <div class="col-sm-4 invoice-col">
                                    <h5>Invoice Details</h5>
                                    <b>Invoice #:</b> <?= $invoice->invoice_number ?><br>
                                    <?php if (!empty($invoice->booking_id)): ?>
                                    <b>Related Booking:</b> <a href="<?= site_url('bookings/view/' . $invoice->booking_id) ?>">#<?= $booking->booking_number ?></a><br>
                                    <?php endif; ?>
                                    <b>Issue Date:</b> <?= date('M d, Y', strtotime($invoice->issue_date)) ?><br>
                                    <b>Due Date:</b> <?= date('M d, Y', strtotime($invoice->due_date)) ?><br>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12 table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th width="5%">#</th>
                                                <th width="45%">Description</th>
                                                <th width="15%">Quantity</th>
                                                <th width="15%">Unit Price</th>
                                                <th width="20%">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $i = 1; 
                                            if (!empty($invoice_items)):
                                            foreach ($invoice_items as $item): 
                                            ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td><?= $item->description ?></td>
                                                <td><?= $item->quantity ?></td>
                                                <td>$<?= number_format($item->unit_price, 2) ?></td>
                                                <td>$<?= number_format($item->subtotal ?? ($item->quantity * $item->unit_price), 2) ?></td>
                                            </tr>
                                            <?php endforeach; 
                                            else:
                                            ?>
                                            <tr>
                                                <td colspan="5" class="text-center">No items found for this invoice.</td>
                                            </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <?php if (!empty($invoice->notes)): ?>
                                    <div class="card mt-4">
                                        <div class="card-header">
                                            <h3 class="card-title">Notes</h3>
                                        </div>
                                        <div class="card-body">
                                            <?= nl2br($invoice->notes) ?>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($payments)): ?>
                                    <div class="card mt-4">
                                        <div class="card-header">
                                            <h3 class="card-title">Payment History</h3>
                                        </div>
                                        <div class="card-body p-0">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Amount</th>
                                                        <th>Method</th>
                                                        <th>Reference</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($payments as $payment): ?>
                                                    <tr>
                                                        <td><?= date('M d, Y', strtotime($payment->payment_date)) ?></td>
                                                        <td>$<?= number_format($payment->amount, 2) ?></td>
                                                        <td><?= ucfirst($payment->payment_method) ?></td>
                                                        <td><?= $payment->reference_number ?? '-' ?></td>
                                                    </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-6">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <tr>
                                                <th style="width:50%">Subtotal:</th>
                                                <td> &#8377;<?= number_format($invoice->subtotal ?? 0, 2) ?></td>
                                            </tr>
                                            <?php if (isset($invoice->discount_amount) && $invoice->discount_amount > 0): ?>
                                            <tr>
                                                <th>Discount<?= isset($invoice->discount_rate) && $invoice->discount_rate > 0 ? ' (' . number_format($invoice->discount_rate, 2) . '%)' : '' ?>:</th>
                                                <td>&#8377;<?= number_format($invoice->discount_amount, 2) ?></td>
                                            </tr>
                                            <?php endif; ?>
                                            <?php if (isset($invoice->tax_amount) && $invoice->tax_amount > 0): ?>
                                            <tr>
                                                <th>Tax<?= isset($invoice->tax_rate) && $invoice->tax_rate > 0 ? ' (' . number_format($invoice->tax_rate, 2) . '%)' : '' ?>:</th>
                                                <td>&#8377;<?= number_format($invoice->tax_amount, 2) ?></td>
                                            </tr>
                                            <?php endif; ?>
                                            <tr>
                                                <th>Total:</th>
                                                <td>&#8377;<?= number_format($invoice->total_amount ?? 0, 2) ?></td>
                                            </tr>
                                            <?php if (isset($invoice->status) && $invoice->status != 'paid' && !empty($payments)): ?>
                                            <tr>
                                                <th>Amount Paid:</th>
                                                <td>&#8377;<?= number_format($amount_paid ?? 0, 2) ?></td>
                                            </tr>
                                            <tr class="text-danger">
                                                <th>Balance Due:</th>
                                                <td>&#8377;<?= number_format(($invoice->total_amount ?? 0) - ($amount_paid ?? 0), 2) ?></td>
                                            </tr>
                                            <?php endif; ?>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Record Payment Modal -->
<div class="modal fade" id="recordPaymentModal" tabindex="-1" role="dialog" aria-labelledby="recordPaymentModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="recordPaymentModalLabel">Record Payment</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php echo form_open('invoices/record_payment/' . $invoice->id); ?>
            <div class="modal-body">
                <div class="form-group">
                    <label for="payment_date">Payment Date</label>
                    <input type="date" class="form-control" id="payment_date" name="payment_date" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="form-group">
                    <label for="payment_amount">Amount</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">$</span>
                        </div>
                        <input type="number" class="form-control" id="payment_amount" name="amount" step="0.01" min="0.01" max="<?= $invoice->status == 'paid' ? 0 : ($invoice->total - $amount_paid) ?>" required value="<?= $invoice->status == 'paid' ? 0 : ($invoice->total - $amount_paid) ?>">
                    </div>
                    <?php if ($invoice->status != 'paid'): ?>
                    <small class="text-muted">Balance due: $<?= number_format($invoice->total - $amount_paid, 2) ?></small>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="payment_method">Payment Method</label>
                    <select class="form-control" id="payment_method" name="payment_method" required>
                        <option value="cash">Cash</option>
                        <option value="credit_card">Credit Card</option>
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="cheque">Cheque</option>
                        <option value="paypal">PayPal</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="reference_number">Reference Number (Optional)</label>
                    <input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="Transaction ID, Cheque #, etc">
                </div>
                <div class="form-group">
                    <label for="payment_notes">Notes (Optional)</label>
                    <textarea class="form-control" id="payment_notes" name="notes" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Record Payment</button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<!-- Cancel Invoice Modal -->
<div class="modal fade" id="cancelInvoiceModal" tabindex="-1" role="dialog" aria-labelledby="cancelInvoiceModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cancelInvoiceModalLabel">Cancel Invoice</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?= form_open('invoices/cancel/' . $invoice->id) ?>
            <div class="modal-body">
                <p>Are you sure you want to cancel invoice #<?= $invoice->invoice_number ?>?</p>
                <p class="text-danger">This action cannot be undone. The invoice will be marked as cancelled.</p>
                
                <div class="form-group">
                    <label for="cancel_reason">Reason for Cancellation</label>
                    <textarea class="form-control" id="cancel_reason" name="cancel_reason" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-danger">Cancel Invoice</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- Delete Invoice Modal -->
<div class="modal fade" id="deleteInvoiceModal" tabindex="-1" role="dialog" aria-labelledby="deleteInvoiceModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteInvoiceModalLabel">Delete Invoice</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this invoice?</p>
                <p class="text-danger">Warning: This action cannot be undone. The invoice will be permanently deleted.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <a href="<?= site_url('invoices/delete/' . $invoice->id) ?>" class="btn btn-danger">Delete</a>
            </div>
        </div>
    </div>
</div>

<style>
.invoice-details-table td {
    padding: 5px 15px 5px 0;
}
.card-title small a {
    font-weight: normal;
}
</style> 