<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Settings extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Setting_model');
    }

    public function index()
    {
        $data['title'] = 'Admin Settings';
        $data['settings'] = $this->Setting_model->get_grouped();
        $this->load->view('admin/settings/index', $data);
    }

    public function update()
    {
        $payload = array(
            'stripe_secret_key' => $this->input->post('stripe_secret_key', true),
            'stripe_publishable_key' => $this->input->post('stripe_publishable_key', true),
            'stripe_webhook_secret' => $this->input->post('stripe_webhook_secret', true),
            'mail_from_address' => $this->input->post('mail_from_address', true),
            'mail_from_name' => $this->input->post('mail_from_name', true),
            'mail_host' => $this->input->post('mail_host', true),
            'mail_port' => $this->input->post('mail_port', true),
            'mail_username' => $this->input->post('mail_username', true),
            'mail_password' => $this->input->post('mail_password', true),
            'mail_encryption' => $this->input->post('mail_encryption', true)
        );

        $this->Setting_model->save_batch($payload);
        $this->session->set_flashdata('success', 'Settings saved successfully.');
        redirect('admin/settings');
    }
}
