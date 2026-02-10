<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Client Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('clients') ?>">Clients</a></li>
                        <li class="breadcrumb-item active">Client Details</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php $this->load->view('templates/flash_messages'); ?>
            
            <div class="row">
                <div class="col-md-4">
                    <!-- Client Info Card -->
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title">Client Information</h3>
                            <div class="card-tools">
                                <a href="<?= site_url('clients/edit/'.$client->id) ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>
                        </div>
                        <div class="card-body box-profile">
                            <div class="text-center">
                                <img class="profile-user-img img-fluid img-circle" 
                                     src="<?= base_url('assets/dist/img/user-placeholder.jpg') ?>" 
                                     alt="Client profile picture">
                            </div>
                            <h3 class="profile-username text-center"><?= $client->name ?></h3>
                            <?php if(!empty($client->company)): ?>
                                <p class="text-muted text-center"><?= $client->company ?></p>
                            <?php endif; ?>
                            
                            <ul class="list-group list-group-unbordered mb-3">
                                <li class="list-group-item">
                                    <b>Email</b> <a class="float-right"><?= $client->email ?></a>
                                </li>
                                <li class="list-group-item">
                                    <b>Phone</b> <a class="float-right"><?= $client->phone ?></a>
                                </li>
                                <?php if(!empty($client->address)): ?>
                                <li class="list-group-item">
                                    <b>Address</b> 
                                    <span class="float-right">
                                        <?= $client->address ?><br>
                                        <?= !empty($client->city) ? $client->city.', ' : '' ?>
                                        <?= !empty($client->state) ? $client->state.' ' : '' ?>
                                        <?= !empty($client->zip) ? $client->zip : '' ?><br>
                                        <?= !empty($client->country) ? $client->country : '' ?>
                                    </span>
                                </li>
                                <?php endif; ?>
                                <li class="list-group-item">
                                    <b>Created On</b> <span class="float-right"><?= date('d M Y', strtotime($client->created_at)) ?></span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Client Notes -->
                    <?php if(!empty($client->notes)): ?>
                    <div class="card card-default">
                        <div class="card-header">
                            <h3 class="card-title">Notes</h3>
                        </div>
                        <div class="card-body">
                            <p><?= nl2br($client->notes) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="col-md-8">
                    <!-- Booking History -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Booking History</h3>
                            <div class="card-tools">
                                <a href="<?= site_url('bookings/create?client_id='.$client->id) ?>" class="btn btn-sm btn-success">
                                    <i class="fas fa-plus"></i> New Booking
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if(!empty($bookings)): ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Booking #</th>
                                                <th>Service</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th>Amount</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($bookings as $booking): ?>
                                            <tr>
                                                <td><?= $booking->booking_number ?></td>
                                                <td><?= $booking->service_name ?></td>
                                                <td><?= date('d M Y', strtotime($booking->event_date)) ?></td>
                                                <td>
                                                    <span class="badge badge-<?= get_booking_status_badge($booking->status) ?>">
                                                        <?= ucfirst($booking->status) ?>
                                                    </span>
                                                </td>
                                                <td><?= $this->config->item('currency_symbol') . number_format($booking->total_amount, 2) ?></td>
                                                <td>
                                                    <a href="<?= site_url('bookings/view/'.$booking->id) ?>" class="btn btn-xs btn-info">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    No bookings found for this client. <a href="<?= site_url('bookings/create?client_id='.$client->id) ?>">Create a new booking</a>.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Invoices -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Invoice History</h3>
                            <div class="card-tools">
                                <a href="<?= site_url('invoices/create?client_id='.$client->id) ?>" class="btn btn-sm btn-success">
                                    <i class="fas fa-plus"></i> New Invoice
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if(!empty($invoices)): ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>Invoice #</th>
                                                <th>Issue Date</th>
                                                <th>Due Date</th>
                                                <th>Status</th>
                                                <th>Amount</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($invoices as $invoice): ?>
                                            <tr>
                                                <td><?= $invoice->invoice_number ?></td>
                                                <td><?= date('d M Y', strtotime($invoice->issue_date)) ?></td>
                                                <td><?= date('d M Y', strtotime($invoice->due_date)) ?></td>
                                                <td>
                                                    <span class="badge badge-<?= get_invoice_status_badge($invoice->status) ?>">
                                                        <?= ucfirst($invoice->status) ?>
                                                    </span>
                                                </td>
                                                <td><?= $this->config->item('currency_symbol') . number_format($invoice->total_amount, 2) ?></td>
                                                <td>
                                                    <a href="<?= site_url('invoices/view/'.$invoice->id) ?>" class="btn btn-xs btn-info">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">
                                    No invoices found for this client. <a href="<?= site_url('invoices/create?client_id='.$client->id) ?>">Create a new invoice</a>.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php 
// Helper function to get badge class for booking status
if (!function_exists('get_booking_status_badge')) {
    function get_booking_status_badge($status) {
        switch(strtolower($status)) {
            case 'confirmed':
                return 'success';
            case 'pending':
                return 'warning';
            case 'cancelled':
                return 'danger';
            case 'completed':
                return 'info';
            default:
                return 'secondary';
        }
    }
}

// Helper function to get badge class for invoice status
if (!function_exists('get_invoice_status_badge')) {
    function get_invoice_status_badge($status) {
        switch(strtolower($status)) {
            case 'paid':
                return 'success';
            case 'unpaid':
                return 'danger';
            case 'partial':
                return 'warning';
            case 'cancelled':
                return 'secondary';
            default:
                return 'info';
        }
    }
}
?> 