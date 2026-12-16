# Health Records & Appointment Portal

A lightweight PHP and MySQL web application for managing hospital patient records and outpatient appointments[cite: 1, 2].

## Features
* **User Authentication:** Secure registration and login using PHP sessions and `password_hash()` / `password_verify()`[cite: 2, 3, 4].
* **Patient Records:** Add and view patient diagnoses[cite: 2].
* **Appointment Booking:** Schedule and view upcoming patient appointments across Outpatient, Laboratory, and Pharmacy/Inpatient services[cite: 2].

## Database Setup (`health_db`)
Run the following SQL in phpMyAdmin to set up the required database and tables:

```sql
CREATE DATABASE IF NOT EXISTS health_db;
USE health_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    diagnosis VARCHAR(255) NOT NULL
);

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(150) NOT NULL,
    service VARCHAR(150) NOT NULL,
    appointment_date DATE NOT NULL
);
