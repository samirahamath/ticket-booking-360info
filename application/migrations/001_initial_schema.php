<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Initial_schema extends CI_Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        $this->db->query("CREATE TABLE IF NOT EXISTS movies (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(150) NOT NULL,
            description TEXT,
            duration_minutes INT NOT NULL,
            poster_url VARCHAR(255) DEFAULT NULL,
            status TINYINT(1) NOT NULL DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        $this->db->query("CREATE TABLE IF NOT EXISTS shows (
            id INT AUTO_INCREMENT PRIMARY KEY,
            movie_id INT NOT NULL,
            show_time DATETIME NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_shows_movie FOREIGN KEY (movie_id) REFERENCES movies(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        $this->db->query("CREATE TABLE IF NOT EXISTS bookings (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        $this->db->query("CREATE TABLE IF NOT EXISTS booking_seats (
            id INT AUTO_INCREMENT PRIMARY KEY,
            booking_id INT NOT NULL,
            seat_code VARCHAR(10) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_booking_seat (booking_id, seat_code),
            CONSTRAINT fk_booking_seats_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        $this->db->query("CREATE TABLE IF NOT EXISTS payments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            booking_id INT NOT NULL UNIQUE,
            stripe_payment_intent VARCHAR(120) DEFAULT NULL,
            amount DECIMAL(10,2) NOT NULL,
            status ENUM('paid','failed') DEFAULT 'paid',
            paid_at DATETIME DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_payments_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        $this->db->query("CREATE TABLE IF NOT EXISTS app_settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_group VARCHAR(50) NOT NULL DEFAULT 'general',
            setting_key VARCHAR(100) NOT NULL UNIQUE,
            setting_value TEXT DEFAULT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");

        $adminExists = $this->db->where('email', 'admin@example.com')->count_all_results('admins');
        if ((int) $adminExists === 0) {
            $this->db->insert('admins', array(
                'name' => 'Super Admin',
                'email' => 'admin@example.com',
                'password' => '$2y$10$ANsqCxBSgD4RacZ3mPhMSepVs1HV1Tzao7OTQYMYp8Ch.YXJK2JEe'
            ));
        }

        $movieExists = $this->db->count_all('movies');
        if ((int) $movieExists === 0) {
            $this->db->insert_batch('movies', array(
                array(
                    'title' => 'Interstellar',
                    'description' => 'Epic science-fiction journey through space and time.',
                    'duration_minutes' => 169,
                    'poster_url' => 'https://images.unsplash.com/photo-1440404653325-ab127d49abc1?auto=format&fit=crop&w=900&q=80',
                    'status' => 1
                ),
                array(
                    'title' => 'Inception',
                    'description' => 'A mind-bending thriller about dreams within dreams.',
                    'duration_minutes' => 148,
                    'poster_url' => 'https://images.unsplash.com/photo-1517602302552-471fe67acf66?auto=format&fit=crop&w=900&q=80',
                    'status' => 1
                )
            ));
        }

        $settingsExists = $this->db->count_all('app_settings');
        if ((int) $settingsExists === 0) {
            $this->db->insert_batch('app_settings', array(
                array('setting_group' => 'stripe', 'setting_key' => 'stripe_secret_key', 'setting_value' => 'sk_test_replace_me'),
                array('setting_group' => 'stripe', 'setting_key' => 'stripe_publishable_key', 'setting_value' => 'pk_test_replace_me'),
                array('setting_group' => 'stripe', 'setting_key' => 'stripe_webhook_secret', 'setting_value' => 'whsec_replace_me'),
                array('setting_group' => 'mail', 'setting_key' => 'mail_from_address', 'setting_value' => 'no-reply@example.com'),
                array('setting_group' => 'mail', 'setting_key' => 'mail_from_name', 'setting_value' => 'Movie Ticket Booking'),
                array('setting_group' => 'mail', 'setting_key' => 'mail_host', 'setting_value' => 'smtp.mailtrap.io'),
                array('setting_group' => 'mail', 'setting_key' => 'mail_port', 'setting_value' => '2525'),
                array('setting_group' => 'mail', 'setting_key' => 'mail_username', 'setting_value' => 'replace_me'),
                array('setting_group' => 'mail', 'setting_key' => 'mail_password', 'setting_value' => 'replace_me'),
                array('setting_group' => 'mail', 'setting_key' => 'mail_encryption', 'setting_value' => 'tls')
            ));
        }

        $showExists = $this->db->count_all('shows');
        if ((int) $showExists === 0) {
            $movies = $this->db->order_by('id', 'ASC')->get('movies')->result_array();
            if (!empty($movies)) {
                $this->db->insert_batch('shows', array(
                    array('movie_id' => $movies[0]['id'], 'show_time' => date('Y-m-d H:i:s', strtotime('+2 hours')), 'price' => 250.00),
                    array('movie_id' => $movies[0]['id'], 'show_time' => date('Y-m-d H:i:s', strtotime('+6 hours')), 'price' => 300.00)
                ));

                if (isset($movies[1])) {
                    $this->db->insert('shows', array(
                        'movie_id' => $movies[1]['id'],
                        'show_time' => date('Y-m-d H:i:s', strtotime('+4 hours')),
                        'price' => 220.00
                    ));
                }
            }
        }
    }

    public function down()
    {
        $this->db->query('SET FOREIGN_KEY_CHECKS = 0');
        $this->db->query('DROP TABLE IF EXISTS payments');
        $this->db->query('DROP TABLE IF EXISTS booking_seats');
        $this->db->query('DROP TABLE IF EXISTS bookings');
        $this->db->query('DROP TABLE IF EXISTS shows');
        $this->db->query('DROP TABLE IF EXISTS movies');
        $this->db->query('DROP TABLE IF EXISTS admins');
        $this->db->query('DROP TABLE IF EXISTS app_settings');
        $this->db->query('SET FOREIGN_KEY_CHECKS = 1');
    }
}
