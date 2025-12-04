# 🎓 Admin Course Management - Complete Setup Guide

## ✅ What's Been Created

The course management system is now **fully functional**! Admins can create, edit, and manage courses that students can purchase.

---

## 📋 Features Implemented

### 1. **Course Creation** (`admin/course-add.php`)
- ✅ Full course creation form
- ✅ Image upload with preview
- ✅ Rich course details
- ✅ Pricing and duration settings
- ✅ Status management (Active/Inactive)
- ✅ Featured course option

### 2. **Course Editing** (`admin/course-edit.php`)
- ✅ Edit all course details
- ✅ Update or replace thumbnail
- ✅ View course statistics
- ✅ Toggle status inline

### 3. **Course Listing** (`admin/courses.php`)
- ✅ View all courses
- ✅ Filter by category, status
- ✅ Search functionality
- ✅ Quick status toggle
- ✅ Delete courses
- ✅ Statistics dashboard

### 4. **Quick Setup** (`admin/course-quick-add.php`)
- ✅ Add 5 sample courses instantly
- ✅ Pre-configured professional courses
- ✅ Perfect for testing and demo

---

## 🚀 How to Launch Your First Course

### **Method 1: Quick Start (Recommended for Testing)**

1. **Login to Admin Panel**
   ```
   http://localhost/aditi-yoga/admin/login.php
   Email: admin@aditiyoga.com
   Password: admin123
   ```

2. **Go to Courses Section**
   - Click "Courses" in sidebar

3. **Click "Quick Add Samples"**
   - This adds 5 ready-to-use courses
   - Includes free and paid courses
   - All courses are active and purchasable

4. **Done!** Students can now browse and buy courses

---

### **Method 2: Create Custom Course**

1. **Go to Courses → Add New Course**

2. **Fill in Basic Information:**
   ```
   Title: 200-Hour Yoga Teacher Training
   Description: Comprehensive yoga teacher training...
   Category: Select from dropdown
   Level: Beginner/Intermediate/Advanced
   Price: 49999 (or 0 for free)
   Duration: 200 (hours)
   Language: English/Hindi/Sanskrit
   ```

3. **Add Course Content:**
   ```
   What You'll Learn:
   • Master 100+ yoga asanas
   • Learn pranayama techniques
   • Understand yoga philosophy
   
   Requirements:
   • Basic yoga experience
   • Yoga mat required
   
   Target Audience:
   • Aspiring yoga teachers
   • Serious practitioners
   ```

4. **Upload Thumbnail:**
   - Click "Choose File"
   - Select image (800x600px recommended)
   - Preview appears instantly

5. **Set Publishing Options:**
   - Status: **Active** (visible to students)
   - Featured: Check to show on homepage

6. **Click "Publish Course"**

7. **Course is Live!** 🎉

---

## 📊 Sample Courses Included

When you use "Quick Add Samples", you get:

| Course | Price | Duration | Level | Status |
|--------|-------|----------|-------|--------|
| 200-Hour YTT Certification | ₹49,999 | 200h | Beginner | Active |
| Hatha Yoga for Beginners | ₹2,999 | 30h | Beginner | Active |
| Advanced Pranayama & Meditation | ₹4,999 | 50h | Advanced | Active |
| Yoga for Back Pain Relief | ₹1,999 | 20h | Beginner | Active |
| FREE Intro to Yoga - 7 Day | ₹0 | 7h | Beginner | Active |

---

## 🛒 Student Purchase Flow

Once a course is active:

1. **Student Browses Courses**
   - Visits: `http://localhost/aditi-yoga/courses.php`
   - Sees all active courses
   - Can filter by category, level, price

2. **Views Course Details**
   - Clicks on course
   - Reads description
   - Checks "What You'll Learn"
   - Views price and duration

3. **Adds to Cart**
   - Clicks "Add to Cart" button
   - Can add multiple courses
   - Cart count updates in header

4. **Proceeds to Checkout**
   - Reviews cart items
   - Can apply coupon code
   - Enters billing information
   - Selects payment method

5. **Completes Purchase**
   - Makes payment
   - Receives confirmation
   - Course appears in "My Courses"

6. **Accesses Course**
   - Goes to dashboard
   - Clicks on enrolled course
   - Starts learning!

---

## 🎨 Course Fields Explained

### **Required Fields:**
- **Title**: Course name (e.g., "Hatha Yoga for Beginners")
- **Description**: Detailed overview (200-500 words)
- **Category**: Course category from dropdown
- **Price**: Amount in INR (0 = free)
- **Duration**: Total hours
- **Level**: Beginner/Intermediate/Advanced/All
- **Language**: English/Hindi/Sanskrit/Bilingual

