CREATE DATABASE IF NOT EXISTS service_booking;
USE service_booking;
CREATE TABLE services (
    service_id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(100) NOT NULL,
    description TEXT,
    duration_minutes INT DEFAULT 60,
    max_capacity INT DEFAULT 5
);
CREATE TABLE bookings (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(100) NOT NULL,
    service_id INT NOT NULL,
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (service_id) REFERENCES services(service_id) 
        ON DELETE RESTRICT ON UPDATE CASCADE
);


INSERT INTO services (service_name, description, max_capacity) VALUES
('IELTS Reading Practice', 'IELTS Reading comprehension practice and strategies', 5),
('IELTS Writing Practice', 'IELTS Writing task 1 and 2 preparation', 5),
('IELTS Listening Practice', 'IELTS Listening practice tests and techniques', 5),
('IELTS Speaking Practice', 'IELTS Speaking interview preparation and mock tests', 5);