# 📖 Tour & Travel Management System - Complete Project Explanation

## 🎯 Project Overview

**Tour & Travel Management System** is a full-stack web application that allows customers to browse and book travel packages, while providing administrators with tools to manage bookings and view system statistics. The system includes an intelligent recommendation engine that suggests packages based on user preferences and booking history.

---

## 🏗️ System Architecture

### Technology Stack
- **Backend:** PHP 7.4+ (Server-side scripting)
- **Database:** MySQL/MariaDB (Data storage)
- **Frontend:** HTML5, CSS3 (User interface)
- **Server:** Apache (Web server)
- **Development Environment:** XAMPP

### Architecture Pattern
- **Type:** Server-side rendered application (Traditional PHP)
- **Structure:** Simple MVC-like pattern
- **Database:** Relational database with foreign key relationships

---

## 📊 Database Structure

### Tables Overview

#### 1. **customer** Table
Stores customer account information
```sql
- customer_id (Primary Key, Auto-increment)
- name (Customer full name)
- email (Unique, for login)
- phone (Optional contact number)
- password (Hashed password)
- created_at (Registration timestamp)
```

#### 2. **package** Table
Stores available tour packages
```sql
- package_id (Primary Key, Auto-increment)
- package_name (Tour package name)
- destination (Travel destination)
- duration (Number of days)
- price (Package price in ₹)
- description (Package details)
- image (Image filename - for future use)
- created_at (Package creation timestamp)
```

#### 3. **booking** Table
Stores customer bookings
```sql
- booking_id (Primary Key, Auto-increment)
- customer_id (Foreign Key → customer)
- package_id (Foreign Key → package)
- booking_date (When booking was made)
- travel_date (Planned travel date)
- status (Confirmed/Pending/Cancelled)
- created_at (Booking timestamp)
```

#### 4. **admin** Table
Stores administrator accounts
```sql
- admin_id (Primary Key, Auto-increment)
- username (Unique admin username)
- password (Hashed password)
- created_at (Account creation timestamp)
```

### Relationships
- `booking.customer_id` → `customer.customer_id` (One customer can have many bookings)
- `booking.package_id` → `package.package_id` (One package can be booked many times)
- CASCADE DELETE: If customer/package is deleted, related bookings are automatically deleted

---

## 🔐 Authentication System

### Customer Authentication
1. **Registration** (`simple_register.php`)
   - Collects: Name, Email, Phone (optional), Password
   - Validates email uniqueness
   - Hashes password using `password_hash()` with PASSWORD_DEFAULT
   - Creates new customer record

2. **Login** (`simple_login.php`)
   - Verifies email and password
   - Uses `password_verify()` to check hashed password
   - Creates session variables:
     - `$_SESSION['customer_id']`
     - `$_SESSION['customer_name']`
     - `$_SESSION['user_type'] = 'customer'`
   - Redirects to dashboard on success

### Admin Authentication
1. **Admin Login** (`simple_admin.php`)
   - Separate login system for administrators
   - Verifies username and password
   - Creates session variables:
     - `$_SESSION['admin_id']`
     - `$_SESSION['admin_username']`
     - `$_SESSION['user_type'] = 'admin'`
   - Redirects to admin dashboard

### Security Features
- ✅ Password hashing (bcrypt algorithm)
- ✅ Prepared statements (prevents SQL injection)
- ✅ Session-based authentication
- ✅ Input sanitization with `htmlspecialchars()`
- ✅ Session validation on protected pages

---

## 👤 Customer Features

### 1. Homepage (`simple_index.php`)
- **Purpose:** Landing page with project introduction
- **Features:**
  - Hero section with call-to-action buttons
  - Feature highlights (Destinations, Easy Booking, 24/7 Support)
  - Links to Login, Register, and Admin access
  - Modern gradient design with glassmorphism effects

### 2. Registration (`simple_register.php`)
- **Purpose:** Create new customer account
- **Process:**
  1. User fills registration form
  2. System checks if email already exists
  3. Password is hashed
  4. New customer record created
  5. Success message with login link

### 3. Login (`simple_login.php`)
- **Purpose:** Authenticate existing customers
- **Process:**
  1. User enters email and password
  2. System verifies credentials
  3. Session created on success
  4. Redirects to dashboard

