<?php
/**
 * Formulario reutilizable para crear y editar equipos.
 *
 * Variables que debe definir la página que lo incluye:
 *   $equipo      array  Valores de los campos
 *   $errors      array  Errores por campo (del servidor)
 *   $formAction  string URL de envío
 *   $submitLabel string Texto del botón principal
 *   $cancelUrl   string URL del botón Cancelar
 */
defined('APP_INIT') || exit('Acceso denegado');

$today     = date('Y-m-d');
$obsLength = mb_strlen((string) ($equipo['observaciones'] ?? ''));
?>
<?php if ($errors !== []): ?>
    <div class="alert alert-danger d-flex align-items-start" role="alert">
        <i class="bi bi-x-octagon-fill me-2 flex-shrink-0" aria-hidden="true"></i>
        <div>
            <strong><?= te('msg.form_errors_title') ?></strong>
            <div><?= te('msg.form_errors') ?></div>
        </div>
    </div>
<?php endif; ?>

<form method="post" action="<?= e($formAction) ?>" class="needs-validation" novalidate>
    <?= csrf_field() ?>
    <p class="small text-body-secondary mb-3">
        <i class="bi bi-asterisk text-danger me-1" aria-hidden="true"></i><?= te('form.required_note') ?>
    </p>

    <div class="row g-3">
        <!-- 1. Número de inventario -->
        <div class="col-md-6 col-lg-4">
            <label for="num_inventario" class="form-label">
                <i class="bi bi-upc-scan me-1" aria-hidden="true"></i><?= te('field.num_inventario') ?>
                <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <input type="text" id="num_inventario" name="num_inventario"
                   class="form-control text-uppercase<?= field_class($errors, 'num_inventario') ?>"
                   value="<?= e($equipo['num_inventario']) ?>" required minlength="3" maxlength="20"
                   pattern="[A-Za-z0-9][A-Za-z0-9\-]{2,19}" placeholder="INV-0101" autocomplete="off"
                   aria-describedby="num_inventario-feedback">
            <?= field_feedback($errors, 'num_inventario', 'hint.num_inventario') ?>
        </div>

        <!-- 2. Tipo -->
        <div class="col-md-6 col-lg-4">
            <label for="tipo" class="form-label">
                <i class="bi bi-grid me-1" aria-hidden="true"></i><?= te('field.tipo') ?>
                <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <select id="tipo" name="tipo" class="form-select<?= field_class($errors, 'tipo') ?>" required
                    aria-describedby="tipo-feedback">
                <option value=""><?= te('form.select_placeholder') ?></option>
                <?php foreach (array_keys(TIPOS_EQUIPO) as $code): ?>
                    <option value="<?= e($code) ?>"<?= $equipo['tipo'] === $code ? ' selected' : '' ?>>
                        <?= te('tipo.' . $code) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= field_feedback($errors, 'tipo', 'hint.tipo') ?>
        </div>

        <!-- 3. Estado -->
        <div class="col-md-6 col-lg-4">
            <label for="estado" class="form-label">
                <i class="bi bi-activity me-1" aria-hidden="true"></i><?= te('field.estado') ?>
                <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <select id="estado" name="estado" class="form-select<?= field_class($errors, 'estado') ?>" required
                    aria-describedby="estado-feedback">
                <option value=""><?= te('form.select_placeholder') ?></option>
                <?php foreach (array_keys(ESTADOS_EQUIPO) as $code): ?>
                    <option value="<?= e($code) ?>"<?= $equipo['estado'] === $code ? ' selected' : '' ?>>
                        <?= te('estado.' . $code) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= field_feedback($errors, 'estado', 'hint.estado') ?>
        </div>

        <!-- 4. Marca -->
        <div class="col-md-6 col-lg-4">
            <label for="marca" class="form-label">
                <i class="bi bi-tag me-1" aria-hidden="true"></i><?= te('field.marca') ?>
                <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <input type="text" id="marca" name="marca" class="form-control<?= field_class($errors, 'marca') ?>"
                   value="<?= e($equipo['marca']) ?>" required minlength="2" maxlength="50"
                   placeholder="Dell, HP, Lenovo…" aria-describedby="marca-feedback">
            <?= field_feedback($errors, 'marca', 'hint.marca') ?>
        </div>

        <!-- 5. Modelo -->
        <div class="col-md-6 col-lg-4">
            <label for="modelo" class="form-label">
                <i class="bi bi-cpu me-1" aria-hidden="true"></i><?= te('field.modelo') ?>
                <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <input type="text" id="modelo" name="modelo" class="form-control<?= field_class($errors, 'modelo') ?>"
                   value="<?= e($equipo['modelo']) ?>" required maxlength="80"
                   placeholder="OptiPlex 7090" aria-describedby="modelo-feedback">
            <?= field_feedback($errors, 'modelo', 'hint.modelo') ?>
        </div>

        <!-- 6. Número de serie -->
        <div class="col-md-6 col-lg-4">
            <label for="num_serie" class="form-label">
                <i class="bi bi-upc me-1" aria-hidden="true"></i><?= te('field.num_serie') ?>
                <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <input type="text" id="num_serie" name="num_serie"
                   class="form-control text-uppercase font-monospace<?= field_class($errors, 'num_serie') ?>"
                   value="<?= e($equipo['num_serie']) ?>" required minlength="4" maxlength="50"
                   pattern="[A-Za-z0-9\-]{4,50}" placeholder="DL7090-MX1101" autocomplete="off"
                   aria-describedby="num_serie-feedback">
            <?= field_feedback($errors, 'num_serie', 'hint.num_serie') ?>
        </div>

        <!-- 7. Laboratorio -->
        <div class="col-md-6 col-lg-4">
            <label for="laboratorio" class="form-label">
                <i class="bi bi-building me-1" aria-hidden="true"></i><?= te('field.laboratorio') ?>
                <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <select id="laboratorio" name="laboratorio" class="form-select<?= field_class($errors, 'laboratorio') ?>"
                    required aria-describedby="laboratorio-feedback">
                <option value=""><?= te('form.select_placeholder') ?></option>
                <?php foreach (LABORATORIOS as $code): ?>
                    <option value="<?= e($code) ?>"<?= $equipo['laboratorio'] === $code ? ' selected' : '' ?>>
                        <?= e(lab_name($code)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= field_feedback($errors, 'laboratorio', 'hint.laboratorio') ?>
        </div>

        <!-- 8. Fecha de adquisición -->
        <div class="col-md-6 col-lg-4">
            <label for="fecha_adquisicion" class="form-label">
                <i class="bi bi-calendar-event me-1" aria-hidden="true"></i><?= te('field.fecha_adquisicion') ?>
                <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <input type="date" id="fecha_adquisicion" name="fecha_adquisicion"
                   class="form-control<?= field_class($errors, 'fecha_adquisicion') ?>"
                   value="<?= e($equipo['fecha_adquisicion']) ?>" required min="1990-01-01" max="<?= e($today) ?>"
                   aria-describedby="fecha_adquisicion-feedback">
            <?= field_feedback($errors, 'fecha_adquisicion', 'hint.fecha_adquisicion') ?>
        </div>

        <!-- 9. Costo -->
        <div class="col-md-6 col-lg-4">
            <label for="costo" class="form-label">
                <i class="bi bi-cash-coin me-1" aria-hidden="true"></i><?= te('field.costo') ?>
                <span class="text-danger" aria-hidden="true">*</span>
            </label>
            <div class="input-group has-validation">
                <span class="input-group-text">$</span>
                <input type="number" id="costo" name="costo"
                       class="form-control text-end<?= field_class($errors, 'costo') ?>"
                       value="<?= e($equipo['costo']) ?>" required min="0" max="9999999.99" step="0.01"
                       inputmode="decimal" placeholder="0.00" aria-describedby="costo-feedback">
                <span class="input-group-text"><?= e(config('app.currency')) ?></span>
                <?= field_feedback($errors, 'costo', 'hint.costo') ?>
            </div>
        </div>

        <!-- 10. Observaciones (opcional) -->
        <div class="col-12">
            <label for="observaciones" class="form-label">
                <i class="bi bi-chat-left-text me-1" aria-hidden="true"></i><?= te('field.observaciones') ?>
                <span class="text-body-secondary small">(<?= te('form.optional') ?>)</span>
            </label>
            <textarea id="observaciones" name="observaciones" rows="3" maxlength="500"
                      class="form-control<?= field_class($errors, 'observaciones') ?>"
                      aria-describedby="observaciones-feedback observaciones-counter"
                      data-counter="observaciones-counter"><?= e($equipo['observaciones'] ?? '') ?></textarea>
            <?= field_feedback($errors, 'observaciones', 'hint.observaciones') ?>
            <div class="form-text text-end" id="observaciones-counter"><?= $obsLength ?>/500</div>
        </div>
    </div>

    <hr class="my-4">

    <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
        <a href="<?= e($cancelUrl) ?>" class="btn btn-outline-secondary">
            <i class="bi bi-x-lg me-1" aria-hidden="true"></i><?= te('common.cancel') ?>
        </a>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1" aria-hidden="true"></i><?= e($submitLabel) ?>
        </button>
    </div>
</form>
