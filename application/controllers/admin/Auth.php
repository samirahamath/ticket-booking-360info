<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_model');
    }

    public function login()
    {
        if (is_admin_logged_in()) {
            redirect('admin/dashboard');
            return;
        }

        if ($this->input->method() === 'post') {
            $email = $this->input->post('email', true);
            $password = $this->input->post('password', true);

            $admin = $this->Admin_model->find_by_email($email);
            if ($admin && password_verify($password, $admin['password'])) {
                $this->session->set_userdata('admin_id', $admin['id']);
                $this->session->set_userdata('admin_name', $admin['name']);
                redirect('admin/dashboard');
                return;
            }

            $this->session->set_flashdata('error', 'Invalid credentials');
            redirect('admin/login');
            return;
        }

        $data['title'] = 'Admin Login';
        $this->load->view('admin/auth/login', $data);
    }

    public function logout()
    {
        $this->session->unset_userdata(array('admin_id', 'admin_name'));
        $this->session->set_flashdata('success', 'Logged out successfully');
        redirect('admin/login');
    }
}
