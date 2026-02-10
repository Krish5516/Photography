<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Add New Expense</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url('expenses') ?>">Expenses</a></li>
                    <li class="breadcrumb-item active">Add New</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Expense Details</h3>
            </div>
            <form action="<?= site_url('expenses/store') ?>" method="post" enctype="multipart/form-data">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="category_id">Expense Category <span class="text-danger">*</span></label>
                                <select name="category_id" id="category_id" class="form-control <?= form_error('category_id') ? 'is-invalid' : '' ?>" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category->id ?>" <?= set_select('category_id', $category->id) ?>>
                                            <?= $category->name ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (form_error('category_id')): ?>
                                    <div class="invalid-feedback"><?= form_error('category_id') ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="form-group">
                                <label for="description">Description <span class="text-danger">*</span></label>
                                <textarea name="description" id="description" class="form-control <?= form_error('description') ? 'is-invalid' : '' ?>" rows="3" required><?= set_value('description') ?></textarea>
                                <?php if (form_error('description')): ?>
                                    <div class="invalid-feedback"><?= form_error('description') ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="form-group">
                                <label for="amount">Amount <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">$</span>
                                    </div>
                                    <input type="number" step="0.01" min="0.01" name="amount" id="amount" class="form-control <?= form_error('amount') ? 'is-invalid' : '' ?>" value="<?= set_value('amount') ?>" required>
                                    <?php if (form_error('amount')): ?>
                                        <div class="invalid-feedback"><?= form_error('amount') ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date">Date <span class="text-danger">*</span></label>
                                <input type="date" name="date" id="date" class="form-control <?= form_error('date') ? 'is-invalid' : '' ?>" value="<?= set_value('date', date('Y-m-d')) ?>" required>
                                <?php if (form_error('date')): ?>
                                    <div class="invalid-feedback"><?= form_error('date') ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="form-group">
                                <label for="payment_method">Payment Method <span class="text-danger">*</span></label>
                                <select name="payment_method" id="payment_method" class="form-control <?= form_error('payment_method') ? 'is-invalid' : '' ?>" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="Cash" <?= set_select('payment_method', 'Cash') ?>>Cash</option>
                                    <option value="Credit Card" <?= set_select('payment_method', 'Credit Card') ?>>Credit Card</option>
                                    <option value="Debit Card" <?= set_select('payment_method', 'Debit Card') ?>>Debit Card</option>
                                    <option value="Bank Transfer" <?= set_select('payment_method', 'Bank Transfer') ?>>Bank Transfer</option>
                                    <option value="Check" <?= set_select('payment_method', 'Check') ?>>Check</option>
                                    <option value="Other" <?= set_select('payment_method', 'Other') ?>>Other</option>
                                </select>
                                <?php if (form_error('payment_method')): ?>
                                    <div class="invalid-feedback"><?= form_error('payment_method') ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="form-group">
                                <label for="receipt_file">Receipt (PDF, JPG, PNG)</label>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" name="receipt_file" class="custom-file-input <?= form_error('receipt_file') ? 'is-invalid' : '' ?>" id="receipt_file" accept=".pdf,.jpg,.jpeg,.png">
                                        <label class="custom-file-label" for="receipt_file">Choose file</label>
                                    </div>
                                </div>
                                <?php if (form_error('receipt_file')): ?>
                                    <div class="text-danger"><?= form_error('receipt_file') ?></div>
                                <?php endif; ?>
                                <small class="text-muted">Max file size: 2MB</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Additional Notes</label>
                        <textarea name="notes" id="notes" class="form-control <?= form_error('notes') ? 'is-invalid' : '' ?>" rows="3"><?= set_value('notes') ?></textarea>
                        <?php if (form_error('notes')): ?>
                            <div class="invalid-feedback"><?= form_error('notes') ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="related_booking_id">Related Booking (Optional)</label>
                        <select name="related_booking_id" id="related_booking_id" class="form-control <?= form_error('related_booking_id') ? 'is-invalid' : '' ?>">
                            <option value="">None</option>
                            <?php foreach ($bookings as $booking): ?>
                                <option value="<?= $booking->id ?>" <?= set_select('related_booking_id', $booking->id) ?>>
                                    #<?= $booking->booking_number ?> - <?= $booking->client_name ?> (<?= date('d M Y', strtotime($booking->event_date)) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if (form_error('related_booking_id')): ?>
                            <div class="invalid-feedback"><?= form_error('related_booking_id') ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Save Expense</button>
                    <a href="<?= site_url('expenses') ?>" class="btn btn-default">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    $(document).ready(function() {
        // Initialize file input with BS custom file input
        bsCustomFileInput.init();
        
        // Initialize select2 for related booking
        $('#related_booking_id').select2({
            placeholder: 'Select a booking',
            width: '100%'
        });
    });
</script> 