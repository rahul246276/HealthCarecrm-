-- =====================================================
-- Healthcare CRM - Complete Database Schema
-- =====================================================
-- This schema includes all tables needed for a complete
-- Healthcare Customer Relationship Management system
-- =====================================================

-- =====================================================
-- 1. USERS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(191) NOT NULL UNIQUE,
    role ENUM('Super Admin','Admin','Doctor','Staff','Patient') NOT NULL DEFAULT 'Patient',
    password_hash VARCHAR(255) NOT NULL,
    status ENUM('active','inactive','blocked') NOT NULL DEFAULT 'active',
    phone VARCHAR(50) NULL,
    specialization VARCHAR(100) NULL COMMENT 'For doctors',
    department_id INT UNSIGNED NULL,
    last_login_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_role (role),
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_department (department_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 2. DEPARTMENTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS departments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    head_doctor_id INT UNSIGNED NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 3. PATIENTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS patients (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(191) NULL,
    phone VARCHAR(50) NULL,
    gender ENUM('Male','Female','Other') NULL,
    dob DATE NULL,
    blood_group VARCHAR(10) NULL,
    address TEXT NULL,
    city VARCHAR(100) NULL,
    state VARCHAR(100) NULL,
    zip_code VARCHAR(20) NULL,
    country VARCHAR(100) NULL DEFAULT 'India',
    emergency_contact_name VARCHAR(150) NULL,
    emergency_contact_phone VARCHAR(50) NULL,
    insurance_provider VARCHAR(150) NULL,
    insurance_number VARCHAR(100) NULL,
    notes TEXT NULL,
    status ENUM('active','inactive','deceased') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_patient_name (last_name, first_name),
    INDEX idx_email (email),
    INDEX idx_phone (phone),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 4. APPOINTMENTS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS appointments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id INT UNSIGNED NOT NULL,
    doctor_id INT UNSIGNED NULL COMMENT 'User ID with role Doctor',
    department_id INT UNSIGNED NULL,
    scheduled_at DATETIME NOT NULL,
    duration_minutes INT UNSIGNED DEFAULT 30,
    reason TEXT NULL,
    notes TEXT NULL,
    status ENUM('Scheduled','Confirmed','In Progress','Completed','Cancelled','No Show') NOT NULL DEFAULT 'Scheduled',
    appointment_type ENUM('Consultation','Follow-up','Checkup','Emergency','Surgery') NOT NULL DEFAULT 'Consultation',
    created_by INT UNSIGNED NULL COMMENT 'User ID who created the appointment',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_appointments_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    CONSTRAINT fk_appointments_doctor FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_appointments_department FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
    INDEX idx_scheduled_at (scheduled_at),
    INDEX idx_patient (patient_id),
    INDEX idx_doctor (doctor_id),
    INDEX idx_status (status),
    INDEX idx_date (DATE(scheduled_at))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 5. MEDICAL RECORDS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS medical_records (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id INT UNSIGNED NOT NULL,
    appointment_id INT UNSIGNED NULL,
    doctor_id INT UNSIGNED NULL,
    record_type ENUM('Consultation','Diagnosis','Treatment','Lab Report','X-Ray','Prescription','Surgery','Other') NOT NULL DEFAULT 'Consultation',
    chief_complaint TEXT NULL,
    diagnosis TEXT NULL,
    treatment_plan TEXT NULL,
    vital_signs JSON NULL COMMENT 'Blood pressure, temperature, pulse, etc.',
    height DECIMAL(5,2) NULL COMMENT 'in cm',
    weight DECIMAL(5,2) NULL COMMENT 'in kg',
    notes TEXT NULL,
    attachments TEXT NULL COMMENT 'File paths or URLs',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_medical_records_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    CONSTRAINT fk_medical_records_appointment FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
    CONSTRAINT fk_medical_records_doctor FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_patient (patient_id),
    INDEX idx_appointment (appointment_id),
    INDEX idx_doctor (doctor_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 6. PRESCRIPTIONS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS prescriptions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id INT UNSIGNED NOT NULL,
    appointment_id INT UNSIGNED NULL,
    doctor_id INT UNSIGNED NOT NULL,
    prescription_date DATE NOT NULL,
    notes TEXT NULL,
    status ENUM('Active','Completed','Cancelled') NOT NULL DEFAULT 'Active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_prescriptions_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    CONSTRAINT fk_prescriptions_appointment FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
    CONSTRAINT fk_prescriptions_doctor FOREIGN KEY (doctor_id) REFERENCES users(id) ON DELETE RESTRICT,
    INDEX idx_patient (patient_id),
    INDEX idx_doctor (doctor_id),
    INDEX idx_date (prescription_date),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 7. PRESCRIPTION ITEMS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS prescription_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    prescription_id INT UNSIGNED NOT NULL,
    medicine_name VARCHAR(200) NOT NULL,
    dosage VARCHAR(100) NULL,
    frequency VARCHAR(100) NULL COMMENT 'e.g., Twice daily, After meals',
    duration VARCHAR(100) NULL COMMENT 'e.g., 5 days, 2 weeks',
    quantity INT UNSIGNED NULL,
    instructions TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_prescription_items_prescription FOREIGN KEY (prescription_id) REFERENCES prescriptions(id) ON DELETE CASCADE,
    INDEX idx_prescription (prescription_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 8. BILLING TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS billing (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    patient_id INT UNSIGNED NOT NULL,
    appointment_id INT UNSIGNED NULL,
    invoice_number VARCHAR(50) NOT NULL UNIQUE,
    billing_date DATE NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    tax_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    discount_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    paid_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    payment_status ENUM('Pending','Partial','Paid','Refunded') NOT NULL DEFAULT 'Pending',
    payment_method ENUM('Cash','Card','UPI','Net Banking','Insurance','Other') NULL,
    payment_date DATETIME NULL,
    notes TEXT NULL,
    created_by INT UNSIGNED NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_billing_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    CONSTRAINT fk_billing_appointment FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
    INDEX idx_patient (patient_id),
    INDEX idx_invoice (invoice_number),
    INDEX idx_billing_date (billing_date),
    INDEX idx_payment_status (payment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 9. BILLING ITEMS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS billing_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    billing_id INT UNSIGNED NOT NULL,
    item_description VARCHAR(255) NOT NULL,
    item_type ENUM('Consultation','Medicine','Lab Test','Procedure','Other') NOT NULL DEFAULT 'Other',
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_billing_items_billing FOREIGN KEY (billing_id) REFERENCES billing(id) ON DELETE CASCADE,
    INDEX idx_billing (billing_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 10. SERVICES TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT NULL,
    department_id INT UNSIGNED NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    duration_minutes INT UNSIGNED DEFAULT 30,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_services_department FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL,
    INDEX idx_department (department_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 11. NOTIFICATIONS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS notifications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL COMMENT 'NULL means broadcast to all',
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info','success','warning','error','appointment','billing','system') NOT NULL DEFAULT 'info',
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    link VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 12. SETTINGS TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NULL,
    setting_type ENUM('string','number','boolean','json') NOT NULL DEFAULT 'string',
    description TEXT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 13. AUDIT LOG TABLE
-- =====================================================
CREATE TABLE IF NOT EXISTS audit_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    action VARCHAR(100) NOT NULL COMMENT 'e.g., CREATE, UPDATE, DELETE, LOGIN, LOGOUT',
    entity_type VARCHAR(50) NULL COMMENT 'e.g., Patient, Appointment, User',
    entity_id INT UNSIGNED NULL,
    old_values JSON NULL,
    new_values JSON NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_entity (entity_type, entity_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- INSERT DEFAULT DATA
-- =====================================================

-- Insert Demo Admin User
INSERT INTO users (name, email, role, password_hash, status) VALUES 
('Demo Admin', 'admin@example.com', 'Admin', '$2y$10$Ramg98Gqksbryr7H5g3oT.89UrwVeqDcviE.SpGTegrsSUzYB5vu2', 'active')
ON DUPLICATE KEY UPDATE email = email;

-- Insert Demo Departments
INSERT INTO departments (id, name, description, status) VALUES
(1, 'General Medicine', 'General medical consultations and treatments', 'active'),
(2, 'Cardiology', 'Heart and cardiovascular system care', 'active'),
(3, 'Orthopedics', 'Bone, joint, and muscle care', 'active'),
(4, 'Pediatrics', 'Child healthcare services', 'active'),
(5, 'Dermatology', 'Skin, hair, and nail care', 'active')
ON DUPLICATE KEY UPDATE name = name;

-- Insert Demo Services
INSERT INTO services (name, description, department_id, price, duration_minutes, status) VALUES
('General Consultation', 'Standard doctor consultation', 1, 500.00, 30, 'active'),
('Cardiac Checkup', 'Complete heart health examination', 2, 1500.00, 60, 'active'),
('X-Ray', 'Radiological imaging service', 3, 800.00, 15, 'active'),
('Blood Test', 'Complete blood count and analysis', 1, 600.00, 10, 'active'),
('ECG', 'Electrocardiogram test', 2, 400.00, 20, 'active')
ON DUPLICATE KEY UPDATE name = name;

-- Insert Demo Patient
INSERT INTO patients (first_name, last_name, email, phone, gender, dob, blood_group, address, city, status) VALUES
('Jane', 'Doe', 'jane.doe@example.com', '555-1234', 'Female', '1990-03-12', 'O+', '123 Main Street', 'Delhi', 'active')
ON DUPLICATE KEY UPDATE email = email;

-- Insert Demo Appointment
INSERT INTO appointments (patient_id, scheduled_at, doctor_id, department_id, reason, status, appointment_type) VALUES
(1, DATE_ADD(NOW(), INTERVAL 1 DAY), NULL, 1, 'Follow-up consultation', 'Scheduled', 'Follow-up')
ON DUPLICATE KEY UPDATE patient_id = patient_id;

-- Insert Default Settings
INSERT INTO settings (setting_key, setting_value, setting_type, description) VALUES
('clinic_name', 'Healthcare CRM Clinic', 'string', 'Name of the healthcare facility'),
('clinic_address', 'New Delhi, India', 'string', 'Clinic address'),
('clinic_phone', '+91 9217178159', 'string', 'Clinic contact number'),
('clinic_email', 'info@healthcarecrm.com', 'string', 'Clinic email address'),
('appointment_duration', '30', 'number', 'Default appointment duration in minutes'),
('currency', 'INR', 'string', 'Default currency'),
('tax_rate', '18', 'number', 'Default tax rate percentage'),
('timezone', 'Asia/Kolkata', 'string', 'System timezone')
ON DUPLICATE KEY UPDATE setting_key = setting_key;

-- =====================================================
-- END OF SCHEMA
-- =====================================================
