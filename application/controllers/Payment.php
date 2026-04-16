<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Stripe\Stripe;
use Stripe\Checkout\Session;

class Payment extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Booking_model');
        $this->Booking_model->expire_pending(5);
        Stripe::setApiKey(app_setting('stripe_secret_key', STRIPE_SECRET_KEY));
    }

    public function checkout($booking_id)
    {
        $booking = $this->Booking_model->find_with_details($booking_id);
        if (!$booking) {
            show_404();
        }

        if ($booking['status'] === 'paid') {
            $this->session->set_flashdata('success', 'This booking is already paid.');
            redirect('/');
            return;
        }

        if ($booking['status'] !== 'pending') {
            $this->session->set_flashdata('error', 'This booking has expired. Please book again.');
            redirect('/');
            return;
        }

        $data['title'] = 'Payment';
        $data['booking'] = $booking;
        $data['stripe_key'] = app_setting('stripe_publishable_key', STRIPE_PUBLISHABLE_KEY);
        $this->render('booking/payment', $data);
    }

    public function create_session($booking_id)
    {
        $booking = $this->Booking_model->find_with_details($booking_id);
        if (!$booking || $booking['status'] !== 'pending') {
            show_404();
        }

        $session = Session::create(array(
            'mode' => 'payment',
            'line_items' => array(
                array(
                    'price_data' => array(
                        'currency' => 'inr',
                        'product_data' => array('name' => 'Movie Ticket - ' . $booking['movie_title']),
                        'unit_amount' => (int) round($booking['total_amount'] * 100)
                    ),
                    'quantity' => 1
                )
            ),
            'metadata' => array('booking_id' => $booking_id),
            'success_url' => base_url('payment/success?session_id={CHECKOUT_SESSION_ID}'),
            'cancel_url' => base_url('payment/cancel')
        ));

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('url' => $session->url)));
    }

    public function success()
    {
        $session_id = $this->input->get('session_id', true);
        if (!$session_id) {
            redirect('/');
            return;
        }

        $session = Session::retrieve($session_id);
        $booking_id = (int) ($session->metadata->booking_id ?? 0);

        if (!$booking_id || $session->payment_status !== 'paid') {
            $this->session->set_flashdata('error', 'Payment not verified.');
            redirect('/');
            return;
        }

        $marked = $this->Booking_model->mark_paid(
            $booking_id,
            (string) $session->payment_intent,
            ((float) $session->amount_total) / 100
        );

        if ($marked) {
            $this->load->library('TicketMailer');
            $this->ticketmailer->send_ticket($booking_id);
        }

        $data['title'] = 'Payment Successful';
        $data['booking'] = $this->Booking_model->find_with_details($booking_id);
        $this->render('booking/success', $data);
    }

    public function cancel()
    {
        $this->session->set_flashdata('error', 'Payment canceled. You can retry from booking list.');
        redirect('/');
    }
}
