# EduFeedback Platform
### Assignment #58 — Student: WAMBA KAMOLACK EDDY JEFFERSON

---

## 🚀 Installation

### 1. Requirements
- PHP 8+
- MySQL 5.7+
- Apache (XAMPP / WAMP / LAMP)

### 2. Setup Database
1. Open **phpMyAdmin**
2. Create a new database named `edufeedback`
3. Import `database.sql`

### 3. Configure DB Connection
Open `config/db.php` and update:
```php
define('DB_USER', 'root');   // your MySQL username
define('DB_PASS', '');       // your MySQL password
```

### 4. Place Files
Copy the `feedback-platform/` folder to:
- XAMPP → `htdocs/feedback-platform/`
- WAMP  → `www/feedback-platform/`

### 5. Open in Browser
```
http://localhost/feedback-platform/
```

---

## 🔑 Default Admin Login
- **Email:** admin@edufeedback.com  
- **Password:** password

---

## 📁 Project Structure
```
feedback-platform/
├── index.html                  ← Home page (role selector)
├── database.sql                ← MySQL schema + sample data
├── README.md
├── config/
│   └── db.php                  ← DB connection config
├── assets/
│   └── css/
│       └── style.css           ← Global stylesheet
├── admin/
│   ├── login.php               ← Admin login
│   ├── dashboard.php           ← Overview + stats
│   ├── feedback.php            ← View all feedback
│   ├── analytics.php           ← Analytics screen
│   ├── courses.php             ← Manage courses
│   ├── students.php            ← View students
│   ├── logout.php
│   └── partials/
│       └── admin_nav.php
└── student/
    ├── login.php               ← Student login
    ├── register.php            ← Student registration
    ├── feedback.php            ← Submit feedback (★ rating)
    ├── view_feedback.php       ← View my submissions
    ├── ratings.php             ← Course ratings overview
    ├── profile.php             ← Edit profile
    ├── requirements.php        ← Assignment requirements
    ├── logout.php
    └── partials/
        └── student_nav.php
```

---

## ✅ Implemented Screens (Assignment #58)
| # | Screen | Status |
|---|--------|--------|
| 1 | Login screen/feature | ✅ Done |
| 2 | Submit Feedback screen/feature | ✅ Done |
| 3 | View Feedback screen/feature | ✅ Done |
| 4 | Ratings screen/feature | ✅ Done |
| 5 | Analytics screen/feature | ✅ Done |
| 6 | Profile \| Requirements screen/feature | ✅ Done |
