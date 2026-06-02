# 👤 Profile Picture & Paging

A CodeIgniter 4 hands-on activity demonstrating **File Upload Validation** and **Pagination**.

## 📋 Activity Overview
This project was created as part of an Advanced Web Development course activity focused on advanced CI4 features including image upload handling and paginated user listings.

## ✅ Features Implemented

### Feature 01 — Profile Picture Upload
- Upload form using `form_open_multipart()`
- Validates file is an image
- Checks MIME type (jpg, jpeg, png only)
- Checks max file size (2MB)
- Moves file to `public/uploads/`
- Stores filename in database

### Feature 02 — Paginated User List
- Displays 5 users per page using `$model->paginate(5)`
- Shows user avatar, name, and email
- Navigation links using `$pager->links()`

## 🛠 Tech Stack
- CodeIgniter 4.3.8
- PHP 8.0.30
- MySQL (MariaDB 10.4.32)
- XAMPP (Apache + MySQL)

## 📁 File Structure
app/

├── Controllers/

│   └── UserController.php

├── Models/

│   └── UserModel.php

└── Views/

└── user_list.php

public/

└── uploads/


## 🗄 Database Setup
```sql
CREATE DATABASE profile_app;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    avatar VARCHAR(255) DEFAULT 'default.png',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

## 🚀 How to Run
1. Clone this repo into `C:\xampp\htdocs\PROFILE-APP`
2. Run `composer install --ignore-platform-reqs`
3. Copy `env` to `.env` and configure database settings
4. Create database `profile_app` in MySQL
5. Start Apache and MySQL in XAMPP
6. Visit `http://localhost/PROFILE-APP/public/users`
