<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Photography Management System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .reset-container {
            max-width: 400px;
            width: 100%;
        }
        
        .reset-card {
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            background-color: white;
            overflow: hidden;
            margin-bottom: 20px;
        }
        
        .reset-header {
            background-color: #3498db;
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .reset-body {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .input-group-text {
            background-color: #f8f9fa;
        }
        
        .btn-reset {
            background-color: #3498db;
            border-color: #3498db;
            color: white;
            width: 100%;
            padding: 10px;
        }
        
        .btn-reset:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        
        .back-link {
            text-align: center;
            margin-top: 15px;
        }
        
        .logo-wrapper {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .logo {
            max-width: 150px;
            height: auto;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <div class="logo-wrapper">
            <h1 class="text-center">Photography Management</h1>
        </div>
        
        <div class="reset-card">
            <div class="reset-header">
                <h4 class="mb-0">Reset Password</h4>
                <p class="mb-0 small">Create a new password for your account</p>
            </div>
            
            <div class="reset-body">
                <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
                <?php endif; ?>
                
                <?= form_open('auth/reset_password/' . $reset_code) ?>
                    <input type="hidden" name="reset_code" value="<?= $reset_code ?>">
                    
                    <div class="form-group">
                        <label for="password" class="form-label">New Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter new password" required>
                        </div>
                        <?= form_error('password', '<div class="text-danger small">', '</div>') ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>
                        </div>
                        <?= form_error('confirm_password', '<div class="text-danger small">', '</div>') ?>
                    </div>
                    
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-reset">Reset Password</button>
                    </div>
                <?= form_close() ?>
                
                <div class="back-link">
                    <a href="<?= base_url('auth/login') ?>">Back to Login</a>
                </div>
            </div>
        </div>
        
        <div class="text-center text-muted small">
            &copy; <?= date('Y') ?> Photography Management System
        </div>
    </div>
    
    <!-- Bootstrap JS (optional, only needed if you want Bootstrap's JavaScript features) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 