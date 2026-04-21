# 📚 BookVault — Online Library Management System

> **Capstone Web Project** | Web Technologies (23CSE404) | Instructor: Mir Junaid Rasool

A fully functional, multi-page web application for managing a personal online library — built with HTML, CSS, JavaScript, PHP, and MySQL.

---

## 🌐 Live Demo

- **Frontend (GitHub Pages):** [your-username.github.io/bookvault](https://your-username.github.io/bookvault)
- **Full App (PHP Host):** [your-host.com/bookvault](https://your-host.com/bookvault)
- **Demo Login:** Username `demo` / Password `demo123`

---

## 📋 Project Overview

BookVault is an online library management system where users can:
- Browse and search a collection of books
- Add new books (with cover image upload)
- Edit and delete books from the database
- Register an account and log in securely
- Take an interactive book knowledge quiz
- Send contact messages stored in the database

---

## ✅ Features

| Feature | Technology |
|---|---|
| Responsive 6-page layout | HTML5 + CSS3 (Box Model, Flexbox, Media Queries) |
| Interactive Book Quiz | JavaScript (DOM manipulation, event handling) |
| Client-side form validation | JavaScript |
| Password strength meter | JavaScript |
| Live clock & animated counters | JavaScript |
| User login & registration | PHP + MySQL (password_hash, sessions) |
| Session-based authentication | PHP sessions |
| Last-page cookie tracking | PHP cookies (setcookie) |
| Add/Edit/Delete books | PHP + MySQL (full CRUD) |
| Cover image file upload | PHP (move_uploaded_file, mime_content_type) |
| Contact form with DB storage | PHP + MySQL |
| Admin message viewer | PHP + MySQL |

---

## 🗂️ Pages

| File | Description |
|---|---|
| `index.php` | Home page with animated stats, recent books, cookie message |
| `about.php` | About page with features list + JavaScript quiz |
| `books.php` | Full book listing with search/filter and delete |
| `add_book.php` | Add a book with image upload + JS validation |
| `edit_book.php` | Edit/update an existing book |
| `login.php` | Login + Registration with password strength meter |
| `contact.php` | Contact form with live clock and char counter |
| `logout.php` | Destroys session, redirects to login |
| `setup.php` | One-time DB setup (delete after use!) |

---

## 🛠️ Technologies Used

- **HTML5** — Semantic elements, forms, accessibility attributes
- **CSS3** — Box Model, Flexbox, Media Queries, CSS Variables, Animations, Responsive Design
- **JavaScript** — DOM manipulation, event handling, form validation, interactive quiz, counters
- **PHP 8+** — Form processing, session & cookie management, file uploads, built-in functions
- **MySQL** — Relational database, CRUD operations, user authentication
- **GitHub** — Version control, incremental commits, deployment

---

## ⚙️ Setup & Installation

### Prerequisites
- PHP 8.0+
- MySQL 5.7+ or MariaDB
- A web server (Apache/Nginx) or PHP built-in server

### Steps

1. **Clone the repository:**
   ```bash
   git clone https://github.com/your-username/bookvault.git
   cd bookvault
   ```

2. **Configure the database** in `php/db.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_db_user');
   define('DB_PASS', 'your_db_password');
   define('DB_NAME', 'bookvault');
   ```

3. **Run setup** — visit `setup.php` in your browser:
   ```
   http://localhost/bookvault/setup.php
   ```
   This creates all tables and seeds sample data.

4. **Create uploads folder** and set permissions:
   ```bash
   mkdir uploads
   chmod 755 uploads
   ```

5. **Delete `setup.php`** after setup is complete.

6. **Visit the app:**
   ```
   http://localhost/bookvault/
   ```

---

## 🗄️ Database Schema

```sql
-- books table
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200), author VARCHAR(150),
    genre VARCHAR(80), year INT,
    description TEXT, cover_image VARCHAR(255),
    added_by VARCHAR(100), created_at TIMESTAMP
);

-- users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(60) UNIQUE, email VARCHAR(150) UNIQUE,
    password_hash VARCHAR(255), created_at TIMESTAMP
);

-- contact_messages table
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100), email VARCHAR(150),
    subject VARCHAR(200), message TEXT,
    submitted_at TIMESTAMP
);
```

---

## 📊 Evaluation Rubric Coverage

| Criteria | Implementation |
|---|---|
| Design & UI (10) | Dark theme, CSS variables, Flexbox, responsive media queries, animations |
| JavaScript / DHTML (10) | Book quiz, form validation, live clock, counters, image preview, password meter |
| PHP Server-side (10) | Sessions (login/logout), cookies (last page), file upload, built-in functions |
| Database Integration (10) | Full CRUD on books, user auth, contact message storage |
| GitHub + Deployment (5) | Incremental commits, README, live deployment |
| Viva (5) | Clean code, well-commented, logical structure |

---

## 👨‍💻 Author

**[Your Name]**  
Course: Web Technologies (23CSE404)  
Instructor: Mir Junaid Rasool

---

## 📄 License

This project is for academic purposes only.
