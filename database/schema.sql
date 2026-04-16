CREATE DATABASE IF NOT EXISTS movie_ticket CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE movie_ticket;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE movies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    duration_minutes INT NOT NULL,
    poster_url VARCHAR(255) DEFAULT NULL,
    status TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE shows (
    id INT AUTO_INCREMENT PRIMARY KEY,
    movie_id INT NOT NULL,
    show_time DATETIME NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_shows_movie FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(50) NOT NULL UNIQUE,
    show_id INT NOT NULL,
    customer_name VARCHAR(120) NOT NULL,
    customer_email VARCHAR(150) NOT NULL,
    customer_phone VARCHAR(30) NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','paid','failed','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_bookings_show FOREIGN KEY (show_id) REFERENCES shows(id) ON DELETE CASCADE
);

CREATE TABLE booking_seats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    seat_code VARCHAR(10) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_booking_seat (booking_id, seat_code),
    CONSTRAINT fk_booking_seats_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL UNIQUE,
    stripe_payment_intent VARCHAR(120) DEFAULT NULL,
    amount DECIMAL(10,2) NOT NULL,
    status ENUM('paid','failed') DEFAULT 'paid',
    paid_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_payments_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
);

CREATE TABLE app_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_group VARCHAR(50) NOT NULL DEFAULT 'general',
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT DEFAULT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO app_settings (setting_group, setting_key, setting_value) VALUES
('stripe', 'stripe_secret_key', 'sk_test_replace_me'),
('stripe', 'stripe_publishable_key', 'pk_test_replace_me'),
('stripe', 'stripe_webhook_secret', 'whsec_replace_me'),
('mail', 'mail_from_address', 'no-reply@example.com'),
('mail', 'mail_from_name', 'Movie Ticket Booking'),
('mail', 'mail_host', 'smtp.mailtrap.io'),
('mail', 'mail_port', '2525'),
('mail', 'mail_username', 'replace_me'),
('mail', 'mail_password', 'replace_me'),
('mail', 'mail_encryption', 'tls');

INSERT INTO admins (name, email, password) VALUES
('Super Admin', 'admin@example.com', '$2y$10$ANsqCxBSgD4RacZ3mPhMSepVs1HV1Tzao7OTQYMYp8Ch.YXJK2JEe');

INSERT INTO movies (title, description, duration_minutes, poster_url, status) VALUES
('Interstellar', 'Epic science-fiction journey through space and time.', 169, 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?auto=format&fit=crop&w=900&q=80', 1),
('Inception', 'A mind-bending thriller about dreams within dreams.', 148, 'https://images.unsplash.com/photo-1517602302552-471fe67acf66?auto=format&fit=crop&w=900&q=80', 1);

INSERT INTO shows (movie_id, show_time, price) VALUES
(1, DATE_ADD(NOW(), INTERVAL 2 HOUR), 250.00),
(1, DATE_ADD(NOW(), INTERVAL 6 HOUR), 300.00),
(2, DATE_ADD(NOW(), INTERVAL 4 HOUR), 220.00);

-- Admin default password: admin123
