-- Database Creation
CREATE DATABASE IF NOT EXISTS event_management;
USE event_management;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events Table
CREATE TABLE IF NOT EXISTS events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    event_time TIME NOT NULL,
    venue VARCHAR(200) NOT NULL,
    organizer VARCHAR(100) NOT NULL,
    max_participants INT DEFAULT 100,
    status ENUM('upcoming', 'ongoing', 'completed') DEFAULT 'upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Registrations Table
CREATE TABLE IF NOT EXISTS registrations (
    reg_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    student_id VARCHAR(50) NOT NULL,
    contact_number VARCHAR(15) NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE,
    UNIQUE KEY unique_registration (user_id, event_id)
);

-- Insert Sample Admin User (password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@university.edu', 'admin123', 'admin');

-- Insert Sample Events
INSERT INTO events (title, description, event_date, event_time, venue, organizer, max_participants) VALUES
('Web Development Workshop', 'Learn modern web development techniques including HTML5, CSS3, and JavaScript frameworks.', '2025-11-20', '14:00:00', 'Computer Lab A', 'CS Department', 50),
('AI & Machine Learning Hackathon', 'A 24-hour hackathon focused on building AI-powered applications.', '2025-11-25', '09:00:00', 'Innovation Hub', 'Tech Club', 100),
('Career Fair 2025', 'Meet with potential employers and explore career opportunities.', '2025-12-01', '10:00:00', 'Main Auditorium', 'Career Services', 200),
('Cybersecurity Seminar', 'Understanding modern cybersecurity threats and protection strategies.', '2025-11-28', '15:30:00', 'Lecture Hall B', 'IT Security Team', 75),
('Startup Pitch Competition', 'Present your startup ideas to industry experts and investors.', '2025-12-05', '13:00:00', 'Business Center', 'Entrepreneurship Club', 30);

-- Insert Sample Student User (password: student123)
INSERT INTO users (name, email, password, role) VALUES
('John Doe', 'john.doe@student.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student');

-- Insert Sample Registrations
INSERT INTO registrations (user_id, event_id, student_id, contact_number) VALUES
(2, 1, 'STU2021001', '+1234567890');