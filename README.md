<div align="center">

# 🔐 PHP Login & Registration System (Core PHP + MySQLi)

[![Typing SVG](https://readme-typing-svg.demolab.com?font=Fira+Code&weight=600&size=26&duration=3000&pause=500&color=00B4D8&center=true&vCenter=true&width=600&lines=Secure+Authentication+System;Core+PHP+%2B+MySQLi;Session+Management;Password+Hashing;Protected+Dashboard)](https://git.io/typing-svg)

[![PHP Version](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL Database](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Security](https://img.shields.io/badge/Security-Password_Hashing-success?style=for-the-badge&logo=security&logoColor=white)]()
[![Authentication](https://img.shields.io/badge/Authentication-Session_Based-blue?style=for-the-badge&logo=auth0&logoColor=white)]()
[![Status](https://img.shields.io/badge/Status-Active%20Development-brightgreen?style=for-the-badge&)]()
[![Bootstrap 5](https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)]()

</div>

---

## 📖 Project Overview

Welcome to the **PHP Login & Registration System**, a modern, secure, and robust authentication solution built with **Core PHP** and **MySQLi**. This project is designed to provide a solid foundation for any web application requiring user authentication.

It implements industry-standard security practices, including password hashing, session management, and protected routes, ensuring user data is handled safely. The code is clean, modular, and easy to understand, making it an ideal learning resource for **students**, a quick-start boilerplate for **freelancers**, and a reliable component for **backend developers**.

This system handles user registration with confirm password validation, secure login, and a protected user dashboard, providing a complete authentication flow right out of the box.

---

## ✨ Features

<div align="center">

| | Feature | Description |
|---|---|---|
| <img src="https://fonts.gstatic.com/s/i/materialicons/verified_user/v14/24px.svg" width="24" height="24"> | **User Registration** | New users can sign up with a name, email, and password, including a "Confirm Password" validation. |
| <img src="https://fonts.gstatic.com/s/i/materialicons/login/v12/24px.svg" width="24" height="24"> | **Secure Login Authentication** | Existing users can log in securely; credentials are verified against the database. |
| <img src="https://fonts.gstatic.com/s/i/materialicons/password/v7/24px.svg" width="24" height="24"> | **Password Hashing & Verification** | Uses PHP's `password_hash()` and `password_verify()` for robust password security. |
| <img src="https://fonts.gstatic.com/s/i/materialicons/settings/v6/24px.svg" width="24" height="24"> | **Session-Based Access Control** | Manages user state with PHP sessions to restrict access to authenticated users only. |
| <img src="https://fonts.gstatic.com/s/i/materialicons/dashboard/v9/24px.svg" width="24" height="24"> | **Protected Dashboard** | A private area accessible only after successful login, displaying user-specific information. |
| <img src="https://fonts.gstatic.com/s/i/materialicons/logout/v5/24px.svg" width="24" height="24"> | **Logout Functionality** | Destroys the user session and redirects to the login page securely. |
| <img src="https://fonts.gstatic.com/s/i/materialicons/folder/v6/24px.svg" width="24" height="24"> | **Clean & Modular Folder Structure** | Organized code for better maintainability and scalability. |
| <img src="https://fonts.gstatic.com/s/i/materialicons/phone_iphone/v19/24px.svg" width="24" height="24"> | **Bootstrap 5 Responsive UI** | A fully responsive and modern user interface built with Bootstrap 5. |

</div>

---


---

## 🛠️ Technologies Used

| Technology | Purpose | Icon |
| :--- | :--- | :--- |
| **PHP** | Core server-side scripting language for business logic. | <img src="https://raw.githubusercontent.com/github/explore/80688e429a7d4ef2fca1e82350fe8e3517d3494d/topics/php/php.png" width="30" height="30"> |
| **MySQL** | Relational database to store user information. | <img src="https://raw.githubusercontent.com/github/explore/80688e429a7d4ef2fca1e82350fe8e3517d3494d/topics/mysql/mysql.png" width="30" height="30"> |
| **MySQLi** | PHP extension to interact with the MySQL database. | <img src="https://www.php.net/images/logos/php-logo.svg" width="30" height="30"> |
| **HTML5** | Structure and content of web pages. | <img src="https://raw.githubusercontent.com/github/explore/80688e429a7d4ef2fca1e82350fe8e3517d3494d/topics/html/html.png" width="30" height="30"> |
| **CSS3** | Styling and layout of the user interface. | <img src="https://raw.githubusercontent.com/github/explore/80688e429a7d4ef2fca1e82350fe8e3517d3494d/topics/css/css.png" width="30" height="30"> |
| **Bootstrap 5** | Front-end framework for responsive and modern design. | <img src="https://raw.githubusercontent.com/github/explore/80688e429a7d4ef2fca1e82350fe8e3517d3494d/topics/bootstrap/bootstrap.png" width="30" height="30"> |
| **XAMPP/WAMP** | Local server environment for development and testing. | <img src="https://dashboard.snapcraft.io/site_media/appmedia/2018/04/xampp-logo.png" width="30" height="30"> |

---

## 🗄️ Database Setup

### 1. Create the Database and Table

Run the following SQL query in your phpMyAdmin or MySQL command line to create the `users` table.

```sql
CREATE DATABASE IF NOT EXISTS `login_system`;
USE `login_system`;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

```
2. Database Connection (config/database.php)
Create this file to establish a connection with your database.
```
<?php
$host = 'localhost';
$dbname = 'login_system';
$username = 'root'; // Your DB username
$password = '';     // Your DB password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
```


📸 Screenshots
<div align="center"> <table> <tr> <td align="center"><b>🔐 Login Page </b></td> <td align="center"><b>📝 Registration Page</b></td> </tr> <tr> 
    <td><img width="1920" height="917" alt="image" src="https://github.com/user-attachments/assets/aa4b8663-b6f3-4c53-b4f4-f4f9e327e3d0"  alt="Login Page" width="400"/></td>
<td><img src="https://via.placeholder.com/400x250/00B4D8/FFFFFF?text=Registration+Page+Preview" alt="Registration Page" width="400"/></td> </tr>
    <tr> <td align="center"><b>🔄 Reset Password</b></td> <td align="center"><b>📊 Protected Dashboard</b></td> </tr> <tr> <td> <img width="1920" height="915" alt="image" src="https://github.com/user-attachments/assets/587b2437-7271-48e1-95de-a6ce1bf211a0" alt="Reset Password" width="400"/></td> 
        <td><img width="1918" height="919" alt="image" src="https://github.com/user-attachments/assets/6241f220-bb0f-4a78-976d-7dcd59bcc0b8"  alt="Dashboard" width="400"/></td> </tr> </table> </div>

🚀 How to Run Locally
Follow these simple steps to get the project up and running on your local machine.

Install a Local Server: Download and install XAMPP or WAMP.

Start Services: Launch your control panel and start the Apache and MySQL services.

Clone or Download: Get the project files and place them in your server's root directory.

For XAMPP: C:\xampp\htdocs\php-login-system

For WAMP: C:\wamp64\www\php-login-system

Create the Database: Open phpMyAdmin (http://localhost/phpmyadmin) and create a database named login_system. Import or run the SQL query provided in the Database Setup section.

Configure Connection: Update the database credentials in config/database.php if they differ from the default (root with no password).

Access the Application: Open your web browser and navigate to http://localhost/php-login-system/.

🛡️ Security Implementation
🔑 Password Hashing: User passwords are never stored in plain text. We use password_hash() with the bcrypt algorithm to create a secure hash before storing it in the database. During login, password_verify() safely compares the entered password with the stored hash.

🔒 Session-Based Access: Upon successful login, a session variable (e.g., $_SESSION['user_id']) is set. Protected pages like dashboard.php check for this variable at the very beginning. If it's not set, the user is immediately redirected to the index.php (login) page.

🛡️ Protected Pages: All pages that should only be accessible to logged-in users include a session check at the top, preventing unauthorized access.
🔮 Future Improvements
⬆️ PDO (PHP Data Objects): Migrate from MySQLi to PDO for a more robust and database-agnostic layer.

⬆️ CSRF Protection: Implement Cross-Site Request Forgery tokens to secure forms against malicious attacks.

⬆️ Email Verification: Send a verification link to the user's email during registration to confirm their address.

⬆️ "Forgot Password" Feature: Allow users to securely reset their password via email if they forget it.

⬆️ Role-Based Access Control (RBAC): Implement different user roles (e.g., Admin, Editor, User) with varying levels of access.

⬆️ Bootstrap UI Upgrade: Continuously update and customize the UI for a more unique and polished look.

👤 Author
<div align="center"> <img width="356" height="389" alt="admin" src="https://github.com/user-attachments/assets/ead59844-beb2-49ba-8620-b41e9a731a6d" width="50" height="50"> <br> <b>Eng. Muhammad Shahzad</b> <br> <a href="https://github.com/MuhammadShahzad371">GitHub: @MuhammadShahzad371 </a> <br> <a href="mailto:your.email@example.com">Email: mshahzad00371@gmail.com</a> </div>

PHP Login System, Secure PHP Authentication, PHP MySQL Login Project, Core PHP Login Script, PHP Registration System, Session-Based Login, Password Hashing in PHP, Backend Authentication System, Confirm Password Validation, Secure Login, PHP Portfolio Project


