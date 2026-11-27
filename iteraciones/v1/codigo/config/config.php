<?php
/**
 * Configuración general de la aplicación.
 *
 * Los valores de 'db' corresponden a una instalación por defecto de XAMPP
 * (usuario root sin contraseña). Para un entorno real crea un usuario con
 * privilegios mínimos (ver el final de database/inventario_labs.sql) y
 * colócalo aquí.
 */
declare(strict_types=1);

return [
    'db' => [
        'host'    => '127.0.0.1',
        'port'    => 3306,
        'name'    => 'inventario_labs',
        'user'    => 'root',
        'pass'    => '',
        'charset' => 'utf8mb4',
    ],
    'app' => [
        'name'             => 'LabInventory',
        // true solo mientras desarrollas: muestra el detalle de los errores.
        'debug'            => false,
        'timezone'         => 'America/Mexico_City',
        'default_lang'     => 'es',
        'languages'        => ['es', 'en'],
        'per_page_options' => [10, 25, 50],
        'currency'         => 'MXN',
    ],
];
