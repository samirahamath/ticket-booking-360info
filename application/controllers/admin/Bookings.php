<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bookings extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Booking_model');
    }

    public function index()
    {
        $data['title'] = 'All Bookings';
        $data['bookings'] = $this->Booking_model->all_with_details();
        $this->load->view('admin/dashboard/bookings', $data);
    }
}
