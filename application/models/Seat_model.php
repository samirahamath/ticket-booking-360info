<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Seat_model extends CI_Model
{
    public function booked_seat_codes($show_id)
    {
        $threshold = date('Y-m-d H:i:s', strtotime('-5 minutes'));

        $rows = $this->db
            ->select('booking_seats.seat_code')
            ->from('booking_seats')
            ->join('bookings', 'bookings.id = booking_seats.booking_id')
            ->where('bookings.show_id', $show_id)
            ->group_start()
                ->where('bookings.status', 'paid')
                ->or_group_start()
                    ->where('bookings.status', 'pending')
                    ->where('bookings.created_at >=', $threshold)
                ->group_end()
            ->group_end()
            ->get()
            ->result_array();

        return array_map(function ($r) {
            return $r['seat_code'];
        }, $rows);
    }

    public function are_available($show_id, $seat_codes)
    {
        if (empty($seat_codes)) {
            return false;
        }

        $threshold = date('Y-m-d H:i:s', strtotime('-5 minutes'));

        $count = $this->db
            ->from('booking_seats')
            ->join('bookings', 'bookings.id = booking_seats.booking_id')
            ->where('bookings.show_id', $show_id)
            ->group_start()
                ->where('bookings.status', 'paid')
                ->or_group_start()
                    ->where('bookings.status', 'pending')
                    ->where('bookings.created_at >=', $threshold)
                ->group_end()
            ->group_end()
            ->where_in('booking_seats.seat_code', $seat_codes)
            ->count_all_results();

        return $count === 0;
    }
}
