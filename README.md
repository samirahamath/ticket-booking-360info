# Movie Ticket Booking (CodeIgniter 3)

Interview-ready Movie Ticket Booking app with:
- Public landing page with movie list and timings
- Seat selection and customer details form
- Stripe checkout payment
- Booking + payment records in MySQL
- Ticket email using PHPMailer
- PDF ticket attachment using Dompdf
- Admin login, KPI dashboard, movie/show management, booking list

## Tech Stack
- CodeIgniter 3
- PHP 7.4+
- MySQL
- Stripe API
- PHPMailer
- Dompdf

## Setup
1. Place this project in XAMPP htdocs as `movie_ticket`.
2. Download CodeIgniter 3 and copy its `system` folder to project root.
3. Run:
   ```bash
   composer install
   ```
4. Create database and tables:
   - Run the CI migration endpoint: `http://localhost/movie_ticket/migrate`
   - Or import [database/schema.sql](database/schema.sql) if you prefer SQL
5. Update config values:
   - [application/config/config.php](application/config/config.php): `base_url`, `encryption_key`
   - [application/config/constants.php](application/config/constants.php): Stripe and SMTP constants
6. Ensure writable folders:
   - `application/cache`
   - `application/logs`
   - `storage/tickets`

## URLs
- Public: `http://localhost/movie_ticket/`
- Admin Login: `http://localhost/movie_ticket/admin/login`
- Migration runner: `http://localhost/movie_ticket/migrate`

## Admin Credentials
- Email: `admin@example.com`
- Password: `admin123`

## Stripe Notes
- `Payment::success()` verifies session and marks booking paid.
- `Webhook::stripe()` supports production-safe confirmation.
- Set webhook endpoint to:
  - `http://localhost/movie_ticket/webhook/stripe`

## Email and PDF Flow
- After successful payment:
  1. Booking status becomes `paid`
  2. Payment row created/updated
  3. PDF ticket generated in `storage/tickets`
  4. PHPMailer sends ticket email with attached PDF

## Important Interview Talking Points
- Seats are blocked by checking pending/paid bookings.
- KPI cards show today's bookings and payment totals.
- Admin can add/update movies and add/delete show timings.
- Booking list in admin provides payment status visibility.
