<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Expenses</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active">Expenses</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?= $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Expense List</h3>
                <div class="card-tools">
                    <a href="<?= site_url('expenses/create') ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add New Expense
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-12">
                        <form action="<?= site_url('expenses') ?>" method="get" class="form-inline">
                            <div class="form-group mr-2">
                                <label for="category" class="mr-2">Category:</label>
                                <select name="category" id="category" class="form-control">
                                    <option value="">All Categories</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category->id ?>" <?= ($this->input->get('category') == $category->id) ? 'selected' : '' ?>>
                                            <?= $category->name ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group mr-2">
                                <label for="from_date" class="mr-2">From:</label>
                                <input type="date" name="from_date" id="from_date" class="form-control" value="<?= $this->input->get('from_date') ?>">
                            </div>
                            <div class="form-group mr-2">
                                <label for="to_date" class="mr-2">To:</label>
                                <input type="date" name="to_date" id="to_date" class="form-control" value="<?= $this->input->get('to_date') ?>">
                            </div>
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="<?= site_url('expenses') ?>" class="btn btn-default ml-2">Reset</a>
                        </form>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Payment Method</th>
                                <th>Receipt</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($expenses)): ?>
                                <?php foreach ($expenses as $expense): ?>
                                    <tr>
                                        <td><?= $expense->id ?></td>
                                        <td><?= $expense->category_name ?></td>
                                        <td><?= $expense->description ?></td>
                                        <td><?= number_format($expense->amount, 2) ?></td>
                                        <td><?= date('d M Y', strtotime($expense->date)) ?></td>
                                        <td><?= $expense->payment_method ?></td>
                                        <td>
                                            <?php if (!empty($expense->receipt_file)): ?>
                                                <a href="<?= base_url('uploads/receipts/'.$expense->receipt_file) ?>" target="_blank">
                                                    <i class="fas fa-file-pdf"></i> View
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">None</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?= site_url('expenses/view/'.$expense->id) ?>" class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= site_url('expenses/edit/'.$expense->id) ?>" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="#" onclick="confirmDelete(<?= $expense->id ?>)" class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No expenses found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if (isset($pagination) && !empty($pagination)): ?>
                    <div class="mt-3 d-flex justify-content-center">
                        <?= $pagination ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($expenses)): ?>
                    <div class="mt-3">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Expense Summary</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Total Expenses:</strong> <?= number_format($total_amount, 2) ?></p>
                                        <p><strong>Filter Period:</strong> 
                                            <?= ($this->input->get('from_date')) ? date('d M Y', strtotime($this->input->get('from_date'))) : 'All time' ?> 
                                            <?= ($this->input->get('to_date')) ? ' to '.date('d M Y', strtotime($this->input->get('to_date'))) : '' ?>
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Number of Expenses:</strong> <?= count($expenses) ?></p>
                                        <p><strong>Average Expense Amount:</strong> <?= number_format($total_amount / count($expenses), 2) ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Are you sure you want to delete this expense? This action cannot be undone.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="#" id="confirmDeleteButton" class="btn btn-danger">Delete</a>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(id) {
        document.getElementById('confirmDeleteButton').href = '<?= site_url('expenses/delete/') ?>' + id;
        $('#deleteModal').modal('show');
    }
</script> 