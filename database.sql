-- Library Management System Database
CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

-- Users table (students, librarians, admins)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    role ENUM('student', 'librarian', 'admin') DEFAULT 'student',
    student_id VARCHAR(20) UNIQUE,
    phone VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Books table
CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    category VARCHAR(50),
    quantity INT DEFAULT 1,
    available_quantity INT DEFAULT 1,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Issue records table
CREATE TABLE issue_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    issue_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE,
    status ENUM('pending', 'issued', 'returned', 'overdue') DEFAULT 'pending',
    fine_amount DECIMAL(10,2) DEFAULT 0.00,
    fine_paid TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Book requests table
CREATE TABLE book_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    FOREIGN KEY (book_id) REFERENCES books(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, password, full_name, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin User', 'admin@library.com', 'admin');

-- Insert default librarian (password: lib123)
INSERT INTO users (username, password, full_name, email, role) VALUES
('librarian', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dhruvin Librarian', 'dhruvin@library.com', 'librarian');

-- Insert default student (password: student123)
INSERT INTO users (username, password, full_name, email, role, student_id) VALUES
('ayaan', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ayaan Student', 'ayaan@student.com', 'student', 'STU001');

-- Insert sample books
INSERT INTO books (title, author, isbn, category, quantity, available_quantity, description) VALUES
('Python Programming', 'John Smith', '978-0134685991', 'Programming', 5, 5, 'Complete guide to Python programming'),
('Data Structures', 'Mark Johnson', '978-0134014890', 'Computer Science', 4, 4, 'Introduction to data structures and algorithms'),
('Web Development', 'Sarah Wilson', '978-1118012796', 'Web Dev', 3, 3, 'Full stack web development guide'),
('Database Systems', 'Robert Brown', '978-0134683966', 'Database', 6, 6, 'Fundamentals of database systems'),
('Machine Learning', 'David Lee', '978-1449369415', 'AI/ML', 3, 3, 'Introduction to machine learning concepts');
