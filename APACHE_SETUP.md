# Apache Configuration Guide

If you're getting "404 Not Found" errors, follow these steps:

## Step 1: Enable mod_rewrite

1. Open XAMPP Control Panel
2. Click **Config** next to Apache
3. Select **httpd.conf**
4. Find this line (around line 166):
   ```apache
   #LoadModule rewrite_module modules/mod_rewrite.so
   ```
5. Remove the `#` to uncomment it:
   ```apache
   LoadModule rewrite_module modules/mod_rewrite.so
   ```
6. Save the file

## Step 2: Allow .htaccess Override

1. In the same `httpd.conf` file
2. Find the section for your DocumentRoot (around line 245):
   ```apache
   <Directory "C:/xampp/htdocs">
       Options Indexes FollowSymLinks
       AllowOverride None
       Require all granted
   </Directory>
   ```
3. Change `AllowOverride None` to `AllowOverride All`:
   ```apache
   <Directory "C:/xampp/htdocs">
       Options Indexes FollowSymLinks
       AllowOverride All
       Require all granted
   </Directory>
   ```
4. Save the file

## Step 3: Restart Apache

1. In XAMPP Control Panel
2. Click **Stop** next to Apache
3. Wait a few seconds
4. Click **Start** next to Apache

## Step 4: Test the Application

1. Open browser
2. Go to: `http://localhost/HealthCareCRM/public`
3. You should see the login page

## Alternative: Use PHP Built-in Server (No Apache Config Needed)

If Apache configuration is too complex, use PHP's built-in server:

1. Open Command Prompt or PowerShell
2. Navigate to project:
   ```bash
   cd C:\xampp\htdocs\HealthCareCRM
   ```
3. Start server:
   ```bash
   php -S localhost:8000 -t public
   ```
4. Open browser: `http://localhost:8000`

This method doesn't require Apache configuration!

## Troubleshooting

### Still getting 404 errors?

1. **Check .htaccess file exists:**
   - Should be in: `C:\xampp\htdocs\HealthCareCRM\public\.htaccess`

2. **Check file permissions:**
   - Make sure `.htaccess` is readable

3. **Check Apache error log:**
   - Location: `C:\xampp\apache\logs\error.log`
   - Look for rewrite-related errors

4. **Test with debug file:**
   - Access: `http://localhost/HealthCareCRM/public/debug-routing.php`
   - This will show routing information

### mod_rewrite not working?

- Make sure you restarted Apache after enabling it
- Check Apache error log for specific errors
- Try the PHP built-in server method instead

## Quick Test

After configuration, test these URLs:
- ✅ `http://localhost/HealthCareCRM/public/` - Should show login
- ✅ `http://localhost/HealthCareCRM/public/login` - Should show login
- ✅ `http://localhost/HealthCareCRM/public/dashboard` - Should redirect to login (if not logged in)

If all work, your setup is correct!

