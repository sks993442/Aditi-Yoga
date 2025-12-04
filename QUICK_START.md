# 🚀 Quick Start Guide - Aditi Yoga Platform

Get up and running in 5 minutes!

---

## ⚡ Prerequisites

- XAMPP installed and running
- Web browser
- 5 minutes of your time

---

## 📋 Installation Steps

### 1️⃣ Start XAMPP
```
Open XAMPP Control Panel
Start Apache ✅
Start MySQL ✅
```

### 2️⃣ Create Database
```
1. Go to: http://localhost/phpmyadmin
2. Click "New" → Database name: aditi_yoga
3. Click "Create"
```

### 3️⃣ Import Database
```
1. Select "aditi_yoga" database
2. Click "Import" tab
3. Choose file: C:\xampp\htdocs\aditi-yoga\database\schema.sql
4. Click "Go"
5. Wait for success message ✅
```

### 4️⃣ Create Upload Folders
```cmd
cd C:\xampp\htdocs\aditi-yoga
mkdir uploads\courses uploads\profiles uploads\resources uploads\exams uploads\asanas uploads\therapy
```

### 5️⃣ Access the Site
```
Frontend: http://localhost/aditi-yoga
Admin: http://localhost/aditi-yoga/admin
```

---

## 🔑 Default Login

**Admin Account:**
- Email: `admin@aditiyoga.com`
- Password: `admin123`

⚠️ **Change password after first login!**

---

## ✅ Verify Installation

Check these URLs work:
- ✅ Homepage: http://localhost/aditi-yoga
- ✅ Courses: http://localhost/aditi-yoga/courses.php
- ✅ Login: http://localhost/aditi-yoga/login.php
- ✅ Admin: http://localhost/aditi-yoga/admin

---

## 🎯 Next Steps

1. **Login to Admin Panel**
   - Go to: http://localhost/aditi-yoga/admin
   - Use default credentials
   - Change password

2. **Add Sample Course**
   - Admin → Courses → Add New
   - Fill in course details
   - Upload thumbnail
   - Set price and status

3. **Test User Registration**
   - Go to: http://localhost/aditi-yoga/register.php
   - Create test account
   - Login and browse

4. **Test Shopping Cart**
   - Browse courses
   - Add to cart
   - View cart
   - Test checkout flow

---

## 🐛 Common Issues

### "Connection failed" Error
```
✅ Check MySQL is running in XAMPP
✅ Verify database name is "aditi_yoga"
✅ Check config/database.php credentials
```

### CSS Not Loading
```
✅ Clear browser cache (Ctrl + Shift + Delete)
✅ Check Apache is running
✅ Verify SITE_URL in config/config.php
```

### Upload Errors
```
✅ Check uploads/ folder exists
✅ Set folder permissions (Full Control)
✅ Check php.ini upload_max_filesize
```

---

## 📚 Documentation

- **Full Guide**: INSTALLATION.md
- **Project Info**: README.md
- **Summary**: PROJECT_SUMMARY.md

---

## 🎉 You're Ready!

Start building your yoga learning platform!

**Need Help?**
- Check INSTALLATION.md for detailed guide
- Review inline code comments
- Check error logs in XAMPP

---

**Happy Coding! 🧘‍♀️**
