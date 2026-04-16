<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Stripe\Stripe;
use Stripe\Webhook as StripeWebhook;

class Webhook extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Booking_model');
        $this->Booking_model->expire_pending(5);
        Stripe::setApiKey(app_setting('stripe_secret_key', STRIPE_SECRET_KEY));
    }

    public function stripe()
    {
        $payload = @file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

        try {
            $event = StripeWebhook::constructEvent($payload, $sig_header, app_setting('stripe_webhook_secret', STRIPE_WEBHOOK_SECRET));
        } catch (Exception $e) {
            show_error('Invalid webhook signature', 400);
            return;
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $booking_id = (int) ($session->metadata->booking_id ?? 0);

            if ($booking_id > 0 && $session->payment_status === 'paid') {
                $marked = $this->Booking_model->mark_paid(
                    $booking_id,
                    (string) $session->payment_intent,
                    ((float) $session->amount_total) / 100
                );

                if ($marked) {
                    $this->load->library('TicketMailer');
                    $this->ticketmailer->send_ticket($booking_id);
                }
            }
        }

        $this->output->set_status_header(200);
    }
}
