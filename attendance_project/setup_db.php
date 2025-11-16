<?php
$db = new SQLite3('attendance.db');

// Create students table with full fields
$db->exec("
CREATE TABLE IF NOT EXISTS students (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    student_id TEXT UNIQUE NOT NULL,
    name TEXT NOT NULL,
    qr_code TEXT NOT NULL,
    roll_no TEXT,
    father_name TEXT,
    branch TEXT,
    contact_number TEXT,
    email TEXT,
    gender TEXT
);
");

// Create attendance table
$db->exec("
CREATE TABLE IF NOT EXISTS attendance (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    student_id TEXT NOT NULL,
    name TEXT,
    branch TEXT,
    session_date TEXT NOT NULL,
    session_time TEXT NOT NULL,
    status TEXT DEFAULT 'present',
    marked_at TEXT DEFAULT CURRENT_TIMESTAMP
);
");

// Create admin table
$db->exec("
CREATE TABLE IF NOT EXISTS admins (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL
);
");

// Insert admin login once
$db->exec("
INSERT OR IGNORE INTO admins (username, password)
VALUES ('admin', '" . password_hash('password', PASSWORD_DEFAULT) . "');
");

echo "Database setup complete. <a href='index.php'>Go to Login</a>";
?>
