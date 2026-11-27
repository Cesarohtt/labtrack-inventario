<?php
/**
 * Arranque común de todas las páginas:
 * configuración, manejo de errores, sesión segura, cabeceras HTTP e idioma.
 */
declare(strict_types=1);

define('APP_INIT', true);
define('APP_ROOT', dirname(__DIR__));

// El búfer permite redirigir o mostrar una página de error limpia en cualquier momento.
ob_start();

require APP_ROOT . '/includes/functions.php';
require APP_ROOT . '/includes/catalogs.php';
require APP_ROOT . '/includes/db.php';

// ---- Errores: se registran en el log; al usuario nunca se le muestran detalles ----
error_reporting(E_ALL);
ini_set('display_errors', config('app.debug') ? '1' : '0');
ini_set('log_errors', '1');
set_exception_handler('handle_exception');

date_default_timezone_set((string) config('app.timezone', 'UTC'));
mb_internal_encoding('UTF-8');

// ---- Sesión con cookie protegida (HttpOnly + SameSite) ----
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('LABINVSESSID');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => is_https(),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

send_security_headers();
init_language();
