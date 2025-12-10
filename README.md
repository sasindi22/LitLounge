# LitLounge — PHP E-Commerce Platform
![License](https://img.shields.io/badge/license-MIT-blue)
![Status](https://img.shields.io/badge/status-active-brightgreen)

**LitLounge** is a full-stack PHP e-commerce web application built with **PHP, MySQL, Bootstrap, and JavaScript**. It supports secure session-based authentication, user & seller flows, product management, shopping cart, checkout, invoice generation, and admin moderation.

---

## 📌 Features

### **User Features**
- ✅ Account registration with email verification  
- ✅ Login, logout, and password reset via PHPMailer  
- ✅ Browse products, search, filter, and sort  
- ✅ Shopping cart, watchlist, and checkout  
- ✅ Purchase history and invoice generation  

### **Seller Features**
- ✅ Add, update, and manage products  
- ✅ Category management  
- ✅ View selling history  
- ✅ Activate/block products  

### **Admin Features**
- ✅ Admin login with verification  
- ✅ User account moderation (block/unblock)  
- ✅ Product moderation  
- ✅ Invoice search and system-level controls  

---

## 🛠️ Technologies Used

| Layer       | Stack                              |
|------------|------------------------------------|
| Frontend    | HTML5, CSS3, Bootstrap, JS        |
| Backend     | PHP (Procedural), Sessions, PHPMailer |
| Database    | MySQL                              |
| Email       | PHPMailer (SMTP)                   |

---

## 📁 Project Structure

```text
litlounge/
│
├── index.php                   # Main landing page
├── home.php                    # Home page after login
├── cart.php                    # Shopping cart page
├── addProduct.php              # Seller add product form
├── addProductProcess.php       # Seller add product logic
├── adminPanel.php              # Admin dashboard
├── adminSignin.php             # Admin login page
├── resetPassword.php           # User password reset page
├── script.js                   # Client-side JS logic
├── styles.css                  # Custom styles
├── database.php                # MySQL connection script
├── PHPMailer.php               # PHPMailer core
├── SMTP.php                    # SMTP functionality
├── OAuth.php                   # OAuth2 support
├── POP3.php                    # POP3 support
├── Resources/                  # Static assets (images, icons)
├── uploads/                    # Uploaded product images
└── (other application files)
```
## 🗃️ Database

**Database name:** `litlounge`  

> Import the provided `.sql` file (`litlounge.sql`) before first run.

**Suggested tables:**

| Table             | Purpose                                |
|------------------|----------------------------------------|
| `users`           | Stores user credentials & roles        |
| `products`        | Stores product data                     |
| `cart`            | Stores shopping cart items              |
| `invoices`        | Stores user purchase invoices           |
| `categories`      | Product category management             |
| `password_resets` | Password reset codes (optional)        |

## 🚀 Getting Started

### **1. Clone or Move Project**

```bash
# Move the project folder to XAMPP's htdocs
# Example: C:\xampp\htdocs\litlounge
```
### **2. Database Setup**

1. Open **phpMyAdmin** (`http://localhost/phpmyadmin`)
2. Create a database named `litlounge`
3. Import `database.sql`

### **3. Configure Database**

Edit `connection.php` with your credentials:

```php
<?php
$connection = new mysqli("localhost", "root", "", "litlounge");
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}
?>
```

### **4. Configure Email (PHPMailer)**

```php
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'your-email@gmail.com';
$mail->Password = 'your-app-password';
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587;
```

> Use app-specific passwords if using Gmail with 2FA.

### **5. Run the Application**

1. Start Apache & MySQL via XAMPP
2. Visit: `http://localhost/litlounge/`
3. Register a new account or login

---

## 🔧 Default Accounts

| Role   | Email                                             | Password  |
| ------ | ------------------------------------------------- | --------- |
| Admin  | [admin@litlounge.com](mailto:admin@litlounge.com) | admin123  |
| Seller | [seller@example.com](mailto:seller@example.com)   | seller123 |
| User   | [user@example.com](mailto:user@example.com)       | user123   |

---

## 📧 Email Setup Tips

* Ensure SMTP credentials are correct
* Enable app passwords for Gmail 2FA
* Check XAMPP sendmail or local SMTP settings
* Use TLS port 587 or SSL port 465

---

## 📱 Screenshots / Demo

*demo_video folder consist demonstration of how LitLounge runs locally*

---

## 📄 License

This project is for educational and personal use. Contact the author for commercial use.

---

## 👨‍💻 Author

Created by **Thedara Sasindi**  
*Ungergraduate Full‑stack Software Engineering*  
GitHub: <https://github.com/sasindi22>  
Email: thedarasasindi@gmail.com

```
```