### 4. Customer Dashboard (`simple_dashboard.php`)
- **Purpose:** Main customer interface
- **Features:**
  - **Welcome Section:** Personalized greeting
  - **My Bookings Section:**
    - Displays all customer bookings
    - Shows: Package name, destination, travel date, price, status
    - Color-coded status badges (Confirmed/Pending/Cancelled)
    - Empty state if no bookings
  - **Recommended Packages Section:**
    - Shows top 10 personalized recommendations
    - Based on booking history and preferences
    - Excludes already booked packages
    - Quick "Book Now" buttons

### 5. Packages Page (`simple_packages.php`)
- **Purpose:** Browse all available tour packages
- **Features:**
  - **Recommended Section:** Top 10 personalized recommendations (highlighted)
  - **All Packages Section:** Complete list of all packages
  - Package cards showing:
    - Package name
    - Destination
    - Duration
    - Description
    - Price
    - Book Now button
  - Responsive grid layout

### 6. Booking System (`simple_booking.php`)
- **Purpose:** Book a selected package
- **Process:**
  1. User selects package from packages page
  2. Booking page shows package details
  3. User selects travel date (must be future date)
  4. System validates date
  5. Booking record created with status "Confirmed"
  6. Redirects to dashboard

### 7. Logout (`logout.php`)
- **Purpose:** End user session
- **Process:**
  1. Destroys all session variables
  2. Redirects to homepage

---

## 🔧 Admin Features

### 1. Admin Login (`simple_admin.php`)
- **Purpose:** Authenticate administrators
- **Default Credentials:**
  - Username: `admin`
  - Password: `password`

### 2. Admin Dashboard (`simple_admin_dashboard.php`)
- **Purpose:** Administrative control panel
- **Features:**
  - **Statistics Cards:**
    - Total Customers
    - Total Packages
    - Total Bookings
    - Cancelled Bookings
  
  - **All Bookings Management:**
    - Complete table of all customer bookings
    - Shows: Booking ID, Customer name & email, Package, Destination, Travel date, Price, Status
    - **Action Buttons:**
      - **Cancel Button:** Changes booking status to "Cancelled" (soft delete)
      - **Delete Button:** Permanently removes booking from database (hard delete)
    - Confirmation dialogs before actions
    - Success/error messages
  
  - **Recent Bookings Summary:**
    - Quick view of 5 most recent bookings
    - Simplified table format

---

## 🤖 Recommendation System

### Location: `includes/recommendations.php`

### How It Works

#### 1. **Content-Based Recommendations** (For users with booking history)
- **Process:**
  1. Analyzes customer's booked packages
  2. Extracts preferences:
     - Average price range
     - Preferred duration
     - Destination patterns
     - Common keywords from descriptions
  3. Calculates similarity score for each unbooked package:
     - **Destination similarity** (30 points max)
     - **Price similarity** (25 points max)
     - **Duration similarity** (20 points max)
     - **Keyword matching** (15 points max)
  4. Sorts by similarity score
  5. Returns top 10 recommendations

#### 2. **Popularity-Based Recommendations** (For new users)
- **Process:**
  1. Counts bookings per package (excluding cancelled)
  2. Sorts by booking count (most popular first)
  3. Returns top packages
  4. Falls back to recent packages if needed

### Key Features
- ✅ Excludes already booked packages
- ✅ Excludes cancelled bookings
- ✅ Double-check filter to prevent duplicates
- ✅ Handles edge cases (no bookings, no packages, etc.)
- ✅ Fallback system if recommendation fails

---

## 🔄 User Flow Diagrams

### Customer Journey
```
1. Homepage (simple_index.php)
   ↓
2. Register (simple_register.php) OR Login (simple_login.php)
   ↓
3. Dashboard (simple_dashboard.php)
   ├─→ View Bookings
   ├─→ Browse Packages (simple_packages.php)
   │   └─→ Book Package (simple_booking.php)
   │       └─→ Back to Dashboard
   └─→ Logout (logout.php)
       └─→ Homepage
```

### Admin Journey
```
1. Homepage
   ↓
2. Admin Login (simple_admin.php)
   ↓
3. Admin Dashboard (simple_admin_dashboard.php)
   ├─→ View Statistics
   ├─→ Manage All Bookings
   │   ├─→ Cancel Booking
   │   └─→ Delete Booking
   └─→ Logout
       └─→ Homepage
```

---

## 📁 File Structure & Purpose

### Core Application Files

