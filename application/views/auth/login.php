<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Photography Management System</title>
    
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
        
        .login-container {
            max-width: 400px;
            width: 100%;
        }
        
        .login-card {
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            background-color: white;
            overflow: hidden;
            margin-bottom: 20px;
        }
        
        .login-header {
            background-color: #3498db;
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .login-body {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .input-group-text {
            background-color: #f8f9fa;
        }
        
        .btn-login {
            background-color: #3498db;
            border-color: #3498db;
            color: white;
            width: 100%;
            padding: 10px;
        }
        
        .btn-login:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        
        .forgot-password {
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
    <div class="login-container">
        <div class="logo-wrapper">
            <h1 class="text-center">Photography Management</h1>
        </div>
        
        <div class="login-card">
            <div class="login-header">
                <h4 class="mb-0">Welcome Back</h4>
                <p class="mb-0 small">Please sign in to your account</p>
            </div>
            
            <div class="login-body">
                <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
                <?php endif; ?>
                
                <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
                <?php endif; ?>
                
                <?= form_open('auth/login') ?>
                    <!-- CSRF token -->
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
                    
                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" value="<?= set_value('username') ?>" required>
                        </div>
                        <?= form_error('username', '<div class="text-danger small">', '</div>') ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                        </div>
                        <?= form_error('password', '<div class="text-danger small">', '</div>') ?>
                    </div>
                    
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-login">Sign In</button>
                    </div>
                <?= form_close() ?>
                
                <div class="forgot-password">
                    <a href="<?= base_url('auth/forgot_password') ?>">Forgot your password?</a>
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