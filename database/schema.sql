-- MVCC Portal Database Schema
-- McMaster Venture Capital Club Website

-- Drop existing tables if they exist
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS executives;
DROP TABLE IF EXISTS partners;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS members;

-- Members Table: Stores registered club members
CREATE TABLE members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    program VARCHAR(50) NOT NULL,
    year INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events Table: Stores club events
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    date DATETIME NOT NULL,
    location VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Partners Table: Stores partner companies/organizations
CREATE TABLE partners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    logo_url VARCHAR(255),
    website_url VARCHAR(255),
    description TEXT
);

-- Executives Table: Stores club executives/team members
CREATE TABLE executives (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(50) NOT NULL,
    bio TEXT,
    photo_url VARCHAR(255),
    display_order INT DEFAULT 0
);

-- Admins Table: Stores admin credentials (password_hash)
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL
);

-- Sample Data: Members
INSERT INTO members (name, email, program, year) VALUES
('Alex Johnson', 'alex.johnson@mcmaster.ca', 'Commerce', 3),
('Sarah Chen', 'sarah.chen@mcmaster.ca', 'Engineering', 2),
('Marcus Davis', 'marcus.davis@mcmaster.ca', 'Science', 4),
('Emily Thompson', 'emily.thompson@mcmaster.ca', 'Commerce', 3);

-- Sample Data: Events
INSERT INTO events (title, description, date, location) VALUES
('Startup Pitch Night', 'Local entrepreneurs pitch their ideas to investors', '2026-04-15 18:00:00', 'Hamilton Convention Centre'),
('Venture Funding 101', 'Workshop on how to raise capital', '2026-03-25 17:00:00', 'McMaster University - Room 201'),
('Networking Mixer', 'Meet VCs and fellow entrepreneurs', '2026-04-22 19:00:00', 'Downtown Hamilton');

-- Sample Data: Partners
INSERT INTO partners (name, logo_url, website_url, description) VALUES
('TechTok Ventures', '/assets/img/partners/techtok.png', 'https://techtokvenctures.com', 'Early-stage tech investor'),
('Growth Capital Inc', '/assets/img/partners/growth.png', 'https://growthcap.com', 'Series A-C investor'),
('McMaster Innovation Hub', '/assets/img/partners/mih.png', 'https://innovation.mcmaster.ca', 'University innovation partner');

-- Sample Data: Executives
INSERT INTO executives (name, role, bio, photo_url, display_order) VALUES
('Jessica Wong', 'President', 'Third-year commerce student with passion for venture capital.', '/assets/img/executives/jessica.jpg', 1),
('David Kumar', 'Vice President', 'Engineering student focused on tech startups.', '/assets/img/executives/david.jpg', 2),
('Amanda Rodriguez', 'Treasurer', 'Commerce student managing club finances.', '/assets/img/executives/amanda.jpg', 3),
('Chris Lee', 'Events Coordinator', 'Organizing networking and pitch events.', '/assets/img/executives/chris.jpg', 4);

-- Sample Data: Admin (password: admin123)
INSERT INTO admins (username, password_hash) VALUES
('admin', '$2y$10$YourPasswordHashHere');
