<?php
/**
 * Funciones auxiliares: configuración, seguridad, peticiones, idioma,
 * formato, componentes de interfaz y manejo de errores.
 */
declare(strict_types=1);

defined('APP_INIT') || exit('Acceso denegado');

/* Recursos de Bootstrap por CDN con verificación de integridad (SRI). */
const CDN_BOOTSTRAP_CSS     = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css';
const CDN_BOOTSTRAP_CSS_SRI = 'sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH';
const CDN_BOOTSTRAP_JS      = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js';
const CDN_BOOTSTRAP_JS_SRI  = 'sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz';
const CDN_BOOTSTRAP_ICONS   = 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css';

/* =====================================================================
 *  Configuración
 * =================================================================== */

/**
 * Lee un valor de config/config.php con notación de puntos: config('db.host').
 */
function config(?string $key = null, mixed $default = null): mixed
{
    static $config = null;

    if ($config === null) {
        $config = require APP_ROOT . '/config/config.php';
    }
    if ($key === null) {
        return $config;
    }

    $value = $config;
    foreach (explode('.', $key) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }

    return $value;
}

/* =====================================================================
 *  Seguridad
 * =================================================================== */

/** Escapa texto para imprimirlo en HTML (previene XSS). */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;
}

/** Cabeceras HTTP de seguridad (CSP, clickjacking, MIME sniffing, etc.). */
function send_security_headers(): void
{
    header_remove('X-Powered-By');
    header(
        "Content-Security-Policy: default-src 'self'; "
        . "script-src 'self' https://cdn.jsdelivr.net; "
        . "style-src 'self' https://cdn.jsdelivr.net; "
        . "font-src 'self' https://cdn.jsdelivr.net; "
        . "img-src 'self' data:; "
        . "connect-src 'self'; "
        . "object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'"
    );
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header('Cross-Origin-Opener-Policy: same-origin');
}

/** Token CSRF de la sesión (se genera una sola vez). */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/** Campo oculto con el token CSRF para incluir en cada formulario POST. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/** Verifica el token CSRF; si no coincide, cancela la operación. */
function verify_csrf(): void
{
    $sent = $_POST['csrf_token'] ?? '';

    if (!is_string($sent) || $sent === '' || !hash_equals(csrf_token(), $sent)) {
        flash('danger', t('msg.csrf'));
        redirect('index.php');
    }
}

/* =====================================================================
 *  Peticiones y validación de entradas
 * =================================================================== */

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** Lee un parámetro GET como texto (si llega un arreglo se ignora). */
function get_param(string $key, string $default = ''): string
{
    $value = $_GET[$key] ?? $default;

    return is_string($value) ? trim($value) : $default;
}

/** Devuelve un entero mayor que cero o null si el valor no es válido. */
function positive_int(mixed $value): ?int
{
    $int = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    return $int === false ? null : $int;
}

/** Devuelve el valor si pertenece a la lista blanca; si no, cadena vacía. */
function in_catalog(string $value, array $allowed): string
{
    return in_array($value, $allowed, true) ? $value : '';
}

/** Comprueba que una cadena sea una fecha real con formato AAAA-MM-DD. */
function valid_date(string $value): bool
{
    $date = DateTime::createFromFormat('!Y-m-d', $value);

    return $date !== false && $date->format('Y-m-d') === $value;
}

/** Limpia texto de una línea: quita caracteres de control y espacios repetidos. */
function clean_line(mixed $value): string
{
    if (!is_string($value)) {
        return '';
    }
    $value = preg_replace('/[\x00-\x1F\x7F]/u', '', $value) ?? '';

    return trim(preg_replace('/\s+/u', ' ', $value) ?? '');
}

/** Limpia texto de varias líneas (conserva los saltos de línea). */
function clean_text(mixed $value): string
{
    if (!is_string($value)) {
        return '';
    }
    $value = str_replace(["\r\n", "\r"], "\n", $value);
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';

    return trim($value);
}

/**
 * Valida longitud y caracteres permitidos de un texto.
 * Devuelve el mensaje de error o null si es válido.
 */
