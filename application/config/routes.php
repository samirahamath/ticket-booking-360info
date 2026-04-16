<?php
defined('BASEPATH') or exit('No direct script access allowed');

$route['default_controller'] = 'home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = false;

$route['booking/seats/(:num)'] = 'booking/seats/$1';
$route['booking/checkout'] = 'booking/checkout';

$route['payment/checkout/(:num)'] = 'payment/checkout/$1';
$route['payment/create-session/(:num)'] = 'payment/create_session/$1';
$route['payment/success'] = 'payment/success';
$route['payment/cancel'] = 'payment/cancel';

$route['webhook/stripe'] = 'webhook/stripe';

$route['admin'] = 'admin/auth/login';
$route['admin/login'] = 'admin/auth/login';
$route['admin/logout'] = 'admin/auth/logout';
$route['admin/dashboard'] = 'admin/dashboard/index';

$route['admin/movies'] = 'admin/movies/index';
$route['admin/movies/create'] = 'admin/movies/create';
$route['admin/movies/store'] = 'admin/movies/store';
$route['admin/movies/edit/(:num)'] = 'admin/movies/edit/$1';
$route['admin/movies/update/(:num)'] = 'admin/movies/update/$1';
$route['admin/movies/delete/(:num)'] = 'admin/movies/delete/$1';

$route['admin/shows'] = 'admin/shows/index';
$route['admin/shows/create'] = 'admin/shows/create';
$route['admin/shows/store'] = 'admin/shows/store';
$route['admin/shows/delete/(:num)'] = 'admin/shows/delete/$1';

$route['admin/bookings'] = 'admin/bookings/index';
