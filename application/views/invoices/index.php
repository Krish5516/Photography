<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Invoices</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Invoices</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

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

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-8">
                                    <h3 class="card-title">All Invoices</h3>
                                </div>
                                <div class="col-md-4 text-right">
                                    <div class="btn-group">
                                        <a href="<?= site_url('invoices/create') ?>" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> Create New Invoice
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <!-- <div class="btn-group mb-2">
                                    <a href="<?= site_url('invoices') ?>" class="btn btn-default <?= empty($this->input->get('status')) ? 'active' : '' ?>">All</a>
                                    <a href="<?= site_url('invoices?status=draft') ?>" class="btn btn-default <?= $this->input->get('status') == 'draft' ? 'active' : '' ?>">Draft</a>
                                    <a href="<?= site_url('invoices?status=pending') ?>" class="btn btn-default <?= $this->input->get('status') == 'pending' ? 'active' : '' ?>">Pending</a>
                                    <a href="<?= site_url('invoices?status=partial') ?>" class="btn btn-default <?= $this->input->get('status') == 'partial' ? 'active' : '' ?>">Partially Paid</a>
                                    <a href="<?= site_url('invoices?status=paid') ?>" class="btn btn-default <?= $this->input->get('status') == 'paid' ? 'active' : '' ?>">Paid</a>
                                    <a href="<?= site_url('invoices?status=overdue') ?>" class="btn btn-default <?= $this->input->get('status') == 'overdue' ? 'active' : '' ?>">Overdue</a>
                                </div> -->
                                <div class="float-right">
                                    <form class="form-inline" action="<?= site_url('invoices') ?>" method="get">
                                        <div class="input-group">
                                            <input type="text" class="form-control" name="search" placeholder="Search invoices..." value="<?= $this->input->get('search') ?>">
                                            <div class="input-group-append">
                                                <button class="btn btn-outline-secondary" type="submit">
                                                    <i class="fas fa-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>Invoice #</th>
                                            <th>Client</th>
                                            <th>Booking #</th>
                                            <th>Issue Date</th>
                                            <th>Due Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th class="text-right">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($invoices)): ?>
                                            <tr>
                                                <td colspan="8" class="text-center">No invoices found</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($invoices as $invoice): ?>
                                                <tr>
                                                    <td>
                                                        <a href="<?= site_url('invoices/view/' . $invoice->id) ?>">
                                                            <?= $invoice->invoice_number ?>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <a href="<?= site_url('clients/view/' . $invoice->client_id) ?>">
                                                            <?= $invoice->client_name ?>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        <?php if(!empty($invoice->booking_id)): ?>
                                                            <a href="<?= site_url('bookings/view/' . $invoice->booking_id) ?>">
                                                                <?= $invoice->booking_number ?>
                                                            </a>
                                                        <?php else: ?>
                                                            <span class="text-muted">N/A</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= date('d M Y', strtotime($invoice->issue_date)) ?></td>
                                                    <td>
                                                        <?= date('d M Y', strtotime($invoice->due_date)) ?>
                                                        <?php if ($invoice->status != 'paid' && strtotime($invoice->due_date) < time()): ?>
                                                            <span class="badge badge-danger">Overdue</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><?= number_format($invoice->total_amount, 2) ?></td>
                                                    <td>
                                                        <span class="badge badge-<?= 
                                                            $invoice->status == 'paid' ? 'success' : 
                                                            ($invoice->status == 'partial' ? 'info' : 
                                                            ($invoice->status == 'overdue' ? 'danger' : 
                                                            ($invoice->status == 'draft' ? 'secondary' : 'warning'))) ?>">
                                                            <?= ucfirst($invoice->status) ?>
                                                        </span>
                                                    </td>
                                                    <td class="text-right">
                                                        <div class="btn-group">
                                                            <a href="<?= site_url('invoices/view/' . $invoice->id) ?>" class="btn btn-info btn-sm" title="View">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="<?= site_url('invoices/edit/' . $invoice->id) ?>" class="btn btn-primary btn-sm" title="Edit">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <a href="<?= site_url('invoices/generate_pdf/' . $invoice->id) ?>" class="btn btn-secondary btn-sm" title="Download PDF" target="_blank">
                                                                <i class="fas fa-file-pdf"></i>
                                                            </a>
                                                            <a href="<?= site_url('invoices/send_email/' . $invoice->id) ?>" class="btn btn-success btn-sm" title="Send Email">
                                                                <i class="fas fa-envelope"></i>
                                                            </a>
                                                            <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal<?= $invoice->id ?>" title="Delete">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                        
                                                        <!-- Delete Modal -->
                                                        <div class="modal fade" id="deleteModal<?= $invoice->id ?>" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        Are you sure you want to delete invoice #<?= $invoice->invoice_number ?>?
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                                        <a href="<?= site_url('invoices/delete/' . $invoice->id) ?>" class="btn btn-danger">Delete</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <?php if (isset($pagination) && !empty($pagination)): ?>
                                <div class="mt-4 text-center">
                                    <?= $pagination ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
        
        // Initialize DataTable (without pagination since we're using CodeIgniter's)
        $('.table').DataTable({
            "paging": false,
            "searching": true,
            "ordering": true,
            "info": false,
            "responsive": true,
            "autoWidth": false
        });
    });
</script> 