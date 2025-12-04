# 📊 Database Viewer - User Guide

## Access the Database Viewer

**URL:** `http://localhost/aditi-yoga/admin/database-viewer.php`

**Or:** Click "Database Viewer" in the admin sidebar

---

## Features

### 🗂️ **Table Browser**
- View all database tables in the left sidebar
- See row count for each table
- Click any table to view its data

### 📋 **Table Structure**
- View column names and types
- See primary keys and indexes
- Check null constraints
- View default values

### 📊 **Table Data**
- Browse all rows in the table
- Pagination for large tables (50 rows per page)
- Truncated display for long text
- Hover to see full content

### 📈 **Quick Stats**
- Total users
- Total courses
- Total asanas, pranayama, meditation
- Total exam papers
- And more...

### 💾 **Export Data**
- Click "Export CSV" to download table data
- Opens in Excel/Google Sheets
- Perfect for backups or analysis

---

## How to Use

### View a Table
1. Go to Database Viewer
2. Click any table name in the left sidebar
3. See table structure and data

### Search for Data
1. Select the table
2. Use browser search (Ctrl+F)
3. Find specific values

### Export Table
1. Select the table
2. Click "Export CSV" button
3. Save the file

### Check Table Structure
1. Select the table
2. View "Table Structure" section
3. See all columns, types, and constraints

---

## Common Tables

### **users**
- All registered users
- Includes admins and students
- See roles, emails, registration dates

### **courses**
- All yoga courses
- Pricing, categories, status
- Enrollment counts

### **asanas**
- All yoga poses
- Names, descriptions, levels
- Images and videos

### **pranayama**
- Breathing techniques
- Instructions and benefits
- Audio guides

### **meditation**
- Meditation practices
- Durations and scripts
- Audio files

### **exam_papers**
- All exam papers
- Types, years, durations
- PDF files

### **exam_questions**
- Individual questions
- Options and answers
- Explanations and marks

### **orders**
- All course purchases
- Payment status
- Transaction details

---

## Tips

### 🔍 **Finding Specific Data**
- Use the table list to navigate
- Check row counts to find populated tables
- Use browser search within table data

### 📊 **Analyzing Data**
- Export to CSV for Excel analysis
- Check Quick Stats for overview
- Compare row counts across tables

### 🔧 **Troubleshooting**
- If data is missing, check the correct table
- Verify status fields (active/inactive)
- Check foreign key relationships

### 🛡️ **Security**
- Only admins can access
- Read-only view (no editing)
- Safe to browse and explore

---

## Quick Reference

| Table | Contains |
|-------|----------|
| users | All users and admins |
| courses | Yoga courses |
| categories | Course categories |
| asanas | Yoga poses |
| pranayama | Breathing techniques |
| meditation | Meditation practices |
| exam_papers | Exam papers |
| exam_questions | Exam questions |
| orders | Course purchases |
| enrollments | Course enrollments |
| blog_posts | Blog articles |
| therapy_conditions | Therapy protocols |
| coupons | Discount coupons |

---

## Keyboard Shortcuts

- **Ctrl+F** - Search in current page
- **Ctrl+Click** - Open table in new tab
- **Scroll** - Navigate long tables

---

## Need Help?

- All tables are listed in the sidebar
- Click any table to explore
- Use Export CSV for detailed analysis
- Check Quick Stats for overview

**Happy exploring!** 🎉
