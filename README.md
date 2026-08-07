# 📚 Library Management System

A responsive, database-driven **Library Management System** built with PHP, MySQL, Bootstrap 5, HTML5, CSS3 and JavaScript.

The system provides a centralized Admin dashboard for managing books, categories, students, book loans, returns, overdue books, subscriptions and library statistics.

🌐 **Live Demo:** https://library-management.freedev.app/

### 🔐 Demo Login

Recruiters and portfolio reviewers can use the following demo account:

**Email:** `demo@library.com`  
**Password:** `Demo@12345`

> This is a demo Admin account created for testing the application.

---

## 📌 Project Overview

The Library Management System is a full-stack web application developed to manage the day-to-day operations of a library through a centralized Admin dashboard.

The project demonstrates practical implementation of:

- PHP backend development
- MySQL database management
- CRUD operations
- Relational database design
- Authentication and session management
- Server-side validation
- Prepared SQL statements
- Business logic
- Loan and return workflows
- Subscription management
- Dashboard statistics
- Responsive UI
- Git and GitHub
- Live PHP/MySQL deployment

---

## ✨ Features

### 🔐 Authentication & Security

- Admin login and logout
- Secure password hashing using `password_hash()`
- Password verification using `password_verify()`
- Session-based authentication
- Session ID regeneration after login
- Protected Admin pages
- Login-page access control
- Admin profile management
- Update Admin name and email
- Change password with current-password verification
- Server-side validation
- Prepared SQL statements
- Output escaping using `htmlspecialchars()`

> **Authentication Scope:**  
> This version uses a single Admin account. Email-based Forgot Password / password-reset functionality is intentionally not included.

---

### 📚 Book Management

- Add new books
- Edit existing books
- Delete books
- ISBN management
- Duplicate ISBN validation
- Author management
- Publisher management
- Category-based organization
- Quantity management
- Shelf location
- Publication year
- Book status management
- Book availability tracking

---

### 🗂️ Category Management

- Organize books by category
- Assign categories to books
- Manage category-based book organization

---

### 👨‍🎓 Student Management

- Add students
- Edit student information
- Delete students
- Gender management
- Address management
- Student status
- Student record management
- Server-side form validation

---

### 🔄 Book Loan Management

- Issue books to students
- Track issued books
- Track loan dates
- Track due dates
- Return books
- Automatically update book availability
- Prevent invalid book issuing
- Prevent invalid returns
- Loan status management

---

### ⏰ Overdue Management

- Identify overdue loans
- Display overdue books
- Track due dates
- Handle overdue status
- Fine-related business logic

---

### 💳 Subscription Management

- Create membership plans
- Manage membership plans
- Purchase subscriptions
- Track purchase history
- Active subscription tracking
- Membership revenue tracking

---

### 📊 Admin Dashboard

The dashboard provides an overview of the library with:

- Total Books
- Total Students
- Books Issued
- Overdue Books
- Active Subscriptions
- Membership Revenue
- Recent Students
- Recent Loans
- Recent Subscriptions

---

### 🎨 Responsive UI

- Responsive Bootstrap 5 interface
- Mobile-friendly layout
- Responsive navigation
- Dashboard cards
- Responsive tables
- Reusable alerts
- Consistent navigation components
- Clean Admin dashboard design

---

# 🛠️ Technology Stack

| Technology | Usage |
|---|---|
| PHP 8+ | Backend development |
| MySQL / MariaDB | Database |
| HTML5 | Page structure |
| CSS3 | Styling |
| Bootstrap 5 | Responsive UI |
| JavaScript | Client-side interactions |
| jQuery | DataTables integration |
| DataTables | Table searching and sorting |
| Font Awesome | Icons |
| XAMPP | Local development |
| Git | Version control |
| GitHub | Source code hosting |
| InfinityFree | Live deployment |

---

# 🏗️ Project Structure

