-- ============================================================
-- EasyFind (MUT Edition) - Database Schema
-- Student Accommodation Platform for Murang'a University of Technology
-- ============================================================

CREATE DATABASE IF NOT EXISTS easyfind CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE easyfind;

-- ------------------------------------------------------------
-- USERS (students, landlords, agents, admins share one table
-- with a role column, per the PDF proposal ER diagram)
-- ------------------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('student','landlord','agent','admin') NOT NULL DEFAULT 'student',
    -- student-only
    course VARCHAR(120) NULL,
    year_of_study TINYINT NULL,
    -- landlord-only
    national_id VARCHAR(30) NULL,
    -- account state: landlords need admin approval, students/agents are active by default
    status ENUM('pending','active','suspended') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- PROPERTIES
-- ------------------------------------------------------------
CREATE TABLE properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,                       -- landlord (FK -> users.id)
    title VARCHAR(150) NOT NULL,
    description TEXT,
    room_type ENUM('Single Room','Bedsitter','One Bedroom','Two Bedroom') NOT NULL,
    location ENUM('Maji Mazuri','Behind MUT','Jua Kali','Mukuyu','Town') NOT NULL,
    distance DECIMAL(4,2) NOT NULL DEFAULT 0,    -- distance from MUT in KM
    monthly_rent DECIMAL(10,2) NOT NULL,
    semester_rent DECIMAL(10,2),
    deposit DECIMAL(10,2),
    water_supply ENUM('Borehole','Council Water','Both') NOT NULL,
    electricity ENUM('Shared Meter','Individual Token Meter') NOT NULL,
    internet ENUM('Available','Not Available') NOT NULL DEFAULT 'Not Available',
    parking ENUM('Yes','No') NOT NULL DEFAULT 'No',
    security_guard TINYINT(1) NOT NULL DEFAULT 0,
    security_cctv TINYINT(1) NOT NULL DEFAULT 0,
    security_fence TINYINT(1) NOT NULL DEFAULT 0,
    verification_status ENUM('Pending','Verified','Rejected') NOT NULL DEFAULT 'Pending',
    availability ENUM('Vacant','Reserved','Occupied') NOT NULL DEFAULT 'Vacant',
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    agent_id INT NULL,                           -- assigned verification agent (FK -> users.id)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (agent_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- PROPERTY IMAGES
-- ------------------------------------------------------------
CREATE TABLE property_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- RESERVATIONS / BOOKINGS
-- ------------------------------------------------------------
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    property_id INT NOT NULL,
    move_in_date DATE,
    reservation_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Pending','Confirmed','Cancelled','Completed') NOT NULL DEFAULT 'Pending',
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- VERIFICATION REPORTS (agent verification workflow)
-- ------------------------------------------------------------
CREATE TABLE verification_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    agent_id INT NOT NULL,
    status ENUM('Verified','Rejected') NOT NULL,
    remarks TEXT,
    verification_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (agent_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- MESSAGES (student <-> landlord contact)
-- ------------------------------------------------------------
CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    property_id INT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- REVIEWS (future enhancement, included for completeness)
-- ------------------------------------------------------------
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    student_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- SEED DATA
-- NOTE: Passwords are NOT inserted here because MySQL can't run
-- PHP's password_hash(). Run database/seed.php once (see README)
-- to create the admin/landlord/agent/student demo accounts with
-- properly hashed passwords. Demo properties below don't need a
-- password so they are safe to insert directly.
-- ------------------------------------------------------------

-- Sample properties
INSERT INTO properties (user_id, title, description, room_type, location, distance, monthly_rent, semester_rent, deposit, water_supply, electricity, internet, parking, security_guard, security_cctv, security_fence, verification_status, availability, is_featured, agent_id) VALUES
(2, 'Sunrise Bedsitters', 'Clean, spacious bedsitters close to MUT main gate.', 'Bedsitter', 'Behind MUT', 0.5, 4500, 13000, 4500, 'Council Water', 'Individual Token Meter', 'Available', 'Yes', 1, 1, 1, 'Verified', 'Vacant', 1, 3),
(2, 'Greenview Single Rooms', 'Affordable single rooms ideal for first years.', 'Single Room', 'Maji Mazuri', 1.0, 2800, 8000, 2800, 'Borehole', 'Shared Meter', 'Not Available', 'No', 1, 0, 1, 'Verified', 'Vacant', 0, 3),
(2, 'Town View One Bedroom', 'Modern one-bedroom apartments in town.', 'One Bedroom', 'Town', 2.0, 8500, 25000, 8500, 'Both', 'Individual Token Meter', 'Available', 'Yes', 1, 1, 1, 'Pending', 'Vacant', 0, NULL);
