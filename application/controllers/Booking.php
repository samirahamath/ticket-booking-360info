<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Booking extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Show_model', 'Seat_model', 'Booking_model'));
    }

    public function seats($show_id)
    {
        $show = $this->Show_model->find($show_id);
        if (!$show) {
            show_404();
        }

        $layout = $this->config->item('seat_layout');
        $booked = $this->Seat_model->booked_seat_codes($show_id);

        $data = array(
            'title' => 'Select Seats',
            'show' => $show,
            'layout' => $layout,
            'booked' => $booked
        );

        $this->render('booking/seats', $data);
    }

    public function checkout()
    {
        $this->Booking_model->expire_pending(5);

        $this->form_validation->set_rules('show_id', 'Show', 'required|integer');
        $this->form_validation->set_rules('customer_name', 'Name', 'required|min_length[2]');
        $this->form_validation->set_rules('customer_email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('customer_phone', 'Phone', 'required|min_length[8]');

        $show_id = (int) $this->input->post('show_id');
        $seat_codes = (array) $this->input->post('seat_codes');

        if ($this->form_validation->run() === false || empty($seat_codes)) {
            $this->session->set_flashdata('error', 'Please fill all details and select at least one seat.');
            redirect('booking/seats/' . $show_id);
            return;
        }

        $show = $this->Show_model->find($show_id);
        if (!$show) {
            show_404();
        }

        if (!$this->Seat_model->are_available($show_id, $seat_codes)) {
            $this->session->set_flashdata('error', 'Some selected seats are already booked. Please choose again.');
            redirect('booking/seats/' . $show_id);
            return;
        }

        $payload = array(
            'booking_code' => strtoupper('BK' . date('YmdHis') . rand(100, 999)),
            'show_id' => $show_id,
            'customer_name' => $this->input->post('customer_name', true),
            'customer_email' => $this->input->post('customer_email', true),
            'customer_phone' => $this->input->post('customer_phone', true),
            'seat_codes' => $seat_codes,
            'total_amount' => count($seat_codes) * (float) $show['price']
        );

        $booking_id = $this->Booking_model->create_pending($payload);
        if (!$booking_id) {
            $this->session->set_flashdata('error', 'Booking creation failed, try again.');
            redirect('booking/seats/' . $show_id);
            return;
        }

        redirect('payment/checkout/' . $booking_id);
    }
}
