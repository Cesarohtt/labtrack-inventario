<?php
/**
 * Alta de un equipo (CREATE).
 */
declare(strict_types=1);

require __DIR__ . '/includes/init.php';
require APP_ROOT . '/includes/equipos.php';

$equipo = equipo_defaults();
$errors = [];

if (is_post()) {
    verify_csrf();
    [$equipo, $errors] = equipo_validate($_POST);

    if ($errors === []) {
        try {
            $id = equipo_insert($equipo);
            flash('success', t('msg.created', ['inventario' => $equipo['num_inventario']]));
            redirect('ver.php?id=' . $id);
        } catch (PDOException $e) {
            // 23000 = violación de llave única (otro usuario registró el mismo dato al mismo tiempo).
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            $errors['num_inventario'] = t('val.duplicate_generic');
        }
    }
}

$formAction  = 'crear.php';
$submitLabel = t('form.save');
$cancelUrl   = 'index.php';

$pageTitle = t('form.create_title');
$activeNav = 'crear';
require APP_ROOT . '/includes/header.php';
?>

<nav aria-label="<?= te('common.breadcrumb') ?>">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><?= te('nav.equipos') ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= te('nav.new') ?></li>
    </ol>
</nav>

<div class="card shadow-sm">
    <div class="card-header bg-body py-3">
        <h1 class="h4 mb-0">
            <i class="bi bi-plus-circle text-primary me-2" aria-hidden="true"></i><?= te('form.create_title') ?>
        </h1>
    </div>
    <div class="card-body p-4">
        <?php require APP_ROOT . '/includes/form_equipo.php'; ?>
    </div>
</div>

<?php require APP_ROOT . '/includes/footer.php'; ?>
