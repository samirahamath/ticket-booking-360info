<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('is_admin_logged_in')) {
    function is_admin_logged_in()
    {
        $ci = &get_instance();
        return (bool) $ci->session->userdata('admin_id');
    }
}

if (!function_exists('require_admin_login')) {
    function require_admin_login()
    {
        if (!is_admin_logged_in()) {
            redirect('admin/login');
            exit;
        }
    }
}
