<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'hairsalon_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// App configuration
define('APP_NAME', 'Salon');
define('BASE_URL', 'http://localhost/hairsalon');

// Mail configuration (Gmail SMTP)
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USER', 'umangnadiyapara@gmail.com');
define('MAIL_PASS', 'kqyo tasi shju labn');
define('MAIL_FROM_NAME', 'Salon App');
define('ADMIN_EMAIL', 'admin@hairsalon.com'); // Super Admin email

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
