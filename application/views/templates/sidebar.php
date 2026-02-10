<!-- Sidebar Column -->
<div class="col-md-2 sidebar">
    <div class="text-center mb-4">
        <h5 class="text-light">Photography Management</h5>
    </div>
    
    <nav class="mt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'dashboard' || $this->uri->segment(1) == '' ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            
            <!-- Bookings -->
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'bookings' ? 'active' : '' ?>" href="<?= base_url('bookings') ?>">
                    <i class="fas fa-calendar-check"></i> Bookings
                </a>
            </li>
            
            <!-- Quotations -->
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'quotations' ? 'active' : '' ?>" href="<?= base_url('quotations') ?>">
                    <i class="fas fa-file-invoice-dollar"></i> Quotations
                </a>
            </li>
            
            <!-- Clients -->
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'clients' ? 'active' : '' ?>" href="<?= base_url('clients') ?>">
                    <i class="fas fa-users"></i> Clients
                </a>
            </li>
            
            <!-- Tasks -->
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'tasks' ? 'active' : '' ?>" href="<?= base_url('tasks') ?>">
                    <i class="fas fa-tasks"></i> Tasks
                </a>
            </li>
            
            <!-- Invoices -->
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'invoices' ? 'active' : '' ?>" href="<?= base_url('invoices') ?>">
                    <i class="fas fa-file-invoice"></i> Invoices
                </a>
            </li>
            
            <!-- Master Modules -->
            <li class="nav-item mt-3">
                <h6 class="text-uppercase px-3 mb-2" style="font-size: 0.8rem; opacity: 0.7;">Master Data</h6>
            </li>
            
            <!-- Employees -->
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'employees' ? 'active' : '' ?>" href="<?= base_url('employees') ?>">
                    <i class="fas fa-id-card"></i> Employees
                </a>
            </li>
            
            <!-- Services -->
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'service_types' ? 'active' : '' ?>" href="<?= base_url('service_types') ?>">
                    <i class="fas fa-camera"></i> Services
                </a>
            </li>
            
            <!-- Packages -->
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'packages' ? 'active' : '' ?>" href="<?= base_url('packages') ?>">
                    <i class="fas fa-box"></i> Packages
                </a>
            </li>
            
            <!-- Equipment -->
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'equipment' ? 'active' : '' ?>" href="<?= base_url('equipment') ?>">
                    <i class="fas fa-camera-retro"></i> Equipment
                </a>
            </li>
            
            <!-- Locations -->
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'locations' ? 'active' : '' ?>" href="<?= base_url('locations') ?>">
                    <i class="fas fa-map-marker-alt"></i> Locations
                </a>
            </li>
            
            <!-- Tax/Charges -->
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'tax_charges' ? 'active' : '' ?>" href="<?= base_url('tax_charges') ?>">
                    <i class="fas fa-percentage"></i> Tax/Charges
                </a>
            </li>
            
            <!-- Reports -->
            <li class="nav-item mt-3">
                <h6 class="text-uppercase px-3 mb-2" style="font-size: 0.8rem; opacity: 0.7;">Reports</h6>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'reports' && $this->uri->segment(2) == 'bookings' ? 'active' : '' ?>" href="<?= base_url('reports/bookings') ?>">
                    <i class="fas fa-chart-bar"></i> Booking Reports
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'reports' && $this->uri->segment(2) == 'revenue' ? 'active' : '' ?>" href="<?= base_url('reports/revenue') ?>">
                    <i class="fas fa-dollar-sign"></i> Revenue Reports
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'reports' && $this->uri->segment(2) == 'employees' ? 'active' : '' ?>" href="<?= base_url('reports/employees') ?>">
                    <i class="fas fa-user-clock"></i> Employee Reports
                </a>
            </li>
            
            <!-- Settings -->
            <?php if (isset($user_role) && $user_role == 1): // Assuming role ID 1 is admin ?>
            <li class="nav-item mt-3">
                <h6 class="text-uppercase px-3 mb-2" style="font-size: 0.8rem; opacity: 0.7;">Administration</h6>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'roles' ? 'active' : '' ?>" href="<?= base_url('roles') ?>">
                    <i class="fas fa-user-shield"></i> Roles & Permissions
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link <?= $this->uri->segment(1) == 'settings' ? 'active' : '' ?>" href="<?= base_url('settings') ?>">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>
</div>

<!-- Main Content Wrapper -->
<div class="main-content"> 
