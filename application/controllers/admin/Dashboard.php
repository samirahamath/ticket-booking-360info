<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Booking_model');
    }

    public function index()
    {
        $data['title'] = 'Admin Dashboard';
        $data['kpi'] = $this->Booking_model->today_kpis();
        $this->load->view('admin/dashboard/index', $data);
    }
}
