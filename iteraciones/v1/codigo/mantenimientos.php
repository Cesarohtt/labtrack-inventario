<?php
/**
 * Consulta con JOIN entre EQUIPOS y MANTENIMIENTOS (entidad débil),
 * con filtros, paginación y un resumen por laboratorio.
 */
declare(strict_types=1);

require __DIR__ . '/includes/init.php';
require APP_ROOT . '/includes/mantenimientos.php';

$desde   = get_param('desde');
$hasta   = get_param('hasta');
$filters = [
    'q'           => mb_substr(get_param('q'), 0, 100),
    'tipo'        => in_catalog(get_param('tipo'), array_keys(TIPOS_MANTENIMIENTO)),
    'laboratorio' => in_catalog(get_param('laboratorio'), LABORATORIOS),
    'desde'       => valid_date($desde) ? $desde : '',
    'hasta'       => valid_date($hasta) ? $hasta : '',
];
// Si el rango de fechas viene invertido, se corrige.
if ($filters['desde'] !== '' && $filters['hasta'] !== '' && $filters['desde'] > $filters['hasta']) {
    [$filters['desde'], $filters['hasta']] = [$filters['hasta'], $filters['desde']];
}

$perPage    = 10;
$totales    = mantenimientos_totales($filters);
$total      = $totales['total'];
$totalPages = max(1, (int) ceil($total / $perPage));
$page       = min(max(1, (int) get_param('page', '1')), $totalPages);
$offset     = ($page - 1) * $perPage;
$rows       = mantenimientos_join($filters, $perPage, $offset);
$resumen    = mantenimientos_resumen_por_laboratorio();

$hasFilters = implode('', $filters) !== '';
$from       = $total === 0 ? 0 : $offset + 1;
$to         = min($offset + $perPage, $total);

$pageTitle = t('mant.title');
$activeNav = 'mantenimientos';
require APP_ROOT . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1"><i class="bi bi-tools text-primary me-2" aria-hidden="true"></i><?= te('mant.title') ?></h1>
        <p class="text-body-secondary mb-0"><?= te('mant.subtitle') ?></p>
    </div>
    <button class="btn btn-outline-primary" type="button" data-bs-toggle="collapse" data-bs-target="#sqlQuery"
            aria-expanded="false" aria-controls="sqlQuery">
        <i class="bi bi-code-square me-1" aria-hidden="true"></i><?= te('mant.sql_toggle') ?>
    </button>
</div>

