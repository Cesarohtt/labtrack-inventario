<?php
/**
 * Inventario de equipos: listado con búsqueda, filtros, ordenamiento y paginación.
 */
declare(strict_types=1);

require __DIR__ . '/includes/init.php';
require APP_ROOT . '/includes/equipos.php';

// ---- Parámetros de búsqueda (todos validados contra listas blancas) ----
$filters = [
    'q'           => mb_substr(get_param('q'), 0, 100),
    'tipo'        => in_catalog(get_param('tipo'), array_keys(TIPOS_EQUIPO)),
    'laboratorio' => in_catalog(get_param('laboratorio'), LABORATORIOS),
    'estado'      => in_catalog(get_param('estado'), array_keys(ESTADOS_EQUIPO)),
];

$sort = get_param('sort', 'inventario');
if (!array_key_exists($sort, EQUIPO_SORT_COLUMNS)) {
    $sort = 'inventario';
}
$dir = get_param('dir') === 'desc' ? 'desc' : 'asc';

$perPageOptions = config('app.per_page_options', [10, 25, 50]);
$perPage        = (int) get_param('per_page', (string) $perPageOptions[0]);
if (!in_array($perPage, $perPageOptions, true)) {
    $perPage = $perPageOptions[0];
}

// ---- Consultas ----
$total      = equipos_count($filters);
$totalPages = max(1, (int) ceil($total / $perPage));
$page       = min(max(1, (int) get_param('page', '1')), $totalPages);
$offset     = ($page - 1) * $perPage;
$equipos    = equipos_search($filters, $sort, $dir, $perPage, $offset);
$stats      = equipos_stats();

$hasFilters = implode('', $filters) !== '';
$from       = $total === 0 ? 0 : $offset + 1;
$to         = min($offset + $perPage, $total);

$statCards = [
    ['label' => t('stats.total'), 'value' => number_format($stats['total']), 'icon' => 'bi-pc-display', 'color' => 'primary'],
    ['label' => t('stats.operativo'), 'value' => number_format($stats['estados']['operativo']), 'icon' => 'bi-check-circle', 'color' => 'success'],
    ['label' => t('stats.mantenimiento'), 'value' => number_format($stats['estados']['mantenimiento']), 'icon' => 'bi-tools', 'color' => 'warning'],
    ['label' => t('stats.value'), 'value' => format_money($stats['valor']), 'icon' => 'bi-cash-stack', 'color' => 'info'],
];

// Parámetros que se conservan al cambiar de "por página".
$keepParams = $filters + ['sort' => $sort, 'dir' => $dir];

$pageTitle = t('equipos.title');
$activeNav = 'equipos';
require APP_ROOT . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">
            <i class="bi bi-pc-display-horizontal text-primary me-2" aria-hidden="true"></i><?= te('equipos.title') ?>
        </h1>
        <p class="text-body-secondary mb-0"><?= te('equipos.subtitle') ?></p>
    </div>
    <a href="crear.php" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i><?= te('nav.new') ?>
    </a>
</div>

