CREATE DATABASE IF NOT EXISTS crimevault;
USE crimevault;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) DEFAULT 'Admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE criminals (
    criminal_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    contact VARCHAR(20),
    address TEXT,
    status ENUM('Active', 'In Jail', 'Released', 'Wanted') NOT NULL DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE victims (
    victim_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    contact VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE police_officers (
    officer_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    badge_number VARCHAR(50) NOT NULL UNIQUE,
    rank VARCHAR(50) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    station VARCHAR(100),
    supervisor_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (supervisor_id) REFERENCES police_officers(officer_id) ON DELETE SET NULL
);

CREATE TABLE crime_cases (
    case_id INT AUTO_INCREMENT PRIMARY KEY,
    case_number VARCHAR(50) NOT NULL UNIQUE,
    crime_type VARCHAR(100) NOT NULL,
    crime_date DATE NOT NULL,
    location TEXT NOT NULL,
    description TEXT,
    status ENUM('Pending', 'Under Investigation', 'Solved', 'Closed') NOT NULL DEFAULT 'Pending',
    criminal_id INT NULL,
    victim_id INT NULL,
    officer_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (criminal_id) REFERENCES criminals(criminal_id) ON DELETE SET NULL,
    FOREIGN KEY (victim_id) REFERENCES victims(victim_id) ON DELETE SET NULL,
    FOREIGN KEY (officer_id) REFERENCES police_officers(officer_id) ON DELETE SET NULL
);

CREATE TABLE evidence (
    evidence_id INT AUTO_INCREMENT PRIMARY KEY,
    case_id INT NOT NULL,
    evidence_type VARCHAR(100) NOT NULL,
    description TEXT,
    collected_date DATE NOT NULL,
    collected_by INT NULL,
    location_found TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (case_id) REFERENCES crime_cases(case_id) ON DELETE CASCADE,
    FOREIGN KEY (collected_by) REFERENCES police_officers(officer_id) ON DELETE SET NULL
);

CREATE TABLE courts (
    court_id INT AUTO_INCREMENT PRIMARY KEY,
    court_name VARCHAR(100) NOT NULL,
    location TEXT NOT NULL,
    judge_name VARCHAR(100),
    contact VARCHAR(20)
);

CREATE TABLE court_hearings (
    hearing_id INT AUTO_INCREMENT PRIMARY KEY,
    case_id INT NOT NULL,
    court_id INT NOT NULL,
    hearing_date DATE NOT NULL,
    hearing_time TIME NOT NULL,
    hearing_type VARCHAR(100),
    decision TEXT,
    status ENUM('Scheduled', 'Completed', 'Adjourned', 'Cancelled') NOT NULL DEFAULT 'Scheduled',
    FOREIGN KEY (case_id) REFERENCES crime_cases(case_id) ON DELETE CASCADE,
    FOREIGN KEY (court_id) REFERENCES courts(court_id) ON DELETE CASCADE
);

-- Insert Demo Admin (Password is 'password')
INSERT INTO users (name, email, password, role) VALUES 
('System Admin', 'admin@crimevault.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin');

-- Insert Demo Data
INSERT INTO criminals (name, date_of_birth, gender, contact, address, status) VALUES 
('John Doe', '1985-06-15', 'Male', '9876543210', '123 Elm St, NY', 'In Jail'),
('Jane Smith', '1990-08-22', 'Female', '9876543211', '456 Oak St, LA', 'Wanted'),
('Mike Tyson', '1975-01-10', 'Male', '9876543212', '789 Pine St, TX', 'Released'),
('Sarah Connor', '1988-11-30', 'Female', '9876543213', '321 Maple St, FL', 'Active'),
('Tony Montana', '1982-04-18', 'Male', '9876543214', '654 Cedar St, NV', 'In Jail');

INSERT INTO victims (name, date_of_birth, gender, contact, address) VALUES 
('Alice Brown', '1992-05-14', 'Female', '1112223334', '111 Birch St, NY'),
('Bob White', '1980-09-09', 'Male', '2223334445', '222 Ash St, LA'),
('Charlie Green', '1995-12-01', 'Male', '3334445556', '333 Spruce St, TX'),
('Diana Prince', '1987-03-25', 'Female', '4445556667', '444 Fir St, FL'),
('Evan Wright', '1978-07-19', 'Male', '5556667778', '555 Elm St, NV');

INSERT INTO police_officers (name, badge_number, rank, phone, email, station, supervisor_id) VALUES 
('Chief Gordon', 'B001', 'Chief', '9998887770', 'gordon@police.com', 'Central Station', NULL),
('Det. Jake Peralta', 'B002', 'Detective', '9998887771', 'jake@police.com', '99th Precinct', 1),
('Off. Amy Santiago', 'B003', 'Sergeant', '9998887772', 'amy@police.com', '99th Precinct', 1),
('Det. Rosa Diaz', 'B004', 'Detective', '9998887773', 'rosa@police.com', 'Central Station', 2),
('Off. Charles Boyle', 'B005', 'Officer', '9998887774', 'charles@police.com', '99th Precinct', 3);

INSERT INTO crime_cases (case_number, crime_type, crime_date, location, description, status, criminal_id, victim_id, officer_id) VALUES 
('CAS-001', 'Robbery', '2023-01-15', 'First National Bank', 'Armed robbery at main branch', 'Solved', 1, 1, 2),
('CAS-002', 'Assault', '2023-03-22', 'Downtown Alley', 'Aggravated assault during night', 'Under Investigation', 2, 2, 3),
('CAS-003', 'Fraud', '2023-05-10', 'Tech Park', 'Corporate embezzlement', 'Pending', 3, 3, 4),
('CAS-004', 'Burglary', '2023-07-05', 'Suburban House', 'Break-in and theft', 'Closed', 4, 4, 5),
('CAS-005', 'Cybercrime', '2023-09-18', 'Online', 'Data breach and ransomware', 'Under Investigation', 5, 5, 2);

INSERT INTO evidence (case_id, evidence_type, description, collected_date, collected_by, location_found) VALUES 
(1, 'Weapon', '9mm Handgun', '2023-01-16', 2, 'Bank Vault'),
(1, 'Video', 'CCTV Footage', '2023-01-15', 3, 'Security Room'),
(2, 'Clothing', 'Blood-stained jacket', '2023-03-23', 4, 'Alley Dumpster'),
(3, 'Documents', 'Forged Ledgers', '2023-05-11', 5, 'Office Desk'),
(4, 'Tool', 'Crowbar', '2023-07-05', 2, 'Back Door'),
(4, 'Fingerprint', 'Prints on glass', '2023-07-06', 3, 'Window'),
(5, 'Electronics', 'Hacked Laptop', '2023-09-19', 4, 'Suspect House'),
(5, 'Data', 'Hard Drive', '2023-09-20', 5, 'Server Room');

INSERT INTO courts (court_name, location, judge_name, contact) VALUES 
('Supreme Court', 'Capital City', 'Hon. Judy Sheindlin', '8887776660'),
('District Court', 'Downtown', 'Hon. Frank Caprio', '8887776661'),
('Municipal Court', 'Westside', 'Hon. John Marshall', '8887776662');

INSERT INTO court_hearings (case_id, court_id, hearing_date, hearing_time, hearing_type, decision, status) VALUES 
(1, 1, '2023-02-10', '10:00:00', 'Trial', 'Guilty', 'Completed'),
(2, 2, '2023-04-15', '14:30:00', 'Bail Hearing', 'Bail Denied', 'Completed'),
(3, 3, '2023-06-20', '09:00:00', 'Arraignment', 'Pending review', 'Scheduled'),
(4, 2, '2023-08-10', '11:00:00', 'Sentencing', '5 Years Prison', 'Completed'),
(5, 1, '2023-10-05', '13:00:00', 'Preliminary', NULL, 'Adjourned'),
(2, 2, '2023-11-12', '10:00:00', 'Trial', NULL, 'Scheduled');