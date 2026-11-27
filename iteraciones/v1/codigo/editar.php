<?php
/**
 * Edición de un equipo (UPDATE).
 */
declare(strict_types=1);

require __DIR__ . '/includes/init.php';
require APP_ROOT . '/includes/equipos.php';

$id       = positive_int($_GET['id'] ?? null);
$original = $id !== null ? equipo_find($id) : null;

if ($original === null) {
    flash('danger', t('msg.not_found'));
    redirect('index.php');
}

$equipo = $original;
$errors = [];

if (is_post()) {
    verify_csrf();
    [$equipo, $errors] = equipo_validate($_POST, $id);

    if ($errors === []) {
        try {
            equipo_update($id, $equipo);
            flash('success', t('msg.updated', ['inventario' => $equipo['num_inventario']]));
            redirect('ver.php?id=' . $id);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $errors['num_inventario'] = t('val.duplicate_generic');
        }
    }
}

$formAction  = 'editar.php?id=' . $id;
$submitLabel = t('form.update');
$cancelUrl   = 'ver.php?id=' . $id;

$pageTitle = t('form.edit_title', ['inventario' => $original['num_inventario']]);
$activeNav = 'equipos';
require APP_ROOT . '/includes/header.php';
?>

<nav aria-label="<?= te('common.breadcrumb') ?>">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><?= te('nav.equipos') ?></a></li>
        <li class="breadcrumb-item"><a href="ver.php?id=<?= $id ?>"><?= e($original['num_inventario']) ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= te('common.edit') ?></li>
    </ol>
</nav>

<div class="card shadow-sm">
    <div class="card-header bg-body py-3">
        <h1 class="h4 mb-0">
            <i class="bi bi-pencil-square text-primary me-2" aria-hidden="true"></i><?= e($pageTitle) ?>
        </h1>
    </div>
    <div class="card-body p-4">
        <?php require APP_ROOT . '/includes/form_equipo.php'; ?>
    </div>
</div>

<?php require APP_ROOT . '/includes/footer.php'; ?>