<!-- Tarjetas de resumen -->
<div class="row g-3 mb-4">
    <?php foreach ($statCards as $card): ?>
        <div class="col-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon bg-<?= e($card['color']) ?>-subtle text-<?= e($card['color']) ?>-emphasis">
                        <i class="bi <?= e($card['icon']) ?>" aria-hidden="true"></i>
                    </span>
                    <div class="min-w-0">
                        <div class="small text-body-secondary"><?= e($card['label']) ?></div>
                        <div class="fs-5 fw-semibold text-num text-break"><?= e($card['value']) ?></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Búsqueda y filtros -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="get" action="index.php" class="row g-2 align-items-end" role="search">
            <input type="hidden" name="sort" value="<?= e($sort) ?>">
            <input type="hidden" name="dir" value="<?= e($dir) ?>">
            <input type="hidden" name="per_page" value="<?= e($perPage) ?>">

            <div class="col-12 col-lg-4">
                <label for="q" class="form-label small fw-semibold"><?= te('filter.search') ?></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <input type="search" id="q" name="q" class="form-control" maxlength="100"
                           value="<?= e($filters['q']) ?>" placeholder="<?= te('filter.search_placeholder') ?>">
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <label for="f-tipo" class="form-label small fw-semibold"><?= te('field.tipo') ?></label>
                <select id="f-tipo" name="tipo" class="form-select">
                    <option value=""><?= te('common.all') ?></option>
                    <?php foreach (array_keys(TIPOS_EQUIPO) as $code): ?>
                        <option value="<?= e($code) ?>"<?= $filters['tipo'] === $code ? ' selected' : '' ?>><?= te('tipo.' . $code) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <label for="f-lab" class="form-label small fw-semibold"><?= te('field.laboratorio') ?></label>
                <select id="f-lab" name="laboratorio" class="form-select">
                    <option value=""><?= te('common.all') ?></option>
                    <?php foreach (LABORATORIOS as $code): ?>
                        <option value="<?= e($code) ?>"<?= $filters['laboratorio'] === $code ? ' selected' : '' ?>><?= e(lab_name($code)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <label for="f-estado" class="form-label small fw-semibold"><?= te('field.estado') ?></label>
                <select id="f-estado" name="estado" class="form-select">
                    <option value=""><?= te('common.all') ?></option>
                    <?php foreach (array_keys(ESTADOS_EQUIPO) as $code): ?>
                        <option value="<?= e($code) ?>"<?= $filters['estado'] === $code ? ' selected' : '' ?>><?= te('estado.' . $code) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-12 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    <i class="bi bi-funnel me-1" aria-hidden="true"></i><?= te('filter.submit') ?>
                </button>
                <?php if ($hasFilters): ?>
                    <a href="index.php" class="btn btn-outline-secondary" title="<?= te('filter.clear') ?>">
                        <i class="bi bi-x-lg" aria-hidden="true"></i><span class="visually-hidden"><?= te('filter.clear') ?></span>
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Resultados -->
<div class="card shadow-sm">
    <div class="card-header bg-body d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <span class="text-body-secondary small" role="status">
            <i class="bi bi-list-ul me-1" aria-hidden="true"></i>
            <?= te('list.showing', ['from' => $from, 'to' => $to, 'total' => $total]) ?>
        </span>
        <form method="get" action="index.php" class="d-flex align-items-center gap-2">
            <?php foreach ($keepParams as $name => $value): ?>
                <?php if ($value !== ''): ?>
                    <input type="hidden" name="<?= e($name) ?>" value="<?= e($value) ?>">
                <?php endif; ?>
            <?php endforeach; ?>
            <label for="per_page" class="small text-body-secondary text-nowrap mb-0"><?= te('list.per_page') ?></label>
            <select id="per_page" name="per_page" class="form-select form-select-sm w-auto" data-auto-submit>
                <?php foreach ($perPageOptions as $option): ?>
                    <option value="<?= e($option) ?>"<?= $option === $perPage ? ' selected' : '' ?>><?= e($option) ?></option>
                <?php endforeach; ?>
            </select>
            <noscript><button type="submit" class="btn btn-sm btn-outline-secondary"><?= te('filter.submit') ?></button></noscript>
        </form>
    </div>

    <?php if ($equipos === []): ?>
        <div class="card-body text-center py-5 empty-state">
            <i class="bi bi-inbox text-body-tertiary" aria-hidden="true"></i>
            <h2 class="h5 mt-3"><?= te('list.empty_title') ?></h2>
            <p class="text-body-secondary mb-3"><?= te('list.empty_text') ?></p>
            <?php if ($hasFilters): ?>
                <a href="index.php" class="btn btn-outline-primary btn-sm"><?= te('filter.clear') ?></a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <caption class="visually-hidden"><?= te('equipos.title') ?></caption>
                <thead>
                <tr>
                    <th scope="col"><?= sort_link('inventario', t('field.num_inventario'), $sort, $dir) ?></th>
                    <th scope="col"><?= sort_link('tipo', t('field.tipo'), $sort, $dir) ?></th>
                    <th scope="col"><?= sort_link('marca', t('field.marca_modelo'), $sort, $dir) ?></th>
                    <th scope="col" class="d-none d-xxl-table-cell"><?= sort_link('serie', t('field.num_serie'), $sort, $dir) ?></th>
                    <th scope="col" class="d-none d-lg-table-cell"><?= sort_link('laboratorio', t('field.laboratorio'), $sort, $dir) ?></th>
                    <th scope="col" class="d-none d-xxl-table-cell"><?= sort_link('fecha', t('field.fecha_adquisicion'), $sort, $dir) ?></th>
                    <th scope="col" class="d-none d-sm-table-cell text-end"><?= sort_link('costo', t('field.costo'), $sort, $dir) ?></th>
                    <th scope="col"><?= sort_link('estado', t('field.estado'), $sort, $dir) ?></th>
                    <th scope="col" class="text-end"><?= te('common.actions') ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($equipos as $row): ?>
                    <?php
                    $id   = (int) $row['id_equipo'];
                    $name = $row['num_inventario'] . ' · ' . $row['marca'] . ' ' . $row['modelo'];
                    ?>
                    <tr>
                        <td class="fw-semibold text-nowrap">
                            <a href="ver.php?id=<?= $id ?>" class="link-body-emphasis text-decoration-none"><?= e($row['num_inventario']) ?></a>
                        </td>
                        <td class="text-nowrap">
                            <i class="bi <?= e(tipo_icon($row['tipo'])) ?> text-primary me-1" aria-hidden="true"></i><?= te('tipo.' . $row['tipo']) ?>
                        </td>
                        <td>
                            <div class="fw-medium"><?= e($row['marca']) ?></div>
                            <div class="small text-body-secondary"><?= e($row['modelo']) ?></div>
                        </td>
                        <td class="d-none d-xxl-table-cell small font-monospace"><?= e($row['num_serie']) ?></td>
                        <td class="d-none d-lg-table-cell small"><?= e(lab_name($row['laboratorio'])) ?></td>
                        <td class="d-none d-xxl-table-cell text-nowrap small"><?= e(format_date($row['fecha_adquisicion'])) ?></td>
                        <td class="d-none d-sm-table-cell text-end text-nowrap text-num"><?= e(format_money($row['costo'])) ?></td>
                        <td><?= estado_badge($row['estado']) ?></td>
                        <td class="text-end text-nowrap">
                            <div class="btn-group btn-group-sm" role="group" aria-label="<?= te('common.actions') ?>">
                                <a href="ver.php?id=<?= $id ?>" class="btn btn-outline-secondary" title="<?= te('common.view') ?>">
                                    <i class="bi bi-eye" aria-hidden="true"></i><span class="visually-hidden"><?= te('common.view') ?></span>
                                </a>
                                <a href="editar.php?id=<?= $id ?>" class="btn btn-outline-primary" title="<?= te('common.edit') ?>">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i><span class="visually-hidden"><?= te('common.edit') ?></span>
                                </a>
                                <button type="button" class="btn btn-outline-danger" title="<?= te('common.delete') ?>"
                                        data-bs-toggle="modal" data-bs-target="#deleteModal"
                                        data-id="<?= $id ?>" data-name="<?= e($name) ?>">
                                    <i class="bi bi-trash" aria-hidden="true"></i><span class="visually-hidden"><?= te('common.delete') ?></span>
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php if ($totalPages > 1): ?>
        <div class="card-footer bg-body py-3">
            <?= render_pagination($page, $totalPages) ?>
        </div>
    <?php endif; ?>
</div>

<?php require APP_ROOT . '/includes/footer.php'; ?>
