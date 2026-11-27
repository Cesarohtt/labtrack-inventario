<?php
/**
 * Detalle de un equipo (READ) con su historial de mantenimientos.
 */
declare(strict_types=1);

require __DIR__ . '/includes/init.php';
require APP_ROOT . '/includes/equipos.php';
require APP_ROOT . '/includes/mantenimientos.php';

$id     = positive_int($_GET['id'] ?? null);
$equipo = $id !== null ? equipo_find($id) : null;

if ($equipo === null) {
    flash('danger', t('msg.not_found'));
    redirect('index.php');
}

$historial = mantenimientos_por_equipo($id);
$costoMant = array_sum(array_map(static fn (array $m): float => (float) $m['costo'], $historial));

// Valores ya escapados (o HTML generado por funciones seguras) para la lista de detalles.
$detalles = [
    t('field.num_inventario')    => '<span class="fw-semibold">' . e($equipo['num_inventario']) . '</span>',
    t('field.tipo')              => '<i class="bi ' . e(tipo_icon($equipo['tipo'])) . ' text-primary me-1" aria-hidden="true"></i>' . te('tipo.' . $equipo['tipo']),
    t('field.marca')             => e($equipo['marca']),
    t('field.modelo')            => e($equipo['modelo']),
    t('field.num_serie')         => '<span class="font-monospace">' . e($equipo['num_serie']) . '</span>',
    t('field.laboratorio')       => e(lab_name($equipo['laboratorio'])),
    t('field.fecha_adquisicion') => e(format_date($equipo['fecha_adquisicion'])),
    t('field.costo')             => '<span class="text-num">' . e(format_money($equipo['costo'])) . ' ' . e(config('app.currency')) . '</span>',
    t('field.estado')            => estado_badge($equipo['estado']),
    t('field.observaciones')     => ($equipo['observaciones'] ?? '') !== ''
        ? nl2br(e($equipo['observaciones']))
        : '<span class="text-body-secondary">—</span>',
    t('field.created_at')        => '<span class="small">' . e(format_datetime($equipo['created_at'])) . '</span>',
    t('field.updated_at')        => '<span class="small">' . e(format_datetime($equipo['updated_at'])) . '</span>',
];

$pageTitle = $equipo['num_inventario'];
$activeNav = 'equipos';
require APP_ROOT . '/includes/header.php';
?>

<nav aria-label="<?= te('common.breadcrumb') ?>">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><?= te('nav.equipos') ?></a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= e($equipo['num_inventario']) ?></li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">
            <i class="bi <?= e(tipo_icon($equipo['tipo'])) ?> text-primary me-2" aria-hidden="true"></i><?= e($equipo['num_inventario']) ?>
        </h1>
        <p class="text-body-secondary mb-0"><?= e($equipo['marca'] . ' ' . $equipo['modelo']) ?> &middot; <?= e(lab_name($equipo['laboratorio'])) ?></p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="index.php" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1" aria-hidden="true"></i><?= te('detail.back') ?>
        </a>
        <a href="editar.php?id=<?= (int) $id ?>" class="btn btn-primary">
            <i class="bi bi-pencil-square me-1" aria-hidden="true"></i><?= te('common.edit') ?>
        </a>
        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal"
                data-id="<?= (int) $id ?>" data-name="<?= e($equipo['num_inventario'] . ' · ' . $equipo['marca'] . ' ' . $equipo['modelo']) ?>">
            <i class="bi bi-trash me-1" aria-hidden="true"></i><?= te('common.delete') ?>
        </button>
    </div>
</div>

<div class="row g-4">
    <!-- Datos generales -->
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-body py-3 fw-semibold">
                <i class="bi bi-info-circle text-primary me-2" aria-hidden="true"></i><?= te('detail.general') ?>
            </div>
            <div class="card-body">
                <dl class="row mb-0 detail-list">
                    <?php foreach ($detalles as $label => $html): ?>
                        <dt class="col-sm-5 text-body-secondary fw-normal"><?= e($label) ?></dt>
                        <dd class="col-sm-7"><?= $html ?></dd>
                    <?php endforeach; ?>
                </dl>
            </div>
        </div>
    </div>

    <!-- Historial de mantenimientos (entidad débil) -->
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-body py-3 d-flex justify-content-between align-items-center">
                <span class="fw-semibold">
                    <i class="bi bi-tools text-primary me-2" aria-hidden="true"></i><?= te('detail.history') ?>
                </span>
                <span class="badge rounded-pill text-bg-secondary"><?= count($historial) ?></span>
            </div>

            <?php if ($historial === []): ?>
                <div class="card-body text-center text-body-secondary py-5 empty-state">
                    <i class="bi bi-clipboard-check text-body-tertiary" aria-hidden="true"></i>
                    <p class="mt-3 mb-0"><?= te('detail.no_history') ?></p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col"><?= te('mant.fecha') ?></th>
                            <th scope="col"><?= te('field.tipo') ?></th>
                            <th scope="col"><?= te('mant.descripcion') ?></th>
                            <th scope="col" class="d-none d-md-table-cell"><?= te('mant.tecnico') ?></th>
                            <th scope="col" class="text-end"><?= te('field.costo') ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($historial as $m): ?>
                            <tr>
                                <td class="text-body-secondary"><?= (int) $m['num_mantenimiento'] ?></td>
                                <td class="text-nowrap small"><?= e(format_date($m['fecha'])) ?></td>
                                <td><?= mant_tipo_badge($m['tipo']) ?></td>
                                <td class="small"><?= e($m['descripcion']) ?></td>
                                <td class="d-none d-md-table-cell small text-nowrap"><?= e($m['tecnico']) ?></td>
                                <td class="text-end text-nowrap text-num small"><?= e(format_money($m['costo'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                        <tr>
                            <th scope="row" colspan="5" class="text-end d-none d-md-table-cell"><?= te('detail.total_cost') ?></th>
                            <th scope="row" colspan="4" class="text-end d-md-none"><?= te('detail.total_cost') ?></th>
                            <td class="text-end text-nowrap text-num fw-semibold"><?= e(format_money($costoMant)) ?></td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require APP_ROOT . '/includes/footer.php'; ?>
