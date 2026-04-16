<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Booking_model extends CI_Model
{
    public function expire_pending($minutes = 5)
    {
        $threshold = date('Y-m-d H:i:s', strtotime('-' . (int) $minutes . ' minutes'));

        $expired = $this->db
            ->where('status', 'pending')
            ->where('created_at <', $threshold)
            ->get('bookings')
            ->result_array();

        if (empty($expired)) {
            return 0;
        }

        $this->db->trans_begin();

        foreach ($expired as $booking) {
            $this->db->where('id', $booking['id'])->update('bookings', array('status' => 'failed'));

            $existing = $this->db->where('booking_id', $booking['id'])->get('payments')->row_array();
            $payment = array(
                'booking_id' => $booking['id'],
                'stripe_payment_intent' => null,
                'amount' => $booking['total_amount'],
                'status' => 'failed',
                'paid_at' => null
            );

            if ($existing) {
                $this->db->where('id', $existing['id'])->update('payments', $payment);
            } else {
                $this->db->insert('payments', $payment);
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return 0;
        }

        $this->db->trans_commit();
        return count($expired);
    }

    public function create_pending($payload)
    {
        $this->db->trans_begin();

        $booking_data = array(
            'booking_code' => $payload['booking_code'],
            'show_id' => $payload['show_id'],
            'customer_name' => $payload['customer_name'],
            'customer_email' => $payload['customer_email'],
            'customer_phone' => $payload['customer_phone'],
            'total_amount' => $payload['total_amount'],
            'status' => 'pending'
        );

        $this->db->insert('bookings', $booking_data);
        $booking_id = $this->db->insert_id();

        foreach ($payload['seat_codes'] as $seat_code) {
            $this->db->insert('booking_seats', array(
                'booking_id' => $booking_id,
                'seat_code' => $seat_code
            ));
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return $booking_id;
    }

    public function find_with_details($booking_id)
    {
        $booking = $this->db
            ->select('bookings.*, shows.show_time, shows.price, movies.title as movie_title')
            ->from('bookings')
            ->join('shows', 'shows.id = bookings.show_id')
            ->join('movies', 'movies.id = shows.movie_id')
            ->where('bookings.id', $booking_id)
            ->get()
            ->row_array();

        if (!$booking) {
            return null;
        }

        $seats = $this->db->where('booking_id', $booking_id)->get('booking_seats')->result_array();
        $booking['seats'] = array_map(function ($row) {
            return $row['seat_code'];
        }, $seats);

        return $booking;
    }

    public function find_by_code($booking_code)
    {
        return $this->db->where('booking_code', $booking_code)->get('bookings')->row_array();
    }

    public function mark_paid($booking_id, $stripe_payment_intent, $paid_amount)
    {
        $booking = $this->db->where('id', $booking_id)->get('bookings')->row_array();
        if (!$booking) {
            return false;
        }

        if ($booking['status'] === 'paid') {
            return false;
        }

        $this->db->trans_begin();

        $this->db->where('id', $booking_id)->update('bookings', array('status' => 'paid'));

        $existing = $this->db->where('booking_id', $booking_id)->get('payments')->row_array();
        $data = array(
            'booking_id' => $booking_id,
            'stripe_payment_intent' => $stripe_payment_intent,
            'amount' => $paid_amount,
            'status' => 'paid',
            'paid_at' => date('Y-m-d H:i:s')
        );

        if ($existing) {
            $this->db->where('id', $existing['id'])->update('payments', $data);
        } else {
            $this->db->insert('payments', $data);
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }

    public function today_kpis()
    {
        $today = date('Y-m-d');
        $bookings = (int) $this->db
            ->where('DATE(created_at) =', $today)
            ->count_all_results('bookings');

        $payments = (float) $this->db
            ->select_sum('amount')
            ->where('DATE(paid_at) =', $today)
            ->where('status', 'paid')
            ->get('payments')
            ->row()
            ->amount;

        return array(
            'today_bookings' => $bookings,
            'today_payments' => $payments ?: 0,
            'movies_count' => (int) $this->db->count_all('movies'),
            'shows_count' => (int) $this->db->count_all('shows')
        );
    }

    public function all_with_details()
    {
        return $this->db
            ->select('bookings.*, shows.show_time, movies.title as movie_title')
            ->from('bookings')
            ->join('shows', 'shows.id = bookings.show_id')
            ->join('movies', 'movies.id = shows.movie_id')
            ->order_by('bookings.id', 'DESC')
            ->get()
            ->result_array();
    }
}