function validate_text(string $value, int $min, int $max, ?string $pattern = null): ?string
{
    $length = mb_strlen($value);

    if ($length === 0) {
        return $min > 0 ? t('val.required') : null;
    }
    if ($length < $min || $length > $max) {
        return t('val.length', ['min' => $min, 'max' => $max]);
    }
    if ($pattern !== null && preg_match($pattern, $value) !== 1) {
        return t('val.chars');
    }

    return null;
}

/** Escapa los comodines de LIKE (% y _) para buscar el texto literal. */
function like_escape(string $value): string
{
    return addcslashes($value, '\\%_');
}

/** Asocia parámetros a una sentencia preparada respetando su tipo. */
function bind_all(PDOStatement $stmt, array $params): void
{
    foreach ($params as $name => $value) {
        $stmt->bindValue($name, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
}

/* =====================================================================
 *  Navegación y mensajes flash
 * =================================================================== */

/** Redirige (patrón POST/Redirect/GET). Solo acepta rutas internas. */
function redirect(string $url): void
{
    if (preg_match('#^(?:[a-z][a-z0-9+.\-]*:|//|\\\\)#i', $url) === 1) {
        $url = 'index.php';
    }
    header('Location: ' . $url, true, 303);
    exit;
}

/**
 * Construye la URL de la página actual conservando los parámetros GET
 * y reemplazando los indicados (null elimina un parámetro).
 */
function url_with(array $params = [], ?string $script = null): string
{
    $script ??= basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'));

    $query = $_GET;
    unset($query['lang']);
    foreach ($params as $key => $value) {
        $query[$key] = $value;
    }
    $query = array_filter($query, static fn ($v) => $v !== null && $v !== '');

    return $script . ($query !== [] ? '?' . http_build_query($query) : '');
}

/** Guarda un mensaje para mostrarlo en la siguiente página. */
function flash(string $type, string $message): void
{
    $allowed = ['success', 'danger', 'warning', 'info'];
    $_SESSION['flash'][] = [
        'type'    => in_array($type, $allowed, true) ? $type : 'info',
        'message' => $message,
    ];
}

/** Obtiene y borra los mensajes flash pendientes. */
function pull_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);

    return is_array($messages) ? $messages : [];
}

/* =====================================================================
 *  Idioma (i18n)
 * =================================================================== */

/** Obtiene (o establece) el idioma activo. */
function current_lang(?string $set = null): string
{
    static $lang = null;

    if ($set !== null) {
        $lang = $set;
    }

    return $lang ?? (string) config('app.default_lang', 'es');
}

/**
 * Determina el idioma: ?lang=xx  >  sesión  >  cookie  >  idioma por defecto.
 * Solo se aceptan idiomas de la lista blanca.
 */
