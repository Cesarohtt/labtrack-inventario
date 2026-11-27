<?php
/**
 * Consultas de la entidad débil MANTENIMIENTO, incluida la consulta
 * con JOIN entre equipos y mantenimientos.
 */
declare(strict_types=1);

defined('APP_INIT') || exit('Acceso denegado');

/** Texto de la consulta JOIN que se muestra en la interfaz (con fines didácticos). */
const MANTENIMIENTOS_JOIN_SQL = <<<'SQL'
SELECT e.id_equipo, e.num_inventario, e.tipo AS tipo_equipo,
       e.marca, e.modelo, e.laboratorio,
       m.num_mantenimiento, m.fecha, m.tipo AS tipo_mantenimiento,
       m.descripcion, m.tecnico, m.costo
FROM mantenimientos AS m
INNER JOIN equipos AS e
        ON e.id_equipo = m.id_equipo
-- WHERE opcional con parámetros preparados:
--   :q (texto), :tipo, :laboratorio, :desde, :hasta
ORDER BY m.fecha DESC, e.num_inventario ASC
LIMIT :limit OFFSET :offset;
SQL;

/** Historial de mantenimientos de un equipo. */
function mantenimientos_por_equipo(int $idEquipo): array
{
    $stmt = db()->prepare(
        'SELECT num_mantenimiento, fecha, tipo, descripcion, tecnico, costo
         FROM mantenimientos
         WHERE id_equipo = :id
         ORDER BY fecha DESC, num_mantenimiento DESC'
    );
    $stmt->execute([':id' => $idEquipo]);

    return $stmt->fetchAll();
}

/** Cláusula WHERE y parámetros para los filtros de la consulta JOIN. */
function mantenimientos_where(array $filters): array
{
    $where  = [];
    $params = [];

    if ($filters['q'] !== '') {
        $like    = '%' . like_escape($filters['q']) . '%';
        $where[] = '(e.num_inventario LIKE :q1 OR e.marca LIKE :q2 OR e.modelo LIKE :q3'
                 . ' OR m.descripcion LIKE :q4 OR m.tecnico LIKE :q5)';
        for ($i = 1; $i <= 5; $i++) {
            $params[':q' . $i] = $like;
        }
    }
    if ($filters['tipo'] !== '') {
        $where[]         = 'm.tipo = :tipo';
        $params[':tipo'] = $filters['tipo'];
    }
    if ($filters['laboratorio'] !== '') {
        $where[]                = 'e.laboratorio = :laboratorio';
        $params[':laboratorio'] = $filters['laboratorio'];
    }
    if ($filters['desde'] !== '') {
        $where[]          = 'm.fecha >= :desde';
        $params[':desde'] = $filters['desde'];
    }
    if ($filters['hasta'] !== '') {
        $where[]          = 'm.fecha <= :hasta';
        $params[':hasta'] = $filters['hasta'];
    }

    return [$where === [] ? '' : 'WHERE ' . implode(' AND ', $where), $params];
}

/** Número de registros y costo total del resultado filtrado. */
function mantenimientos_totales(array $filters): array
{
    [$where, $params] = mantenimientos_where($filters);

    $stmt = db()->prepare(
        "SELECT COUNT(*) AS total, COALESCE(SUM(m.costo), 0) AS costo_total
         FROM mantenimientos AS m
         INNER JOIN equipos AS e ON e.id_equipo = m.id_equipo
         {$where}"
    );
    bind_all($stmt, $params);
    $stmt->execute();
    $row = $stmt->fetch();

    return [
        'total' => (int) ($row['total'] ?? 0),
        'costo' => (float) ($row['costo_total'] ?? 0),
    ];
}

/** Consulta principal: INNER JOIN entre mantenimientos y equipos, paginada. */
function mantenimientos_join(array $filters, int $limit, int $offset): array
{
    [$where, $params] = mantenimientos_where($filters);

    $stmt = db()->prepare(
        "SELECT e.id_equipo, e.num_inventario, e.tipo AS tipo_equipo,
                e.marca, e.modelo, e.laboratorio,
                m.num_mantenimiento, m.fecha, m.tipo AS tipo_mantenimiento,
                m.descripcion, m.tecnico, m.costo
         FROM mantenimientos AS m
         INNER JOIN equipos AS e ON e.id_equipo = m.id_equipo
         {$where}
         ORDER BY m.fecha DESC, e.num_inventario ASC, m.num_mantenimiento DESC
         LIMIT :limit OFFSET :offset"
    );
    bind_all($stmt, $params + [':limit' => $limit, ':offset' => $offset]);
    $stmt->execute();

    return $stmt->fetchAll();
}

/**
 * Resumen por laboratorio: LEFT JOIN + GROUP BY.
 * El LEFT JOIN incluye también los equipos que no tienen mantenimientos.
 */
function mantenimientos_resumen_por_laboratorio(): array
{
    return db()->query(
        'SELECT e.laboratorio,
                COUNT(DISTINCT e.id_equipo)  AS equipos,
                COUNT(m.id_equipo)           AS mantenimientos,
                COALESCE(SUM(m.costo), 0)    AS costo_total
         FROM equipos AS e
         LEFT JOIN mantenimientos AS m ON m.id_equipo = e.id_equipo
         GROUP BY e.laboratorio
         ORDER BY costo_total DESC, e.laboratorio ASC'
    )->fetchAll();
}
