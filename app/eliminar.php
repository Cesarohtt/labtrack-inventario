<?php
/**
 * Eliminación de un equipo (DELETE).
 * Solo acepta POST con token CSRF; nunca se borra con un enlace GET.
 */
declare(strict_types=1);

require __DIR__ . '/includes/init.php';
require APP_ROOT . '/includes/equipos.php';

if (!is_post()) {
    flash('warning', t('msg.method'));
    redirect('index.php');
}

verify_csrf();

$id     = positive_int($_POST['id'] ?? null);
$equipo = $id !== null ? equipo_find($id) : null;

if ($equipo === null) {
    flash('danger', t('msg.not_found'));
    redirect('index.php');
}

$mantenimientos = equipo_delete($id);

flash('success', t('msg.deleted', [
    'inventario' => $equipo['num_inventario'],
    'count'      => $mantenimientos,
]));
redirect('index.php');
