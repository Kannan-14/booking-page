-- ================================================================
-- Tour & Travels Booking Management System
-- Database Schema
-- Import this file in phpMyAdmin or run: mysql -u root -p < database.sql
-- ================================================================

CREATE DATABASE IF NOT EXISTS tours
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE tours;

-- ----------------------------------------------------------------
-- Table: bookings
-- Stores every tour booking submitted through book.php
-- ----------------------------------------------------------------
CREATE TABLE IF NOT EXISTS bookings (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    fullname         VARCHAR(100)   NOT NULL,
    mobile           VARCHAR(15)    NOT NULL,
    email            VARCHAR(150)   NOT NULL,
    destination      VARCHAR(50)    NOT NULL,
    package_name     VARCHAR(50)    NOT NULL,
    departure_date   DATE           NOT NULL,
    return_date      DATE           NOT NULL,
    adults           INT UNSIGNED   NOT NULL DEFAULT 1,
    children         INT UNSIGNED   NOT NULL DEFAULT 0,
    pickup_location  VARCHAR(150)   NOT NULL,
    special_request  TEXT           NULL,
    payment_method   VARCHAR(30)    NOT NULL,
    total_amount     DECIMAL(10,2)  NOT NULL DEFAULT 0.00,
    booking_date     TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_email (email),
    INDEX idx_destination (destination),
    INDEX idx_booking_date (booking_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------------------------------------------
-- Sample data (optional - safe to remove)
-- ----------------------------------------------------------------
INSERT INTO bookings
    (fullname, mobile, email, destination, package_name, departure_date, return_date,
     adults, children, pickup_location, special_request, payment_method, total_amount)
VALUES
    ('Rahul Sharma', '9876543210', 'rahul.sharma@example.com', 'Goa', 'Deluxe',
     '2026-08-10', '2026-08-15', 2, 1, 'Mumbai Airport', 'Need a sea-facing room',
     'UPI', 62500.00);
