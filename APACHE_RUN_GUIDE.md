# 🚀 Apache Server - Step by Step Guide

## Complete Step-by-Step Instructions for Apache

---

## 📋 STEP 1: Start Apache & MySQL

### 1.1 Open XAMPP Control Panel
- Windows Start menu se "XAMPP Control Panel" search karo
- Ya directly open karo: `C:\xampp\xampp-control.exe`

### 1.2 Start Services
- **Apache** ke saamne **"Start"** button click karo
- **MySQL** ke saamne **"Start"** button click karo
- Dono ke status **"Running"** (green) dikhna chahiye
- Agar red dikhe, port conflict ho sakta hai (usually port 80 or 3306)

---

## 📋 STEP 2: Configure Apache (Important!)

### 2.1 Enable mod_rewrite

1. XAMPP Control Panel mein
2. Apache ke saamne **"Config"** button click karo
3. **"httpd.conf"** select karo
4. File open hogi (Notepad ya default editor mein)

5. **Ctrl+F** press karo (Find)
6. Search karo: `rewrite_module`
7. Yeh line dhundho:
   ```apache
   #LoadModule rewrite_module modules/mod_rewrite.so
   ```
8. Line ke aage se **`#`** hatao:
   ```apache
   LoadModule rewrite_module modules/mod_rewrite.so
   ```
9. **Ctrl+S** press karo (Save)

### 2.2 Allow .htaccess Override

1. Same file (`httpd.conf`) mein
2. **Ctrl+F** press karo
3. Search karo: `AllowOverride None`
4. Yeh section dhundho:
   ```apache
   <Directory "C:/xampp/htdocs">
       Options Indexes FollowSymLinks
       AllowOverride None
       Require all granted
   </Directory>
   ```
5. `AllowOverride None` ko `AllowOverride All` mein change karo:
   ```apache
   <Directory "C:/xampp/htdocs">
       Options Indexes FollowSymLinks
       AllowOverride All
       Require all granted
   </Directory>
   ```
6. **Ctrl+S** press karo (Save)

### 2.3 Restart Apache

1. XAMPP Control Panel mein wapas jao
2. Apache ke saamne **"Stop"** click karo
3. 3-5 seconds wait karo
4. Apache ke saamne **"Stop"** click karo (phir se Start button dikhega)
5. **"Start"** click karo
6. Status **"Running"** (green) dikhna chahiye

---

## 📋 STEP 3: Import Database

### 3.1 Open phpMyAdmin

1. Browser kholo (Chrome, Firefox, Edge)
2. URL type karo: `http://localhost/phpmyadmin`
3. Enter press karo

### 3.2 Create Database

1. Left side mein **"New"** click karo
2. Database name: `healthcare_crm` type karo
3. Collation: `utf8mb4_unicode_ci` select karo (optional)
4. **"Create"** button click karo
5. Left sidebar mein `healthcare_crm` dikhna chahiye

### 3.3 Import Schema

1. Left sidebar mein **`healthcare_crm`** click karo (select karo)
2. Top mein **"Import"** tab click karo
3. **"Choose File"** button click karo
4. File explorer mein jao:
   - Path: `C:\xampp\htdocs\HealthCareCRM\database\`
   - File: `schema.sql` select karo
5. **"Open"** click karo
6. Page ke neeche scroll karo
7. **"Go"** button click karo
8. Wait karo - "Import has been successfully finished" message dikhna chahiye

### 3.4 Verify Database

1. Left sidebar mein `healthcare_crm` expand karo
2. **13 tables** dikhni chahiye:
   - users
   - departments
   - patients
   - appointments
   - medical_records
   - prescriptions
   - prescription_items
   - billing
   - billing_items
   - services
   - notifications
   - settings
   - audit_logs

---

## 📋 STEP 4: Test Database Connection

### 4.1 Open Test File

1. Browser mein new tab kholo
2. URL: `http://localhost/HealthCareCRM/test-db-connection.php`
3. Enter press karo

### 4.2 Check Results

Agar sab theek hai, yeh dikhna chahiye:
- ✅ Connection successful!
- ✅ All tables exist
- ✅ Demo data present

Agar error dikhe, database import check karo.

---

## 📋 STEP 5: Run Application

### 5.1 Open Application URL

**Important:** Correct URL use karo!

1. Browser mein new tab kholo
2. URL type karo: `http://localhost/HealthCareCRM/public`
3. **Enter press karo**

**Note:** `/public` zaroori hai! Without `/public` 404 error aayega.

### 5.2 What You Should See

Agar sab theek hai:
- ✅ Beautiful login page
- ✅ "Healthcare CRM" title
- ✅ Email and Password fields
- ✅ "Sign In" button
- ✅ Demo credentials box

---

## 📋 STEP 6: Login & Test

### 6.1 Login

1. Email field mein: `admin@example.com` type karo
2. Password field mein: `password` type karo
3. **"Sign In"** button click karo
4. Dashboard page khulna chahiye

### 6.2 Test Dashboard

