# Aditi Yoga Platform - Installation Guide

## Quick Start Guide

Follow these steps to set up the Aditi Yoga Learning Platform on your local machine.

---

## Prerequisites

Before you begin, ensure you have:

- **XAMPP** (or WAMP/LAMP) installed
  - PHP 7.4 or higher
  - MySQL 5.7 or higher
  - Apache Web Server
- A web browser (Chrome, Firefox, Safari, or Edge)
- Basic knowledge of PHP and MySQL

---

## Step-by-Step Installation

### 1. Download and Place Files

1. Extract the project folder
2. Copy the `aditi-yoga` folder to your XAMPP htdocs directory:
   ```
   C:\xampp\htdocs\aditi-yoga
   ```

### 2. Start XAMPP Services

1. Open XAMPP Control Panel
2. Start **Apache** and **MySQL** services
3. Ensure both services show "Running" status

### 3. Create Database

1. Open your web browser and go to: `http://localhost/phpmyadmin`
2. Click on **"New"** in the left sidebar
3. Create a new database:
   - Database name: `aditi_yoga`
   - Collation: `utf8mb4_unicode_ci`
4. Click **"Create"**

### 4. Import Database Schema

1. Select the `aditi_yoga` database you just created
2. Click on the **"Import"** tab at the top
3. Click **"Choose File"** and navigate to:
   ```
   C:\xampp\htdocs\aditi-yoga\database\schema.sql
   ```
4. Click **"Go"** at the bottom of the page
5. Wait for the success message

### 5. Configure Database Connection

1. Open the file: `config/database.php`
2. Verify the database credentials (default XAMPP settings):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'aditi_yoga');
   ```
3. If your MySQL has a password, update `DB_PASS` accordingly

### 6. Create Upload Directories

Create the following folders in the project root if they don't exist:

```
aditi-yoga/
├── uploads/
│   ├── courses/
│   ├── profiles/
│   ├── resources/
│   ├── exams/
│   ├── asanas/
│   └── therapy/
```

**Windows Command:**
```cmd
cd C:\xampp\htdocs\aditi-yoga
mkdir uploads\courses uploads\profiles uploads\resources uploads\exams uploads\asanas uploads\therapy
```

### 7. Set Folder Permissions

Right-click on the `uploads` folder → Properties → Security → Edit
- Give "Full Control" to "Users" group
- Apply to all subfolders

### 8. Access the Application

Open your web browser and navigate to:

**Frontend:** `http://localhost/aditi-yoga`

**Admin Panel:** `http://localhost/aditi-yoga/admin`

---

## Default Login Credentials

### Admin Account
- **Email:** admin@aditiyoga.com
- **Password:** admin123

⚠️ **IMPORTANT:** Change the admin password immediately after first login!

---

## Verification Checklist

After installation, verify the following:

- [ ] Homepage loads without errors
- [ ] Can view courses page
- [ ] Can register a new user account
- [ ] Can login with test account
- [ ] Can access admin panel with admin credentials
- [ ] Database tables are created (check phpMyAdmin)
- [ ] Upload folders exist and are writable

---

## Common Issues and Solutions

### Issue 1: "Connection failed" Error
**Solution:** 
- Check if MySQL service is running in XAMPP
- Verify database credentials in `config/database.php`
- Ensure database `aditi_yoga` exists

### Issue 2: CSS/JS Not Loading
**Solution:**
- Clear browser cache (Ctrl + Shift + Delete)
- Check if `SITE_URL` in `config/config.php` is correct
- Verify Apache is running

### Issue 3: Upload Errors
**Solution:**
- Check folder permissions on `uploads/` directory
- Verify `upload_max_filesize` in php.ini (should be at least 100M)
- Restart Apache after changing php.ini

### Issue 4: Session Errors
**Solution:**
- Check if `session.save_path` in php.ini is writable
- Clear browser cookies
- Restart browser

### Issue 5: 404 Not Found
**Solution:**
- Ensure `.htaccess` file exists (if using URL rewriting)
- Check Apache's `mod_rewrite` is enabled
- Verify file paths are correct

---

## Configuration Options

### Site Settings (config/config.php)

```php
// Site Information
define('SITE_NAME', 'Aditi Yoga');
define('SITE_URL', 'http://localhost/aditi-yoga');
define('SITE_EMAIL', 'info@aditiyoga.com');

// File Upload Limits
define('MAX_FILE_SIZE', 100 * 1024 * 1024); // 100MB
define('MAX_IMAGE_SIZE', 5 * 1024 * 1024);  // 5MB
```

