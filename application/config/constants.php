<?php
defined('BASEPATH') or exit('No direct script access allowed');

defined('SHOW_DEBUG_BACKTRACE') OR define('SHOW_DEBUG_BACKTRACE', true);
defined('FILE_READ_MODE') OR define('FILE_READ_MODE', 0644);
defined('FILE_WRITE_MODE') OR define('FILE_WRITE_MODE', 0666);
defined('DIR_READ_MODE') OR define('DIR_READ_MODE', 0755);
defined('DIR_WRITE_MODE') OR define('DIR_WRITE_MODE', 0755);

defined('FOPEN_READ') OR define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE') OR define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE') OR define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb');
defined('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE') OR define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b');
defined('FOPEN_WRITE_CREATE') OR define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE') OR define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT') OR define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT') OR define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

defined('EXIT_SUCCESS') OR define('EXIT_SUCCESS', 0);
defined('EXIT_ERROR') OR define('EXIT_ERROR', 1);
defined('EXIT_CONFIG') OR define('EXIT_CONFIG', 3);

// NOTE: Set these via Environment Variables or Admin Settings
defined('STRIPE_SECRET_KEY') OR define('STRIPE_SECRET_KEY', 'sk_test_replace_me');
defined('STRIPE_PUBLISHABLE_KEY') OR define('STRIPE_PUBLISHABLE_KEY', 'pk_test_replace_me');
defined('STRIPE_WEBHOOK_SECRET') OR define('STRIPE_WEBHOOK_SECRET', 'whsec_replace_me');

defined('MAIL_FROM_ADDRESS') OR define('MAIL_FROM_ADDRESS', 'no-reply@example.com');
defined('MAIL_FROM_NAME') OR define('MAIL_FROM_NAME', 'Movie Ticket Booking');
defined('MAIL_HOST') OR define('MAIL_HOST', 'smtp.mailtrap.io');
defined('MAIL_PORT') OR define('MAIL_PORT', 2525);
defined('MAIL_USERNAME') OR define('MAIL_USERNAME', 'replace_me');
defined('MAIL_PASSWORD') OR define('MAIL_PASSWORD', 'replace_me');
defined('MAIL_ENCRYPTION') OR define('MAIL_ENCRYPTION', 'tls');
