<?php
/**
 * Catálogos de la aplicación (listas blancas para validar datos).
 *
 * Los códigos de TIPOS_EQUIPO, ESTADOS_EQUIPO y TIPOS_MANTENIMIENTO deben
 * coincidir con los ENUM de database/inventario_labs.sql.
 * Las etiquetas visibles están en lang/es.php y lang/en.php.
 */
declare(strict_types=1);

defined('APP_INIT') || exit('Acceso denegado');

/** Tipo de equipo => ícono de Bootstrap Icons. */
const TIPOS_EQUIPO = [
    'escritorio'  => 'bi-pc-display',
    'laptop'      => 'bi-laptop',
    'todo_en_uno' => 'bi-pc-display-horizontal',
    'servidor'    => 'bi-hdd-rack',
    'monitor'     => 'bi-display',
    'impresora'   => 'bi-printer',
    'proyector'   => 'bi-projector',
    'switch'      => 'bi-diagram-3',
    'router'      => 'bi-router',
    'tablet'      => 'bi-tablet',
];

/** Estado del equipo => [color de Bootstrap, ícono]. */
const ESTADOS_EQUIPO = [
    'operativo'     => ['success', 'bi-check-circle'],
    'mantenimiento' => ['warning', 'bi-tools'],
    'danado'        => ['danger', 'bi-exclamation-triangle'],
    'baja'          => ['secondary', 'bi-archive'],
];

/** Tipo de mantenimiento => [color de Bootstrap, ícono]. */
const TIPOS_MANTENIMIENTO = [
    'preventivo' => ['info', 'bi-shield-check'],
    'correctivo' => ['danger', 'bi-wrench'],
];

/**
 * Laboratorios (código que se guarda en la BD).
 * Para agregar uno: añade su código aquí y su traducción "lab.<código>"
 * en los archivos de idioma.
 */
const LABORATORIOS = [
    'computo1',
    'computo2',
    'redes',
    'electronica',
    'multimedia',
    'embebidos',
];