| File | Purpose | Key Features |
|------|---------|--------------|
| `simple_index.php` | Homepage | Landing page, navigation |
| `simple_login.php` | Customer login | Authentication, session creation |
| `simple_register.php` | Customer registration | Account creation, validation |
| `simple_dashboard.php` | Customer dashboard | Bookings view, recommendations |
| `simple_packages.php` | Package browsing | Package listing, recommendations |
| `simple_booking.php` | Booking system | Date selection, booking creation |
| `simple_admin.php` | Admin login | Admin authentication |
| `simple_admin_dashboard.php` | Admin panel | Statistics, booking management |
| `logout.php` | Logout handler | Session destruction |

### Support Files

| File/Folder | Purpose |
|-------------|---------|
| `includes/db_connect.php` | Database connection configuration |
| `includes/recommendations.php` | Recommendation algorithm functions |
| `database_schema.sql` | Database structure and sample data |
| `test_recommendations.php` | Testing tool for recommendation system |

---

## 🎨 Design & UI Features

### Design Philosophy
- **Modern & Clean:** Gradient backgrounds, card-based layouts
- **Responsive:** Works on desktop, tablet, and mobile
- **User-Friendly:** Clear navigation, intuitive buttons
- **Consistent:** Unified color scheme and styling

### Color Scheme
- **Primary:** Purple/Blue gradient (#667eea to #764ba2)
- **Success:** Green gradient (#28a745 to #20c997)
- **Danger:** Red gradient (#dc3545 to #c82333)
- **Warning:** Yellow/Orange gradient (#ffc107 to #ff9800)

### UI Components
- Gradient buttons with hover effects
- Card-based layouts with shadows
- Status badges with color coding
- Responsive grid systems
- Smooth transitions and animations

---

## 🔒 Security Implementation

### 1. **Password Security**
```php
// Registration: Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Login: Verify password
password_verify($password, $stored_hash)
```

### 2. **SQL Injection Prevention**
```php
// Prepared statements
$stmt = mysqli_prepare($conn, "SELECT * FROM customer WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
```

### 3. **XSS Prevention**
```php
// Output sanitization
echo htmlspecialchars($user_input);
```

### 4. **Session Security**
- Session validation on every protected page
- Separate sessions for customers and admins
- Session destruction on logout

---

## 📈 Data Flow

### Booking Creation Flow
```
1. User clicks "Book Now" on package
   ↓
2. simple_booking.php loads package details
   ↓
3. User selects travel date
   ↓
4. Form submitted (POST)
   ↓
5. Date validation (must be future date)
   ↓
6. INSERT INTO booking table
   ↓
7. Redirect to dashboard
   ↓
8. Dashboard shows new booking
```

### Recommendation Generation Flow
```
1. User visits dashboard/packages page
   ↓
2. System calls getRecommendedPackages()
   ↓
3. Checks if user has bookings
   ├─→ YES: Content-based recommendations
   │   ├─→ Get booked packages
   │   ├─→ Extract preferences
   │   ├─→ Calculate similarity scores
   │   └─→ Return top 10
   └─→ NO: Popularity-based recommendations
       ├─→ Count bookings per package
       └─→ Return top 10
```

---

## 🎯 Key Functionalities

### 1. **User Management**
- ✅ Registration with email validation
- ✅ Secure login with password hashing
- ✅ Session management
- ✅ Profile display (name in dashboard)

### 2. **Package Management**
- ✅ Package listing
- ✅ Package details display
- ✅ Search/filter (can be added)
- ✅ Package recommendations

### 3. **Booking Management**
- ✅ Create booking
- ✅ View booking history
- ✅ Booking status tracking
- ✅ Admin can cancel/delete bookings

### 4. **Recommendation Engine**
- ✅ Personalized recommendations
- ✅ Content-based filtering
- ✅ Popularity-based fallback
- ✅ Excludes booked packages

### 5. **Admin Features**
- ✅ View all bookings
- ✅ System statistics
- ✅ Cancel bookings
- ✅ Delete bookings

---

## 🚀 How to Use the System

### For Customers

1. **Get Started**
   - Visit homepage
   - Click "Register"
   - Fill in details and create account

2. **Browse Packages**
   - Login to your account
   - Go to Dashboard
   - Click "Browse Packages"
   - View recommended packages (top section)
   - Browse all packages (below)

3. **Book a Package**
   - Click "Book Now" on any package
   - Select your travel date
   - Click "Confirm Booking"
   - View booking in dashboard

4. **View Bookings**
   - Go to Dashboard
   - See "My Bookings" section
   - View all your bookings with details

### For Admins

1. **Login**
   - Visit homepage
   - Click "Admin Access"
   - Login with: username `admin`, password `password`

2. **View Statistics**
   - See total customers, packages, bookings
   - View cancelled bookings count

3. **Manage Bookings**
   - Scroll to "All Bookings Management"
   - View complete booking list
   - **Cancel:** Click yellow "Cancel" button (changes status)
   - **Delete:** Click red "Delete" button (removes permanently)

---

## 🔍 Technical Details

### Database Connection
- **File:** `includes/db_connect.php`
- **Method:** MySQLi (Object-oriented)
- **Configuration:** Localhost, port 3307
- **Error Handling:** Dies with error message if connection fails

### Session Management
- **Start:** `session_start()` at beginning of each page
- **Variables:**
  - Customer: `customer_id`, `customer_name`, `user_type`
  - Admin: `admin_id`, `admin_username`, `user_type`
- **Protection:** Redirects to login if session not set

### Error Handling
- **Database Errors:** Try-catch blocks for recommendations
- **Form Validation:** Client-side (HTML5) and server-side (PHP)
- **User Feedback:** Success/error messages displayed

---

## 📊 Statistics & Metrics

### What Admins Can See
- Total number of registered customers
- Total number of available packages
- Total number of bookings made
- Number of cancelled bookings
- Recent booking activity

### What Customers Can See
- Their own booking history
- Personalized package recommendations
- Package details and pricing

---

## 🎓 Learning Concepts Demonstrated

1. **Full-Stack Development**
   - Frontend (HTML/CSS)
   - Backend (PHP)
   - Database (MySQL)

2. **Database Design**
   - Normalization
   - Foreign key relationships
   - Data integrity

3. **Security Practices**
   - Password hashing
   - SQL injection prevention
   - XSS prevention
   - Session security

4. **User Experience**
   - Responsive design
   - Intuitive navigation
   - Clear feedback messages

5. **Algorithm Implementation**
   - Recommendation system
   - Similarity scoring
   - Content-based filtering

---

## 🔮 Future Enhancement Ideas

### Potential Additions
1. **Payment Integration**
   - Payment gateway integration
   - Payment history
   - Refund management

2. **Package Management (Admin)**
   - Add new packages
   - Edit existing packages
   - Delete packages
   - Upload package images

3. **Customer Features**
   - Edit profile
   - Change password
   - Booking cancellation (self-service)
   - Booking modification

4. **Search & Filters**
   - Search packages by name/destination
   - Filter by price range
   - Filter by duration
   - Sort options

5. **Notifications**
   - Email confirmations
   - Booking reminders
   - Special offers

6. **Reports & Analytics**
   - Booking trends
   - Popular destinations
   - Revenue reports
   - Customer analytics

---

## 🐛 Common Issues & Solutions

### Issue 1: Database Connection Failed
**Solution:** Check XAMPP MySQL is running, verify port in `db_connect.php`

### Issue 2: Recommendations Show Booked Packages
**Solution:** Already fixed - system now properly excludes booked packages

### Issue 3: Session Not Working
**Solution:** Ensure `session_start()` is called before any output

### Issue 4: Can't Login
**Solution:** Verify database has admin user, check password hash

---

## 📝 Code Quality Features

- ✅ Consistent coding style
- ✅ Prepared statements for security
- ✅ Input validation
- ✅ Error handling
- ✅ Code comments
- ✅ Organized file structure
- ✅ Responsive design
- ✅ Modern UI/UX

---

## 🎯 Project Goals Achieved

✅ **Functional Requirements:**
- User registration and authentication
- Package browsing
- Booking system
- Admin panel
- Recommendation system

✅ **Non-Functional Requirements:**
- Secure authentication
- Responsive design
- User-friendly interface
- Clean code structure

---

## 📞 Support & Maintenance

### For Development
- Use version control (Git)
- Regular database backups
- Test on multiple browsers
- Keep dependencies updated

### For Deployment
- Configure production database
- Update connection settings
- Enable error logging
- Set up SSL certificate

---

**Last Updated:** Current Date  
**Version:** 1.0  
**Status:** Production Ready (with enhancements)

