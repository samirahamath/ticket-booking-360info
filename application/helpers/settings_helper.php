<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('app_setting')) {
    function app_setting($key, $default = null)
    {
        static $cache = null;

        if ($cache === null) {
            $cache = array();
            $ci = &get_instance();
            $rows = $ci->db->get('app_settings')->result_array();
            foreach ($rows as $row) {
                $cache[$row['setting_key']] = $row['setting_value'];
            }
        }

        return array_key_exists($key, $cache) && $cache[$key] !== '' ? $cache[$key] : $default;
    }
}