function init_language(): void
{
    $supported = config('app.languages', ['es']);
    $requested = $_GET['lang'] ?? null;

    if (is_string($requested) && in_array($requested, $supported, true)) {
        $_SESSION['lang'] = $requested;
        setcookie('lang', $requested, [
            'expires'  => time() + 60 * 60 * 24 * 365,
            'path'     => '/',
            'secure'   => is_https(),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        current_lang($requested);
        return;
    }

    foreach ([$_SESSION['lang'] ?? null, $_COOKIE['lang'] ?? null] as $candidate) {
        if (is_string($candidate) && in_array($candidate, $supported, true)) {
            current_lang($candidate);
            return;
        }
    }

    current_lang((string) config('app.default_lang', 'es'));
}

/**
 * Traduce una clave. Los marcadores :nombre se reemplazan con $params.
 * Devuelve texto SIN escapar; para imprimir en HTML usa te().
 */
function t(string $key, array $params = []): string
{
    static $dictionaries = [];

    $lang = current_lang();
    if (!isset($dictionaries[$lang])) {
        $file = APP_ROOT . '/lang/' . $lang . '.php';
        $dictionaries[$lang] = is_file($file) ? require $file : [];
    }

    $text = $dictionaries[$lang][$key] ?? $key;

    if ($params !== []) {
        $replace = [];
        foreach ($params as $name => $value) {
            $replace[':' . $name] = (string) $value;
        }
        $text = strtr($text, $replace);
    }

    return $text;
}

/** Traduce y escapa para HTML. */
function te(string $key, array $params = []): string
{
    return e(t($key, $params));
}

/* =====================================================================
 *  Formato
 * =================================================================== */

function format_money(float|int|string|null $amount): string
{
    return '$' . number_format((float) $amount, 2, '.', ',');
}

function format_date(?string $date): string
{
    if ($date === null || $date === '') {
        return '—';
    }
    $dt = DateTime::createFromFormat('!Y-m-d', substr($date, 0, 10));
    if ($dt === false) {
        return $date;
    }

    return current_lang() === 'en' ? $dt->format('M j, Y') : $dt->format('d/m/Y');
}

function format_datetime(?string $value): string
{
    if ($value === null || $value === '') {
        return '—';
    }
    $dt = DateTime::createFromFormat('Y-m-d H:i:s', $value);
    if ($dt === false) {
        return $value;
    }

    return current_lang() === 'en' ? $dt->format('M j, Y g:i A') : $dt->format('d/m/Y H:i');
}

/** Nombre traducido de un laboratorio (si no existe traducción, el código). */
function lab_name(string $code): string
{
    $label = t('lab.' . $code);

    return $label === 'lab.' . $code ? $code : $label;
}

/* =====================================================================
 *  Componentes de interfaz
 * =================================================================== */

function tipo_icon(string $tipo): string
{
    return TIPOS_EQUIPO[$tipo] ?? 'bi-question-circle';
}

/** Insignia de color con el estado del equipo. */
function estado_badge(string $estado): string
{
    [$color, $icon] = ESTADOS_EQUIPO[$estado] ?? ['light', 'bi-question-circle'];

    return sprintf(
        '<span class="badge rounded-pill text-bg-%s"><i class="bi %s me-1" aria-hidden="true"></i>%s</span>',
        $color,
        $icon,
        te('estado.' . $estado)
    );
}

/** Insignia del tipo de mantenimiento. */
function mant_tipo_badge(string $tipo): string
{
    [$color, $icon] = TIPOS_MANTENIMIENTO[$tipo] ?? ['light', 'bi-question-circle'];

    return sprintf(
        '<span class="badge rounded-pill bg-%1$s-subtle text-%1$s-emphasis border border-%1$s-subtle">'
        . '<i class="bi %2$s me-1" aria-hidden="true"></i>%3$s</span>',
        $color,
        $icon,
        te('mant_tipo.' . $tipo)
    );
}

/** Encabezado de columna que permite ordenar la tabla. */
function sort_link(string $column, string $label, string $currentSort, string $currentDir): string
{
    $active  = $column === $currentSort;
    $nextDir = ($active && $currentDir === 'asc') ? 'desc' : 'asc';
    $icon    = $active ? ($currentDir === 'asc' ? 'bi-sort-up' : 'bi-sort-down') : 'bi-arrow-down-up';
    $url     = url_with(['sort' => $column, 'dir' => $nextDir, 'page' => null]);

    return sprintf(
        '<a href="%s" class="sort-link%s">%s <i class="bi %s" aria-hidden="true"></i></a>',
        e($url),
        $active ? ' active' : '',
        e($label),
        $icon
    );
}

/** Paginación de Bootstrap que conserva los filtros de la URL. */
function render_pagination(int $page, int $totalPages): string
{
    if ($totalPages <= 1) {
        return '';
    }

    $item = static function (int $target, string $label, bool $disabled = false, bool $active = false): string {
        $classes = 'page-item' . ($disabled ? ' disabled' : '') . ($active ? ' active' : '');
        if ($disabled || $active) {
            $current = $active ? ' aria-current="page"' : '';
            return '<li class="' . $classes . '"' . $current . '><span class="page-link">' . $label . '</span></li>';
        }
        return '<li class="' . $classes . '"><a class="page-link" href="' . e(url_with(['page' => $target])) . '">'
            . $label . '</a></li>';
    };

    $prev = '<i class="bi bi-chevron-left" aria-hidden="true"></i><span class="visually-hidden">' . te('pagination.previous') . '</span>';
    $next = '<i class="bi bi-chevron-right" aria-hidden="true"></i><span class="visually-hidden">' . te('pagination.next') . '</span>';

    $html  = '<nav aria-label="' . te('pagination.label') . '">';
    $html .= '<ul class="pagination pagination-sm justify-content-center flex-wrap mb-0">';
    $html .= $item($page - 1, $prev, $page <= 1);

    $start = max(1, $page - 2);
    $end   = min($totalPages, $page + 2);

    if ($start > 1) {
        $html .= $item(1, '1');
        if ($start > 2) {
            $html .= $item(0, '&hellip;', true);
        }
    }
    for ($i = $start; $i <= $end; $i++) {
        $html .= $item($i, (string) $i, false, $i === $page);
    }
    if ($end < $totalPages) {
        if ($end < $totalPages - 1) {
            $html .= $item(0, '&hellip;', true);
        }
        $html .= $item($totalPages, (string) $totalPages);
    }

    $html .= $item($page + 1, $next, $page >= $totalPages);

    return $html . '</ul></nav>';
}

/** Clase CSS para marcar un campo con error. */
function field_class(array $errors, string $field): string
{
    return isset($errors[$field]) ? ' is-invalid' : '';
}

/** Mensaje bajo el campo: error del servidor o, si no hay, la ayuda para la validación del navegador. */
function field_feedback(array $errors, string $field, string $hintKey): string
{
    return '<div class="invalid-feedback" id="' . e($field) . '-feedback" data-hint="' . te($hintKey) . '">'
        . e($errors[$field] ?? t($hintKey))
        . '</div>';
}

/* =====================================================================
 *  Manejo de errores
 * =================================================================== */

/** Muestra una página de error genérica y termina la ejecución. */
function render_error_page(string $message, int $status = 500, string $detail = ''): void
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    if (!headers_sent()) {
        http_response_code($status);
        header('Content-Type: text/html; charset=UTF-8');
    }

    $lang     = e(current_lang());
    $title    = te('error.title');
    $text     = e($message);
    $back     = te('error.back_home');
    $css      = e(CDN_BOOTSTRAP_CSS);
    $sri      = e(CDN_BOOTSTRAP_CSS_SRI);
    $icons    = e(CDN_BOOTSTRAP_ICONS);
    $debugBox = $detail !== '' ? '<pre class="small mt-3 mb-0 text-wrap">' . e($detail) . '</pre>' : '';

    echo <<<HTML
<!DOCTYPE html>
<html lang="{$lang}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$title}</title>
    <script src="assets/js/theme.js"></script>
    <link rel="stylesheet" href="{$css}" integrity="{$sri}" crossorigin="anonymous">
    <link rel="stylesheet" href="{$icons}">
</head>
<body class="bg-body-tertiary">
    <main class="container py-5">
        <div class="alert alert-danger shadow-sm" role="alert">
            <h1 class="h4"><i class="bi bi-exclamation-octagon me-2" aria-hidden="true"></i>{$title}</h1>
            <p class="mb-0">{$text}</p>
            {$debugBox}
        </div>
        <a href="index.php" class="btn btn-primary"><i class="bi bi-house me-1" aria-hidden="true"></i>{$back}</a>
    </main>
</body>
</html>
HTML;
    exit;
}

/** Manejador global de excepciones: registra el detalle y muestra un mensaje genérico. */
function handle_exception(Throwable $e): void
{
    error_log(sprintf('[%s] %s en %s:%d', get_class($e), $e->getMessage(), $e->getFile(), $e->getLine()));

    $message = $e instanceof PDOException ? t('error.db_query') : t('error.generic');
    render_error_page($message, 500, config('app.debug') ? (string) $e : '');
}
