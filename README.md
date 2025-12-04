# Aditi Yoga Learning Platform

A comprehensive yoga learning platform with e-commerce functionality, built with PHP, MySQL, and Bootstrap 5.

## Features

### User Features
- **Authentication System**
  - User registration with role selection (Beginner, Practitioner, Teacher, Therapy)
  - Login/Logout functionality
  - Password reset via email
  - Profile management

- **Course Management**
  - Browse courses with filters (category, level, price)
  - Search functionality
  - Course details with preview videos
  - Reviews and ratings
  - Related courses suggestions

- **E-Commerce**
  - Shopping cart
  - Secure checkout
  - Multiple payment gateways (Razorpay, Stripe, PayPal)
  - Coupon/discount codes
  - Order history
  - Download purchased courses

- **Learning Features**
  - Practice Library (Asanas, Pranayama, Meditation)
  - Exam Vault (YCB, UGC-NET, NIOS papers)
  - Mock tests with timer
  - Progress tracking
  - Certificates on completion

- **Therapy Hub**
  - Condition-specific yoga protocols
  - Safety guidelines
  - Case studies

- **Community**
  - Forum discussions
  - Blog/Articles
  - Events and retreats
  - Newsletter subscription

### Admin Features
- **Dashboard**
  - Analytics and statistics
  - Revenue tracking
  - User management

- **Course Management**
  - Add/Edit/Delete courses
  - Upload videos and resources
  - Manage categories
  - Set pricing and discounts

- **Order Management**
  - View all orders
  - Process refunds
  - Transaction history

- **Content Management**
  - Manage practice library
  - Upload exam papers
  - Moderate forum
  - Manage blog posts

- **User Management**
  - View all users
  - Block/unblock users
  - View purchase history

- **Settings**
  - Payment gateway configuration
  - Tax settings
  - Email templates
  - Site settings

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5, Font Awesome
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Payment Gateways**: Razorpay, Stripe, PayPal

## Installation

### Prerequisites
- XAMPP/WAMP/LAMP (PHP 7.4+, MySQL 5.7+)
- Web browser
- Text editor (optional)

### Setup Instructions

1. **Clone or Download**
   ```
   Place the project folder in your htdocs directory
   Path: C:\xampp\htdocs\aditi-yoga
   ```

2. **Database Setup**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `aditi_yoga`
   - Import the database schema:
     - Go to the database
     - Click on "Import" tab
     - Select file: `database/schema.sql`
     - Click "Go"

3. **Configuration**
   - Open `config/database.php`
   - Update database credentials if needed:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'aditi_yoga');
     ```

4. **Create Upload Directories**
   Create the following folders in the project root:
   ```
   uploads/
   ├── courses/
   ├── profiles/
   ├── resources/
   └── exams/
   ```

5. **Set Permissions**
   - Make upload directories writable (chmod 755 or 777)

6. **Access the Application**
   - Frontend: http://localhost/aditi-yoga
   - Admin Panel: http://localhost/aditi-yoga/admin
   - Default Admin Credentials:
     - Email: admin@aditiyoga.com
     - Password: admin123

## Project Structure

```
aditi-yoga/
├── admin/                  # Admin panel
│   ├── index.php
│   ├── courses.php
│   ├── orders.php
│   └── users.php
├── api/                    # API endpoints
│   ├── add-to-cart.php
│   ├── cart-count.php
│   └── apply-coupon.php
├── assets/                 # Static assets
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   └── images/
├── config/                 # Configuration files
│   ├── config.php
│   └── database.php
├── database/               # Database files
│   └── schema.sql
├── includes/               # Reusable components
│   ├── header.php
│   ├── footer.php
│   └── auth.php
├── uploads/                # User uploads
├── index.php               # Homepage
├── courses.php             # Course listing
├── course-details.php      # Course details
├── cart.php                # Shopping cart
├── checkout.php            # Checkout page
├── login.php               # Login page
├── register.php            # Registration page
├── dashboard.php           # User dashboard
└── README.md               # This file
```

## Default Credentials

### Admin Account
- Email: admin@aditiyoga.com
- Password: admin123

**Important**: Change the default admin password after first login!

## Features Implementation Status

✅ Completed:
- Database schema
- Authentication system
- Course listing and details
- Shopping cart
- Checkout process
- Responsive design (mobile/desktop)
- User dashboard structure

🚧 To Be Implemented:
- Payment gateway integration (Razorpay/Stripe/PayPal)
- Admin dashboard
- Practice library (Asanas, Pranayama, Meditation)
- Exam vault with mock tests
- Therapy hub
- Forum and community features
- Email notifications
- Certificate generation

## Payment Gateway Setup

### Razorpay
1. Sign up at https://razorpay.com
2. Get API Key and Secret
3. Update in admin settings or `config/config.php`

### Stripe
1. Sign up at https://stripe.com
2. Get Publishable Key and Secret Key
3. Update in admin settings

### PayPal
1. Sign up at https://developer.paypal.com
2. Create app and get Client ID and Secret
3. Update in admin settings

## Security Considerations

1. **Change Default Credentials**: Update admin password immediately
2. **Database Security**: Use strong database passwords
3. **File Permissions**: Set appropriate permissions on upload directories
4. **SSL Certificate**: Use HTTPS in production
5. **Input Validation**: All user inputs are sanitized
6. **Password Hashing**: Passwords are hashed using PHP's password_hash()
7. **Session Security**: Sessions are properly managed

## Responsive Design

The platform is fully responsive with two distinct views:

### Mobile View (< 992px)
- Native app-style interface
- Top app bar with logo and menu
- Bottom navigation bar (Home, Courses, Cart, Profile)
- Full-width scrollable cards
- Touch-friendly buttons
- Offcanvas side menu

### Desktop View (≥ 992px)
- Professional website layout
- Top navigation bar with dropdowns
- Grid layout for courses (3-4 columns)
- Sidebar for user dashboard
- Large layout for checkout and orders

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Troubleshooting

### Database Connection Error
- Check database credentials in `config/database.php`
- Ensure MySQL service is running
- Verify database exists

### Upload Errors
- Check folder permissions (uploads/)
- Verify PHP upload_max_filesize in php.ini
- Check post_max_size in php.ini

### Session Issues
- Ensure session.save_path is writable
- Check session settings in php.ini

### CSS/JS Not Loading
- Clear browser cache
- Check file paths in header.php
- Verify SITE_URL in config.php

## Support

For issues and questions:
- Email: info@aditiyoga.com
- Documentation: Check inline code comments

## License

This project is proprietary software. All rights reserved.

## Credits

- Bootstrap 5: https://getbootstrap.com
- Font Awesome: https://fontawesome.com
- Google Fonts: https://fonts.google.com

## Version History

### Version 1.0.0 (Current)
- Initial release
- Core features implemented
- Authentication system
- Course management
- Shopping cart and checkout
- Responsive design

## Future Enhancements

- Mobile app (React Native)
- Live video classes integration
- AI-powered course recommendations
- Multi-language support (Hindi, English)
- Offline course downloads
- Social media integration
- Gamification (badges, streaks)
- Advanced analytics
- WhatsApp notifications
- Progressive Web App (PWA)

---

**Developed with ❤️ for the Yoga Community**
