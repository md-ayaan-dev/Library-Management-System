# 📚 Library Management System - Book Issue System

[![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql)](https://www.mysql.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-green?style=flat-square)](LICENSE)

A complete **Library Book Issue & Return System** built with **PHP** and **MySQL**, featuring a creative **glassmorphism UI design** with 3 modular user roles.

---

## 🎯 Features

### 👥 3 User Modules (Role-Based Access)
- **Student Module** → Search books, request books, view issued books and request history
- **Librarian Module** → Manage book requests, issue/return books, manage inventory
- **Admin Module** → Manage fines (₹5/day late), manage users, view reports & analytics

### 📋 Core Functionalities
- ✅ Book search by title, author, or category
- ✅ Book request & approval workflow
- ✅ Issue/Return book with due date tracking (7 days)
- ✅ Automatic fine calculation (₹5 per day late)
- ✅ Real-time book availability tracking
- ✅ Dashboard with statistics & analytics
- ✅ Request approval/rejection system
- ✅ Complete issue/return history

### 🎨 Design Highlights
- 🌐 Modern **glassmorphism** UI design
- 🎨 Gradient color scheme with smooth animations
- 📱 Fully **responsive** layout
- ✨ CSS animations & hover effects
- 🗂️ Clean card-based dashboard layout

---

## 🏗️ Architecture

```
Library Management System/
│
├── index.php              → Login Page (Role-based authentication)
├── config.php             → Database connection & helper functions
├── style.css              → Creative glassmorphism stylesheet
├── logout.php             → Session management
├── database.sql           → Database schema & seed data
│
├── student/               → Student Module
│   ├── dashboard.php      → Stats & recent issues
│   ├── search_books.php   → Book search & request
│   ├── my_issues.php      → Issued books history
│   └── my_requests.php    → Request status history
│
├── librarian/             → Librarian Module
│   ├── dashboard.php      → Stats & pending requests overview
│   ├── manage_requests.php→ Approve/reject book requests
│   ├── issue_return.php   → Issue/return books with fine calc
│   └── manage_books.php   → Add/delete books from inventory
│
└── admin/                 → Admin Module
    ├── dashboard.php      → System overview & quick actions
    ├── fine_management.php→ View & manage unpaid fines
    ├── manage_users.php   → Add/delete system users
    └── reports.php        → Popular books & activity reports
```

---

## 🗄️ Database Schema (3 Main Tables)

### 1. `users` Table
| Column | Type | Description |
|--------|------|-------------|
| `id` | INT (PK) | Auto-increment ID |
| `username` | VARCHAR(50) | Unique login username |
| `password` | VARCHAR(255) | Bcrypt hashed password |
| `full_name` | VARCHAR(100) | Full name |
| `email` | VARCHAR(100) | Email address |
| `role` | ENUM | `student`, `librarian`, `admin` |
| `student_id` | VARCHAR(20) | Student identification |
| `phone` | VARCHAR(15) | Phone number |

### 2. `books` Table
| Column | Type | Description |
|--------|------|-------------|
| `id` | INT (PK) | Auto-increment ID |
| `title` | VARCHAR(200) | Book title |
| `author` | VARCHAR(100) | Author name |
| `isbn` | VARCHAR(20) | ISBN number |
| `category` | VARCHAR(50) | Book category |
| `quantity` | INT | Total copies |
| `available_quantity` | INT | Currently available |
| `description` | TEXT | Book description |

### 3. `issue_records` Table
| Column | Type | Description |
|--------|------|-------------|
| `id` | INT (PK) | Auto-increment ID |
| `book_id` | INT (FK) | References books |
| `user_id` | INT (FK) | References users |
| `issue_date` | DATE | Date book was issued |
| `due_date` | DATE | Return deadline (7 days) |
| `return_date` | DATE | Actual return date |
| `status` | ENUM | `pending`, `issued`, `returned`, `overdue` |
| `fine_amount` | DECIMAL(10,2) | Calculated fine (₹5/day) |
| `fine_paid` | TINYINT(1) | Payment status |

---

## 🚀 Quick Start

### Prerequisites
- PHP 7.4+
- MySQL 5.7+
- XAMPP / WAMP / LAMP stack
- Composer (optional)

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/YOUR-USERNAME/library-management-system.git
   cd library-management-system
   ```

2. **Set up the database**
   ```sql
   -- Import database.sql in phpMyAdmin
   mysql -u root -p library_db < database.sql
   ```

3. **Configure database connection**
   - Edit `config.php` with your database credentials
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'library_db');
   ```

4. **Start your web server**
   ```bash
   # XAMPP: Start Apache & MySQL
   # Access: http://localhost/library-management-system/
   ```

---

## 🔐 Accounts — Create Your Own

No demo accounts or passwords are published in this repository. After importing `database.sql`, create your first user locally (see the commented template at the end of `database.sql` for generating a bcrypt hash), then add other users from the admin panel.

---

## 📊 Project Flow Example

```
Ayaan (Student) → "Mujhe Python book chahiye" → Requests the book
        ↓
Dhruvin (Librarian) → Checks request → Book available → Approves
        ↓
Book issued with return date: 7 days
        ↓
7 days later → Ayaan doesn't return → Status: Overdue
        ↓
Lakhs (Admin) → Sees 3 days late → ₹5 × 3 = ₹15 Fine ✅
```

---

## 🛠️ Tech Stack

| Technology | Usage |
|-----------|-------|
| **PHP 8.x** | Backend logic & session management |
| **MySQL** | Database storage & relationships |
| **HTML5** | Page structure |
| **CSS3** | Glassmorphism design, animations, gradients |
| **Poppins** | Google Font typography |
| **Prepared Statements** | SQL injection prevention |
| **password_hash()** | Secure password hashing |

---

## 🎨 CSS Design Highlights

- 🎨 **Gradient backgrounds** (`#667eea` → `#764ba2`)
- ✨ **Glassmorphism cards** with `backdrop-filter: blur()`
- 🎭 **Floating animation** on login background elements
- 📊 **Stat cards** with gradient top borders
- 🔘 **Animated sidebar** navigation
- 📱 **Fully responsive** with media queries
- 💫 **Hover effects** on buttons, cards, and nav items

---

## 📝 License

This project is licensed under the **MIT License** - see the [LICENSE](LICENSE) file for details.

---

## 🙏 Credits

Built as a practical academic project demonstrating:
- Role-based access control
- PHP & MySQL integration
- Modern CSS design principles
- Full-stack web development fundamentals

---

## ⭐ Star History

If you find this project useful, give it a ⭐ star!
