<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Movie_model');
    }

    public function index()
    {
        $data['title'] = 'Movie Ticket Booking';
        $data['movies'] = $this->Movie_model->active_with_shows();
        $this->render('booking/landing', $data);
    }
}
