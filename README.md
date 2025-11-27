# 🎫 Coupon & Deal Manager

A comprehensive web-based coupon and deal management system built with modern web technologies. This application allows businesses to create, manage, and display coupons while providing users with an easy way to discover and use discount codes.

## 🚀 Project Overview

The Coupon & Deal Manager is a full-featured CMS (Content Management System) designed for businesses that want to offer promotional deals and coupons to their customers. It features a robust admin panel for managing coupons and a user-friendly public interface for displaying available deals.

The system automatically handles coupon expiration, usage tracking, and status management, making it easy for businesses to run promotional campaigns without manual intervention.

## 🛠️ Technologies Used

### **Backend:**
- **PHP 7.4+** - Server-side scripting language
- **MySQL 5.7+** - Relational database management system
- **Apache** - Web server (XAMPP/WAMP compatible)

### **Frontend:**
- **HTML5** - Semantic markup
- **CSS3** - Modern styling with responsive design
- **JavaScript (ES6+)** - Client-side interactivity
- **Bootstrap-inspired** - Custom CSS framework for consistent UI

### **Architecture:**
- **MVC Pattern** - Model-View-Controller architecture
- **Object-Oriented PHP** - Clean, maintainable code structure
- **Responsive Design** - Mobile-first approach
- **Security Best Practices** - SQL injection prevention, XSS protection

## ✨ Key Features

### **Coupon Management:**
- Create, edit, and delete coupons
- Multiple discount types (percentage, fixed amount)
- Usage limits and tracking
- Automatic expiration handling
- Status management (active, inactive, expired)

### **Admin Panel:**
- Secure login system
- Dashboard with statistics
- Bulk coupon operations
- Real-time status updates
- User management

### **Public Interface:**
- Search and filter coupons
- Responsive design for all devices
- Copy-to-clipboard functionality
- Expiry countdown timers
- Category-based organization

### **Security Features:**
- Password hashing with bcrypt
- Session management
- SQL injection prevention
- XSS protection
- Access control

## 👥 User Roles

### **Public Users (Unauthenticated):**
- Browse available coupons
- Search and filter deals
- Copy coupon codes
- View coupon details and expiry dates

### **Administrators:**
- Full access to admin panel
- Create and manage coupons
- View usage statistics
- Manage user accounts
- Monitor system performance

## 📁 Project Structure

```
coupon-manager/
├── 📁 admin/                 # Admin panel files
│   ├── 📁 includes/         # Admin-specific includes
│   │   ├── header.php      # Admin header template
│   │   └── sidebar.php     # Admin navigation
│   ├── add-coupon.php      # Add new coupons
│   ├── coupons.php         # Manage all coupons
│   ├── dashboard.php       # Admin dashboard
│   ├── edit-coupon.php     # Edit existing coupons
│   ├── login.php           # Admin authentication
│   ├── logout.php          # Admin logout
│   ├── register.php        # Admin registration
│   └── view-coupon.php     # View coupon details
├── 📁 assets/               # Static assets
│   ├── 📁 css/             # Stylesheets
│   │   ├── admin.css       # Admin panel styles
│   │   └── public.css      # Public page styles
│   ├── 📁 js/              # JavaScript files
│   │   ├── admin.js        # Admin functionality
│   │   └── public.js       # Public page scripts
│   └── 📁 images/          # Image assets
├── 📁 config/               # Configuration files
│   └── database.php        # Database connection settings
├── 📁 includes/             # Core system files
│   ├── Coupon.php          # Coupon management class
│   ├── Database.php        # Database connection class
│   ├── User.php            # User management class
│   └── functions.php       # Utility functions
├── 📁 public/               # Public website files
│   ├── about.php           # About page
│   └── index.php           # Main public page
├── 📁 sql/                  # Database setup
│   └── setup.sql           # Database initialization script
├── .htaccess               # Server configuration
├── index.php               # Main entry point
└── README.md               # This file
```

## ⚙️ Setup Instructions

### **Prerequisites:**
- XAMPP, WAMP, or similar local development environment
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server

### **Installation Steps:**

1. **Clone/Download the Project:**
   ```bash
   # Place the project in your web server directory
   # Example: C:\xampp\htdocs\coupon-manager\
   ```

2. **Database Setup:**
   - Start your MySQL server
   - Create a new database named `coupon_manager`
   - Import the `sql/setup.sql` file into your database

