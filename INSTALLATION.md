# Healthcare CRM - Installation Guide

## Step-by-Step Database Setup

### Prerequisites
- XAMPP installed and running
- MySQL server running (via XAMPP Control Panel)
- PHP available (included with XAMPP)

---

## Method 1: Using phpMyAdmin (Easiest - Recommended for Beginners)

### Step 1: Start MySQL Server
1. Open **XAMPP Control Panel**
2. Click **Start** button next to **MySQL**
3. Wait until MySQL status shows as "Running" (green)

### Step 2: Open phpMyAdmin
1. Open your web browser
2. Go to: `http://localhost/phpmyadmin`
3. You should see the phpMyAdmin interface

### Step 3: Create Database
1. Click **"New"** in the left sidebar
2. In **"Database name"** field, type: `healthcare_crm`
3. In **"Collation"** dropdown, select: `utf8mb4_unicode_ci` (optional)
4. Click **"Create"** button
5. You should see `healthcare_crm` appear in the left sidebar

### Step 4: Import Schema
1. Click on **`healthcare_crm`** database in the left sidebar (to select it)
2. Click the **"Import"** tab at the top
3. Click **"Choose File"** button
4. Navigate to: `C:\xampp\htdocs\HealthCareCRM\database\schema.sql`
5. Select the file and click **"Open"**
6. Scroll down and click **"Go"** button
7. Wait for import to complete
8. You should see: **"Import has been successfully finished"**

### Step 5: Verify Setup
1. In the left sidebar, expand **`healthcare_crm`**
2. You should see 3 tables:
   - `appointments`
   - `patients`
   - `users`
3. Click on **`users`** table → Click **"Browse"** tab
4. You should see a demo admin user:
   - Email: `admin@example.com`
   - Password: `password`

**✅ Database setup complete!**

---

## Method 2: Using Command Line (For Advanced Users)

### Step 1: Open Command Prompt
1. Press `Windows Key + R`
2. Type `cmd` and press Enter
3. Or open PowerShell

### Step 2: Navigate to Project Folder
```bash
cd C:\xampp\htdocs\HealthCareCRM
```

### Step 3: Create Database
```bash
mysql -h127.0.0.1 -uroot -p -e "CREATE DATABASE IF NOT EXISTS healthcare_crm"
```
- When prompted for password:
  - If MySQL root has **no password**: Just press **Enter**
  - If MySQL root has a password: Type your password and press **Enter**

### Step 4: Import Schema
```bash
mysql -h127.0.0.1 -uroot -p healthcare_crm < database\schema.sql
```
- Enter password when prompted (or press Enter if no password)

### Step 5: Verify Setup
```bash
mysql -h127.0.0.1 -uroot -p -e "USE healthcare_crm; SHOW TABLES;"
```
- You should see: `appointments`, `patients`, `users`

**✅ Database setup complete!**

---

## Verify Database Connection

### Option 1: Run Test Script
1. Open browser and go to: `http://localhost/HealthCareCRM/test-db-connection.php`
2. Or run from command line:
   ```bash
   cd C:\xampp\htdocs\HealthCareCRM
   php test-db-connection.php
   ```
3. Check if all tests pass

### Option 2: Check Configuration
Open `config/database.php` and verify:
- `host` = `127.0.0.1` ✅
- `database` = `healthcare_crm` ✅
- `username` = `root` ✅
- `password` = `''` (empty) - **Change this if your MySQL root has a password**

---

## Run the Application

### Quick Start (PHP Built-in Server)
1. Open Command Prompt/PowerShell
2. Navigate to project:
   ```bash
   cd C:\xampp\htdocs\HealthCareCRM
   ```
3. Start server:
   ```bash
   php -S localhost:8000 -t public
   ```
4. Open browser: `http://localhost:8000`
5. Login with:
   - Email: `admin@example.com`
   - Password: `password`

### Using Apache (XAMPP)
1. Make sure Apache is running in XAMPP
2. Open browser: `http://localhost/HealthCareCRM/public`
3. Login with demo credentials

---

## Troubleshooting

### Error: "Database not found"
- **Solution**: Make sure you created the database `healthcare_crm`
- Run: `mysql -h127.0.0.1 -uroot -p -e "CREATE DATABASE healthcare_crm"`

### Error: "Access denied for user 'root'@'localhost'"
- **Solution**: Your MySQL root password is not empty
- Edit `config/database.php` and set the correct password on line 9

### Error: "Table doesn't exist"
- **Solution**: Import the schema file
- Run: `mysql -h127.0.0.1 -uroot -p healthcare_crm < database\schema.sql`

### Error: "Connection refused"
- **Solution**: Make sure MySQL is running in XAMPP Control Panel
- Click "Start" next to MySQL

### Can't see phpMyAdmin
- **Solution**: Make sure Apache is running in XAMPP
- Go to: `http://localhost/phpmyadmin`

---

## Default Login Credentials

After importing the schema, you can login with:

- **Email**: `admin@example.com`
- **Password**: `password`
- **Role**: Admin

---

## Database Structure

The database contains 3 main tables:

1. **users** - System users (admins, doctors, staff, patients)
2. **patients** - Patient records
3. **appointments** - Appointment scheduling

All tables are created automatically when you import `database/schema.sql`

---

## Need Help?

If you encounter any issues:
1. Run the test script: `php test-db-connection.php`
2. Check XAMPP Control Panel - ensure MySQL is running
3. Verify database configuration in `config/database.php`
4. Make sure you imported the schema file correctly

