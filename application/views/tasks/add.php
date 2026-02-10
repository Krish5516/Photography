<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Add New Task</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('tasks') ?>">Tasks</a></li>
                        <li class="breadcrumb-item active">Add Task</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Task Information</h3>
                        </div>
                        
                        <form action="<?= site_url('tasks/add') ?>" method="post">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>" />
                            
                            <div class="card-body">
                                <?php $this->load->view('templates/flash_messages'); ?>
                                
                                <div class="form-group">
                                    <label for="title">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="title" name="title" value="<?= set_value('title') ?>" required>
                                    <?= form_error('title', '<div class="text-danger">', '</div>') ?>
                                </div>
                                
                                <div class="form-group">
                                    <label for="description">Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="description" name="description" rows="3" required><?= set_value('description') ?></textarea>
                                    <?= form_error('description', '<div class="text-danger">', '</div>') ?>
                                </div>
                                
                                <div class="form-group">
                                    <label for="booking_id">Related Booking (optional)</label>
                                    <select class="form-control select2" id="booking_id" name="booking_id">
                                        <option value="">None</option>
                                        <?php foreach ($bookings as $booking): ?>
                                            <option value="<?= $booking->id ?>" <?= set_select('booking_id', $booking->id) ?>>
                                                <?= $booking->booking_number ?> - <?= $booking->client_name ?> (<?= date('Y-m-d', strtotime($booking->event_date)) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="assigned_to">Assigned To <span class="text-danger">*</span></label>
                                    <select class="form-control select2" id="assigned_to" name="assigned_to" required>
                                        <option value="">Select Employee</option>
                                        <?php foreach ($employees as $employee): ?>
                                            <option value="<?= $employee->id ?>" <?= set_select('assigned_to', $employee->id) ?>>
                                                <?= $employee->name ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?= form_error('assigned_to', '<div class="text-danger">', '</div>') ?>
                                </div>
                                
                                <div class="form-group">
                                    <label for="due_date">Due Date <span class="text-danger">*</span></label>
                                    <div class="input-group date" id="due_date_picker" data-target-input="nearest">
                                        <input type="date" class="form-control" id="due_date" name="due_date" value="<?= set_value('due_date', date('Y-m-d')) ?>" required>
                                    </div>
                                    <?= form_error('due_date', '<div class="text-danger">', '</div>') ?>
                                </div>
                                
                                <div class="form-group">
                                    <label for="priority">Priority <span class="text-danger">*</span></label>
                                    <select class="form-control" id="priority" name="priority" required>
                                        <option value="low" <?= set_select('priority', 'low', TRUE) ?>>Low</option>
                                        <option value="medium" <?= set_select('priority', 'medium') ?>>Medium</option>
                                        <option value="high" <?= set_select('priority', 'high') ?>>High</option>
                                    </select>
                                    <?= form_error('priority', '<div class="text-danger">', '</div>') ?>
                                </div>
                            </div>
                            
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Submit</button>
                                <a href="<?= site_url('tasks') ?>" class="btn btn-default">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
$(function() {
    $('.select2').select2();
});
</script> 