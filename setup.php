<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli("localhost", "root", "");
if ($conn->connect_error) {
    die("Connection failed. Check XAMPP MySQL.");
}

if (!$conn->query("CREATE DATABASE IF NOT EXISTS rickshawsync_final CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
    die("Setup failed. Check the database connection and table definitions.");
}
$conn->select_db("rickshawsync_final");

if (!$conn->query("CREATE TABLE IF NOT EXISTS accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    portal ENUM('customer','employee','admin') NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone CHAR(11) NOT NULL,
    job_role VARCHAR(50),
    password_hash VARCHAR(255) NOT NULL,
    approved BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (portal, email)
)")) {
    die("Setup failed. Check the database connection and table definitions.");
}

if (!$conn->query("CREATE TABLE IF NOT EXISTS stations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    station_name VARCHAR(100) NOT NULL UNIQUE,
    area VARCHAR(100) NOT NULL,
    address VARCHAR(255) NOT NULL
)")) {
    die("Setup failed. Check the database connection and table definitions.");
}

if (!$conn->query("CREATE TABLE IF NOT EXISTS rickshaws (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rickshaw_no CHAR(5) NOT NULL UNIQUE,
    rider_name VARCHAR(100) NOT NULL,
    nid VARCHAR(17) NOT NULL,
    phone CHAR(11) NOT NULL,
    area VARCHAR(100) NOT NULL,
    station_id INT,
    FOREIGN KEY (station_id) REFERENCES stations(id) ON DELETE SET NULL
)")) {
    die("Setup failed. Check the database connection and table definitions.");
}

if (!$conn->query("CREATE TABLE IF NOT EXISTS fares (
    id INT AUTO_INCREMENT PRIMARY KEY,
    from_km DECIMAL(5,2) NOT NULL,
    to_km DECIMAL(5,2) NOT NULL,
    rate DECIMAL(6,2) NOT NULL,
    UNIQUE (from_km, to_km)
)")) {
    die("Setup failed. Check the database connection and table definitions.");
}

if (!$conn->query("CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    customer_name VARCHAR(100) NOT NULL,
    booking_date DATE NOT NULL,
    rickshaw_id INT,
    rickshaw_no CHAR(5) NOT NULL,
    area VARCHAR(100) NOT NULL,
    pickup VARCHAR(255) NOT NULL,
    UNIQUE (booking_date, rickshaw_id),
    FOREIGN KEY (customer_id) REFERENCES accounts(id) ON DELETE SET NULL,
    FOREIGN KEY (rickshaw_id) REFERENCES rickshaws(id) ON DELETE SET NULL
)")) {
    die("Setup failed. Check the database connection and table definitions.");
}

if (!$conn->query("CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    customer_name VARCHAR(100) NOT NULL,
    rickshaw_no CHAR(5) NOT NULL,
    rider_name VARCHAR(100) NOT NULL,
    details TEXT NOT NULL,
    action_taken ENUM('Pending','Resolved','Rejected','Withdrawn') DEFAULT 'Pending',
    withdrawn BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES accounts(id) ON DELETE SET NULL
)")) {
    die("Setup failed. Check the database connection and table definitions.");
}

if (!$conn->query("CREATE TABLE IF NOT EXISTS donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    message VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES accounts(id) ON DELETE CASCADE
)")) {
    die("Setup failed. Check the database connection and table definitions.");
}

echo "RickshawSync setup complete. <a href='index.html'>Customer login</a>";
