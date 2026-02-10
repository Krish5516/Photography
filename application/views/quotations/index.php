<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Content Header -->
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Quotations</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Quotations</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <!-- Flash messages -->
        <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <?php endif; ?>
        
        <?php if($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('error') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <?php endif; ?>
        
        <!-- Quotations List -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">All Quotations</h3>
                <div class="card-tools">
                    <a href="<?= site_url('quotations/create') ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Create New Quotation
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter buttons -->
                <!-- <div class="mb-3">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-default filter-btn active" data-filter="all">All</button>
                        <button type="button" class="btn btn-default filter-btn" data-filter="pending">Pending</button>
                        <button type="button" class="btn btn-default filter-btn" data-filter="accepted">Accepted</button>
                        <button type="button" class="btn btn-default filter-btn" data-filter="rejected">Rejected</button>
                        <button type="button" class="btn btn-default filter-btn" data-filter="expired">Expired</button>
                    </div>
                </div> -->
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="quotations-table">
                        <thead>
                            <tr>
                                <th>Quotation #</th>
                                <th>Client</th>
                                <th>Issue Date</th>
                                <th>Valid Until</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($quotations as $quotation): ?>
                            <tr class="quotation-row <?= $quotation->status ?>">
                                <td><?= $quotation->quotation_number ?></td>
                                <td>
                                    <a href="<?= site_url('clients/view/' . $quotation->client_id) ?>" data-toggle="tooltip" title="View Client">
                                        <?= $quotation->client_name ?>
                                    </a>
                                </td>
                                <td><?= date('d M Y', strtotime($quotation->issue_date)) ?></td>
                                <td><?= date('d M Y', strtotime($quotation->valid_until)) ?></td>
                                <td><?= number_format($quotation->total_amount, 2) ?></td>
                                <td>
                                    <?php if($quotation->status == 'pending'): ?>
                                        <span class="badge badge-warning">Pending</span>
                                    <?php elseif($quotation->status == 'accepted'): ?>
                                        <span class="badge badge-success">Accepted</span>
                                    <?php elseif($quotation->status == 'rejected'): ?>
                                        <span class="badge badge-danger">Rejected</span>
                                    <?php elseif($quotation->status == 'expired'): ?>
                                        <span class="badge badge-secondary">Expired</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="<?= site_url('quotations/view/' . $quotation->id) ?>" class="btn btn-info btn-sm" data-toggle="tooltip" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= site_url('quotations/edit/' . $quotation->id) ?>" class="btn btn-primary btn-sm" data-toggle="tooltip" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= site_url('quotations/generate_pdf/' . $quotation->id) ?>" class="btn btn-secondary btn-sm" target="_blank" data-toggle="tooltip" title="Download PDF">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                        <a href="<?= site_url('quotations/send_email/' . $quotation->id) ?>" class="btn btn-success btn-sm" data-toggle="tooltip" title="Send Email">
                                            <i class="fas fa-envelope"></i>
                                        </a>
                                        <?php if($quotation->status == 'pending'): ?>
                                        <a href="<?= site_url('quotations/convert_to_booking/' . $quotation->id) ?>" class="btn btn-warning btn-sm" data-toggle="tooltip" title="Convert to Booking">
                                            <i class="fas fa-calendar-check"></i>
                                        </a>
                                        <?php endif; ?>
                                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteQuotationModal<?= $quotation->id ?>" data-toggle="tooltip" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    
                                    <!-- Delete Quotation Modal -->
                                    <div class="modal fade" id="deleteQuotationModal<?= $quotation->id ?>" tabindex="-1" role="dialog" aria-labelledby="deleteQuotationModalLabel<?= $quotation->id ?>" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="deleteQuotationModalLabel<?= $quotation->id ?>">Confirm Delete</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Are you sure you want to delete quotation #<?= $quotation->quotation_number ?>?</p>
                                                    <p class="text-danger">This action cannot be undone.</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                    <a href="<?= site_url('quotations/delete/' . $quotation->id) ?>" class="btn btn-danger">Delete</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <?php if (isset($pagination) && !empty($pagination)): ?>
                <div class="mt-4 d-flex justify-content-center">
                    <?= $pagination ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<script>
$(document).ready(function() {
    // Initialize tooltips
    $('[data-toggle="tooltip"]').tooltip();
    
    // Initialize DataTable
    $('#quotations-table').DataTable({
        "paging": false,
        "lengthChange": false,
        "searching": true,
        "ordering": true,
        "info": false,
        "autoWidth": false,
        "responsive": true
    });
    
    // Filter buttons functionality
    $('.filter-btn').on('click', function() {
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        
        var filter = $(this).data('filter');
        
        if (filter === 'all') {
            $('.quotation-row').show();
        } else {
            $('.quotation-row').hide();
            $('.quotation-row.' + filter).show();
        }
    });
});
</script> 