Dashboard mein yeh dikhna chahiye:
- ✅ Welcome message
- ✅ 3 colorful stat cards (Patients, Appointments, Team Members)
- ✅ Upcoming Appointments table
- ✅ Quick Actions section
- ✅ Navigation bar (Dashboard, Patients, Appointments)
- ✅ Footer with Anra Solutions credit

### 6.3 Test Patients Page

1. Top navigation mein **"Patients"** click karo
2. URL: `http://localhost/HealthCareCRM/public/patients`
3. Yeh dikhna chahiye:
   - ✅ "Add Patient" form (left side)
   - ✅ "Recent Patients" table (right side)
   - ✅ Form fields: First name, Last name, Email, Phone, etc.

4. **Test Add Patient:**
   - First name: `John`
   - Last name: `Doe`
   - Email: `john@example.com`
   - Phone: `9876543210`
   - Gender: `Male` select karo
   - DOB: `1990-01-15` select karo
   - **"Save Patient"** button click karo
   - Success message dikhna chahiye
   - New patient table mein dikhna chahiye

### 6.4 Test Appointments Page

1. Top navigation mein **"Appointments"** click karo
2. URL: `http://localhost/HealthCareCRM/public/appointments`
3. Yeh dikhna chahiye:
   - ✅ "Schedule Appointment" form (left side)
   - ✅ "Upcoming" appointments table (right side)

4. **Test Schedule Appointment:**
   - Patient dropdown se patient select karo
   - Date & Time select karo
   - Doctor: `Dr. Sharma` type karo
   - Reason: `Regular checkup` type karo
   - Status: `Scheduled` (default)
   - **"Create Appointment"** button click karo
   - Success message dikhna chahiye
   - New appointment table mein dikhna chahiye

### 6.5 Test Logout

1. Top right corner mein **"Logout"** button click karo
2. Login page par wapas jana chahiye
3. Direct `/dashboard` access try karo - login page par redirect hona chahiye (security check)

---

## 🐛 Troubleshooting

### Problem 1: Still Getting 404 Error

**Check:**
1. ✅ Correct URL use kar rahe ho? (`/public` zaroori hai)
2. ✅ Apache running hai? (XAMPP Control Panel mein check karo)
3. ✅ mod_rewrite enabled hai? (Step 2.1 check karo)
4. ✅ AllowOverride All set hai? (Step 2.2 check karo)
5. ✅ `.htaccess` file exists? (`C:\xampp\htdocs\HealthCareCRM\public\.htaccess`)

**Solution:**
- URL: `http://localhost/HealthCareCRM/public` (with `/public`)
- Ya Apache restart karo

### Problem 2: Database Connection Error

**Check:**
1. ✅ MySQL running hai?
2. ✅ Database `healthcare_crm` exists?
3. ✅ `config/database.php` mein correct credentials?

**Solution:**
- Database import dobara karo (Step 3)
- `test-db-connection.php` run karo

### Problem 3: Login Not Working

**Check:**
1. ✅ Database mein admin user hai?
   ```sql
   SELECT * FROM users WHERE email = 'admin@example.com';
   ```
2. ✅ Password correct hai? (`password`)

**Solution:**
- Database import dobara karo
- Ya manually user create karo

### Problem 4: Pages Not Loading

**Check:**
1. ✅ All files present hai?
2. ✅ Browser console mein errors? (F12 press karo)
3. ✅ Apache error log check karo: `C:\xampp\apache\logs\error.log`

---

## ✅ Success Checklist

Agar sab theek hai, yeh sab work karna chahiye:

- [ ] Apache running (green in XAMPP)
- [ ] MySQL running (green in XAMPP)
- [ ] Database imported (13 tables)
- [ ] Login page opens (`/public` URL)
- [ ] Can login with admin credentials
- [ ] Dashboard shows statistics
- [ ] Can add patients
- [ ] Can schedule appointments
- [ ] Can logout
- [ ] All pages have footer
- [ ] Navigation works

---

## 🎯 Quick Reference URLs

**Application:**
- Login: `http://localhost/HealthCareCRM/public`
- Dashboard: `http://localhost/HealthCareCRM/public/dashboard`
- Patients: `http://localhost/HealthCareCRM/public/patients`
- Appointments: `http://localhost/HealthCareCRM/public/appointments`

**Test Files:**
- Database Test: `http://localhost/HealthCareCRM/test-db-connection.php`
- PHP Test: `http://localhost/HealthCareCRM/public/test.php`
- phpMyAdmin: `http://localhost/phpmyadmin`

**Login Credentials:**
- Email: `admin@example.com`
- Password: `password`

---

## 📝 Important Notes

1. **Always use `/public` in URL** - Without it, 404 error aayega
2. **Apache must be running** - Check XAMPP Control Panel
3. **Database must be imported** - Check phpMyAdmin
4. **mod_rewrite must be enabled** - Check httpd.conf
5. **AllowOverride All** - Check httpd.conf

---

## 🎉 You're Done!

Agar sab steps follow kiye, application ab run hona chahiye!

**Next Steps:**
- Test all features
- Add more patients
- Schedule appointments
- Explore the system

**Need Help?** Check error logs ya specific error message share karo.

---

**Last Updated:** December 2025

