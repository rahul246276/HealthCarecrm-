# Quick Fix for "404 Not Found" Errors

## 🚨 Immediate Solution (Easiest)

**Use PHP Built-in Server - No Apache Configuration Needed!**

1. Open **Command Prompt** or **PowerShell**
2. Type these commands:
   ```bash
   cd C:\xampp\htdocs\HealthCareCRM
   php -S localhost:8000 -t public
   ```
3. Open browser: `http://localhost:8000`
4. ✅ Done! No Apache configuration needed.

---

## 🔧 Fix Apache Configuration (If you want to use Apache)

### Step 1: Enable mod_rewrite

1. Open **XAMPP Control Panel**
2. Click **Config** → **httpd.conf** (next to Apache)
3. Press **Ctrl+F** and search for: `rewrite_module`
4. Find this line:
   ```apache
   #LoadModule rewrite_module modules/mod_rewrite.so
   ```
5. Remove the `#`:
   ```apache
   LoadModule rewrite_module modules/mod_rewrite.so
   ```
6. Save (Ctrl+S)

### Step 2: Allow .htaccess

1. In the same file, search for: `AllowOverride None`
2. Find this section:
   ```apache
   <Directory "C:/xampp/htdocs">
       Options Indexes FollowSymLinks
       AllowOverride None
       Require all granted
   </Directory>
   ```
3. Change to:
   ```apache
   <Directory "C:/xampp/htdocs">
       Options Indexes FollowSymLinks
       AllowOverride All
       Require all granted
   </Directory>
   ```
4. Save (Ctrl+S)

### Step 3: Restart Apache

1. In XAMPP Control Panel
2. Click **Stop** (Apache)
3. Wait 3 seconds
4. Click **Start** (Apache)

### Step 4: Test

1. Go to: `http://localhost/HealthCareCRM/public/test.php`
2. If you see "PHP is Working!" → Apache is configured ✅
3. Go to: `http://localhost/HealthCareCRM/public/`
4. Should show login page ✅

---

## 🧪 Test Files

I've created test files to help debug:

1. **Test PHP:** `http://localhost/HealthCareCRM/public/test.php`
   - Verifies PHP is working

2. **Debug Routing:** `http://localhost/HealthCareCRM/public/debug-routing.php`
   - Shows routing information

---

## ❓ Still Not Working?

### Check These:

1. **.htaccess file exists?**
   - Location: `C:\xampp\htdocs\HealthCareCRM\public\.htaccess`
   - Should contain rewrite rules

2. **Apache error log:**
   - Location: `C:\xampp\apache\logs\error.log`
   - Check for errors

3. **File permissions:**
   - Make sure files are readable

4. **Try the PHP server method** (easiest, no config needed)

---

## ✅ Recommended: Use PHP Built-in Server

This is the **easiest and fastest** way to run the application:

```bash
cd C:\xampp\htdocs\HealthCareCRM
php -S localhost:8000 -t public
```

Then access: `http://localhost:8000`

**Advantages:**
- ✅ No Apache configuration
- ✅ Works immediately
- ✅ Perfect for development
- ✅ No mod_rewrite needed

---

## 📞 Need More Help?

1. Check `APACHE_SETUP.md` for detailed instructions
2. Check `INSTALLATION.md` for full setup guide
3. Run `test.php` to verify PHP is working
4. Check Apache error logs