<!-- Consulta SQL utilizada -->
<div class="collapse mb-4" id="sqlQuery">
    <div class="card shadow-sm">
        <div class="card-header bg-body py-3 fw-semibold">
            <i class="bi bi-database me-2 text-primary" aria-hidden="true"></i><?= te('mant.sql_title') ?>
        </div>
        <div class="card-body">
            <pre class="sql-code mb-2"><code><?= e(MANTENIMIENTOS_JOIN_SQL) ?></code></pre>
            <p class="small text-body-secondary mb-0"><i class="bi bi-shield-lock me-1" aria-hidden="true"></i><?= te('mant.sql_note') ?></p>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="get" action="mantenimientos.php" class="row g-2 align-items-end" role="search">
            <div class="col-12 col-lg-4">
                <label for="q" class="form-label small fw-semibold"><?= te('filter.search') ?></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search" aria-hidden="true"></i></span>
                    <input type="search" id="q" name="q" class="form-control" maxlength="100"
                           value="<?= e($filters['q']) ?>" placeholder="<?= te('mant.search_placeholder') ?>">
                </div>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <label for="f-tipo" class="form-label small fw-semibold"><?= te('mant.tipo') ?></label>
                <select id="f-tipo" name="tipo" class="form-select">
                    <option value=""><?= te('common.all') ?></option>
                    <?php foreach (array_keys(TIPOS_MANTENIMIENTO) as $code): ?>
                        <option value="<?= e($code) ?>"<?= $filters['tipo'] === $code ? ' selected' : '' ?>><?= te('mant_tipo.' . $code) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <label for="f-lab" class="form-label small fw-semibold"><?= te('field.laboratorio') ?></label>
                <select id="f-lab" name="laboratorio" class="form-select">
                    <option value=""><?= te('common.all') ?></option>
                    <?php foreach (LABORATORIOS as $code): ?>
                        <option value="<?= e($code) ?>"<?= $filters['laboratorio'] === $code ? ' selected' : '' ?>><?= e(lab_name($code)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <label for="desde" class="form-label small fw-semibold"><?= te('mant.from') ?></label>
                <input type="date" id="desde" name="desde" class="form-control" value="<?= e($filters['desde']) ?>">
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <label for="hasta" class="form-label small fw-semibold"><?= te('mant.to') ?></label>
                <input type="date" id="hasta" name="hasta" class="form-control" value="<?= e($filters['hasta']) ?>">
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <?php if ($hasFilters): ?>
                    <a href="mantenimientos.php" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg me-1" aria-hidden="true"></i><?= te('filter.clear') ?>
                    </a>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1" aria-hidden="true"></i><?= te('filter.submit') ?>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Resultado del INNER JOIN -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-body d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <span class="text-body-secondary small" role="status">
            <i class="bi bi-link-45deg me-1" aria-hidden="true"></i>
            <?= te('mant.showing', ['from' => $from, 'to' => $to, 'total' => $total]) ?>
        </span>
        <span class="small">
            <?= te('mant.total_cost') ?>
            <strong class="text-num"><?= e(format_money($totales['costo'])) ?> <?= e(config('app.currency')) ?></strong>
        </span>
    </div>

    <?php if ($rows === []): ?>
        <div class="card-body text-center py-5 empty-state">
            <i class="bi bi-search text-body-tertiary" aria-hidden="true"></i>
            <p class="text-body-secondary mt-3 mb-0"><?= te('mant.empty') ?></p>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <caption class="visually-hidden"><?= te('mant.title') ?></caption>
                <thead>
                <tr>
                    <th scope="col"><?= te('mant.fecha') ?></th>
                    <th scope="col"><?= te('field.num_inventario') ?></th>
                    <th scope="col" class="d-none d-md-table-cell"><?= te('field.equipo') ?></th>
                    <th scope="col" class="d-none d-xl-table-cell"><?= te('field.laboratorio') ?></th>
                    <th scope="col" class="text-center d-none d-sm-table-cell"><?= te('mant.num') ?></th>
                    <th scope="col"><?= te('field.tipo') ?></th>
                    <th scope="col"><?= te('mant.descripcion') ?></th>
                    <th scope="col" class="d-none d-lg-table-cell"><?= te('mant.tecnico') ?></th>
                    <th scope="col" class="text-end"><?= te('field.costo') ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <td class="text-nowrap small"><?= e(format_date($row['fecha'])) ?></td>
                        <td class="text-nowrap fw-semibold">
                            <a href="ver.php?id=<?= (int) $row['id_equipo'] ?>" class="link-body-emphasis text-decoration-none"
                               title="<?= te('mant.view_equipo') ?>"><?= e($row['num_inventario']) ?></a>
                        </td>
                        <td class="d-none d-md-table-cell">
                            <i class="bi <?= e(tipo_icon($row['tipo_equipo'])) ?> text-primary me-1" aria-hidden="true"></i>
                            <span class="small"><?= e($row['marca'] . ' ' . $row['modelo']) ?></span>
                        </td>
                        <td class="d-none d-xl-table-cell small"><?= e(lab_name($row['laboratorio'])) ?></td>
                        <td class="text-center d-none d-sm-table-cell text-body-secondary"><?= (int) $row['num_mantenimiento'] ?></td>
                        <td><?= mant_tipo_badge($row['tipo_mantenimiento']) ?></td>
                        <td class="small"><?= e($row['descripcion']) ?></td>
                        <td class="d-none d-lg-table-cell small text-nowrap"><?= e($row['tecnico']) ?></td>
                        <td class="text-end text-nowrap text-num small"><?= e(format_money($row['costo'])) ?></td>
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

<!-- Resumen por laboratorio (LEFT JOIN + GROUP BY) -->
<div class="card shadow-sm">
    <div class="card-header bg-body py-3 fw-semibold">
        <i class="bi bi-bar-chart-line text-primary me-2" aria-hidden="true"></i><?= te('mant.summary_title') ?>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
            <tr>
                <th scope="col"><?= te('field.laboratorio') ?></th>
                <th scope="col" class="text-end"><?= te('mant.summary_equipos') ?></th>
                <th scope="col" class="text-end"><?= te('mant.summary_mant') ?></th>
                <th scope="col" class="text-end"><?= te('mant.summary_cost') ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($resumen as $r): ?>
                <tr>
                    <td>
                        <a href="<?= e('mantenimientos.php?' . http_build_query(['laboratorio' => $r['laboratorio']])) ?>"
                           class="link-body-emphasis text-decoration-none"><?= e(lab_name($r['laboratorio'])) ?></a>
                    </td>
                    <td class="text-end text-num"><?= (int) $r['equipos'] ?></td>
                    <td class="text-end text-num"><?= (int) $r['mantenimientos'] ?></td>
                    <td class="text-end text-num"><?= e(format_money($r['costo_total'])) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APP_ROOT . '/includes/footer.php'; ?>
