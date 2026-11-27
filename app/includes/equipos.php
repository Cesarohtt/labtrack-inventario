<?php
/**
 * Acceso a datos y validación de la entidad EQUIPO.
 * Todas las consultas usan sentencias preparadas de PDO.
 */
declare(strict_types=1);

defined('APP_INIT') || exit('Acceso denegado');

/**
 * Columnas por las que se puede ordenar. ORDER BY no admite parámetros,
 * por eso se usa una lista blanca en lugar del valor que envía el usuario.
 */
const EQUIPO_SORT_COLUMNS = [
    'inventario'  => 'e.num_inventario',
    'tipo'        => 'e.tipo',
    'marca'       => 'e.marca',
    'serie'       => 'e.num_serie',
    'laboratorio' => 'e.laboratorio',
    'fecha'       => 'e.fecha_adquisicion',
    'costo'       => 'e.costo',
    'estado'      => 'e.estado',
];

/** Valores iniciales del formulario de alta. */
function equipo_defaults(): array
{
    return [
        'num_inventario'    => '',
        'tipo'              => '',
        'marca'             => '',
        'modelo'            => '',
        'num_serie'         => '',
        'laboratorio'       => '',
        'fecha_adquisicion' => date('Y-m-d'),
        'costo'             => '',
        'estado'            => 'operativo',
        'observaciones'     => '',
    ];
}

function equipo_find(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM equipos WHERE id_equipo = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();

    return $row === false ? null : $row;
}

