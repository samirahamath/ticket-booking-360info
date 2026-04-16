<?php
defined('BASEPATH') or exit('No direct script access allowed');

$config['migration_enabled'] = true;
$config['migration_type'] = 'sequential';
$config['migration_path'] = APPPATH . 'migrations/';
$config['migration_version'] = 1;
$config['migration_auto_latest'] = true;
$config['migration_reserved_ids'] = array();
$config['migration_table'] = 'migrations';