```text
library-management-system/
│
├── assets/
│   ├── css/
│   ├── image/
│   └── js/
│
├── auth/
│   ├── auth_check.php
│   ├── login.php
│   ├── logout.php
│   └── profile.php
│
├── books/
│   ├── add-book.php
│   ├── edit-book.php
│   ├── manage-book.php
│   └── ...
│
├── students/
│   ├── add-student.php
│   ├── edit-student.php
│   ├── manage-student.php
│   └── ...
│
├── loans/
│   ├── issue-book.php
│   ├── manage-loans.php
│   ├── return-book.php
│   └── ...
│
├── subscriptions/
│   ├── plans/
│   ├── purchases/
│   └── ...
│
├── models/
│   ├── book.php
│   ├── student.php
│   ├── loan.php
│   └── ...
│
├── config/
│   ├── config.php
│   └── database.php
│
├── include/
│   ├── header.php
│   ├── sidebar.php
│   ├── topbar.php
│   ├── footer.php
│   └── alerts.php
│
├── database/
│   └── lms_db.sql
│
├── dashboard.php
├── index.php
├── .gitignore
└── README.md
🗄️ Database

The application uses a relational MySQL database to manage library data.

The database contains tables for areas such as:

Users
Books
Categories
Students
Loans
Subscription Plans
Subscription Purchases

The database SQL file is available at:

database/lms_db.sql

It can be imported into MySQL/phpMyAdmin during local setup.

🔐 Authentication Flow

The application uses a session-based Admin authentication workflow.

Admin
  │
  ▼
Login
  │
  ├── Invalid credentials
  │        ↓
  │      Error
  │
  └── Valid credentials
           ↓
    session_regenerate_id()
           ↓
        Dashboard
           │
           ▼
     Protected Pages
Password Security

Passwords are stored using:

password_hash()

Passwords are verified using:

password_verify()

Protected pages check the Admin authentication state before allowing access.

🔄 Loan & Return Workflow

The loan module implements the main library business logic.

Select Student
      ↓
Select Book
      ↓
Check Availability
      ↓
Create Loan
      ↓
Decrease Available Quantity
      ↓
Book Issued
      ↓
   ┌───────────────┐
   │               │
   ▼               ▼
Returned        Overdue
   │               │
   ▼               ▼
Increase       Overdue /
Quantity       Fine Handling
   │
   ▼
Loan → Returned

This workflow demonstrates database updates across related records rather than simple CRUD operations.

📊 Dashboard

The Admin dashboard provides real-time library statistics and recent activity.

Statistics
Total Books
Total Students
Books Issued
Overdue Books
Active Subscriptions
Membership Revenue
Recent Activity
New Students
Recent Loans
Recent Subscriptions
🚀 Local Installation
1. Clone the Repository
git clone https://github.com/rohit-raut8082/library-management-system.git

Or download the repository as a ZIP file.

2. Move the Project to XAMPP

Copy the project into:

C:\xampp\htdocs\Projects\library-management-system
3. Start XAMPP

Open XAMPP Control Panel and start:

Apache
MySQL
4. Create the Database

Open:

http://localhost/phpmyadmin

Create a database named:

lms_db
5. Import the Database

Select the lms_db database and import:

database/lms_db.sql
6. Configure the Database

Open:

config/config.php

For local development, use your local MySQL configuration:

define("SERVER_NAME", "localhost");
define("USER_NAME", "root");
define("PASSWORD", "");
define("DATABASE", "lms_db");
7. Configure the Base URL

For the default XAMPP setup:

define(
    "BASE_URL",
    "http://localhost/projects/library-management-system/"
);
8. Create the Admin Account

Create the Admin account using a secure password hash.

Example:

password_hash(
    'YOUR_STRONG_PASSWORD',
    PASSWORD_DEFAULT
);

Store only the generated hash in the users.password column.

Never store plain-text passwords.

9. Open the Application
http://localhost/projects/library-management-system/
🌐 Live Deployment

The application has been deployed to a live PHP/MySQL hosting environment.

Live Website

👉 https://library-management.freedev.app/

The deployed application includes:

PHP application
MySQL database
Admin authentication
Book management
Student management
Loan management
Return management
Overdue handling
Subscription management
Responsive dashboard

Production database credentials are not included in this repository.

🔒 Security Practices

The project implements several security practices:

Password hashing with password_hash()
Password verification with password_verify()
Session-based authentication
Session ID regeneration
Protected Admin pages
Prepared SQL statements
Server-side validation
HTML output escaping
Controlled Admin account creation
Production credentials excluded from GitHub
Future Security Improvements

For a larger production system, the following could be added:

CSRF protection
Login rate limiting
Secure session cookie configuration
Security headers
Centralized error logging
Automated database backups
Least-privilege database credentials
📱 Responsive Design

The application is designed to work across:

💻 Desktop
💻 Laptop
📱 Mobile
📲 Tablet

Bootstrap 5 responsive components and custom CSS are used to provide a consistent experience across different screen sizes.
```

## 📸 Screenshots

### Dashboard

![Library Management System Dashboard](screenshots/dashboard.png)

### Book Management

![Book Management](screenshots/manage-book.png)

### Loan Management

![Loan Management](screenshots/manage-loan.png)

### Student Management

![Student Management](screenshots/manage-student.png)

### Subscription History

![Subscription History](screenshots/subscriptionhistory.png)


## 📈 Future Improvements

Possible future enhancements include:

- Student login portal
- Multiple Admin/Librarian roles
- Email notifications
- Email-based password reset
- Book cover image upload
- Advanced reports
- PDF report generation
- Fine payment integration
- REST API
- Automated database backups
- Advanced search and filtering
- CSRF protection
- Role-based authorization

## 🎯 Key Learning Outcomes

Through this project, I practiced:

- PHP backend development
- MySQL database design
- CRUD operations
- SQL queries
- Relational database relationships
- Prepared statements
- Form validation
- Authentication
- Session management
- Password hashing
- Authorization
- Business logic
- Error handling
- Responsive UI development
- Git and GitHub
- PHP/MySQL deployment

## 👨‍💻 Author

**Rohit Raut**

Final-year Computer Science student focused on PHP Full-Stack Development.

**Technologies:** PHP • MySQL • JavaScript • HTML5 • CSS3 • Bootstrap • Git • GitHub

⭐ If you find this project useful, consider giving the repository a star.
