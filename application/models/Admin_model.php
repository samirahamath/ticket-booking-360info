<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin_model extends CI_Model
{
    public function find_by_email($email)
    {
        return $this->db->where('email', $email)->get('admins')->row_array();
    }
}
