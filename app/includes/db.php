<?php
/**
 * Conexión única a MySQL mediante PDO.
 */
declare(strict_types=1);

defined('APP_INIT') || exit('Acceso denegado');

/**
 * Devuelve la conexión PDO (se crea una sola vez por petición).
 *
 * - ERRMODE_EXCEPTION: los errores de SQL lanzan excepciones.
 * - EMULATE_PREPARES = false: sentencias preparadas reales en el servidor,
 *   lo que evita la inyección SQL incluso en LIMIT/OFFSET.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $c   = config('db');
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=%s',
        $c['host'],
        (int) $c['port'],
        $c['name'],
        $c['charset']
    );

    try {
        $pdo = new PDO($dsn, $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        error_log('[DB] Error de conexión: ' . $e->getMessage());
        render_error_page(
            t('error.db_connection'),
            503,
            config('app.debug') ? $e->getMessage() : ''
        );
    }

    return $pdo;
}
