# 🏠 Online House Rental Management System

A comprehensive web-based platform for managing house rentals, connecting property owners with potential tenants through an intuitive interface.

## ✨ Features

### 👤 User Features
- 🔐 **User Registration & Authentication** - Secure signup and login system
- 🏘️ **Browse Houses** - View available rental properties with images and details
- 📅 **Book Houses** - Easy booking system for rental properties
- 💬 **Feedback System** - Submit and view feedback about properties
- 👁️ **View Bookings** - Track your booked properties
- 🔑 **Change Password** - Update account credentials
- 📧 **Contact Us** - Submit queries and get support

### 🔧 Admin Features
- 📊 **Admin Dashboard** - Centralized control panel
- ➕ **Add Houses** - Upload new rental properties with images
- 📝 **Manage Houses** - View, edit, and delete property listings
- 👥 **View Users** - Monitor registered customers
- 📬 **View Bookings** - Track all property bookings
- 💭 **View Feedback** - Monitor customer feedback
- ❓ **View Queries** - Respond to customer inquiries
- 🔐 **Change Password** - Update admin credentials

## 🛠️ Technology Stack

- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Design:** Responsive design with custom CSS
- **Icons:** Font Awesome

## 📁 Project Structure

```
📦 Online-House-Rental-Management
├── 📂 ADMIN/                    # Admin panel files
│   ├── AdminHome.php            # Admin dashboard
│   ├── AddProduct.php           # Add new houses
│   ├── ViewProduct.php          # View all houses
│   ├── ViewUsers.php            # View registered users
│   ├── FeedbackView.php         # View customer feedback
│   ├── queries.php              # View customer queries
│   ├── viewbookings.php         # View all bookings
│   ├── ChangePassword.php       # Change admin password
│   ├── 📂 CSS/                  # Admin stylesheets
│   ├── 📂 IMAGES/               # Admin images
│   └── 📂 JS/                   # Admin JavaScript files
│
├── 📂 USER/                     # User panel files
│   ├── UserHome.php             # User dashboard
│   ├── ViewHouse.php            # Browse available houses
│   ├── Userbookedhouses.php     # View booked properties
│   ├── UserGiveFeedback.php     # Submit feedback
│   ├── UserViewFeedback.php     # View feedback
│   ├── ViewProfile.php          # User profile
│   ├── changepassword.php       # Change user password
│   ├── payment_process.php      # Payment processing
│   ├── 📂 CSS/                  # User stylesheets
│   ├── 📂 IMAGES/               # User images
│   └── 📂 JS/                   # User JavaScript files
│
├── 📂 CSS/                      # Global stylesheets
│   ├── style.css                # Main stylesheet
│   ├── adminsigninstyle.css     # Admin login styles
│   ├── signupstyle.css          # Signup form styles
│   └── contactusstyle.css       # Contact page styles
│
├── 📂 IMAGES/                   # Global images
│   ├── housel.jpg               # Logo
│   ├── admin.jpg                # Admin icon
│   ├── customer.jpg             # Customer icon
│   └── house*.jpg               # Property images
│
├── 📂 JS/                       # JavaScript files
│   └── slider.js                # Image slider functionality
│
├── index.php                    # Homepage
├── signup.php                   # User registration
├── customersignin.php           # Customer login
├── adminsignin.php              # Admin login
├── aboutus.php                  # About page
├── contactus.php                # Contact page
└── config1.php                  # Database configuration

```

## 🚀 Installation & Setup

### Prerequisites
- 🖥️ XAMPP/WAMP/LAMP server
- 🐘 PHP 7.0 or higher
- 🗄️ MySQL 5.6 or higher
- 🌐 Web browser (Chrome, Firefox, Safari, etc.)

### Installation Steps

1. **Clone or Download the Project**
   ```bash
   git clone <repository-url>
   ```

2. **Move to Server Directory**
   - Copy the project folder to your server's root directory
   - For XAMPP: `C:/xampp/htdocs/`
   - For WAMP: `C:/wamp/www/`

3. **Create Database**
   - Open phpMyAdmin (`http://localhost/phpmyadmin`)
   - Create a new database named `houserent`
   - Import the SQL file (if provided) or create tables manually

4. **Configure Database Connection**
   - Open `config1.php`
   - Update database credentials:
   ```php
   $servername = 'localhost';
   $username1 = 'root';
   $password1 = '';
   $database = 'houserent';
   ```

5. **Database Tables Required**
   - `admin` - Admin credentials
   - `customer` - Customer information
   - `adhouse` - House listings
   - `contactus` - Customer queries
   - `feedback` - User feedback
   - `bookings` - Booking records

6. **Start the Server**
   - Start Apache and MySQL from XAMPP/WAMP control panel
   - Access the application: `http://localhost/your-project-folder/`

## 🎯 Usage

### For Customers:
1. 📝 Register a new account via the signup page
2. 🔑 Login with your mobile number and password
3. 🏘️ Browse available houses
4. 📅 Book your preferred property
5. 💬 Submit feedback about your experience

### For Administrators:
1. 🔐 Login with admin credentials
2. ➕ Add new house listings with images
3. 📊 Manage existing properties
4. 👥 Monitor user registrations
5. 📬 Track bookings and queries
6. 💭 Review customer feedback

## 🔑 Default Credentials

**Admin Login:**
- Username: `admin` (configure in database)
- Password: `admin123` (configure in database)

> ⚠️ **Security Note:** Change default credentials after first login!

## 📸 Screenshots

The system includes:
- 🎨 Responsive homepage with image slider
- 🏠 Property cards with images and pricing
- 📱 Mobile-friendly navigation
- 🎯 User-friendly admin dashboard
- 💼 Professional design with Font Awesome icons

## 🔒 Security Features

- ✅ Session management for secure authentication
- ✅ Password-protected admin and user areas
- ✅ SQL injection prevention (needs improvement with prepared statements)
- ✅ Form validation

## 🐛 Known Issues & Improvements

### Recommended Improvements:
- 🔐 Implement prepared statements to prevent SQL injection
- 🔑 Add password hashing (bcrypt/password_hash)
- ✉️ Email verification for user registration
- 💳 Complete payment gateway integration
- 📱 Enhanced mobile responsiveness
- 🔍 Search and filter functionality for houses
- ⭐ Rating system for properties
- 📊 Advanced admin analytics dashboard

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is open source and available for educational purposes.

## 👨‍💻 Developers

**Team 3A**
- Abhi D P
- Akash Dhanawade
- Abhi R P

## 📞 Contact

- 📧 Email: HouseRent@gmail.com
- 📱 Phone: 0143143143

## 🙏 Acknowledgments

- Font Awesome for icons
- The open-source community for inspiration

---

⭐ **Star this repository if you find it helpful!**

🏠 **Happy House Hunting!** 🏠
