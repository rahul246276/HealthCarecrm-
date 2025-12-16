# Healthcare CRM System

A modern, full-featured Healthcare Customer Relationship Management system built with PHP.

## 🚀 Quick Start

### Option 1: Using PHP Built-in Server (Recommended)

1. **Navigate to project directory:**
   ```bash
   cd C:\xampp\htdocs\HealthCareCRM
   ```

2. **Start the server:**
   ```bash
   php -S localhost:8000 -t public
   ```

3. **Open in browser:**
   ```
   http://localhost:8000
   ```

### Option 2: Using Apache (XAMPP)

1. **Access the application:**
   ```
   http://localhost/HealthCareCRM/public
   ```

   **Important:** Always use `/public` at the end of the URL!

2. **If you see directory listing:**
   - Make sure you're accessing `http://localhost/HealthCareCRM/public`
   - NOT `http://localhost/HealthCareCRM`

## 📋 Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- XAMPP (or similar local server)
- Web browser

## 🗄️ Database Setup

### Method 1: Using phpMyAdmin

1. Open `http://localhost/phpmyadmin`
2. Click "New" → Database name: `healthcare_crm` → Create
3. Select `healthcare_crm` → Click "Import" tab
4. Choose file: `database/schema.sql`
5. Click "Go"

### Method 2: Using Command Line

```bash
mysql -h127.0.0.1 -uroot -p -e "CREATE DATABASE IF NOT EXISTS healthcare_crm"
mysql -h127.0.0.1 -uroot -p healthcare_crm < database\schema.sql
```

## 🔐 Default Login

- **Email:** `admin@example.com`
- **Password:** `password`

## ✨ Features

- ✅ **User Authentication** - Secure login system
- ✅ **Patient Management** - Add, view, and manage patients
- ✅ **Appointment Scheduling** - Schedule and track appointments
- ✅ **Dashboard** - Real-time statistics and overview
- ✅ **Role-Based Access** - Different user roles (Admin, Doctor, Staff, Patient)
- ✅ **Modern UI** - Beautiful, responsive design
- ✅ **CSRF Protection** - Secure form submissions

## 📁 Project Structure

```
HealthCareCRM/
├── app/
│   ├── Core/           # Core framework classes
│   ├── Http/
│   │   ├── Controllers/ # Application controllers
│   │   └── Middleware/  # Middleware classes
│   ├── Models/         # Data models
│   ├── Repositories/   # Data access layer
│   ├── Services/       # Business logic
│   └── Views/          # View templates
├── bootstrap/          # Application bootstrap
├── config/             # Configuration files
├── database/           # Database schema
├── public/             # Public entry point
└── routes/             # Route definitions
```

## 🎨 UI Features

- Modern gradient design
- Bootstrap 5.3.2
- Bootstrap Icons
- Responsive layout
- Smooth animations
- Color-coded status badges
- Interactive cards and tables

## 🔧 Configuration

Edit `config/database.php` to match your MySQL settings:

```php
'host' => '127.0.0.1',
'database' => 'healthcare_crm',
'username' => 'root',
'password' => '', // Your MySQL password
```

## 🐛 Troubleshooting

### Issue: Directory listing instead of application

**Solution:** Use the correct URL:
- ✅ `http://localhost/HealthCareCRM/public`
- ❌ `http://localhost/HealthCareCRM`

### Issue: Database connection error

**Solution:**
1. Make sure MySQL is running in XAMPP
2. Verify database exists: `healthcare_crm`
3. Check credentials in `config/database.php`

### Issue: 404 Not Found

**Solution:**
1. Make sure you're using the built-in server OR accessing `/public` directory
2. Check `.htaccess` file exists in `public/` folder
3. Enable `mod_rewrite` in Apache

## 📝 License

This project is open source and available for educational purposes.

## 👨‍💻 Development

Built with:
- PHP 8.2+
- MySQL
- Bootstrap 5
- Custom MVC Framework

---

**Need Help?** Check the `INSTALLATION.md` file for detailed setup instructions.