### **Optional Fields:**
- **Thumbnail**: Course image
- **What You'll Learn**: Key learning outcomes
- **Requirements**: Prerequisites
- **Target Audience**: Who should take this

### **Publishing Options:**
- **Status**: 
  - `Active` = Visible and purchasable
  - `Inactive` = Hidden from students
- **Featured**: Shows on homepage

---

## 💡 Pro Tips

### **Pricing Strategy:**
```
Free Courses (₹0):
- Intro courses to attract students
- Sample lessons
- Community building

Budget Courses (₹999 - ₹2,999):
- Short courses (10-30 hours)
- Specific topics
- Beginner friendly

Premium Courses (₹5,000 - ₹50,000):
- Teacher training programs
- Comprehensive courses
- Certification programs
```

### **Course Titles:**
✅ **Good:**
- "200-Hour Yoga Teacher Training Certification"
- "Complete Hatha Yoga Course for Beginners"
- "Advanced Pranayama & Meditation Mastery"

❌ **Bad:**
- "yoga"
- "course 1"
- "learn yoga here"

### **Descriptions:**
- Write 200-500 words
- Include benefits and outcomes
- Mention what makes it unique
- Use bullet points for clarity

### **Images:**
- Size: 800x600px or 16:9 ratio
- Format: JPG, PNG, WebP
- Quality: High resolution
- Content: Yoga poses, peaceful settings

---

## 🔧 Managing Courses

### **Edit Course:**
1. Go to Courses page
2. Click pencil icon (Edit)
3. Update information
4. Click "Update Course"

### **Toggle Status:**
1. Click toggle icon
2. Active ↔ Inactive instantly
3. Students see/don't see course

### **Delete Course:**
1. Click trash icon
2. Confirm deletion
3. ⚠️ Cannot be undone!

### **View Statistics:**
- Total enrollments
- Average rating
- Revenue generated
- Student feedback

---

## 📁 File Structure

```
admin/
├── courses.php           # Course listing & management
├── course-add.php        # Create new course
├── course-edit.php       # Edit existing course
├── course-quick-add.php  # Add sample courses

uploads/
└── courses/              # Course thumbnails stored here
    ├── .htaccess        # Security settings
    └── index.php        # Prevent directory listing
```

---

## 🔒 Security Features

✅ Admin authentication required
✅ File upload validation (images only)
✅ SQL injection prevention
✅ XSS protection
✅ Secure file storage
✅ Directory listing blocked

---

## 🐛 Troubleshooting

### **Course Not Showing on Website:**
- Check status is "Active"
- Verify category is assigned
- Clear browser cache
- Check if price is set

### **Image Upload Failed:**
- Check file size (max 5MB)
- Use JPG, PNG, or WebP
- Verify uploads folder exists
- Check folder permissions (777)

### **Students Can't Purchase:**
- Ensure course status is "Active"
- Check price is set correctly
- Verify payment gateway configured
- Test with different browser

### **Course Not in Search Results:**
- Status must be "Active"
- Title/description must have keywords
- Category must be assigned

---

## 📈 Next Steps

After launching courses:

1. **Monitor Performance**
   - Check enrollment numbers
   - Read student reviews
   - Track revenue

2. **Optimize Courses**
   - Update descriptions based on feedback
   - Adjust pricing if needed
   - Add better images

3. **Marketing**
   - Feature popular courses on homepage
   - Create discount coupons
   - Send email campaigns

4. **Expand Catalog**
   - Add more courses regularly
   - Create course bundles
   - Offer seasonal programs

---

## 🎯 Quick Checklist

Before launching a course:

- [ ] Title is clear and descriptive
- [ ] Description is complete (200+ words)
- [ ] Price is set correctly
- [ ] Duration is accurate
- [ ] Level is appropriate
- [ ] Category is selected
- [ ] Thumbnail uploaded (800x600px)
- [ ] "What You'll Learn" filled out
- [ ] Requirements listed
- [ ] Target audience defined
- [ ] Status set to "Active"
- [ ] Preview as student

---

## 🎉 Success!

Your course management system is ready! You can now:

✅ Create unlimited courses
✅ Set any price (including free)
✅ Upload course images
✅ Manage course visibility
✅ Track enrollments
✅ Edit anytime

Students can:
✅ Browse all courses
✅ View course details
✅ Add to cart
✅ Purchase courses
✅ Access enrolled courses

---

## 📞 Support

For questions or issues:
- Check the `COURSE_MANAGEMENT_GUIDE.md` file
- Review admin dashboard statistics
- Test the student purchase flow

**Happy Teaching! 🧘‍♀️**
