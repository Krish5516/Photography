<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Photography Management System</title>
    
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
        
        .forgot-container {
            max-width: 400px;
            width: 100%;
        }
        
        .forgot-card {
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            background-color: white;
            overflow: hidden;
            margin-bottom: 20px;
        }
        
        .forgot-header {
            background-color: #3498db;
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .forgot-body {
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
    <div class="forgot-container">
        <div class="logo-wrapper">
            <h1 class="text-center">Photography Management</h1>
        </div>
        
        <div class="forgot-card">
            <div class="forgot-header">
                <h4 class="mb-0">Forgot Password</h4>
                <p class="mb-0 small">Enter your email to reset your password</p>
            </div>
            
            <div class="forgot-body">
                <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
                <?php endif; ?>
                
                <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
                <?php endif; ?>
                
                <?= form_open('auth/forgot_password') ?>
                    <div class="form-group">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email address" value="<?= set_value('email') ?>" required>
                        </div>
                        <?= form_error('email', '<div class="text-danger small">', '</div>') ?>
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