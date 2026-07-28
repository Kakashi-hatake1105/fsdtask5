# 🗄️ SkillForge Database Documentation & ER Diagram (`portfolio_db`)

This document provides a complete, standalone overview of the database design, table relationships, foreign key constraints, and SQL initialization queries for the **SkillForge E-Learning Capstone Portal**.

---

## 📐 Entity Relationship (ER) Diagram

```text
+-----------------+       1:N       +-----------------+
|    edu_roles    | --------------->|    edu_users    |
+-----------------+                 +-----------------+
| PK : role_id    |                 | PK : id         |
|      role_name  |                 | FK : role_id    |
+-----------------+                 |      username   |
                                    |      email      |
                                    |      otp_code   |
                                    |     is_verified |
                                    +-----------------+
                                             |
                                             | 1:N
                                             v
+------------------+      1:N       +-----------------+
|  edu_categories  | -------------->|   edu_courses   |
+------------------+                +-----------------+
| PK : category_id |                | PK : course_id  |
|      cat_name    |                | FK : category_id|
+------------------+                | FK : created_by |
                                    |      price      |
                                    +-----------------+
                                             |
                                             | 1:N
                                             v
                                    +-------------------+
                                    |  edu_enrollments  |
                                    +-------------------+
                                    | PK : enrollment_id|
                                    | FK : user_id      |
                                    | FK : course_id    |
                                    +-------------------+

+-----------------------------------+
|        bookstore_messages         |  (Standalone Contact Inquiries Store)
+-----------------------------------+
| PK : id                           |
|      sender_name                  |
|      sender_email                 |
|      purpose                      |
|      message_text                 |
|      submitted_at                 |
+-----------------------------------+
```

---

## 📋 Complete Relational Schema Summary

| Table Name | Purpose / Description | Key Constraints |
|------------|-----------------------|-----------------|
| **edu_roles** | Lookup table mapping user authorization tiers (Admin, Instructor, Student). | Primary Key (`role_id`) |
| **edu_users** | Core user account store containing encrypted passwords, OTP codes, and verification status flags. | Foreign Key (`role_id`), Unique (`username`, `email`) |
| **edu_categories** | Lookup table for course categories (Web Dev, Data Science, Mobile App, UI/UX). | Primary Key (`category_id`) |
| **edu_courses** | Master course catalog storing titles, instructor details, prices, and student enrollment counts. | Foreign Keys (`category_id`, `created_by`) |
| **edu_enrollments** | Maps enrolled students to active courses with enrollment timestamps. | Foreign Keys (`user_id`, `course_id`) with `ON DELETE CASCADE` |
| **bookstore_messages** | Stores public contact form submissions submitted via `contact.php` for Admin review. | Primary Key (`id`) |

---

## 🛠️ Complete Self-Contained Database Initialization Script

Run this SQL script in phpMyAdmin to build all 6 required tables and seed demo data.

```sql
CREATE DATABASE IF NOT EXISTS portfolio_db;
USE portfolio_db;

-- 1. Roles Lookup Table
CREATE TABLE IF NOT EXISTS edu_roles (
    role_id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE
);

INSERT IGNORE INTO edu_roles (role_id, role_name) VALUES
(1, 'Admin'),
(2, 'Instructor'),
(3, 'Student');

-- 2. User Accounts Table
CREATE TABLE IF NOT EXISTS edu_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role_id INT NOT NULL DEFAULT 3,
    is_verified TINYINT(1) DEFAULT 0,
    otp_code VARCHAR(6) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES edu_roles(role_id)
);

-- 3. Course Categories Lookup Table
CREATE TABLE IF NOT EXISTS edu_categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE
);

INSERT IGNORE INTO edu_categories (category_id, category_name) VALUES
(1, 'Web Development'),
(2, 'Data Science & AI'),
(3, 'Mobile App Dev'),
(4, 'UI/UX Design');

-- 4. Course Catalog Table
CREATE TABLE IF NOT EXISTS edu_courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    instructor_name VARCHAR(150) NOT NULL,
    category_id INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    student_count INT DEFAULT 0,
    created_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES edu_categories(category_id),
    FOREIGN KEY (created_by) REFERENCES edu_users(id) ON DELETE SET NULL
);

-- 5. Course Enrollments Table
CREATE TABLE IF NOT EXISTS edu_enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES edu_users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES edu_courses(course_id) ON DELETE CASCADE
);

-- 6. Contact Form Messages Table
CREATE TABLE IF NOT EXISTS bookstore_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_name VARCHAR(100) NOT NULL,
    sender_email VARCHAR(100) NOT NULL,
    purpose VARCHAR(150) NOT NULL,
    message_text TEXT NOT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SEED DEMO COURSES
INSERT IGNORE INTO edu_courses
(title, instructor_name, category_id, price, student_count)
VALUES
('Full-Stack PHP & MySQL Masterclass', 'Alex Planet', 1, 49.99, 120),
('Python Data Science & Machine Learning', 'Dr. Vance', 2, 59.99, 85),
('Flutter & Dart Mobile App Development', 'Sathvika Dev', 3, 39.99, 64),
('Figma UI/UX Design System Pro', 'Anita Rao', 4, 29.99, 90);
```