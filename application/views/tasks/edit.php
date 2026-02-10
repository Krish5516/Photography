<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit Task</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('tasks') ?>">Tasks</a></li>
                        <li class="breadcrumb-item active">Edit Task</li>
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
                        
                        <form action="<?= site_url('tasks/edit/' . $task->id) ?>" method="post">
                            <div class="card-body">
                                <?php $this->load->view('templates/flash_messages'); ?>
                                
                                <div class="form-group">
                                    <label for="title">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="title" name="title" value="<?= set_value('title', $task->title) ?>" required>
                                    <?= form_error('title', '<div class="text-danger">', '</div>') ?>
                                </div>
                                
                                <div class="form-group">
                                    <label for="description">Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="description" name="description" rows="3" required><?= set_value('description', $task->description) ?></textarea>
                                    <?= form_error('description', '<div class="text-danger">', '</div>') ?>
                                </div>
                                
                                <div class="form-group">
                                    <label for="booking_id">Related Booking (optional)</label>
                                    <select class="form-control select2" id="booking_id" name="booking_id">
                                        <option value="">None</option>
                                        <?php foreach ($bookings as $booking): ?>
                                            <option value="<?= $booking->id ?>" <?= set_select('booking_id', $booking->id, ($booking->id == $task->booking_id)) ?>>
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
                                            <option value="<?= $employee->id ?>" <?= set_select('assigned_to', $employee->id, ($employee->id == $task->assigned_to)) ?>>
                                                <?= $employee->name ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?= form_error('assigned_to', '<div class="text-danger">', '</div>') ?>
                                </div>
                                
                                <div class="form-group">
                                    <label for="due_date">Due Date <span class="text-danger">*</span></label>
                                    <div class="input-group date" id="due_date_picker" data-target-input="nearest">
                                        <input type="date" class="form-control" id="due_date" name="due_date" value="<?= set_value('due_date', date('Y-m-d', strtotime($task->due_date))) ?>" required>
                                    </div>
                                    <?= form_error('due_date', '<div class="text-danger">', '</div>') ?>
                                </div>
                                
                                <div class="form-group">
                                    <label for="priority">Priority <span class="text-danger">*</span></label>
                                    <select class="form-control" id="priority" name="priority" required>
                                        <option value="low" <?= set_select('priority', 'low', ($task->priority == 'low')) ?>>Low</option>
                                        <option value="medium" <?= set_select('priority', 'medium', ($task->priority == 'medium')) ?>>Medium</option>
                                        <option value="high" <?= set_select('priority', 'high', ($task->priority == 'high')) ?>>High</option>
                                    </select>
                                    <?= form_error('priority', '<div class="text-danger">', '</div>') ?>
                                </div>
                                
                                <div class="form-group">
                                    <label for="status">Status <span class="text-danger">*</span></label>
                                    <select class="form-control" id="status" name="status" required>
                                        <option value="pending" <?= set_select('status', 'pending', ($task->status == 'pending')) ?>>Pending</option>
                                        <option value="in_progress" <?= set_select('status', 'in_progress', ($task->status == 'in_progress')) ?>>In Progress</option>
                                        <option value="completed" <?= set_select('status', 'completed', ($task->status == 'completed')) ?>>Completed</option>
                                        <option value="cancelled" <?= set_select('status', 'cancelled', ($task->status == 'cancelled')) ?>>Cancelled</option>
                                    </select>
                                    <?= form_error('status', '<div class="text-danger">', '</div>') ?>
                                </div>
                                
                                <?php if ($task->completed_at): ?>
                                <div class="form-group">
                                    <label>Completed At</label>
                                    <p class="form-control-static"><?= date('M d, Y H:i', strtotime($task->completed_at)) ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="card-footer">
                                <button type="submit" class="btn btn-primary">Update</button>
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