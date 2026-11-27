<?php
/**
 * Cabecera común: <head>, barra de navegación y mensajes flash.
 * Variables opcionales antes de incluirlo: $pageTitle, $activeNav.
 */
defined('APP_INIT') || exit('Acceso denegado');

$pageTitle = $pageTitle ?? t('app.tagline');
$activeNav = $activeNav ?? '';
$flashes   = pull_flashes();

$navItems = [
    'equipos'        => ['index.php', 'bi-pc-display', t('nav.equipos')],
    'crear'          => ['crear.php', 'bi-plus-circle', t('nav.new')],
    'mantenimientos' => ['mantenimientos.php', 'bi-tools', t('nav.maintenance')],
];
$languages  = ['es' => 'Español', 'en' => 'English'];
$flashIcons = [
    'success' => 'bi-check-circle-fill',
    'danger'  => 'bi-x-octagon-fill',
    'warning' => 'bi-exclamation-triangle-fill',
    'info'    => 'bi-info-circle-fill',
];
?>
<!DOCTYPE html>
<html lang="<?= e(current_lang()) ?>" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= te('app.tagline') ?>">
    <title><?= e($pageTitle) ?> | <?= e(config('app.name')) ?></title>

    <!-- Aplica el tema guardado antes de pintar la página (evita el parpadeo) -->
    <script src="assets/js/theme.js"></script>

    <link rel="stylesheet" href="<?= e(CDN_BOOTSTRAP_CSS) ?>" integrity="<?= e(CDN_BOOTSTRAP_CSS_SRI) ?>" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= e(CDN_BOOTSTRAP_ICONS) ?>">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
</head>
<body class="d-flex flex-column min-vh-100">
<a class="skip-link visually-hidden-focusable position-absolute top-0 start-0 m-2 btn btn-light" href="#main"><?= te('nav.skip') ?></a>

<nav class="navbar navbar-expand-lg bg-primary shadow-sm sticky-top" data-bs-theme="dark" aria-label="<?= te('nav.main') ?>">
    <div class="container">
        <a class="navbar-brand fw-semibold d-flex align-items-center" href="index.php">
            <i class="bi bi-cpu-fill fs-4 me-2" aria-hidden="true"></i><?= e(config('app.name')) ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="<?= te('nav.toggle') ?>">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php foreach ($navItems as $key => [$href, $icon, $label]): ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $activeNav === $key ? ' active' : '' ?>" href="<?= e($href) ?>"
                            <?= $activeNav === $key ? 'aria-current="page"' : '' ?>>
                            <i class="bi <?= e($icon) ?> me-1" aria-hidden="true"></i><?= e($label) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <ul class="navbar-nav align-items-lg-center gap-lg-1">
                <!-- Selector de idioma -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                       aria-expanded="false" aria-label="<?= te('nav.language') ?>">
                        <i class="bi bi-translate me-1" aria-hidden="true"></i><?= e(strtoupper(current_lang())) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php foreach ($languages as $code => $name): ?>
                            <li>
                                <a class="dropdown-item d-flex justify-content-between align-items-center<?= current_lang() === $code ? ' active' : '' ?>"
                                   href="<?= e(url_with(['lang' => $code])) ?>" hreflang="<?= e($code) ?>" lang="<?= e($code) ?>">
                                    <?= e($name) ?>
                                    <?php if (current_lang() === $code): ?>
                                        <i class="bi bi-check2 ms-3" aria-hidden="true"></i>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>

                <!-- Botón de modo oscuro -->
                <li class="nav-item">
                    <button type="button" class="btn btn-link nav-link d-flex align-items-center" id="themeToggle"
                            data-label-dark="<?= te('theme.dark') ?>" data-label-light="<?= te('theme.light') ?>"
                            aria-label="<?= te('theme.dark') ?>" title="<?= te('theme.dark') ?>">
                        <i class="bi bi-moon-stars-fill" aria-hidden="true"></i>
                        <span class="d-lg-none ms-2" data-theme-text><?= te('theme.dark') ?></span>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main id="main" class="flex-grow-1 py-4" tabindex="-1">
    <div class="container">
        <?php foreach ($flashes as $flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show d-flex align-items-start shadow-sm"
                 role="<?= $flash['type'] === 'danger' ? 'alert' : 'status' ?>"
                <?= $flash['type'] === 'success' ? 'data-autohide' : '' ?>>
                <i class="bi <?= e($flashIcons[$flash['type']] ?? 'bi-info-circle-fill') ?> me-2 flex-shrink-0" aria-hidden="true"></i>
                <div><?= e($flash['message']) ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="<?= te('common.close') ?>"></button>
            </div>
        <?php endforeach; ?>
