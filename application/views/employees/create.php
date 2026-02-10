<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Create New Employee</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('employees') ?>">Employees</a></li>
                        <li class="breadcrumb-item active">Create</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php $this->load->view('templates/flash_messages'); ?>
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Employee Information</h3>
                </div>
                
                <?= form_open('employees/create', ['id' => 'employee-form']) ?>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?= form_error('name') ? 'is-invalid' : '' ?>" 
                                       id="name" name="name" value="<?= set_value('name') ?>" required>
                                <?= form_error('name', '<div class="invalid-feedback">', '</div>') ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control <?= form_error('email') ? 'is-invalid' : '' ?>" 
                                       id="email" name="email" value="<?= set_value('email') ?>" required>
                                <?= form_error('email', '<div class="invalid-feedback">', '</div>') ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="text" class="form-control <?= form_error('phone') ? 'is-invalid' : '' ?>" 
                                       id="phone" name="phone" value="<?= set_value('phone') ?>">
                                <?= form_error('phone', '<div class="invalid-feedback">', '</div>') ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="role_id">Role <span class="text-danger">*</span></label>
                                <select class="form-control <?= form_error('role_id') ? 'is-invalid' : '' ?>" 
                                        id="role_id" name="role_id" required>
                                    <option value="">Select Role</option>
                                    <?php foreach ($roles as $role): ?>
                                        <option value="<?= $role->id ?>" <?= set_select('role_id', $role->id) ?>>
                                            <?= $role->name ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?= form_error('role_id', '<div class="invalid-feedback">', '</div>') ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="role_type">Role Type <span class="text-danger">*</span></label>
                                <select class="form-control <?= form_error('role_type') ? 'is-invalid' : '' ?>" 
                                        id="role_type" name="role_type" required>
                                    <option value="">Select Role Type</option>
                                    <option value="photographer" <?= set_select('role_type', 'photographer') ?>>Photographer</option>
                                    <option value="editor" <?= set_select('role_type', 'editor') ?>>Editor</option>
                                    <option value="assistant" <?= set_select('role_type', 'assistant') ?>>Assistant</option>
                                    <option value="admin" <?= set_select('role_type', 'admin') ?>>Admin</option>
                                </select>
                                <?= form_error('role_type', '<div class="invalid-feedback">', '</div>') ?>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="username">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control <?= form_error('username') ? 'is-invalid' : '' ?>" 
                                       id="username" name="username" value="<?= set_value('username') ?>" required>
                                <?= form_error('username', '<div class="invalid-feedback">', '</div>') ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="wage">Hourly Wage <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">$</span>
                                    </div>
                                    <input type="number" step="0.01" min="0" class="form-control <?= form_error('wage') ? 'is-invalid' : '' ?>" 
                                           id="wage" name="wage" value="<?= set_value('wage') ?>" required>
                                    <?= form_error('wage', '<div class="invalid-feedback">', '</div>') ?>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="password">Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control <?= form_error('password') ? 'is-invalid' : '' ?>" 
                                       id="password" name="password" required>
                                <?= form_error('password', '<div class="invalid-feedback">', '</div>') ?>
                                <small class="text-muted">Password must be at least 8 characters long and contain a mix of letters and numbers.</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="confirm_password">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control <?= form_error('confirm_password') ? 'is-invalid' : '' ?>" 
                                       id="confirm_password" name="confirm_password" required>
                                <?= form_error('confirm_password', '<div class="invalid-feedback">', '</div>') ?>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="availability_status">Availability Status</label>
                                <select class="form-control" id="availability_status" name="availability_status">
                                    <option value="available" <?= set_select('availability_status', 'available', true) ?>>Available</option>
                                    <option value="unavailable" <?= set_select('availability_status', 'unavailable') ?>>Unavailable</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="specialization">Specialization/Skills</label>
                                <input type="text" class="form-control <?= form_error('specialization') ? 'is-invalid' : '' ?>" 
                                       id="specialization" name="specialization" value="<?= set_value('specialization') ?>">
                                <?= form_error('specialization', '<div class="invalid-feedback">', '</div>') ?>
                                <small class="text-muted">Separate multiple skills with commas (e.g., Portrait, Landscape, Editing)</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">Additional Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"><?= set_value('notes') ?></textarea>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Create Employee</button>
                    <a href="<?= site_url('employees') ?>" class="btn btn-default">Cancel</a>
                </div>
                <?= form_close() ?>
            </div>
        </div>
    </section>
</div>

<script>
$(function() {
    // Form validation
    $('#employee-form').validate({
        rules: {
            name: {
                required: true
            },
            email: {
                required: true,
                email: true
            },
            role_id: {
                required: true
            },
            role_type: {
                required: true
            },
            username: {
                required: true
            },
            wage: {
                required: true,
                number: true,
                min: 0
            },
            password: {
                required: true,
                minlength: 8
            },
            confirm_password: {
                required: true,
                equalTo: "#password"
            }
        },
        messages: {
            name: {
                required: "Please enter the employee's name"
            },
            email: {
                required: "Please enter an email address",
                email: "Please enter a valid email address"
            },
            role_id: {
                required: "Please select a role"
            },
            role_type: {
                required: "Please select a role type"
            },
            username: {
                required: "Please enter a username"
            },
            wage: {
                required: "Please enter the hourly wage",
                number: "Please enter a valid number",
                min: "Wage must be a positive number"
            },
            password: {
                required: "Please provide a password",
                minlength: "Your password must be at least 8 characters long"
            },
            confirm_password: {
                required: "Please confirm the password",
                equalTo: "Passwords do not match"
            }
        },
        errorElement: 'span',
        errorPlacement: function(error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
        },
        highlight: function(element, errorClass, validClass) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).removeClass('is-invalid');
        }
    });
});
</script> 