### Email Configuration

To enable email notifications, update in `config/config.php`:

```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
```

### Payment Gateway Setup

Payment gateways can be configured from the admin panel:
- Admin Panel → Settings → Payment Gateways
- Enter API keys for Razorpay, Stripe, or PayPal

---

## Testing the Installation

### Test User Registration
1. Go to: `http://localhost/aditi-yoga/register.php`
2. Fill in the registration form
3. Submit and verify redirect to login page

### Test Course Browsing
1. Go to: `http://localhost/aditi-yoga/courses.php`
2. Verify courses are displayed (will be empty initially)
3. Test filters and search

### Test Admin Panel
1. Go to: `http://localhost/aditi-yoga/admin`
2. Login with admin credentials
3. Verify dashboard statistics
4. Try adding a test course

---

## Adding Sample Data

### Add Sample Course (via phpMyAdmin)

```sql
INSERT INTO courses (title, slug, description, short_description, category_id, price, status, featured) 
VALUES (
    'Yoga Foundation Course',
    'yoga-foundation-course',
    'Learn the basics of yoga with this comprehensive foundation course.',
    'Perfect for beginners starting their yoga journey',
    1,
    999.00,
    'active',
    1
);
```

### Add Sample Category

```sql
INSERT INTO categories (name, slug, description, status) 
VALUES (
    'Foundation Courses',
    'foundation-courses',
    'Basic yoga foundation programs',
    'active'
);
```

---

## Next Steps

After successful installation:

1. **Change Admin Password**
   - Login to admin panel
   - Go to Profile → Change Password

2. **Configure Site Settings**
   - Admin Panel → Settings
   - Update site name, email, currency, tax rates

3. **Add Categories**
   - Admin Panel → Categories
   - Create course categories

4. **Add Courses**
   - Admin Panel → Courses → Add New
   - Upload course content

5. **Configure Payment Gateway**
   - Admin Panel → Settings → Payment
   - Add API keys for your preferred gateway

6. **Test Complete Flow**
   - Register as a student
   - Browse and purchase a course
   - Verify enrollment

---

## Security Recommendations

Before going live (production):

1. **Change Database Password**
   ```sql
   ALTER USER 'root'@'localhost' IDENTIFIED BY 'strong_password';
   ```

2. **Update Admin Credentials**
   - Change default admin email and password

3. **Enable HTTPS**
   - Get SSL certificate
   - Update SITE_URL to use https://

4. **Disable Error Display**
   ```php
   // In config/config.php
   error_reporting(0);
   ini_set('display_errors', 0);
   ```

5. **Secure Upload Directory**
   - Add .htaccess to prevent PHP execution in uploads/

6. **Regular Backups**
   - Backup database daily
   - Backup uploaded files weekly

---

## Support

If you encounter issues:

1. Check the error logs:
   - PHP errors: `C:\xampp\apache\logs\error.log`
   - MySQL errors: `C:\xampp\mysql\data\*.err`

2. Enable debug mode temporarily:
   ```php
   // In config/config.php
   error_reporting(E_ALL);
   ini_set('display_errors', 1);
   ```

3. Check browser console for JavaScript errors (F12)

4. Verify all prerequisites are met

---

## Updating the Application

To update to a newer version:

1. **Backup Current Installation**
   - Export database from phpMyAdmin
   - Copy uploads/ folder

2. **Replace Files**
   - Keep config/config.php and config/database.php
   - Replace all other files

3. **Run Update Scripts**
   - Check for database migration files
   - Import any new schema changes

4. **Clear Cache**
   - Clear browser cache
   - Restart Apache

---

## Uninstallation

To completely remove the application:

1. Delete the project folder:
   ```
   C:\xampp\htdocs\aditi-yoga
   ```

2. Drop the database:
   ```sql
   DROP DATABASE aditi_yoga;
   ```

---

## Additional Resources

- **PHP Documentation:** https://www.php.net/docs.php
- **MySQL Documentation:** https://dev.mysql.com/doc/
- **Bootstrap 5:** https://getbootstrap.com/docs/5.3/
- **XAMPP Guide:** https://www.apachefriends.org/

---

**Installation Complete!** 🎉

You're now ready to use the Aditi Yoga Learning Platform. Start by logging into the admin panel and adding your first course.

For questions or issues, refer to the README.md file or check the inline code documentation.
