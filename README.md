
# LitLounge — PHP E-Commerce Platform

LitLounge is a full-stack PHP e-commerce web application built with native PHP, MySQL, and Bootstrap. It includes complete user flows for buying, selling, account management, product listing, admin moderation, and secure session-based authentication.

## ✨ Features

### User Features
- ✅ Account registration + email verification
- ✅ Login, logout, password reset (via PHPMailer)
- ✅ Product browsing, advanced search, and filtering
- ✅ Shopping cart, watchlist, and checkout
- ✅ Purchasing history and invoice generation

### Seller Features
- ✅ Add, update, and manage products
- ✅ Category management
- ✅ View selling history
- ✅ Product status management (activate/block)

### Admin Features
- ✅ Admin login + verification
- ✅ User blocking/unblocking
- ✅ Product moderation
- ✅ Invoice search
- ✅ System-level controls (categories, messages, etc.)

## 🧩 Tech Stack

- **Frontend:** HTML5, CSS3, Bootstrap
- **Backend:** Native PHP (procedural), Sessions, PHPMailer
- **Database:** MySQL (user, product, invoice, category data)
- **Other Tools:** JavaScript, AJAX (used lightly), SMTP email handling

## 📁 Project Structure

\`\`\`
litlounge/
├── addProduct.php
├── addProductProcess.php
├── adminPanel.php
├── adminSignin.php
├── cart.php
├── home.php
├── index.php
├── resetPassword.php
├── script.js
├── styles.css
├── database.php
├── PHPMailer.php
├── SMTP.php
├── OAuth.php
├── POP3.php
├── Resources/
│   └── (static assets)
├── uploads/
│   └── (product images)
└── (other application files)
\`\`\`

## ⚙️ Setup & Installation

### 1. Clone/Move Project
\`\`\`bash
# Move the project folder to XAMPP's htdocs directory
# Example: C:\xampp\htdocs\litlounge
\`\`\`

### 2. Database Setup
1. Open **phpMyAdmin** (\`http://localhost/phpmyadmin\`)
2. Create a new database named \`litlounge\`
3. Import the provided SQL file (if available) or run the following to create tables:

\`\`\`sql
-- Example structure (adjust based on actual schema)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','seller','admin') DEFAULT 'user',
    verified BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Add other table definitions as needed
\`\`\`

### 3. Configure Database Connection
Edit \`database.php\` with your credentials:

\`\`\`php
<?php
$connection = new mysqli("localhost", "root", "", "litlounge");
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}
?>
\`\`\`

### 4. Email Configuration (PHPMailer)
Configure SMTP settings in your email handling files:

\`\`\`php
// Example configuration for Gmail
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'your-email@gmail.com';
$mail->Password = 'your-app-password'; // Use app-specific password
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;
\`\`\`

**Note:** For Gmail, enable 2-factor authentication and generate an app-specific password.

### 5. Run the Application
1. Start Apache and MySQL from XAMPP Control Panel
2. Visit: \`http://localhost/litlounge/\`
3. Register a new account or use existing credentials

## 🔧 Default Accounts

- **Admin:** admin@litlounge.com / admin123 (or as configured)
- **Seller:** seller@example.com / seller123
- **User:** user@example.com / user123

## 📧 Email Setup Troubleshooting

If password reset emails aren't sending:

1. Check SMTP credentials in PHPMailer configuration
2. Verify less secure app access is enabled (for Gmail) or use app passwords
3. Check XAMPP's sendmail configuration if using local SMTP
4. Ensure port 587 (TLS) or 465 (SSL) is not blocked

## 🚀 Deployment Notes

For production deployment:

1. Update database credentials to production server
2. Configure proper SMTP service (SendGrid, Mailgun, etc.)
3. Set \`error_reporting(0)\` or log errors instead of displaying
4. Implement HTTPS and update base URLs
5. Secure file uploads in \`uploads/\` directory

## 📄 License

This project is for educational and personal development purposes. Not intended for commercial use without modification and security audit.

## 🤝 Contributing

This is a learning project. Feel free to fork and enhance with:
- Object-oriented PHP refactoring
- Additional payment gateways
- Advanced search with Elasticsearch
- React/Vue.js frontend integration

## 📞 Support

For setup issues:
1. Check XAMPP is running (Apache & MySQL)
2. Verify database connection details
3. Ensure PHP version is 7.4 or higher
4. Check PHP error logs in XAMPP

---

**Developed with PHP & MySQL** • **Last Updated:** March 2024
