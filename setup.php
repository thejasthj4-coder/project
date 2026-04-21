<?php
// setup.php — Run this ONCE to create the database, tables, and seed data
// Visit: http://your-domain/setup.php
// DELETE this file after setup is complete!

$host = 'localhost';
$user = 'root';   // change to your DB user
$pass = '';       // change to your DB password

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die('<p style="color:red">Connection failed: ' . $conn->connect_error . '</p>');
}

// 1. Create database
$conn->query("CREATE DATABASE IF NOT EXISTS bookvault CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
$conn->select_db('bookvault');

// 2. Create books table
$conn->query("
    CREATE TABLE IF NOT EXISTS books (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(200) NOT NULL,
        author VARCHAR(150) NOT NULL,
        genre VARCHAR(80) NOT NULL,
        year INT,
        description TEXT,
        cover_image VARCHAR(255) DEFAULT '',
        added_by VARCHAR(100) DEFAULT 'Anonymous',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB
");

// 3. Create users table (for login/registration)
$conn->query("
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(60) UNIQUE NOT NULL,
        email VARCHAR(150) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB
");

// 4. Create contact_messages table
$conn->query("
    CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL,
        subject VARCHAR(200),
        message TEXT NOT NULL,
        submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB
");

// 5. Seed sample books
$books = [
    ['To Kill a Mockingbird', 'Harper Lee',         'Fiction',   1960, 'A story of racial injustice and childhood in the American South.'],
    ['1984',                  'George Orwell',       'Dystopia',  1949, 'A chilling vision of a totalitarian society under constant surveillance.'],
    ['The Great Gatsby',      'F. Scott Fitzgerald', 'Classic',   1925, 'A tale of wealth, ambition, and the elusive American Dream.'],
    ['Pride and Prejudice',   'Jane Austen',         'Romance',   1813, 'A witty and sharp look at love, class, and society.'],
    ['Harry Potter',          'J.K. Rowling',        'Fantasy',   1997, 'A young wizard discovers his destiny at Hogwarts School.'],
    ['The Alchemist',         'Paulo Coelho',        'Adventure', 1988, 'A philosophical journey about following your personal legend.'],
];

$stmt = $conn->prepare("INSERT IGNORE INTO books (title, author, genre, year, description, added_by) VALUES (?,?,?,?,?,'Admin')");
foreach ($books as $b) {
    $stmt->bind_param('sssiss', $b[0], $b[1], $b[2], $b[3], $b[4]);
    $stmt->execute();
}

// 6. Seed a demo user  (password: demo123)
$hash = password_hash('demo123', PASSWORD_DEFAULT);
$conn->query("INSERT IGNORE INTO users (username, email, password_hash) VALUES ('demo', 'demo@bookvault.com', '$hash')");

echo '
<style>body{font-family:Verdana;background:#0f0e17;color:#fffffe;padding:40px;max-width:600px;margin:0 auto;}
h2{color:#e8a020;} code{background:#1a1828;padding:4px 8px;border-radius:4px;} a{color:#e8a020;}</style>
<h2>✅ Setup Complete!</h2>
<p>Database <code>bookvault</code> created with all tables and sample data.</p>
<p><strong>Demo login:</strong> username <code>demo</code> / password <code>demo123</code></p>
<p><a href="index.php">→ Go to BookVault</a></p>
<p style="color:#c44569;margin-top:20px;"><strong>⚠️ DELETE this file (setup.php) before deploying to production!</strong></p>
';

$conn->close();
?>
