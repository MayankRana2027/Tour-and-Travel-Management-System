# Tour & Travel Management System (Simplified)

A streamlined web-based tour and travel management system built with PHP, MySQL, HTML, and CSS. This is a simplified version designed for easy understanding and quick deployment.

## 🚀 Features

### Customer Features
- **User Registration & Login** - Secure authentication with password hashing
- **Browse Tour Packages** - View available travel packages with details
- **Book Packages** - Simple booking process with travel date selection
- **Personal Dashboard** - View booking history and trip details
- **Session Management** - Secure logout functionality

### Admin Features
- **Admin Login** - Separate admin authentication system
- **Admin Dashboard** - View system statistics and recent bookings
- **Monitor Bookings** - Track customer bookings and system activity

## 📁 Project Structure

```
tour_travel/
├── simple_index.php              # Homepage
├── simple_login.php              # Customer login
├── simple_register.php           # Customer registration
├── simple_dashboard.php          # Customer dashboard
├── simple_packages.php           # Package listing
├── simple_booking.php            # Booking system
├── simple_admin.php              # Admin login
├── simple_admin_dashboard.php    # Admin dashboard
├── includes/
│   └── db_connect.php            # Database connection
├── database_schema.sql           # Database schema with sample data
├── logout.php                    # Logout functionality
└── README.md                     # This file
```

## 🛠️ Installation & Setup

### Prerequisites
- XAMPP (Apache, MySQL, PHP 7.4+)
- Web browser
- Code editor (VS Code recommended)

### Setup Steps

1. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Start Apache and MySQL
   - Note your MySQL port (default: 3306 or 3307)

2. **Database Setup**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Import `database_schema.sql` to create database and tables
   - This creates the `tour_travel` database with sample data

3. **Configure Database Connection**
   - Edit `includes/db_connect.php`
   - Update connection settings:
   ```php
   $servername = "localhost";
   $username = "root";
   $password = ""; // Your MySQL password
   $dbname = "tour_travel";
   $port = 3307; // Your MySQL port
   ```

4. **File Placement**
   - Place all files in `C:\xampp\htdocs\tour_travel\`
   - Ensure proper file permissions

5. **Access the System**
   - Open browser: `http://localhost/tour_travel/simple_index.php`
   - Or directly: `http://localhost/tour_travel/simple_index.php`

## 🔐 Default Credentials

### Admin Login
- **Username:** `admin`
- **Password:** `password`

## 🎯 Usage Guide

### For Customers

1. **Registration**
   - Visit homepage → Click "Register"
   - Fill in details → Submit form
   - Login with your credentials

2. **Browse & Book**
   - Login → Dashboard → "Browse Packages"
   - Select a package → "Book Now"
   - Choose travel date → "Confirm Booking"
   - View booking in dashboard

### For Admins

1. **Admin Access**
   - Visit homepage → "Admin Access"
   - Login with admin credentials
   - View system statistics and bookings

## 🗄️ Database Schema

### Tables
- **customer** - Customer information and accounts
- **package** - Tour package details
- **booking** - Customer bookings
- **admin** - Admin user accounts

### Sample Data
The system includes sample tour packages:
- Golden Triangle Tour (Delhi, Agra, Jaipur)
- Kerala Backwaters
- Goa Beach Paradise
- Rajasthan Royal Tour
- Himalayan Adventure

## 🔧 Technical Details

### Technologies Used
- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Frontend:** HTML5, CSS3
- **Server:** Apache

### Security Features
- Password hashing with `password_hash()`
- Prepared statements (SQL injection prevention)
- Session-based authentication
- Input validation and sanitization

### Code Structure
- **Total Files:** 10 files
- **Total Lines:** ~600 lines
- **Architecture:** Simple MVC-like structure
- **Database:** 4 main tables with relationships

## 👥 Team Development

### Recommended Team Division (4 members)

**Member 1: Frontend & UI**
- `simple_index.php` - Homepage design
- `simple_login.php` - Login form styling
- `simple_register.php` - Registration form styling

**Member 2: Customer Features**
- `simple_dashboard.php` - Customer dashboard
- `simple_packages.php` - Package listing
- `simple_booking.php` - Booking system

**Member 3: Admin & Database**
- `simple_admin.php` - Admin login
- `simple_admin_dashboard.php` - Admin dashboard
- `database_schema.sql` - Database design
- `includes/db_connect.php` - Database connection

**Member 4: Testing & Documentation**
- Testing all features end-to-end
- Bug fixes and quality assurance
- Project documentation
- Presentation preparation

## 🚨 Troubleshooting

### Common Issues

1. **Database Connection Failed**
   - Check MySQL is running in XAMPP
   - Verify `db_connect.php` settings
   - Ensure database `tour_travel` exists

2. **404 Errors**
   - Confirm files are in `C:\xampp\htdocs\tour_travel\`
   - Check Apache is running
   - Verify file names are correct

3. **Login Issues**
   - Import `database_schema.sql` completely
   - Check admin credentials: admin/password
   - Clear browser cache and cookies

4. **Port Conflicts**
   - Change Apache port if 80 is busy
   - Update MySQL port if 3306 is busy
   - Update `db_connect.php` accordingly

## 📝 Development Notes

### Code Simplifications
- Combined HTML and PHP in single files
- Minimal CSS styling
- Basic form validation
- Simplified database queries
- Removed payment system for simplicity

### Future Enhancements
- Add payment processing
- Implement package management
- Add customer profile editing
- Include email notifications
- Add search and filtering

## 🌐 Browser Compatibility

- Chrome (recommended)
- Firefox
- Safari
- Edge

## 📞 Support

For issues or questions:
1. Check XAMPP services are running
2. Verify database connection settings
3. Ensure all files are properly placed
4. Check database schema is imported

## 📄 License

This is a student project for educational purposes. Feel free to modify and use for learning.

---

**Note:** This is a simplified version designed for educational purposes. For production use, additional security measures and features would be required.

## 🎓 Learning Objectives

This project demonstrates:
- Full-stack web development
- Database design and management
- User authentication and sessions
- CRUD operations
- Responsive web design
- Clean, maintainable code structure
