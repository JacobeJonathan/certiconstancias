<?php
define('APP_NAME',    'Sistema de Certificados');
define('APP_URL',     'http://localhost/certificados');
define('BASE_PATH',   dirname(__DIR__));
define('UPLOAD_PATH', BASE_PATH . '/public/uploads/excel/');
define('CERT_PATH',   BASE_PATH . '/public/certificados/');
define('CERT_URL',    APP_URL   . '/public/certificados/');
define('FIRMA_PATH',  BASE_PATH . '/public/uploads/firmas/');
define('FONDO_PATH',  BASE_PATH . '/public/uploads/fondos/');
define('SESSION_NAME','cert_sess');
// Email SMTP — configura con tus datos
define('MAIL_FROM',      'tucorreo@gmail.com');
define('MAIL_FROM_NAME', APP_NAME);