/** Arma la cláusula WHERE y sus parámetros a partir de los filtros. */
function equipos_where(array $filters): array
{
    $where  = [];
    $params = [];

    if ($filters['q'] !== '') {
        $like    = '%' . like_escape($filters['q']) . '%';
        $where[] = '(e.num_inventario LIKE :q1 OR e.marca LIKE :q2 OR e.modelo LIKE :q3 OR e.num_serie LIKE :q4)';
        $params += [':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like];
    }
    if ($filters['tipo'] !== '') {
        $where[]          = 'e.tipo = :tipo';
        $params[':tipo']  = $filters['tipo'];
    }
    if ($filters['laboratorio'] !== '') {
        $where[]                = 'e.laboratorio = :laboratorio';
        $params[':laboratorio'] = $filters['laboratorio'];
    }
    if ($filters['estado'] !== '') {
        $where[]           = 'e.estado = :estado';
        $params[':estado'] = $filters['estado'];
    }

    return [$where === [] ? '' : 'WHERE ' . implode(' AND ', $where), $params];
}

function equipos_count(array $filters): int
{
    [$where, $params] = equipos_where($filters);

    $stmt = db()->prepare("SELECT COUNT(*) FROM equipos AS e {$where}");
    bind_all($stmt, $params);
    $stmt->execute();

    return (int) $stmt->fetchColumn();
}

function equipos_search(array $filters, string $sort, string $dir, int $limit, int $offset): array
{
    [$where, $params] = equipos_where($filters);

    $orderBy  = EQUIPO_SORT_COLUMNS[$sort] ?? EQUIPO_SORT_COLUMNS['inventario'];
    $orderDir = $dir === 'desc' ? 'DESC' : 'ASC';

    $sql = "SELECT e.id_equipo, e.num_inventario, e.tipo, e.marca, e.modelo, e.num_serie,
                   e.laboratorio, e.fecha_adquisicion, e.costo, e.estado
            FROM equipos AS e
            {$where}
            ORDER BY {$orderBy} {$orderDir}, e.id_equipo ASC
            LIMIT :limit OFFSET :offset";

    $stmt = db()->prepare($sql);
    bind_all($stmt, $params + [':limit' => $limit, ':offset' => $offset]);
    $stmt->execute();

    return $stmt->fetchAll();
}

/** Totales para las tarjetas de resumen. */
function equipos_stats(): array
{
    $rows = db()
        ->query('SELECT estado, COUNT(*) AS total, COALESCE(SUM(costo), 0) AS valor FROM equipos GROUP BY estado')
        ->fetchAll();

    $stats = [
        'total'   => 0,
        'valor'   => 0.0,
        'estados' => array_fill_keys(array_keys(ESTADOS_EQUIPO), 0),
    ];

    foreach ($rows as $row) {
        $stats['total'] += (int) $row['total'];
        $stats['estados'][$row['estado']] = (int) $row['total'];
        if ($row['estado'] !== 'baja') {
            $stats['valor'] += (float) $row['valor'];
        }
    }

    return $stats;
}

/** ¿Ya existe otro equipo con ese número de inventario o de serie? */
function equipo_value_exists(string $column, string $value, ?int $excludeId = null): bool
{
    if (!in_array($column, ['num_inventario', 'num_serie'], true)) {
        throw new InvalidArgumentException('Columna no permitida');
    }

    $sql    = "SELECT 1 FROM equipos WHERE {$column} = :value";
    $params = [':value' => $value];
    if ($excludeId !== null) {
        $sql            .= ' AND id_equipo <> :id';
        $params[':id']   = $excludeId;
    }

    $stmt = db()->prepare($sql . ' LIMIT 1');
    $stmt->execute($params);

    return $stmt->fetchColumn() !== false;
}

/**
 * Valida en el servidor los datos del formulario (la validación del
 * navegador es solo una ayuda: siempre se vuelve a validar aquí).
 *
 * @return array{0: array, 1: array} [datos limpios, errores por campo]
 */
function equipo_validate(array $input, ?int $excludeId = null): array
{
    $data = [
        'num_inventario'    => strtoupper(clean_line($input['num_inventario'] ?? '')),
        'tipo'              => clean_line($input['tipo'] ?? ''),
        'marca'             => clean_line($input['marca'] ?? ''),
        'modelo'            => clean_line($input['modelo'] ?? ''),
        'num_serie'         => strtoupper(clean_line($input['num_serie'] ?? '')),
        'laboratorio'       => clean_line($input['laboratorio'] ?? ''),
        'fecha_adquisicion' => clean_line($input['fecha_adquisicion'] ?? ''),
        'costo'             => str_replace([',', '$', ' '], '', clean_line($input['costo'] ?? '')),
        'estado'            => clean_line($input['estado'] ?? ''),
        'observaciones'     => clean_text($input['observaciones'] ?? ''),
    ];
    $errors = [];

    // 1. Número de inventario: obligatorio, formato y único.
    if ($data['num_inventario'] === '') {
        $errors['num_inventario'] = t('val.required');
    } elseif (preg_match('/^[A-Z0-9][A-Z0-9-]{2,19}$/', $data['num_inventario']) !== 1) {
        $errors['num_inventario'] = t('val.inventario_format');
    } elseif (equipo_value_exists('num_inventario', $data['num_inventario'], $excludeId)) {
        $errors['num_inventario'] = t('val.inventario_duplicate');
    }

    // 2. Tipo: debe pertenecer al catálogo.
    if ($data['tipo'] === '') {
        $errors['tipo'] = t('val.required');
    } elseif (!array_key_exists($data['tipo'], TIPOS_EQUIPO)) {
        $errors['tipo'] = t('val.option');
    }

    // 3. Marca y 4. Modelo: longitud y caracteres permitidos.
    $error = validate_text($data['marca'], 2, 50, '/^[\p{L}\p{N} .&\-]+$/u');
    if ($error !== null) {
        $errors['marca'] = $error;
    }
    $error = validate_text($data['modelo'], 1, 80, '/^[\p{L}\p{N} .,\-_\/()+#]+$/u');
    if ($error !== null) {
        $errors['modelo'] = $error;
    }

    // 5. Número de serie: obligatorio, formato y único.
    if ($data['num_serie'] === '') {
        $errors['num_serie'] = t('val.required');
    } elseif (preg_match('/^[A-Z0-9-]{4,50}$/', $data['num_serie']) !== 1) {
        $errors['num_serie'] = t('val.serie_format');
    } elseif (equipo_value_exists('num_serie', $data['num_serie'], $excludeId)) {
        $errors['num_serie'] = t('val.serie_duplicate');
    }

    // 6. Laboratorio: debe pertenecer al catálogo.
    if ($data['laboratorio'] === '') {
        $errors['laboratorio'] = t('val.required');
    } elseif (!in_array($data['laboratorio'], LABORATORIOS, true)) {
        $errors['laboratorio'] = t('val.option');
    }

    // 7. Fecha de adquisición: real, no futura y desde 1990.
    if ($data['fecha_adquisicion'] === '') {
        $errors['fecha_adquisicion'] = t('val.required');
    } elseif (!valid_date($data['fecha_adquisicion'])) {
        $errors['fecha_adquisicion'] = t('val.date_invalid');
    } elseif ($data['fecha_adquisicion'] > date('Y-m-d')) {
        $errors['fecha_adquisicion'] = t('val.date_future');
    } elseif ($data['fecha_adquisicion'] < '1990-01-01') {
        $errors['fecha_adquisicion'] = t('val.date_min');
    }

    // 8. Costo: número positivo con hasta 2 decimales (máximo 9,999,999.99).
    if ($data['costo'] === '') {
        $errors['costo'] = t('val.required');
    } elseif (preg_match('/^\d{1,7}(?:\.\d{1,2})?$/', $data['costo']) !== 1) {
        $errors['costo'] = t('val.cost_format');
    }

    // 9. Estado: debe pertenecer al catálogo.
    if ($data['estado'] === '') {
        $errors['estado'] = t('val.required');
    } elseif (!array_key_exists($data['estado'], ESTADOS_EQUIPO)) {
        $errors['estado'] = t('val.option');
    }

    // 10. Observaciones (opcional).
    if (mb_strlen($data['observaciones']) > 500) {
        $errors['observaciones'] = t('val.max_length', ['max' => 500]);
    }

    return [$data, $errors];
}

/** Parámetros nombrados comunes para INSERT y UPDATE. */
function equipo_params(array $data): array
{
    return [
        ':num_inventario'    => $data['num_inventario'],
        ':tipo'              => $data['tipo'],
        ':marca'             => $data['marca'],
        ':modelo'            => $data['modelo'],
        ':num_serie'         => $data['num_serie'],
        ':laboratorio'       => $data['laboratorio'],
        ':fecha_adquisicion' => $data['fecha_adquisicion'],
        ':costo'             => $data['costo'],
        ':estado'            => $data['estado'],
        ':observaciones'     => $data['observaciones'] !== '' ? $data['observaciones'] : null,
    ];
}

function equipo_insert(array $data): int
{
    $stmt = db()->prepare(
        'INSERT INTO equipos
            (num_inventario, tipo, marca, modelo, num_serie, laboratorio, fecha_adquisicion, costo, estado, observaciones)
         VALUES
            (:num_inventario, :tipo, :marca, :modelo, :num_serie, :laboratorio, :fecha_adquisicion, :costo, :estado, :observaciones)'
    );
    $stmt->execute(equipo_params($data));

    return (int) db()->lastInsertId();
}

function equipo_update(int $id, array $data): void
{
    $stmt = db()->prepare(
        'UPDATE equipos SET
            num_inventario    = :num_inventario,
            tipo              = :tipo,
            marca             = :marca,
            modelo            = :modelo,
            num_serie         = :num_serie,
            laboratorio       = :laboratorio,
            fecha_adquisicion = :fecha_adquisicion,
            costo             = :costo,
            estado            = :estado,
            observaciones     = :observaciones
         WHERE id_equipo = :id'
    );
    $stmt->execute(equipo_params($data) + [':id' => $id]);
}

/**
 * Elimina un equipo. Sus mantenimientos (entidad débil) se borran
 * automáticamente por la regla ON DELETE CASCADE de la llave foránea.
 *
 * @return int Número de mantenimientos eliminados junto con el equipo.
 */
function equipo_delete(int $id): int
{
    $pdo = db();
    $pdo->beginTransaction();

    try {
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM mantenimientos WHERE id_equipo = :id');
        $stmt->execute([':id' => $id]);
        $mantenimientos = (int) $stmt->fetchColumn();

        $stmt = $pdo->prepare('DELETE FROM equipos WHERE id_equipo = :id');
        $stmt->execute([':id' => $id]);

        $pdo->commit();
        return $mantenimientos;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
