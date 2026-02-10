-- Create database if not exists
CREATE DATABASE IF NOT EXISTS photography_db;
USE photography_db;

-- Table: roles (Role & Access Master)
CREATE TABLE IF NOT EXISTS roles (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    description TEXT,
    permissions TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: employees (Employee Master)
CREATE TABLE IF NOT EXISTS employees (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role_id INT(11) NOT NULL,
    role_type ENUM('photographer', 'editor', 'assistant') NOT NULL,
    wage DECIMAL(10,2) NOT NULL,
    availability_status ENUM('available', 'unavailable', 'on_leave') DEFAULT 'available',
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY (email),
    UNIQUE KEY (username),
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: service_types (Service Types Master)
CREATE TABLE IF NOT EXISTS service_types (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    base_price DECIMAL(10,2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: equipment (Equipment Inventory Master)
CREATE TABLE IF NOT EXISTS equipment (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    category ENUM('camera', 'lens', 'drone', 'lighting', 'accessory', 'other') NOT NULL,
    model VARCHAR(100),
    serial_number VARCHAR(100),
    purchase_date DATE,
    purchase_price DECIMAL(10,2),
    status ENUM('available', 'in_use', 'maintenance', 'retired') DEFAULT 'available',
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: packages (Package Master)
CREATE TABLE IF NOT EXISTS packages (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    service_type_id INT(11) NOT NULL,
    description TEXT,
    features TEXT,
    price DECIMAL(10,2) NOT NULL,
    duration INT(11) COMMENT 'Duration in hours',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (service_type_id) REFERENCES service_types(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: clients (Client Master)
CREATE TABLE IF NOT EXISTS clients (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    company VARCHAR(100),
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: locations (Location Master)
CREATE TABLE IF NOT EXISTS locations (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    zip_code VARCHAR(20),
    contact_person VARCHAR(100),
    contact_phone VARCHAR(20),
    logistics_info TEXT,
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: tax_charges (Tax/Charges Master)
CREATE TABLE IF NOT EXISTS tax_charges (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    type ENUM('tax', 'fee', 'discount') NOT NULL,
    value DECIMAL(10,2) NOT NULL,
    is_percentage TINYINT(1) DEFAULT 1,
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: quotations (Quotation Generation)
CREATE TABLE IF NOT EXISTS quotations (
    id INT(11) NOT NULL AUTO_INCREMENT,
    quotation_number VARCHAR(20) NOT NULL,
    client_id INT(11) NOT NULL,
    service_type_id INT(11) NOT NULL,
    package_id INT(11),
    location_id INT(11),
    event_date DATE NOT NULL,
    start_time TIME,
    end_time TIME,
    duration INT(11) COMMENT 'Duration in hours',
    subtotal DECIMAL(10,2) NOT NULL,
    tax_amount DECIMAL(10,2) DEFAULT 0,
    discount_amount DECIMAL(10,2) DEFAULT 0,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('draft', 'sent', 'accepted', 'declined', 'expired') DEFAULT 'draft',
    valid_until DATE,
    notes TEXT,
    terms_conditions TEXT,
    created_by INT(11) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY (quotation_number),
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE RESTRICT,
    FOREIGN KEY (service_type_id) REFERENCES service_types(id) ON DELETE RESTRICT,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE SET NULL,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES employees(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: quotation_items
CREATE TABLE IF NOT EXISTS quotation_items (
    id INT(11) NOT NULL AUTO_INCREMENT,
    quotation_id INT(11) NOT NULL,
    description VARCHAR(255) NOT NULL,
    quantity INT(11) DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (quotation_id) REFERENCES quotations(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: quotation_tax_charges
CREATE TABLE IF NOT EXISTS quotation_tax_charges (
    id INT(11) NOT NULL AUTO_INCREMENT,
    quotation_id INT(11) NOT NULL,
    tax_charge_id INT(11) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (quotation_id) REFERENCES quotations(id) ON DELETE CASCADE,
    FOREIGN KEY (tax_charge_id) REFERENCES tax_charges(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: bookings (Booking Management)
CREATE TABLE IF NOT EXISTS bookings (
    id INT(11) NOT NULL AUTO_INCREMENT,
    booking_number VARCHAR(20) NOT NULL,
    quotation_id INT(11),
    client_id INT(11) NOT NULL,
    service_type_id INT(11) NOT NULL,
    package_id INT(11),
    location_id INT(11),
    event_date DATE NOT NULL,
    start_time TIME,
    end_time TIME,
    status ENUM('pending', 'confirmed', 'cancelled', 'completed') DEFAULT 'pending',
    total_amount DECIMAL(10,2) NOT NULL,
    advance_amount DECIMAL(10,2) DEFAULT 0,
    balance_amount DECIMAL(10,2) NOT NULL,
    payment_status ENUM('pending', 'partial', 'completed') DEFAULT 'pending',
    notes TEXT,
    created_by INT(11) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY (booking_number),
    FOREIGN KEY (quotation_id) REFERENCES quotations(id) ON DELETE SET NULL,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE RESTRICT,
    FOREIGN KEY (service_type_id) REFERENCES service_types(id) ON DELETE RESTRICT,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE SET NULL,
    FOREIGN KEY (location_id) REFERENCES locations(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES employees(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: booking_employees
CREATE TABLE IF NOT EXISTS booking_employees (
    id INT(11) NOT NULL AUTO_INCREMENT,
    booking_id INT(11) NOT NULL,
    employee_id INT(11) NOT NULL,
    role_type ENUM('photographer', 'editor', 'assistant') NOT NULL,
    check_in DATETIME,
    check_out DATETIME,
    attendance_status ENUM('pending', 'present', 'absent', 'late') DEFAULT 'pending',
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: booking_equipment
CREATE TABLE IF NOT EXISTS booking_equipment (
    id INT(11) NOT NULL AUTO_INCREMENT,
    booking_id INT(11) NOT NULL,
    equipment_id INT(11) NOT NULL,
    quantity INT(11) DEFAULT 1,
    checkout_time DATETIME,
    checkin_time DATETIME,
    status ENUM('assigned', 'checked_out', 'checked_in') DEFAULT 'assigned',
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (equipment_id) REFERENCES equipment(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: payments (Payment Tracking)
CREATE TABLE IF NOT EXISTS payments (
    id INT(11) NOT NULL AUTO_INCREMENT,
    booking_id INT(11) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_date DATETIME NOT NULL,
    payment_method ENUM('cash', 'bank_transfer', 'credit_card', 'check', 'online') NOT NULL,
    transaction_id VARCHAR(100),
    notes TEXT,
    received_by INT(11) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE RESTRICT,
    FOREIGN KEY (received_by) REFERENCES employees(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: tasks (Task Assignment)
CREATE TABLE IF NOT EXISTS tasks (
    id INT(11) NOT NULL AUTO_INCREMENT,
    booking_id INT(11) NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    assigned_to INT(11) NOT NULL,
    due_date DATE,
    task_type ENUM('shooting', 'editing', 'delivery', 'other') NOT NULL,
    status ENUM('pending', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending',
    created_by INT(11) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_to) REFERENCES employees(id) ON DELETE RESTRICT,
    FOREIGN KEY (created_by) REFERENCES employees(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: invoices (Invoice Generation)
CREATE TABLE IF NOT EXISTS invoices (
    id INT(11) NOT NULL AUTO_INCREMENT,
    invoice_number VARCHAR(20) NOT NULL,
    booking_id INT(11) NOT NULL,
    client_id INT(11) NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    tax_amount DECIMAL(10,2) DEFAULT 0,
    discount_amount DECIMAL(10,2) DEFAULT 0,
    total_amount DECIMAL(10,2) NOT NULL,
    paid_amount DECIMAL(10,2) DEFAULT 0,
    balance DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'paid', 'partial', 'overdue', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_by INT(11) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY (invoice_number),
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE RESTRICT,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE RESTRICT,
    FOREIGN KEY (created_by) REFERENCES employees(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: invoice_items
CREATE TABLE IF NOT EXISTS invoice_items (
    id INT(11) NOT NULL AUTO_INCREMENT,
    invoice_id INT(11) NOT NULL,
    description VARCHAR(255) NOT NULL,
    quantity INT(11) DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: invoice_tax_charges
CREATE TABLE IF NOT EXISTS invoice_tax_charges (
    id INT(11) NOT NULL AUTO_INCREMENT,
    invoice_id INT(11) NOT NULL,
    tax_charge_id INT(11) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE,
    FOREIGN KEY (tax_charge_id) REFERENCES tax_charges(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: job_sheets (Job Sheet / Timeline)
CREATE TABLE IF NOT EXISTS job_sheets (
    id INT(11) NOT NULL AUTO_INCREMENT,
    booking_id INT(11) NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    created_by INT(11) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES employees(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: job_sheet_timelines
CREATE TABLE IF NOT EXISTS job_sheet_timelines (
    id INT(11) NOT NULL AUTO_INCREMENT,
    job_sheet_id INT(11) NOT NULL,
    time_slot TIME NOT NULL,
    description TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (job_sheet_id) REFERENCES job_sheets(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: deliveries (Delivery Tracker)
CREATE TABLE IF NOT EXISTS deliveries (
    id INT(11) NOT NULL AUTO_INCREMENT,
    booking_id INT(11) NOT NULL,
    delivery_date DATE NOT NULL,
    delivery_method ENUM('link', 'usb', 'physical', 'cloud', 'other') NOT NULL,
    delivery_details TEXT,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    delivered_by INT(11) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE RESTRICT,
    FOREIGN KEY (delivered_by) REFERENCES employees(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: expenses (Expense Tracking)
CREATE TABLE IF NOT EXISTS expenses (
    id INT(11) NOT NULL AUTO_INCREMENT,
    booking_id INT(11),
    category VARCHAR(100) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    expense_date DATE NOT NULL,
    description TEXT,
    payment_method ENUM('cash', 'bank_transfer', 'credit_card', 'check', 'other') NOT NULL,
    reference_number VARCHAR(100),
    receipt_image VARCHAR(255),
    created_by INT(11) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES employees(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: client_galleries
CREATE TABLE IF NOT EXISTS client_galleries (
    id INT(11) NOT NULL AUTO_INCREMENT,
    booking_id INT(11) NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    password VARCHAR(100),
    expiry_date DATE,
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    created_by INT(11) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES employees(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: gallery_images
CREATE TABLE IF NOT EXISTS gallery_images (
    id INT(11) NOT NULL AUTO_INCREMENT,
    gallery_id INT(11) NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_size INT(11),
    selected TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (gallery_id) REFERENCES client_galleries(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: client_feedbacks (Feedback/Testimonial module)
CREATE TABLE IF NOT EXISTS client_feedbacks (
    id INT(11) NOT NULL AUTO_INCREMENT,
    client_id INT(11) NOT NULL,
    booking_id INT(11) NOT NULL,
    rating INT(1) NOT NULL,
    feedback TEXT,
    is_testimonial TINYINT(1) DEFAULT 0,
    is_published TINYINT(1) DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: crm_notes (CRM Notes per client)
CREATE TABLE IF NOT EXISTS crm_notes (
    id INT(11) NOT NULL AUTO_INCREMENT,
    client_id INT(11) NOT NULL,
    note TEXT NOT NULL,
    created_by INT(11) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES employees(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: notifications
CREATE TABLE IF NOT EXISTS notifications (
    id INT(11) NOT NULL AUTO_INCREMENT,
    user_id INT(11) NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    link VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (user_id) REFERENCES employees(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default data

-- Default Roles
INSERT INTO roles (name, description, permissions) VALUES 
('Administrator', 'Full access to all system features', '{"all":true}'),
('Manager', 'Manage bookings, clients, and reports', '{"dashboard":true,"employees":{"view":true},"clients":{"view":true,"add":true,"edit":true},"bookings":{"view":true,"add":true,"edit":true,"delete":true},"quotations":{"view":true,"add":true,"edit":true,"delete":true},"invoices":{"view":true,"add":true,"edit":true},"reports":{"view":true}}'),
('Photographer', 'Access to assigned shoots and equipment', '{"dashboard":true,"bookings":{"view":true},"equipment":{"view":true},"tasks":{"view":true,"edit":true}}'),
('Editor', 'Access to assigned editing tasks', '{"dashboard":true,"tasks":{"view":true,"edit":true},"client_galleries":{"view":true,"add":true,"edit":true}}'),
('Reception', 'Handle client inquiries and basic bookings', '{"dashboard":true,"clients":{"view":true,"add":true,"edit":true},"quotations":{"view":true,"add":true},"bookings":{"view":true}}');

-- Default Admin user
INSERT INTO employees (name, email, phone, role_id, role_type, wage, username, password) VALUES 
('Admin User', 'admin@photography.com', '1234567890', 1, 'photographer', 0, 'admin', '$2y$10$M7PXnUW8at4Mm66xFKQ8xO2NvU1KYMIgJf6QUQPCjz4LNbIy6OYSW'); -- Password: admin123

-- Default Service Types
INSERT INTO service_types (name, description, base_price) VALUES 
('Wedding Photography', 'Full-day wedding photography coverage', 1500.00),
('Portrait Session', 'Professional portrait photography session', 250.00),
('Event Coverage', 'Coverage for corporate and social events', 800.00),
('Product Photography', 'Professional product photoshoots', 400.00),
('Real Estate Photography', 'Interior and exterior real estate photos', 300.00);

-- Default Tax/Charges
INSERT INTO tax_charges (name, type, value, is_percentage, description) VALUES 
('GST', 'tax', 18.00, 1, 'Goods and Services Tax'),
('Transportation Fee', 'fee', 500.00, 0, 'Transportation charges for outstation shoots'),
('Service Charge', 'fee', 5.00, 1, 'Additional service charge'),
('Early Bird Discount', 'discount', 10.00, 1, 'Discount for early bookings');

-- Default Packages
INSERT INTO packages (name, service_type_id, description, features, price, duration) VALUES 
('Wedding Silver', 1, 'Basic wedding photography package', 'Pre-wedding shoot\nWedding day coverage (8 hours)\n200 edited photos\nOnline gallery', 2000.00, 8),
('Wedding Gold', 1, 'Premium wedding photography package', 'Pre-wedding shoot\nWedding day coverage (12 hours)\n2 photographers\n400 edited photos\nOnline gallery\nPrinted album', 3500.00, 12),
('Wedding Platinum', 1, 'Luxury wedding photography package', 'Pre-wedding shoot\nEngagement shoot\nWedding day coverage (Full day)\n2 photographers\nDrone coverage\n600 edited photos\nOnline gallery\nPremium printed album\nWall art', 5000.00, 16),
('Portrait Basic', 2, 'Standard portrait session', '1 hour session\n1 location\n10 edited photos\nDigital delivery', 250.00, 1),
('Portrait Premium', 2, 'Extended portrait session', '2 hour session\n2 locations\nOutfit changes\n25 edited photos\nDigital delivery', 450.00, 2),
('Corporate Event Basic', 3, 'Basic corporate event coverage', '4 hours coverage\n100 edited photos\nDigital delivery\nQuick turnaround', 800.00, 4),
('Corporate Event Full', 3, 'Complete corporate event coverage', '8 hours coverage\n200 edited photos\nDigital delivery\nExpress editing\nOnline gallery', 1500.00, 8);

-- Create SQL Views for reporting

-- Employee Salary Report View
CREATE OR REPLACE VIEW vw_employee_salary_report AS
SELECT 
    e.id AS employee_id,
    e.name AS employee_name,
    e.role_type,
    e.wage,
    COUNT(DISTINCT be.booking_id) AS total_bookings,
    SUM(TIMESTAMPDIFF(HOUR, b.start_time, b.end_time)) AS total_hours,
    SUM(e.wage * TIMESTAMPDIFF(HOUR, b.start_time, b.end_time)) AS total_salary
FROM 
    employees e
    LEFT JOIN booking_employees be ON e.id = be.employee_id
    LEFT JOIN bookings b ON be.booking_id = b.id
WHERE 
    be.attendance_status = 'present'
GROUP BY 
    e.id, e.name, e.role_type, e.wage;

-- Quotation vs Booking Conversion Report View
CREATE OR REPLACE VIEW vw_quotation_conversion_report AS
SELECT 
    st.name AS service_type,
    COUNT(q.id) AS total_quotations,
    SUM(CASE WHEN b.id IS NOT NULL THEN 1 ELSE 0 END) AS converted_bookings,
    ROUND((SUM(CASE WHEN b.id IS NOT NULL THEN 1 ELSE 0 END) / COUNT(q.id)) * 100, 2) AS conversion_rate,
    SUM(q.total_amount) AS total_quoted_amount,
    SUM(CASE WHEN b.id IS NOT NULL THEN b.total_amount ELSE 0 END) AS total_booked_amount
FROM 
    quotations q
    LEFT JOIN bookings b ON q.id = b.quotation_id
    JOIN service_types st ON q.service_type_id = st.id
GROUP BY 
    st.name;

-- Monthly Earnings Report View
CREATE OR REPLACE VIEW vw_monthly_earnings_report AS
SELECT 
    DATE_FORMAT(b.created_at, '%Y-%m') AS month_year,
    COUNT(b.id) AS total_bookings,
    SUM(b.total_amount) AS total_revenue,
    SUM(p.amount) AS total_payments,
    SUM(e.amount) AS total_expenses,
    (SUM(p.amount) - SUM(e.amount)) AS net_profit
FROM 
    bookings b
    LEFT JOIN payments p ON b.id = p.booking_id
    LEFT JOIN expenses e ON b.id = e.booking_id
GROUP BY 
    DATE_FORMAT(b.created_at, '%Y-%m')
ORDER BY 
    month_year; 