<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dompdf\Dompdf;

class TicketMailer
{
    protected $ci;

    public function __construct()
    {
        $this->ci = &get_instance();
        $this->ci->load->model('Booking_model');
    }

    public function send_ticket($booking_id)
    {
        $booking = $this->ci->Booking_model->find_with_details($booking_id);
        if (!$booking || $booking['status'] !== 'paid') {
            return false;
        }

        $pdf_path = $this->generate_pdf($booking);
        if (!$pdf_path) {
            return false;
        }

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = app_setting('mail_host', MAIL_HOST);
            $mail->SMTPAuth = true;
            $mail->Username = app_setting('mail_username', MAIL_USERNAME);
            $mail->Password = app_setting('mail_password', MAIL_PASSWORD);
            $mail->SMTPSecure = app_setting('mail_encryption', MAIL_ENCRYPTION);
            $mail->Port = (int) app_setting('mail_port', MAIL_PORT);

            $mail->setFrom(app_setting('mail_from_address', MAIL_FROM_ADDRESS), app_setting('mail_from_name', MAIL_FROM_NAME));
            $mail->addAddress($booking['customer_email'], $booking['customer_name']);
            $mail->isHTML(true);
            $mail->Subject = 'Your Movie Ticket - ' . $booking['movie_title'];
            $mail->Body = $this->ticket_email_html($booking);
            $mail->addAttachment($pdf_path, 'ticket-' . $booking['booking_code'] . '.pdf');

            return $mail->send();
        } catch (Exception $e) {
            log_message('error', 'Ticket email failed: ' . $e->getMessage());
            return false;
        }
    }

    protected function generate_pdf($booking)
    {
        try {
            $dompdf = new Dompdf();
            $dompdf->loadHtml($this->ticket_pdf_html($booking));
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $file_name = 'ticket-' . $booking['booking_code'] . '.pdf';
            $file_path = FCPATH . 'storage/tickets/' . $file_name;
            file_put_contents($file_path, $dompdf->output());

            return $file_path;
        } catch (Exception $e) {
            log_message('error', 'PDF generation failed: ' . $e->getMessage());
            return false;
        }
    }

    protected function ticket_email_html($booking)
    {
        $seats = implode(', ', $booking['seats']);

        return '<h2>Payment Confirmed</h2>'
            . '<p>Hi ' . htmlspecialchars($booking['customer_name']) . ', your ticket is attached.</p>'
            . '<p><strong>Movie:</strong> ' . htmlspecialchars($booking['movie_title']) . '</p>'
            . '<p><strong>Show:</strong> ' . htmlspecialchars($booking['show_time']) . '</p>'
            . '<p><strong>Seats:</strong> ' . htmlspecialchars($seats) . '</p>'
            . '<p><strong>Booking Code:</strong> ' . htmlspecialchars($booking['booking_code']) . '</p>';
    }

    protected function ticket_pdf_html($booking)
    {
        $seats = implode(', ', $booking['seats']);

        return '<html><body style="font-family: DejaVu Sans, sans-serif;">'
            . '<h1>Movie Ticket</h1>'
            . '<hr>'
            . '<p><strong>Booking Code:</strong> ' . htmlspecialchars($booking['booking_code']) . '</p>'
            . '<p><strong>Customer:</strong> ' . htmlspecialchars($booking['customer_name']) . '</p>'
            . '<p><strong>Email:</strong> ' . htmlspecialchars($booking['customer_email']) . '</p>'
            . '<p><strong>Movie:</strong> ' . htmlspecialchars($booking['movie_title']) . '</p>'
            . '<p><strong>Show Time:</strong> ' . htmlspecialchars($booking['show_time']) . '</p>'
            . '<p><strong>Seats:</strong> ' . htmlspecialchars($seats) . '</p>'
            . '<p><strong>Amount Paid:</strong> Rs. ' . number_format((float) $booking['total_amount'], 2) . '</p>'
            . '<hr><p>Please show this ticket at the cinema entry.</p>'
            . '</body></html>';
    }
}
