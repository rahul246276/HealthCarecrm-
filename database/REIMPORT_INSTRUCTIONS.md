# Database Schema Re-import Instructions

## ⚠️ Important: Schema has been updated!

The database schema has been completely updated with **13 new tables** instead of the original 3. You need to re-import it.

## 🔄 Option 1: Fresh Start (Recommended for Testing)

If you don't have important data, drop and recreate:

### Step 1: Drop Existing Database
```sql
DROP DATABASE IF EXISTS healthcare_crm;
```

### Step 2: Create New Database
```sql
CREATE DATABASE healthcare_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### Step 3: Import New Schema
```bash
mysql -h127.0.0.1 -uroot -p healthcare_crm < database/schema.sql
```

**OR using phpMyAdmin:**
1. Go to `http://localhost/phpmyadmin`
2. Select `healthcare_crm` database
3. Click "Operations" tab
4. Click "Drop the database (DROP)"
5. Create new database: `healthcare_crm`
6. Click "Import" tab
7. Choose `database/schema.sql`
8. Click "Go"

---

## 🔄 Option 2: Keep Existing Data (Advanced)

If you have important data, you can:

### Step 1: Backup Existing Data
```bash
mysqldump -h127.0.0.1 -uroot -p healthcare_crm > backup_before_update.sql
```

### Step 2: Drop Only New Tables (if they exist)
```sql
DROP TABLE IF EXISTS departments;
DROP TABLE IF EXISTS medical_records;
DROP TABLE IF EXISTS prescriptions;
DROP TABLE IF EXISTS prescription_items;
DROP TABLE IF EXISTS billing;
DROP TABLE IF EXISTS billing_items;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS settings;
DROP TABLE IF EXISTS audit_logs;
```

### Step 3: Update Existing Tables
The schema.sql will create/update:
- `users` table (adds new columns)
- `patients` table (adds new columns)
- `appointments` table (adds new columns)

### Step 4: Create New Tables
Run only the CREATE TABLE statements for new tables from schema.sql

---

## ✅ Quick Command (Option 1 - Fresh Start)

**Windows PowerShell:**
```powershell
cd C:\xampp\htdocs\HealthCareCRM
mysql -h127.0.0.1 -uroot -p -e "DROP DATABASE IF EXISTS healthcare_crm; CREATE DATABASE healthcare_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -h127.0.0.1 -uroot -p healthcare_crm < database\schema.sql
```

**Note:** Press Enter when prompted for password (if no password) or enter your MySQL password.

---

## 🧪 Verify Import

After importing, verify:

```sql
USE healthcare_crm;
SHOW TABLES;
-- Should show 13 tables

SELECT COUNT(*) FROM users;
-- Should show at least 1 (demo admin)

SELECT COUNT(*) FROM departments;
-- Should show 5 departments

SELECT COUNT(*) FROM services;
-- Should show 5 services
```

---

## 📋 What's New in the Schema?

### New Tables Added:
1. ✅ **departments** - Medical departments
2. ✅ **medical_records** - Patient medical history
3. ✅ **prescriptions** - Doctor prescriptions
4. ✅ **prescription_items** - Prescription details
5. ✅ **billing** - Patient billing
6. ✅ **billing_items** - Invoice items
7. ✅ **services** - Service catalog
8. ✅ **notifications** - System notifications
9. ✅ **settings** - System settings
10. ✅ **audit_logs** - Activity logs

### Updated Tables:
- ✅ **users** - Added phone, specialization, department_id
- ✅ **patients** - Added blood_group, address, insurance, emergency contacts
- ✅ **appointments** - Added doctor_id, department_id, appointment_type, duration

---

## ⚠️ Important Notes

1. **Backup First:** If you have important data, backup before dropping
2. **Demo Data:** New schema includes demo data (admin, departments, services)
3. **Foreign Keys:** New schema has proper foreign key relationships
4. **Indexes:** All tables are properly indexed for performance

---

## 🆘 Troubleshooting

### Error: "Table already exists"
- Drop the database first (Option 1)
- Or drop individual tables

### Error: "Foreign key constraint fails"
- Make sure you're importing in the correct order
- The schema.sql handles this automatically

### Error: "Access denied"
- Check MySQL username/password
- Make sure MySQL is running in XAMPP

---

**Need Help?** Check the main `INSTALLATION.md` file for detailed setup instructions.