3. **Configuration:**
   - Edit `config/database.php`
   - Update database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'coupon_manager');
     define('DB_USER', 'your_username');
     define('DB_PASS', 'your_password');
     ```

4. **Web Server:**
   - Ensure Apache is running
   - Navigate to `http://localhost/coupon-manager/public/`

5. **Admin Access:**
   - Default admin credentials:
     - Username: `admin`
     - Password: `admin123`
   - Access admin panel at: `http://localhost/coupon-manager/admin/login.php`

### **Demo Credentials for Testing:**

**Admin Account:**
- **Username:** `admin`
- **Password:** `admin123`
- **Access:** Full administrative privileges

**Sample Data:**
The system comes pre-loaded with sample coupons for testing:
- **WELCOME20** - 20% off first purchase (minimum $50)
- **SUMMER15** - $15 off orders above $100
- **FLASH30** - 30% off everything (limited time)
- **FREESHIP** - Free shipping on orders above $25
- **EXPIRED10** - Expired coupon for testing

**Note:** These are demo credentials for testing purposes only. Change the default password immediately in production environments.

### **Troubleshooting:**
- Ensure mod_rewrite is enabled in Apache
- Check file permissions for write access
- Verify database connection settings
- Check Apache error logs for issues

## 📖 Usage

### **Quick Demo Start:**
1. **Access the system:** `http://localhost/coupon-manager/`
2. **Login to admin:** Use demo credentials `admin` / `admin123`
3. **Explore sample data:** View pre-loaded coupons and statistics
4. **Test public interface:** Browse coupons as a regular user
5. **Create your first coupon:** Use the admin panel to add new deals

### **For Administrators:**
1. **Login** to the admin panel
2. **Dashboard** provides overview of all coupons and statistics
3. **Add Coupons** with details like discount type, value, and expiry
4. **Manage Coupons** - edit, delete, or change status
5. **Monitor Usage** - track how many times each coupon is used

### **For Public Users:**
1. **Browse** available coupons on the public page
2. **Search** for specific deals using keywords
3. **Filter** by discount type (percentage or fixed amount)
4. **Copy** coupon codes to clipboard
5. **Use** codes at checkout with participating businesses

### **Coupon Types:**
- **Percentage Discounts** - Save X% on your purchase
- **Fixed Amount Discounts** - Save $X on your order
- **Free Shipping** - Waive shipping costs
- **Minimum Order Requirements** - Spend X to qualify

## 🎯 Intended Use

### **Business Applications:**
- **E-commerce Stores** - Offer promotional discounts
- **Restaurants** - Daily deals and special offers
- **Service Providers** - First-time customer incentives
- **Retail Stores** - Seasonal promotions and sales

### **Marketing Campaigns:**
- **Seasonal Sales** - Holiday and special event promotions
- **Customer Retention** - Loyalty programs and repeat customer offers
- **New Customer Acquisition** - Welcome discounts and sign-up bonuses
- **Inventory Clearance** - Move slow-moving products

### **Educational & Demo:**
- **Learning PHP/MySQL** - Study modern web development practices
- **CMS Development** - Understand content management systems
- **E-commerce Solutions** - Learn about promotional systems
- **Web Security** - Study authentication and data protection

## 🔒 Security Considerations

- **Password Security** - All passwords are hashed using bcrypt
- **SQL Injection Protection** - Prepared statements and parameterized queries
- **XSS Prevention** - Input sanitization and output escaping
- **Session Management** - Secure session handling with regeneration
- **Access Control** - Admin-only areas properly protected

## 🚀 Performance Features

- **Database Optimization** - Indexed queries for fast performance
- **Caching** - Efficient data retrieval and storage
- **Responsive Design** - Optimized for all device sizes
- **Minimal Dependencies** - Lightweight and fast loading

## 🔧 Customization

The system is designed to be easily customizable:
- **CSS Styling** - Modify colors, fonts, and layouts
- **PHP Logic** - Extend functionality with additional features
- **Database Schema** - Add new fields and tables as needed
- **Admin Interface** - Customize admin panel for specific needs

## 📱 Mobile Compatibility

- **Responsive Design** - Works on all screen sizes
- **Touch-Friendly** - Optimized for mobile devices
- **Fast Loading** - Minimal resource usage
- **Cross-Browser** - Compatible with all modern browsers

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).

## 📞 Support & Contact

- **Documentation**: This README file
- **Issues**: Check the code for common problems
- **Customization**: Contact RiverTheme for professional assistance