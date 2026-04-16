<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Setting_model extends CI_Model
{
    public function all()
    {
        return $this->db->order_by('setting_group', 'ASC')->order_by('setting_key', 'ASC')->get('app_settings')->result_array();
    }

    public function get_grouped()
    {
        $settings = array();
        foreach ($this->all() as $row) {
            $settings[$row['setting_group']][] = $row;
        }

        return $settings;
    }

    public function save_batch($items)
    {
        $this->db->trans_begin();

        foreach ($items as $key => $value) {
            $existing = $this->db->where('setting_key', $key)->get('app_settings')->row_array();
            $data = array('setting_value' => $value);

            if ($existing) {
                $this->db->where('id', $existing['id'])->update('app_settings', $data);
            } else {
                $this->db->insert('app_settings', array(
                    'setting_group' => 'general',
                    'setting_key' => $key,
                    'setting_value' => $value
                ));
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }

        $this->db->trans_commit();
        return true;
    }
}
