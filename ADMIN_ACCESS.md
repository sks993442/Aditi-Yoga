# 🔐 Admin Access Guide

Complete guide to accessing and managing the admin panel.

---

## 🚀 Quick Access

### **Admin Login Page**
```
http://localhost/aditi-yoga/admin/login.php
```

### **Admin Dashboard** (after login)
```
http://localhost/aditi-yoga/admin
```

---

## 🔑 Default Admin Credentials

**Email:** `admin@aditiyoga.com`  
**Password:** `admin123`

⚠️ **IMPORTANT:** Change this password immediately after first login!

---

## 📋 Setup Checklist

Before accessing admin panel, ensure:

- [ ] **XAMPP Services Running**
  - Apache: ✅ Running
  - MySQL: ✅ Running

- [ ] **Database Setup**
  - Database `aditi_yoga` created
  - Schema imported from `database/schema.sql`

- [ ] **Admin User Created**
  - Run: `http://localhost/aditi-yoga/create-admin.php`
  - Or manually insert admin user in database

- [ ] **Upload Folders Created**
  - `uploads/courses/`
  - `uploads/profiles/`
  - `uploads/resources/`
  - `uploads/exams/`
  - `uploads/asanas/`
  - `uploads/therapy/`

---

## 🎯 Step-by-Step Access

### **Step 1: Run Diagnostic**
```
http://localhost/aditi-yoga/test-setup.php
```
This checks if everything is configured correctly.

### **Step 2: Create Admin User**
```
http://localhost/aditi-yoga/create-admin.php
```
This creates the default admin account.

### **Step 3: Login**
```
http://localhost/aditi-yoga/admin/login.php
```
Use the default credentials to login.

### **Step 4: Access Dashboard**
After successful login, you'll be redirected to:
```
http://localhost/aditi-yoga/admin
```

---

## 🌐 Multiple Ways to Access Admin

### **Method 1: Direct Admin Login**
- Go to: `http://localhost/aditi-yoga/admin/login.php`
- Enter admin credentials
- Access dashboard

### **Method 2: Via Regular Login**
- Go to: `http://localhost/aditi-yoga/login.php`
- Click "Admin Login" link at the bottom
- Enter admin credentials
- Access dashboard

### **Method 3: Direct Dashboard URL**
- Go to: `http://localhost/aditi-yoga/admin`
- If not logged in, redirects to admin login
- Enter credentials
- Access dashboard

---

## 🛠️ Admin Panel Features

Once logged in, you can access:

### **Dashboard**
- View statistics (users, courses, orders, revenue)
- Recent orders overview
- Recent users list
- Quick actions

### **Courses Management**
- Add/Edit/Delete courses
- Upload course materials
- Set pricing and discounts
- Manage course status

### **Categories**
- Create course categories
- Edit category details
- Organize courses

### **Orders Management**
- View all orders
- Process refunds
- Track payments
- Order details

### **Users Management**
- View all users
- Block/Unblock users
- View user details
- Manage roles

### **Coupons**
- Create discount codes
- Set expiry dates
- Track usage
- Manage active coupons

### **Practice Library**
- Add asanas
- Upload pranayama guides
- Create meditation sessions
- Manage sequences

### **Exam Vault**
- Upload exam papers
- Add mock tests
- Upload solutions
- Manage exam categories

### **Therapy Hub**
- Add health conditions
- Create therapy protocols
- Upload resources
- Safety guidelines

### **Blog Management**
- Create blog posts
- Manage articles
- Categories and tags

### **Settings**
- Site configuration
- Payment gateway setup
- Email settings
- Tax configuration

---

## 🔒 Security Features

### **Access Control**
- Only users with `role = 'admin'` can access
- Automatic redirect if not authorized
- Session-based authentication

### **Password Security**
- Passwords hashed with bcrypt
- Minimum 6 characters required
- Change password option in profile

### **Session Management**
- Secure session handling
- Auto-logout on inactivity
- Remember me option (30 days)

---

## 🐛 Troubleshooting

### **Issue: Can't Access Admin Login**
**Solution:**
```
1. Check Apache is running
2. Verify URL: http://localhost/aditi-yoga/admin/login.php
3. Clear browser cache
```

### **Issue: "Access Denied" Message**
**Solution:**
```
1. Verify user role is 'admin' in database
2. Check users table: SELECT * FROM users WHERE email = 'admin@aditiyoga.com'
3. Update role: UPDATE users SET role = 'admin' WHERE email = 'admin@aditiyoga.com'
```

### **Issue: "Invalid Credentials"**
**Solution:**
```
1. Run create-admin.php to reset admin user
2. Or manually reset password in database
3. Use: http://localhost/aditi-yoga/create-admin.php
```

### **Issue: Blank Admin Page**
**Solution:**
```
1. Check PHP error logs in XAMPP
2. Verify all admin files exist
3. Check database connection
4. Run test-setup.php for diagnosis
```

### **Issue: Session Expired**
**Solution:**
```
1. Login again
2. Check "Remember me" for longer sessions
3. Verify session settings in php.ini
```

---

## 📊 Database Admin User

If you need to manually create or verify admin user:

### **Check Admin User**
```sql
SELECT * FROM users WHERE email = 'admin@aditiyoga.com';
```

### **Create Admin User Manually**
```sql
INSERT INTO users (name, email, password, role, status, created_at) 
VALUES (
    'Admin User',
    'admin@aditiyoga.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: admin123
    'admin',
    'active',
    NOW()
);
```

### **Update User to Admin**
```sql
UPDATE users 
SET role = 'admin', status = 'active' 
WHERE email = 'admin@aditiyoga.com';
```

### **Reset Admin Password**
```sql
UPDATE users 
SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
WHERE email = 'admin@aditiyoga.com';
-- This sets password to: admin123
```

---

## 🎨 Admin Panel Design

### **Features**
- Gradient purple sidebar
- Responsive layout
- Mobile-friendly
- Clean dashboard
- Easy navigation

### **Color Scheme**
- Primary: Purple gradient (#667eea to #764ba2)
- Background: Light gray (#f8f9fa)
- Text: Dark gray (#1f2937)

---

## 📱 Mobile Access

The admin panel is fully responsive:

- **Desktop**: Full sidebar + content area
- **Tablet**: Collapsible sidebar
- **Mobile**: Hamburger menu + bottom nav

Access from mobile browser:
```
http://your-ip-address/aditi-yoga/admin/login.php
```

---

## 🔄 Logout

To logout from admin panel:

1. Click "Logout" in sidebar
2. Or go to: `http://localhost/aditi-yoga/logout.php`
3. You'll be redirected to login page

---

## ✅ Post-Login Checklist

After first login:

- [ ] Change default password
- [ ] Update admin email
- [ ] Configure site settings
- [ ] Set up payment gateways
- [ ] Add course categories
- [ ] Upload first course
- [ ] Test user registration
- [ ] Test course purchase flow

---

## 📞 Support

If you encounter issues:

1. Run diagnostic: `test-setup.php`
2. Check XAMPP error logs
3. Verify database connection
4. Review PHP error messages
5. Check browser console (F12)

---

## 🎉 You're All Set!

**Admin Login URL:**
```
http://localhost/aditi-yoga/admin/login.php
```

**Default Credentials:**
- Email: `admin@aditiyoga.com`
- Password: `admin123`

**Remember:** Change the password after first login!

---

**Happy Managing! 🚀**
