-- Note: CREATE DATABASE IF NOT EXISTS is not standard in Postgres script without extensions.
-- You should create the database manually first: CREATE DATABASE hospital_care;
-- Then run this script in that database.

CREATE TABLE IF NOT EXISTS clinics (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    operating_hours VARCHAR(255) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS doctors (
    id SERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    specialization VARCHAR(255) NOT NULL,
    clinicId INT NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'doctor'
);

CREATE TABLE IF NOT EXISTS patients (
    id SERIAL PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(50) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    blood_group VARCHAR(10) DEFAULT NULL,
    dob DATE DEFAULT NULL,
    gender VARCHAR(20) DEFAULT NULL,
    address TEXT,
    role VARCHAR(50) DEFAULT 'patient'
);

CREATE TABLE IF NOT EXISTS admins (
    id SERIAL PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'admin'
);

CREATE TABLE IF NOT EXISTS appointments (
    id SERIAL PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    clinic_id INT NOT NULL,
    appointment_date TIMESTAMP NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'Terjadwal',
    queue_number INT NOT NULL
);

CREATE TABLE IF NOT EXISTS lab_results (
    id SERIAL PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    test_date DATE NOT NULL,
    results TEXT NOT NULL,
    notes TEXT
);

CREATE TABLE IF NOT EXISTS prescriptions (
    id SERIAL PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    medicine_name VARCHAR(255) NOT NULL,
    dosage VARCHAR(255) NOT NULL,
    rules TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS diagnoses (
    id SERIAL PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    date DATE NOT NULL,
    keluhan TEXT NOT NULL,
    diagnosa TEXT NOT NULL,
    tindakan TEXT
);

CREATE TABLE IF NOT EXISTS notifications (
    id SERIAL PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert a default admin for initial login (password: admin)
INSERT INTO admins (full_name, email, password, role) VALUES ('Administrator', 'admin@hospital.com', 'admin', 'admin');

-- Insert clinic
INSERT INTO clinics (name, location, operating_hours) VALUES ('Klinik Sehat Utama', 'Jakarta Pusat', '08:00 - 20:00');

-- Insert doctors (password: password123 - plain text for compatibility)
INSERT INTO doctors (name, specialization, clinicId, email, password, role) VALUES ('Dr. Andi Santoso', 'Umum', 1, 'andi@hospital.com', 'password123', 'doctor');
INSERT INTO doctors (name, specialization, clinicId, email, password, role) VALUES ('Dr. Budi Wijaya', 'Umum', 1, 'budi@hospital.com', 'password123', 'doctor');
