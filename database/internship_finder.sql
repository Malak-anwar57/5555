CREATE DATABASE IF NOT EXISTS internship_finder
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE internship_finder;

-- These four tables are the complete application data model.
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'company', 'admin') NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS internships (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    type ENUM('Paid', 'Unpaid') NOT NULL,
    location VARCHAR(150) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_internships_company FOREIGN KEY (company_id)
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_internships_category FOREIGN KEY (category_id)
        REFERENCES categories(id) ON DELETE RESTRICT,
    INDEX idx_internships_title (title),
    INDEX idx_internships_category (category_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS applications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id INT UNSIGNED NOT NULL,
    internship_id INT UNSIGNED NOT NULL,
    status ENUM('Pending', 'Accepted', 'Rejected') NOT NULL DEFAULT 'Pending',
    applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_applications_student FOREIGN KEY (student_id)
        REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_applications_internship FOREIGN KEY (internship_id)
        REFERENCES internships(id) ON DELETE CASCADE,
    CONSTRAINT uq_student_internship UNIQUE (student_id, internship_id),
    INDEX idx_applications_internship (internship_id)
) ENGINE=InnoDB;

-- Sample account password for all three records below: password
-- Change the sample passwords and email addresses before any public deployment.
INSERT INTO users (id, name, email, password, role) VALUES
(1, 'Northstar Software', 'company@example.com', '$2y$10$.2CXKwUoEkti5W25ZI7QPe8kxI0EanAthnU4Ix4oTpTfOkFulJWbu', 'company'),
(2, 'Alex Student', 'student@example.com', '$2y$10$.2CXKwUoEkti5W25ZI7QPe8kxI0EanAthnU4Ix4oTpTfOkFulJWbu', 'student'),
(3, 'Project Admin', 'admin@example.com', '$2y$10$.2CXKwUoEkti5W25ZI7QPe8kxI0EanAthnU4Ix4oTpTfOkFulJWbu', 'admin')
ON DUPLICATE KEY UPDATE email = VALUES(email);

INSERT INTO categories (id, category_name) VALUES
(1, 'Software Development'),
(2, 'Data Science'),
(3, 'Design'),
(4, 'Marketing')
ON DUPLICATE KEY UPDATE category_name = VALUES(category_name);

INSERT INTO internships (id, company_id, category_id, title, description, type, location) VALUES
(1, 1, 1, 'Junior Web Developer Intern', 'Work with a small team to build and test web pages. Basic HTML, CSS, and JavaScript knowledge is helpful.', 'Paid', 'Hybrid'),
(2, 1, 2, 'Data Assistant Intern', 'Help organize sample datasets and prepare simple reports with guidance from the analytics team.', 'Unpaid', 'Remote')
ON DUPLICATE KEY UPDATE title = VALUES(title);

INSERT INTO applications (student_id, internship_id, status) VALUES (2, 1, 'Pending')
ON DUPLICATE KEY UPDATE status = VALUES(status);
