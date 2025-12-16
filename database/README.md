# Healthcare CRM - Database Schema Documentation

## 📊 Complete Database Structure

This Healthcare CRM system includes a comprehensive database schema with **13 main tables** covering all aspects of healthcare management.

## 📋 Tables Overview

### 1. **users** - User Management
- Stores all system users (Admins, Doctors, Staff, Patients)
- Includes authentication, roles, and permissions
- **Key Fields:** email, role, password_hash, status, specialization

### 2. **departments** - Department Management
- Medical departments (Cardiology, Orthopedics, etc.)
- Links to department heads
- **Key Fields:** name, description, head_doctor_id

### 3. **patients** - Patient Records
- Complete patient information
- Emergency contacts, insurance details
- **Key Fields:** first_name, last_name, email, phone, dob, blood_group

### 4. **appointments** - Appointment Scheduling
- Patient appointments with doctors
- Multiple statuses and types
- **Key Fields:** patient_id, doctor_id, scheduled_at, status, appointment_type

### 5. **medical_records** - Medical History
- Patient medical records and history
- Vitals, diagnosis, treatment plans
- **Key Fields:** patient_id, appointment_id, diagnosis, treatment_plan, vital_signs

### 6. **prescriptions** - Prescription Management
- Doctor prescriptions for patients
- Links to appointments
- **Key Fields:** patient_id, doctor_id, prescription_date, status

### 7. **prescription_items** - Prescription Details
- Individual medicines in prescriptions
- Dosage, frequency, duration
- **Key Fields:** prescription_id, medicine_name, dosage, frequency

### 8. **billing** - Billing & Invoices
- Patient billing and invoices
- Payment tracking
- **Key Fields:** patient_id, invoice_number, total_amount, payment_status

### 9. **billing_items** - Invoice Line Items
- Individual items in bills
- Services, medicines, procedures
- **Key Fields:** billing_id, item_description, quantity, unit_price

### 10. **services** - Service Catalog
- Available medical services
- Pricing and duration
- **Key Fields:** name, department_id, price, duration_minutes

### 11. **notifications** - System Notifications
- User notifications
- Appointment reminders, alerts
- **Key Fields:** user_id, title, message, type, is_read

### 12. **settings** - System Settings
- Application configuration
- Clinic information, preferences
- **Key Fields:** setting_key, setting_value, setting_type

### 13. **audit_logs** - Activity Logging
- System activity tracking
- User actions, changes
- **Key Fields:** user_id, action, entity_type, old_values, new_values

## 🔗 Relationships

```
users (1) ──→ (N) appointments [doctor_id]
users (1) ──→ (N) medical_records [doctor_id]
users (1) ──→ (N) prescriptions [doctor_id]
users (1) ──→ (N) departments [head_doctor_id]

patients (1) ──→ (N) appointments
patients (1) ──→ (N) medical_records
patients (1) ──→ (N) prescriptions
patients (1) ──→ (N) billing

departments (1) ──→ (N) users
departments (1) ──→ (N) appointments
departments (1) ──→ (N) services

appointments (1) ──→ (N) medical_records
appointments (1) ──→ (N) prescriptions
appointments (1) ──→ (1) billing

prescriptions (1) ──→ (N) prescription_items
billing (1) ──→ (N) billing_items
```

## 📥 Installation

### Step 1: Create Database
```sql
CREATE DATABASE healthcare_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 2: Import Schema
```bash
mysql -h127.0.0.1 -uroot -p healthcare_crm < database/schema.sql
```

### Step 3: Verify
```sql
SHOW TABLES;
-- Should show 13 tables
```

## 🎯 Default Data Included

- ✅ **1 Demo Admin User**
  - Email: `admin@example.com`
  - Password: `password`

- ✅ **5 Demo Departments**
  - General Medicine
  - Cardiology
  - Orthopedics
  - Pediatrics
  - Dermatology

- ✅ **5 Demo Services**
  - General Consultation (₹500)
  - Cardiac Checkup (₹1500)
  - X-Ray (₹800)
  - Blood Test (₹600)
  - ECG (₹400)

- ✅ **1 Demo Patient**
  - Jane Doe (jane.doe@example.com)

- ✅ **1 Demo Appointment**
  - Scheduled for tomorrow

- ✅ **8 Default Settings**
  - Clinic information
  - System preferences

## 🔍 Key Features

### Indexes
- All foreign keys are indexed
- Common query fields are indexed
- Date fields are indexed for reporting

### Constraints
- Foreign key constraints with CASCADE/SET NULL
- Unique constraints on emails, invoice numbers
- Check constraints via ENUMs

### Data Types
- Proper data types for all fields
- JSON for flexible data (vital signs, audit logs)
- DECIMAL for precise financial calculations

## 📊 Table Statistics

| Table | Purpose | Key Relationships |
|-------|---------|-------------------|
| users | Authentication & Authorization | → departments, appointments |
| departments | Organization Structure | → users, appointments, services |
| patients | Patient Management | → appointments, records, billing |
| appointments | Scheduling | → patients, doctors, departments |
| medical_records | Medical History | → patients, appointments |
| prescriptions | Prescription Management | → patients, doctors, appointments |
| billing | Financial Management | → patients, appointments |
| services | Service Catalog | → departments |
| notifications | Communication | → users |
| settings | Configuration | Standalone |
| audit_logs | Activity Tracking | → users |

## 🚀 Usage Examples

### Get Patient with Appointments
```sql
SELECT p.*, COUNT(a.id) as appointment_count
FROM patients p
LEFT JOIN appointments a ON a.patient_id = p.id
WHERE p.id = 1
GROUP BY p.id;
```

### Get Doctor's Schedule
```sql
SELECT a.*, p.first_name, p.last_name
FROM appointments a
JOIN patients p ON p.id = a.patient_id
WHERE a.doctor_id = 1
AND DATE(a.scheduled_at) = CURDATE()
ORDER BY a.scheduled_at;
```

### Get Patient Billing Summary
```sql
SELECT b.*, SUM(bi.total_price) as items_total
FROM billing b
LEFT JOIN billing_items bi ON bi.billing_id = b.id
WHERE b.patient_id = 1
GROUP BY b.id;
```

## 🔒 Security Considerations

- All passwords are hashed using `password_hash()`
- Foreign keys ensure data integrity
- Indexes improve query performance
- Audit logs track all changes
- Soft deletes via status fields

## 📝 Notes

- All timestamps use `DATETIME` for precision
- Currency amounts use `DECIMAL(10,2)` for accuracy
- JSON fields for flexible data storage
- ENUMs for controlled value sets
- UTF8MB4 for full Unicode support

---

**Schema Version:** 1.0  
**Last Updated:** December 2025  
**Total Tables:** 13  
**Total Indexes:** 40+  
**Status:** ✅ Production Ready

