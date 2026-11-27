-- =====================================================================
--  LabInventory - Inventario de equipos de cómputo de laboratorios
--  Script de base de datos para MySQL 8 / MariaDB 10.4+ (XAMPP)
--
--  Contenido:
--    1. Base de datos inventario_labs (utf8mb4)
--    2. Tabla equipos         (entidad fuerte)
--    3. Tabla mantenimientos  (entidad débil: depende de equipos)
--    4. 120 equipos y 80 mantenimientos de ejemplo
--    5. Consulta de ejemplo con JOIN
--
--  ATENCIÓN: el script borra y vuelve a crear la base inventario_labs.
--  Importar en phpMyAdmin: pestaña "Importar" > seleccionar este archivo.
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP DATABASE IF EXISTS inventario_labs;
CREATE DATABASE inventario_labs
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE inventario_labs;

-- ---------------------------------------------------------------------
--  Tabla: equipos (entidad fuerte)
--  Los valores de tipo, estado y laboratorio son códigos; la aplicación
--  los traduce al español o al inglés.
-- ---------------------------------------------------------------------
CREATE TABLE equipos (
    id_equipo          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    num_inventario     VARCHAR(20)   NOT NULL,
    tipo               ENUM('escritorio','laptop','todo_en_uno','servidor','monitor',
                            'impresora','proyector','switch','router','tablet') NOT NULL,
    marca              VARCHAR(50)   NOT NULL,
    modelo             VARCHAR(80)   NOT NULL,
    num_serie          VARCHAR(50)   NOT NULL,
    laboratorio        VARCHAR(30)   NOT NULL,
    fecha_adquisicion  DATE          NOT NULL,
    costo              DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    estado             ENUM('operativo','mantenimiento','danado','baja') NOT NULL DEFAULT 'operativo',
    observaciones      VARCHAR(500)  NULL,
    created_at         TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at         TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_equipo),
    UNIQUE KEY uq_equipos_inventario (num_inventario),
    UNIQUE KEY uq_equipos_serie (num_serie),
    KEY idx_equipos_tipo (tipo),
    KEY idx_equipos_laboratorio (laboratorio),
    KEY idx_equipos_estado (estado),
    CONSTRAINT chk_equipos_costo CHECK (costo >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  Tabla: mantenimientos (entidad débil)
--  - No tiene identidad propia: su clave primaria es compuesta por la
--    clave del equipo (id_equipo) + su clave parcial (num_mantenimiento).
--  - Dependencia de existencia: si se elimina el equipo, se eliminan sus
--    mantenimientos (ON DELETE CASCADE).
-- ---------------------------------------------------------------------
CREATE TABLE mantenimientos (
    id_equipo          INT UNSIGNED      NOT NULL,
    num_mantenimiento  SMALLINT UNSIGNED NOT NULL,   -- clave parcial (discriminante)
    fecha              DATE              NOT NULL,
    tipo               ENUM('preventivo','correctivo') NOT NULL,
    descripcion        VARCHAR(255)      NOT NULL,
    tecnico            VARCHAR(80)       NOT NULL,
    costo              DECIMAL(10,2)     NOT NULL DEFAULT 0.00,
    PRIMARY KEY (id_equipo, num_mantenimiento),
    KEY idx_mantenimientos_fecha (fecha),
    KEY idx_mantenimientos_tipo (tipo),
    CONSTRAINT fk_mantenimientos_equipo
        FOREIGN KEY (id_equipo) REFERENCES equipos (id_equipo)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT chk_mantenimientos_costo CHECK (costo >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
--  Datos de ejemplo: 120 equipos
--  Laboratorios: computo1, computo2, redes, electronica, multimedia, embebidos
-- ---------------------------------------------------------------------
INSERT INTO equipos
    (id_equipo, num_inventario, tipo, marca, modelo, num_serie, laboratorio, fecha_adquisicion, costo, estado, observaciones)
VALUES
    -- Laboratorio de Cómputo 1 (1-20)
    (1,   'INV-0001', 'escritorio',  'Dell',     'OptiPlex 7090',        'DL7090-MX1001',    'computo1',    '2021-08-16', 18500.00, 'operativo',     NULL),
    (2,   'INV-0002', 'escritorio',  'Dell',     'OptiPlex 7090',        'DL7090-MX1002',    'computo1',    '2021-08-16', 18500.00, 'operativo',     NULL),
    (3,   'INV-0003', 'escritorio',  'Dell',     'OptiPlex 7090',        'DL7090-MX1003',    'computo1',    '2021-08-16', 18500.00, 'operativo',     NULL),
    (4,   'INV-0004', 'escritorio',  'Dell',     'OptiPlex 7090',        'DL7090-MX1004',    'computo1',    '2021-08-16', 18500.00, 'mantenimiento', 'Ventilador ruidoso, en revisión'),
    (5,   'INV-0005', 'escritorio',  'Dell',     'OptiPlex 7090',        'DL7090-MX1005',    'computo1',    '2021-08-16', 18500.00, 'operativo',     NULL),
    (6,   'INV-0006', 'escritorio',  'Dell',     'OptiPlex 7090',        'DL7090-MX1006',    'computo1',    '2021-08-16', 18500.00, 'operativo',     NULL),
    (7,   'INV-0007', 'escritorio',  'Dell',     'OptiPlex 7090',        'DL7090-MX1007',    'computo1',    '2021-08-16', 18500.00, 'operativo',     NULL),
    (8,   'INV-0008', 'escritorio',  'Dell',     'OptiPlex 7090',        'DL7090-MX1008',    'computo1',    '2021-08-16', 18500.00, 'danado',        'No enciende; posible falla de la fuente de poder'),
    (9,   'INV-0009', 'escritorio',  'Dell',     'OptiPlex 7090',        'DL7090-MX1009',    'computo1',    '2021-08-16', 18500.00, 'operativo',     NULL),
    (10,  'INV-0010', 'escritorio',  'Dell',     'OptiPlex 7090',        'DL7090-MX1010',    'computo1',    '2021-08-16', 18500.00, 'operativo',     NULL),
    (11,  'INV-0011', 'monitor',     'Dell',     'P2422H',               'DLP2422-CN2011',   'computo1',    '2021-08-16',  4200.00, 'operativo',     NULL),
    (12,  'INV-0012', 'monitor',     'Dell',     'P2422H',               'DLP2422-CN2012',   'computo1',    '2021-08-16',  4200.00, 'operativo',     NULL),
    (13,  'INV-0013', 'monitor',     'Dell',     'P2422H',               'DLP2422-CN2013',   'computo1',    '2021-08-16',  4200.00, 'operativo',     NULL),
    (14,  'INV-0014', 'monitor',     'Dell',     'P2422H',               'DLP2422-CN2014',   'computo1',    '2021-08-16',  4200.00, 'baja',          'Pantalla estrellada, no reparable'),
    (15,  'INV-0015', 'monitor',     'Dell',     'P2422H',               'DLP2422-CN2015',   'computo1',    '2021-08-16',  4200.00, 'operativo',     NULL),
    (16,  'INV-0016', 'proyector',   'Epson',    'PowerLite X49',        'EPX49-X5K0016',    'computo1',    '2020-02-10', 11500.00, 'operativo',     'Instalado en el techo'),
    (17,  'INV-0017', 'impresora',   'HP',       'LaserJet Pro M404dn',  'HPM404-PHB0017',   'computo1',    '2020-02-10',  7900.00, 'operativo',     NULL),
    (18,  'INV-0018', 'laptop',      'Lenovo',   'ThinkPad E14 Gen 2',   'LNE14-PF2A0018',   'computo1',    '2022-01-20', 19800.00, 'operativo',     'Equipo asignado al instructor'),
    (19,  'INV-0019', 'switch',      'TP-Link',  'TL-SG1024D',           'TPSG1024-220019',  'computo1',    '2019-07-05',  2900.00, 'operativo',     NULL),
    (20,  'INV-0020', 'todo_en_uno', 'HP',       'ProOne 440 G6',        'HP440G6-MXL0020',  'computo1',    '2021-03-12', 21900.00, 'operativo',     NULL),

    -- Laboratorio de Cómputo 2 (21-40)
    (21,  'INV-0021', 'escritorio',  'HP',       'ProDesk 400 G7',       'HP400G7-MXL2021',  'computo2',    '2020-09-01', 16900.00, 'operativo',     NULL),
    (22,  'INV-0022', 'escritorio',  'HP',       'ProDesk 400 G7',       'HP400G7-MXL2022',  'computo2',    '2020-09-01', 16900.00, 'operativo',     NULL),
    (23,  'INV-0023', 'escritorio',  'HP',       'ProDesk 400 G7',       'HP400G7-MXL2023',  'computo2',    '2020-09-01', 16900.00, 'operativo',     NULL),
    (24,  'INV-0024', 'escritorio',  'HP',       'ProDesk 400 G7',       'HP400G7-MXL2024',  'computo2',    '2020-09-01', 16900.00, 'operativo',     NULL),
    (25,  'INV-0025', 'escritorio',  'HP',       'ProDesk 400 G7',       'HP400G7-MXL2025',  'computo2',    '2020-09-01', 16900.00, 'mantenimiento', 'Falla intermitente al arrancar'),
    (26,  'INV-0026', 'escritorio',  'HP',       'ProDesk 400 G7',       'HP400G7-MXL2026',  'computo2',    '2020-09-01', 16900.00, 'operativo',     NULL),
    (27,  'INV-0027', 'escritorio',  'HP',       'ProDesk 400 G7',       'HP400G7-MXL2027',  'computo2',    '2020-09-01', 16900.00, 'operativo',     NULL),
    (28,  'INV-0028', 'escritorio',  'HP',       'ProDesk 400 G7',       'HP400G7-MXL2028',  'computo2',    '2020-09-01', 16900.00, 'operativo',     NULL),
    (29,  'INV-0029', 'escritorio',  'HP',       'ProDesk 400 G7',       'HP400G7-MXL2029',  'computo2',    '2020-09-01', 16900.00, 'operativo',     NULL),
    (30,  'INV-0030', 'escritorio',  'HP',       'ProDesk 400 G7',       'HP400G7-MXL2030',  'computo2',    '2020-09-01', 16900.00, 'danado',        'Disco duro con sectores dañados'),
    (31,  'INV-0031', 'monitor',     'Samsung',  'S24R350',              'SMS24R-0H3A031',   'computo2',    '2020-09-01',  3600.00, 'operativo',     NULL),
    (32,  'INV-0032', 'monitor',     'Samsung',  'S24R350',              'SMS24R-0H3A032',   'computo2',    '2020-09-01',  3600.00, 'operativo',     NULL),
    (33,  'INV-0033', 'monitor',     'Samsung',  'S24R350',              'SMS24R-0H3A033',   'computo2',    '2020-09-01',  3600.00, 'operativo',     NULL),
    (34,  'INV-0034', 'monitor',     'Samsung',  'S24R350',              'SMS24R-0H3A034',   'computo2',    '2020-09-01',  3600.00, 'baja',          'Líneas verticales en la pantalla'),
    (35,  'INV-0035', 'monitor',     'Samsung',  'S24R350',              'SMS24R-0H3A035',   'computo2',    '2020-09-01',  3600.00, 'operativo',     NULL),
    (36,  'INV-0036', 'proyector',   'BenQ',     'MX560',                'BQMX560-PDB036',   'computo2',    '2019-01-15',  9800.00, 'mantenimiento', 'Lámpara con baja luminosidad'),
    (37,  'INV-0037', 'impresora',   'Epson',    'EcoTank L3250',        'EPL3250-X8E037',   'computo2',    '2022-05-09',  4300.00, 'operativo',     NULL),
    (38,  'INV-0038', 'laptop',      'Dell',     'Latitude 5420',        'DLL5420-7HQ038',   'computo2',    '2021-11-03', 21500.00, 'operativo',     NULL),
    (39,  'INV-0039', 'servidor',    'Dell',     'PowerEdge T340',       'DLT340-SVR039',    'computo2',    '2019-06-24', 65000.00, 'operativo',     'Servidor de archivos de los laboratorios'),
    (40,  'INV-0040', 'router',      'MikroTik', 'hEX RB750Gr3',         'MKRB750-HX040',    'computo2',    '2019-06-24',  1600.00, 'operativo',     NULL),

    -- Laboratorio de Redes (41-55)
    (41,  'INV-0041', 'switch',      'Cisco',    'Catalyst 2960-X 24',   'CSC2960-FOC041',   'redes',       '2018-03-14', 28000.00, 'operativo',     NULL),
    (42,  'INV-0042', 'switch',      'Cisco',    'Catalyst 2960-X 24',   'CSC2960-FOC042',   'redes',       '2018-03-14', 28000.00, 'operativo',     NULL),
    (43,  'INV-0043', 'switch',      'Cisco',    'Catalyst 2960-X 24',   'CSC2960-FOC043',   'redes',       '2018-03-14', 28000.00, 'operativo',     NULL),
    (44,  'INV-0044', 'switch',      'Cisco',    'Catalyst 2960-X 24',   'CSC2960-FOC044',   'redes',       '2018-03-14', 28000.00, 'danado',        'Puerto 12 sin enlace'),
    (45,  'INV-0045', 'router',      'Cisco',    'ISR 4321',             'CSC4321-FDO045',   'redes',       '2018-03-14', 35000.00, 'operativo',     NULL),
    (46,  'INV-0046', 'router',      'Cisco',    'ISR 4321',             'CSC4321-FDO046',   'redes',       '2018-03-14', 35000.00, 'operativo',     NULL),
    (47,  'INV-0047', 'router',      'MikroTik', 'RB4011iGS+',           'MKRB4011-HE047',   'redes',       '2023-02-08',  4500.00, 'operativo',     NULL),
    (48,  'INV-0048', 'router',      'MikroTik', 'RB4011iGS+',           'MKRB4011-HE048',   'redes',       '2023-02-08',  4500.00, 'operativo',     NULL),
    (49,  'INV-0049', 'servidor',    'HPE',      'ProLiant ML30 Gen10',  'HPEML30-CZ049',    'redes',       '2020-10-19', 48000.00, 'operativo',     'Servidor DHCP/DNS para prácticas'),
    (50,  'INV-0050', 'laptop',      'HP',       'EliteBook 840 G8',     'HPE840-5CG050',    'redes',       '2022-08-22', 26000.00, 'operativo',     NULL),
    (51,  'INV-0051', 'laptop',      'HP',       'EliteBook 840 G8',     'HPE840-5CG051',    'redes',       '2022-08-22', 26000.00, 'mantenimiento', 'La batería no retiene carga'),
    (52,  'INV-0052', 'escritorio',  'Lenovo',   'ThinkCentre M70q',     'LNM70Q-MJ052',     'redes',       '2021-06-30', 15800.00, 'operativo',     NULL),
    (53,  'INV-0053', 'escritorio',  'Lenovo',   'ThinkCentre M70q',     'LNM70Q-MJ053',     'redes',       '2021-06-30', 15800.00, 'operativo',     NULL),
    (54,  'INV-0054', 'escritorio',  'Lenovo',   'ThinkCentre M70q',     'LNM70Q-MJ054',     'redes',       '2021-06-30', 15800.00, 'operativo',     NULL),
    (55,  'INV-0055', 'proyector',   'Epson',    'PowerLite X49',        'EPX49-X5K0055',    'redes',       '2020-02-10', 11500.00, 'operativo',     NULL),

    -- Laboratorio de Electrónica (56-70)
    (56,  'INV-0056', 'escritorio',  'Lenovo',   'ThinkCentre M70q',     'LNM70Q-MJ056',     'electronica', '2021-06-30', 15800.00, 'operativo',     NULL),
    (57,  'INV-0057', 'escritorio',  'Lenovo',   'ThinkCentre M70q',     'LNM70Q-MJ057',     'electronica', '2021-06-30', 15800.00, 'operativo',     NULL),
    (58,  'INV-0058', 'escritorio',  'Lenovo',   'ThinkCentre M70q',     'LNM70Q-MJ058',     'electronica', '2021-06-30', 15800.00, 'operativo',     NULL),
    (59,  'INV-0059', 'escritorio',  'Lenovo',   'ThinkCentre M70q',     'LNM70Q-MJ059',     'electronica', '2021-06-30', 15800.00, 'operativo',     NULL),
    (60,  'INV-0060', 'escritorio',  'Lenovo',   'ThinkCentre M70q',     'LNM70Q-MJ060',     'electronica', '2021-06-30', 15800.00, 'mantenimiento', 'Ampliación de memoria RAM en curso'),
    (61,  'INV-0061', 'escritorio',  'Lenovo',   'ThinkCentre M70q',     'LNM70Q-MJ061',     'electronica', '2021-06-30', 15800.00, 'operativo',     NULL),
    (62,  'INV-0062', 'escritorio',  'Lenovo',   'ThinkCentre M70q',     'LNM70Q-MJ062',     'electronica', '2021-06-30', 15800.00, 'operativo',     NULL),
    (63,  'INV-0063', 'escritorio',  'Lenovo',   'ThinkCentre M70q',     'LNM70Q-MJ063',     'electronica', '2021-06-30', 15800.00, 'operativo',     NULL),
    (64,  'INV-0064', 'monitor',     'Lenovo',   'ThinkVision T24i-20',  'LNT24I-V1064',     'electronica', '2021-06-30',  3900.00, 'operativo',     NULL),
    (65,  'INV-0065', 'monitor',     'Lenovo',   'ThinkVision T24i-20',  'LNT24I-V1065',     'electronica', '2021-06-30',  3900.00, 'operativo',     NULL),
    (66,  'INV-0066', 'monitor',     'Lenovo',   'ThinkVision T24i-20',  'LNT24I-V1066',     'electronica', '2021-06-30',  3900.00, 'danado',        'Parpadeo intermitente'),
    (67,  'INV-0067', 'monitor',     'Lenovo',   'ThinkVision T24i-20',  'LNT24I-V1067',     'electronica', '2021-06-30',  3900.00, 'operativo',     NULL),
    (68,  'INV-0068', 'laptop',      'Dell',     'Latitude 5420',        'DLL5420-7HQ068',   'electronica', '2021-11-03', 21500.00, 'operativo',     NULL),
    (69,  'INV-0069', 'impresora',   'HP',       'LaserJet Pro M404dn',  'HPM404-PHB0069',   'electronica', '2021-04-14',  7900.00, 'baja',          'Reemplazada por un modelo nuevo'),
    (70,  'INV-0070', 'tablet',      'Samsung',  'Galaxy Tab A8',        'SMTA8-R9N070',     'electronica', '2023-09-11',  5200.00, 'operativo',     NULL),

    -- Laboratorio de Multimedia (71-85)
    (71,  'INV-0071', 'todo_en_uno', 'Apple',    'iMac 24 M1',           'APIMAC24-C02071',  'multimedia',  '2022-03-07', 32999.00, 'operativo',     NULL),
    (72,  'INV-0072', 'todo_en_uno', 'Apple',    'iMac 24 M1',           'APIMAC24-C02072',  'multimedia',  '2022-03-07', 32999.00, 'operativo',     NULL),
    (73,  'INV-0073', 'todo_en_uno', 'Apple',    'iMac 24 M1',           'APIMAC24-C02073',  'multimedia',  '2022-03-07', 32999.00, 'operativo',     NULL),
    (74,  'INV-0074', 'todo_en_uno', 'Apple',    'iMac 24 M1',           'APIMAC24-C02074',  'multimedia',  '2022-03-07', 32999.00, 'operativo',     NULL),
    (75,  'INV-0075', 'todo_en_uno', 'Apple',    'iMac 24 M1',           'APIMAC24-C02075',  'multimedia',  '2022-03-07', 32999.00, 'mantenimiento', 'Reinstalación de software de diseño'),
    (76,  'INV-0076', 'todo_en_uno', 'Apple',    'iMac 24 M1',           'APIMAC24-C02076',  'multimedia',  '2022-03-07', 32999.00, 'operativo',     NULL),
    (77,  'INV-0077', 'todo_en_uno', 'Apple',    'iMac 24 M1',           'APIMAC24-C02077',  'multimedia',  '2022-03-07', 32999.00, 'operativo',     NULL),
    (78,  'INV-0078', 'todo_en_uno', 'Apple',    'iMac 24 M1',           'APIMAC24-C02078',  'multimedia',  '2022-03-07', 32999.00, 'operativo',     NULL),
    (79,  'INV-0079', 'laptop',      'Apple',    'MacBook Air M2',       'APMBA-M2F079',     'multimedia',  '2023-07-17', 24999.00, 'operativo',     NULL),
    (80,  'INV-0080', 'laptop',      'Apple',    'MacBook Air M2',       'APMBA-M2F080',     'multimedia',  '2023-07-17', 24999.00, 'operativo',     NULL),
    (81,  'INV-0081', 'tablet',      'Wacom',    'Intuos Pro M',         'WCPTH660-8HA081',  'multimedia',  '2022-03-07',  7500.00, 'operativo',     'Tableta digitalizadora'),
    (82,  'INV-0082', 'tablet',      'Wacom',    'Intuos Pro M',         'WCPTH660-8HA082',  'multimedia',  '2022-03-07',  7500.00, 'operativo',     'Tableta digitalizadora'),
    (83,  'INV-0083', 'tablet',      'Wacom',    'Intuos Pro M',         'WCPTH660-8HA083',  'multimedia',  '2022-03-07',  7500.00, 'danado',        'Cable USB dañado'),
    (84,  'INV-0084', 'proyector',   'BenQ',     'TH575',                'BQTH575-PDD084',   'multimedia',  '2023-07-17', 13200.00, 'operativo',     NULL),
    (85,  'INV-0085', 'impresora',   'Epson',    'EcoTank L8050',        'EPL8050-X8F085',   'multimedia',  '2023-07-17',  8900.00, 'operativo',     'Impresión fotográfica'),

    -- Laboratorio de Sistemas Embebidos (86-100)
    (86,  'INV-0086', 'escritorio',  'HP',       'ProDesk 400 G9',       'HP400G9-MXL4086',  'embebidos',   '2024-01-22', 18200.00, 'operativo',     NULL),
    (87,  'INV-0087', 'escritorio',  'HP',       'ProDesk 400 G9',       'HP400G9-MXL4087',  'embebidos',   '2024-01-22', 18200.00, 'operativo',     NULL),
    (88,  'INV-0088', 'escritorio',  'HP',       'ProDesk 400 G9',       'HP400G9-MXL4088',  'embebidos',   '2024-01-22', 18200.00, 'operativo',     NULL),
    (89,  'INV-0089', 'escritorio',  'HP',       'ProDesk 400 G9',       'HP400G9-MXL4089',  'embebidos',   '2024-01-22', 18200.00, 'operativo',     NULL),
    (90,  'INV-0090', 'escritorio',  'HP',       'ProDesk 400 G9',       'HP400G9-MXL4090',  'embebidos',   '2024-01-22', 18200.00, 'mantenimiento', 'Limpieza programada'),
    (91,  'INV-0091', 'escritorio',  'HP',       'ProDesk 400 G9',       'HP400G9-MXL4091',  'embebidos',   '2024-01-22', 18200.00, 'operativo',     NULL),
    (92,  'INV-0092', 'escritorio',  'HP',       'ProDesk 400 G9',       'HP400G9-MXL4092',  'embebidos',   '2024-01-22', 18200.00, 'operativo',     NULL),
    (93,  'INV-0093', 'escritorio',  'HP',       'ProDesk 400 G9',       'HP400G9-MXL4093',  'embebidos',   '2024-01-22', 18200.00, 'operativo',     NULL),
    (94,  'INV-0094', 'monitor',     'HP',       'P24 G5',               'HPP24G5-CN4094',   'embebidos',   '2024-01-22',  3800.00, 'operativo',     NULL),
    (95,  'INV-0095', 'monitor',     'HP',       'P24 G5',               'HPP24G5-CN4095',   'embebidos',   '2024-01-22',  3800.00, 'operativo',     NULL),
    (96,  'INV-0096', 'monitor',     'HP',       'P24 G5',               'HPP24G5-CN4096',   'embebidos',   '2024-01-22',  3800.00, 'operativo',     NULL),
    (97,  'INV-0097', 'monitor',     'HP',       'P24 G5',               'HPP24G5-CN4097',   'embebidos',   '2024-01-22',  3800.00, 'operativo',     NULL),
    (98,  'INV-0098', 'laptop',      'Lenovo',   'ThinkPad E14 Gen 5',   'LNE14G5-PF4098',   'embebidos',   '2024-08-05', 22400.00, 'operativo',     NULL),
    (99,  'INV-0099', 'tablet',      'Apple',    'iPad 9',               'APIPAD9-DMP099',   'embebidos',   '2022-10-03',  7999.00, 'operativo',     NULL),
    (100, 'INV-0100', 'escritorio',  'Dell',     'OptiPlex 3020',        'DL3020-MX0100',    'embebidos',   '2017-02-20', 11200.00, 'baja',          'Equipo obsoleto, pendiente de desincorporación');

-- ---------------------------------------------------------------------
--  Datos de ejemplo: 80 mantenimientos
--  (id_equipo, num_mantenimiento) identifica a cada mantenimiento.
-- ---------------------------------------------------------------------
INSERT INTO mantenimientos
    (id_equipo, num_mantenimiento, fecha, tipo, descripcion, tecnico, costo)
VALUES
    (1,   1, '2022-07-11', 'preventivo', 'Limpieza interna y cambio de pasta térmica',               'Laura Méndez',    350.00),
    (1,   2, '2023-07-10', 'preventivo', 'Limpieza interna y actualización de BIOS',                 'Laura Méndez',    350.00),
    (2,   1, '2022-07-11', 'preventivo', 'Limpieza interna y cambio de pasta térmica',               'Laura Méndez',    350.00),
    (4,   1, '2023-01-23', 'correctivo', 'Reemplazo del ventilador del procesador',                  'Carlos Ramírez',  480.00),
    (4,   2, '2025-03-04', 'correctivo', 'Diagnóstico de ruido en el ventilador del gabinete',       'Carlos Ramírez',    0.00),
    (8,   1, '2024-09-18', 'correctivo', 'Diagnóstico de fuente de poder; se solicita refacción',    'Carlos Ramírez',  250.00),
    (11,  1, '2023-02-06', 'preventivo', 'Calibración de color y limpieza del panel',                'Ana Torres',      150.00),
    (14,  1, '2024-05-13', 'correctivo', 'Evaluación de pantalla estrellada; no reparable',          'Ana Torres',        0.00),
    (16,  1, '2021-08-02', 'preventivo', 'Limpieza del filtro de aire',                              'Jorge Navarro',   200.00),
    (16,  2, '2023-08-07', 'correctivo', 'Reemplazo de lámpara',                                     'Jorge Navarro',  2350.00),
    (17,  1, '2022-02-14', 'preventivo', 'Limpieza de rodillos y actualización de firmware',         'Sofía Gutiérrez', 300.00),
    (17,  2, '2024-02-12', 'correctivo', 'Reemplazo de la unidad de fusión',                         'Sofía Gutiérrez',1850.00),
    (20,  1, '2023-03-20', 'preventivo', 'Limpieza y actualización del sistema operativo',           'Laura Méndez',    350.00),
    (21,  1, '2021-08-30', 'preventivo', 'Limpieza interna y revisión de cableado',                  'Laura Méndez',    300.00),
    (22,  1, '2021-08-30', 'preventivo', 'Limpieza interna y revisión de cableado',                  'Laura Méndez',    300.00),
    (25,  1, '2022-10-17', 'correctivo', 'Reemplazo de memoria RAM defectuosa',                      'Carlos Ramírez',  890.00),
    (25,  2, '2025-02-24', 'correctivo', 'Falla intermitente de arranque; en diagnóstico',           'Carlos Ramírez',    0.00),
    (30,  1, '2024-11-05', 'correctivo', 'Respaldo de información y diagnóstico del disco duro',     'Carlos Ramírez',  400.00),
    (34,  1, '2023-09-25', 'correctivo', 'Revisión de líneas en pantalla; se recomienda baja',       'Ana Torres',        0.00),
    (36,  1, '2020-01-20', 'preventivo', 'Limpieza de filtro y lente',                               'Jorge Navarro',   200.00),
    (36,  2, '2022-01-17', 'correctivo', 'Reemplazo de lámpara',                                     'Jorge Navarro',  2100.00),
    (36,  3, '2025-04-07', 'correctivo', 'Diagnóstico de baja luminosidad',                          'Jorge Navarro',     0.00),
    (37,  1, '2023-05-15', 'preventivo', 'Limpieza de cabezales',                                    'Sofía Gutiérrez', 250.00),
    (39,  1, '2020-06-22', 'preventivo', 'Revisión de discos RAID y limpieza',                       'Jorge Navarro',   600.00),
    (39,  2, '2021-06-21', 'preventivo', 'Actualización de firmware y revisión del arreglo RAID',    'Jorge Navarro',   600.00),
    (39,  3, '2023-01-09', 'correctivo', 'Reemplazo de disco duro en arreglo RAID 5',                'Jorge Navarro',  3200.00),
    (41,  1, '2019-03-11', 'preventivo', 'Respaldo de configuración y actualización de IOS',         'Jorge Navarro',     0.00),
    (44,  1, '2024-08-26', 'correctivo', 'Diagnóstico del puerto 12 sin enlace',                     'Jorge Navarro',     0.00),
    (45,  1, '2019-03-11', 'preventivo', 'Actualización de IOS XE y respaldo de configuración',      'Jorge Navarro',     0.00),
    (45,  2, '2022-03-14', 'preventivo', 'Limpieza de ventiladores y revisión de la fuente',         'Jorge Navarro',   300.00),
    (49,  1, '2021-10-18', 'preventivo', 'Actualización de firmware iLO y limpieza',                 'Jorge Navarro',   500.00),
    (49,  2, '2023-10-16', 'correctivo', 'Reemplazo de la fuente de poder',                          'Jorge Navarro',  2800.00),
    (51,  1, '2025-05-19', 'correctivo', 'Diagnóstico de batería; se solicita reemplazo',            'Carlos Ramírez',  150.00),
    (52,  1, '2022-07-04', 'preventivo', 'Limpieza interna',                                         'Laura Méndez',    300.00),
    (56,  1, '2022-07-04', 'preventivo', 'Limpieza interna',                                         'Laura Méndez',    300.00),
    (60,  1, '2023-07-03', 'preventivo', 'Limpieza interna',                                         'Laura Méndez',    300.00),
    (60,  2, '2025-06-02', 'preventivo', 'Ampliación de memoria RAM a 16 GB',                        'Carlos Ramírez', 1100.00),
    (66,  1, '2024-10-14', 'correctivo', 'Diagnóstico de parpadeo; posible falla de retroiluminación','Ana Torres',        0.00),
    (69,  1, '2023-04-17', 'correctivo', 'Atasco recurrente de papel; se recomienda reemplazo',      'Sofía Gutiérrez', 450.00),
    (71,  1, '2023-03-06', 'preventivo', 'Actualización de macOS y limpieza de pantalla',            'Ana Torres',      250.00),
    (72,  1, '2023-03-06', 'preventivo', 'Actualización de macOS y limpieza de pantalla',            'Ana Torres',      250.00),
    (75,  1, '2024-03-04', 'correctivo', 'Restauración del sistema por fallas de software',          'Ana Torres',        0.00),
    (75,  2, '2025-08-11', 'preventivo', 'Reinstalación de la suite de diseño',                      'Ana Torres',        0.00),
    (81,  1, '2023-03-13', 'preventivo', 'Actualización de controladores y limpieza',                'Ana Torres',      100.00),
    (83,  1, '2024-06-10', 'correctivo', 'Revisión de cable USB dañado',                             'Ana Torres',      350.00),
    (84,  1, '2024-07-15', 'preventivo', 'Limpieza del filtro de aire',                              'Jorge Navarro',   200.00),
    (86,  1, '2025-01-20', 'preventivo', 'Limpieza interna y actualización de BIOS',                 'Laura Méndez',    350.00),
    (90,  1, '2025-07-21', 'preventivo', 'Limpieza programada',                                      'Laura Méndez',    350.00),
    (98,  1, '2025-09-08', 'preventivo', 'Actualización de BIOS y controladores',                    'Carlos Ramírez',    0.00),
    (100, 1, '2019-05-27', 'correctivo', 'Reemplazo de disco duro por SSD',                          'Carlos Ramírez',  950.00);


-- Ampliación (iteración 3): 20 equipos más para tener margen sobre el mínimo de 100
INSERT INTO equipos
    (id_equipo, num_inventario, tipo, marca, modelo, num_serie, laboratorio, fecha_adquisicion, costo, estado, observaciones)
VALUES
    (101, 'INV-0101', 'laptop', 'HP', 'ProBook 450 G10', 'HPPB450-1791101', 'computo1', '2020-07-21', 18550.00, 'operativo', NULL),
    (102, 'INV-0102', 'escritorio', 'Lenovo', 'ThinkCentre M70q', 'LNM70Q-1950102', 'computo2', '2019-06-19', 19400.00, 'danado', NULL),
    (103, 'INV-0103', 'todo_en_uno', 'HP', 'ProOne 440 G9', 'HPP440-2144103', 'electronica', '2019-07-14', 15700.00, 'operativo', NULL),
    (104, 'INV-0104', 'monitor', 'Samsung', 'S24R350', 'SMS24R-3028104', 'embebidos', '2022-01-27', 2700.00, 'operativo', NULL),
    (105, 'INV-0105', 'impresora', 'Epson', 'EcoTank L3250', 'EPL3250-7499105', 'multimedia', '2023-01-19', 5700.00, 'operativo', NULL),
    (106, 'INV-0106', 'proyector', 'BenQ', 'MS560', 'BQMS560-3181106', 'redes', '2019-09-28', 13850.00, 'operativo', NULL),
    (107, 'INV-0107', 'switch', 'Cisco', 'Catalyst 1000-24T', 'CSC1000-6054107', 'computo1', '2023-02-19', 5500.00, 'danado', NULL),
    (108, 'INV-0108', 'router', 'MikroTik', 'hEX RB750Gr3', 'MKRB750-4078108', 'computo2', '2020-02-19', 3150.00, 'operativo', NULL),
    (109, 'INV-0109', 'tablet', 'Samsung', 'Galaxy Tab A9', 'SMTA9-1976109', 'electronica', '2024-02-19', 4850.00, 'operativo', NULL),
    (110, 'INV-0110', 'servidor', 'Dell', 'PowerEdge T150', 'DLT150-6146110', 'embebidos', '2023-07-25', 44950.00, 'mantenimiento', NULL),
    (111, 'INV-0111', 'escritorio', 'Acer', 'Veriton X2690G', 'ACX2690-5070111', 'multimedia', '2022-06-10', 17250.00, 'operativo', NULL),
    (112, 'INV-0112', 'laptop', 'Lenovo', 'IdeaPad Slim 3', 'LNIPS3-5919112', 'redes', '2020-02-19', 22700.00, 'danado', NULL),
    (113, 'INV-0113', 'monitor', 'LG', '24MK430H', 'LG24MK-5717113', 'computo1', '2021-12-15', 3500.00, 'operativo', NULL),
    (114, 'INV-0114', 'escritorio', 'HP', 'EliteDesk 800 G6', 'HPED800-6604114', 'computo2', '2022-03-25', 13050.00, 'operativo', NULL),
    (115, 'INV-0115', 'laptop', 'Dell', 'Vostro 3520', 'DLV3520-2271115', 'electronica', '2022-01-22', 25250.00, 'danado', NULL),
    (116, 'INV-0116', 'todo_en_uno', 'Lenovo', 'IdeaCentre AIO 3', 'LNAIO3-6737116', 'embebidos', '2025-06-11', 18600.00, 'mantenimiento', NULL),
    (117, 'INV-0117', 'impresora', 'Brother', 'HL-L2350DW', 'BRL2350-2533117', 'multimedia', '2022-02-27', 5550.00, 'operativo', NULL),
    (118, 'INV-0118', 'switch', 'TP-Link', 'TL-SG1024D', 'TPSG1024-6072118', 'redes', '2024-02-02', 5850.00, 'mantenimiento', NULL),
    (119, 'INV-0119', 'escritorio', 'Lenovo', 'ThinkCentre M90s', 'LNM90S-1369119', 'computo1', '2022-11-12', 14550.00, 'mantenimiento', NULL),
    (120, 'INV-0120', 'laptop', 'Acer', 'Aspire 5 A515', 'ACA515-1965120', 'computo2', '2023-02-16', 18900.00, 'operativo', NULL);

-- Ampliación (iteración 3): 30 mantenimientos más (equipos 101-115, dos cada uno)
INSERT INTO mantenimientos
    (id_equipo, num_mantenimiento, fecha, tipo, descripcion, tecnico, costo)
VALUES
    (101, 1, '2024-03-24', 'correctivo', 'Sustitución de fuente de alimentación', 'Laura Méndez', 800.00),
    (101, 2, '2025-08-13', 'preventivo', 'Revisión de puertos y reorganización de cableado', 'Sofía Gutiérrez', 1610.00),
    (102, 1, '2024-12-14', 'correctivo', 'Sustitución de fuente de alimentación', 'Carlos Ramírez', 1280.00),
    (102, 2, '2025-02-06', 'preventivo', 'Limpieza interna y revisión general', 'Jorge Navarro', 1240.00),
    (103, 1, '2024-05-10', 'preventivo', 'Revisión de puertos y reorganización de cableado', 'Sofía Gutiérrez', 0.00),
    (103, 2, '2025-10-19', 'correctivo', 'Reinstalación de sistema por falla de arranque', 'Sofía Gutiérrez', 360.00),
    (104, 1, '2024-08-28', 'preventivo', 'Respaldo de configuración y actualización de firmware', 'Jorge Navarro', 1590.00),
    (104, 2, '2025-07-13', 'correctivo', 'Cambio de puerto RJ45 dañado', 'Jorge Navarro', 0.00),
    (105, 1, '2024-04-03', 'preventivo', 'Limpieza interna y revisión general', 'Ana Torres', 880.00),
    (105, 2, '2025-02-01', 'preventivo', 'Limpieza de cabezales y prueba de impresión', 'Sofía Gutiérrez', 1040.00),
    (106, 1, '2024-02-28', 'preventivo', 'Calibración de imagen y limpieza de lente', 'Ana Torres', 770.00),
    (106, 2, '2025-10-12', 'correctivo', 'Sustitución de fuente de alimentación', 'Jorge Navarro', 340.00),
    (107, 1, '2024-08-10', 'correctivo', 'Reemplazo de disco duro por SSD', 'Miguel Ángel Ruiz', 0.00),
    (107, 2, '2025-12-09', 'correctivo', 'Reinstalación de sistema por falla de arranque', 'Laura Méndez', 1290.00),
    (108, 1, '2024-09-12', 'preventivo', 'Respaldo de configuración y actualización de firmware', 'Laura Méndez', 0.00),
    (108, 2, '2025-11-28', 'correctivo', 'Reemplazo de teclado con teclas dañadas', 'Sofía Gutiérrez', 0.00),
    (109, 1, '2024-03-12', 'correctivo', 'Reinstalación de sistema por falla de arranque', 'Ana Torres', 1030.00),
    (109, 2, '2025-10-26', 'preventivo', 'Actualización de sistema operativo y controladores', 'Carlos Ramírez', 1400.00),
    (110, 1, '2024-12-26', 'correctivo', 'Reemplazo de teclado con teclas dañadas', 'Miguel Ángel Ruiz', 1000.00),
    (110, 2, '2025-01-26', 'preventivo', 'Calibración de imagen y limpieza de lente', 'Sofía Gutiérrez', 580.00),
    (111, 1, '2024-08-26', 'correctivo', 'Reemplazo de teclado con teclas dañadas', 'Laura Méndez', 1780.00),
    (111, 2, '2025-02-08', 'preventivo', 'Revisión de puertos y reorganización de cableado', 'Sofía Gutiérrez', 710.00),
    (112, 1, '2024-08-21', 'preventivo', 'Calibración de imagen y limpieza de lente', 'Laura Méndez', 1210.00),
    (112, 2, '2025-12-25', 'correctivo', 'Sustitución de fuente de alimentación', 'Miguel Ángel Ruiz', 1620.00),
    (113, 1, '2024-02-26', 'correctivo', 'Sustitución de fuente de alimentación', 'Jorge Navarro', 1340.00),
    (113, 2, '2025-12-06', 'preventivo', 'Actualización de sistema operativo y controladores', 'Sofía Gutiérrez', 360.00),
    (114, 1, '2024-11-05', 'correctivo', 'Sustitución de fuente de alimentación', 'Miguel Ángel Ruiz', 1130.00),
    (114, 2, '2025-03-18', 'correctivo', 'Cambio de puerto RJ45 dañado', 'Miguel Ángel Ruiz', 190.00),
    (115, 1, '2024-09-24', 'preventivo', 'Actualización de sistema operativo y controladores', 'Carlos Ramírez', 870.00),
    (115, 2, '2025-05-07', 'preventivo', 'Respaldo de configuración y actualización de firmware', 'Ana Torres', 550.00);

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
--  (Opcional, recomendado) Usuario de MySQL con privilegios mínimos.
--  Descomenta, cambia la contraseña y actualiza config/config.php.
-- ---------------------------------------------------------------------
-- CREATE USER 'inventario_app'@'localhost' IDENTIFIED BY 'Cambia-Esta-Contrasena-2025';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON inventario_labs.* TO 'inventario_app'@'localhost';
-- FLUSH PRIVILEGES;

-- ---------------------------------------------------------------------
--  Consulta de ejemplo con JOIN (la misma que muestra la aplicación)
-- ---------------------------------------------------------------------
-- SELECT e.num_inventario, e.tipo, e.marca, e.modelo, e.laboratorio,
--        m.num_mantenimiento, m.fecha, m.tipo AS tipo_mantenimiento,
--        m.descripcion, m.tecnico, m.costo
-- FROM mantenimientos AS m
-- INNER JOIN equipos AS e ON e.id_equipo = m.id_equipo
-- ORDER BY m.fecha DESC;
