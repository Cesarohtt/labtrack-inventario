# LabInventory: inventario de equipos de cómputo de laboratorios

Aplicación web CRUD en PHP 8 + MySQL + Bootstrap 5 para administrar los equipos de cómputo de los laboratorios de una universidad. Corre en Apache (XAMPP).

## Funciones

- **CRUD de equipos**: registrar, consultar el detalle, editar y eliminar (con confirmación en un modal).
- **Búsqueda, filtros y paginación**: texto libre (inventario, marca, modelo, serie), filtros por tipo, laboratorio y estado, columnas ordenables y 10/25/50 resultados por página.
- **Formulario de 10 campos**: no. de inventario, tipo, marca, modelo, no. de serie, laboratorio, fecha de adquisición, costo, estado y observaciones. Se valida en el navegador y otra vez en el servidor.
- **Mensajes de éxito y de error**: alertas de Bootstrap con íconos; los errores aparecen debajo de cada campo.
- **Mantenimientos (entidad débil)**: página con un `INNER JOIN` entre `equipos` y `mantenimientos` (con filtros y paginación), un resumen por laboratorio con `LEFT JOIN + GROUP BY` y la consulta SQL a la vista. El detalle de cada equipo muestra su historial.
- **Interfaz**: diseño responsivo, barra de navegación, Bootstrap Icons, modo oscuro (se guarda en el navegador) y textos en español e inglés.

## Requisitos

- XAMPP con PHP 8.0 o superior y MySQL/MariaDB (cualquier versión actual de XAMPP sirve).
- Conexión a internet: Bootstrap y Bootstrap Icons se cargan desde el CDN jsDelivr.

## Instalación

1. Copia la carpeta `inventario-labs` en `C:\xampp\htdocs\` (en Linux: `/opt/lampp/htdocs/`; en macOS: `/Applications/XAMPP/htdocs/`).
2. Abre el panel de XAMPP e inicia **Apache** y **MySQL**.
3. Entra a `http://localhost/phpmyadmin`, abre la pestaña **Importar**, elige `inventario-labs/database/inventario_labs.sql` y pulsa **Importar**. Se crea la base `inventario_labs` con 100 equipos y 50 mantenimientos.
   - Por consola: `mysql -u root < database/inventario_labs.sql`
4. Si tu MySQL tiene contraseña o usas otro usuario, edita `config/config.php`.
5. Abre `http://localhost/inventario-labs/`.

> El script **borra y vuelve a crear** la base `inventario_labs`. Puedes reimportarlo para restaurar los datos de ejemplo.

## Estructura

```
inventario-labs/
├── index.php              Listado: búsqueda, filtros, orden y paginación
├── crear.php              Alta de equipo
├── editar.php             Edición de equipo
├── ver.php                Detalle + historial de mantenimientos
├── eliminar.php           Borrado (solo POST + CSRF)
├── mantenimientos.php     Consulta JOIN equipos-mantenimientos
├── .htaccess              Sin listado de carpetas; bloquea .sql/.md
├── config/config.php      Conexión a BD y opciones
├── includes/
│   ├── init.php           Arranque: sesión, cabeceras, idioma, errores
│   ├── db.php             Conexión PDO
│   ├── functions.php      Seguridad, i18n, formato y componentes
│   ├── catalogs.php       Tipos, estados y laboratorios (listas blancas)
│   ├── equipos.php        Consultas y validación de equipos
│   ├── mantenimientos.php Consultas JOIN de mantenimientos
│   ├── header.php / footer.php / form_equipo.php
├── lang/es.php, lang/en.php
├── assets/css/styles.css, assets/js/theme.js, assets/js/app.js, assets/img/favicon.svg
└── database/inventario_labs.sql
```

## Modelo de datos

- `equipos` (entidad fuerte): PK `id_equipo`; `num_inventario` y `num_serie` son únicos.
- `mantenimientos` (entidad débil): PK compuesta `(id_equipo, num_mantenimiento)`, donde `num_mantenimiento` es la clave parcial. FK a `equipos` con `ON DELETE CASCADE`: al eliminar un equipo se eliminan sus mantenimientos.

## Seguridad implementada

| Riesgo | Medida |
|---|---|
| Inyección SQL | PDO con sentencias preparadas reales (`EMULATE_PREPARES = false`); `ORDER BY` con lista blanca de columnas |
| XSS | Toda salida pasa por `htmlspecialchars` (`e()`/`te()`); Content-Security-Policy sin scripts en línea |
| CSRF | Token por sesión en todos los formularios POST, verificado con `hash_equals` |
| Borrado accidental o malicioso | Eliminar solo por POST, con token y modal de confirmación |
| Datos inválidos | Validación en el servidor (formato, longitud, catálogos, fechas, importes, duplicados) además de la del navegador |
| Clickjacking / MIME sniffing | `X-Frame-Options`, `frame-ancestors 'none'`, `X-Content-Type-Options` |
| Fuga de información | Errores en el log, mensaje genérico al usuario (`debug = false`) |
| Acceso a archivos internos | `.htaccess` con `Require all denied` en `config/`, `includes/`, `lang/`, `database/` |
| Sesión | Cookie `HttpOnly`, `SameSite=Lax`, `Secure` con HTTPS y modo estricto |
| CDN alterado | Bootstrap con Subresource Integrity (SRI) |

**Pendiente para producción**: la aplicación **no tiene inicio de sesión**; cualquier persona que pueda abrirla puede modificar el inventario. Es adecuada para un entorno local (XAMPP). Antes de publicarla en una red agrega autenticación (tabla de usuarios con `password_hash()`), usa HTTPS y un usuario de MySQL con privilegios mínimos (al final del script SQL hay un ejemplo).

## Personalizar

- **Agregar un laboratorio**: añade el código en `LABORATORIOS` (`includes/catalogs.php`) y su traducción `lab.<código>` en `lang/es.php` y `lang/en.php`.
- **Agregar un idioma**: crea `lang/xx.php` con las mismas claves y agrega `'xx'` en `languages` de `config/config.php` y en el selector de `includes/header.php`.
- **Ver errores detallados mientras desarrollas**: `'debug' => true` en `config/config.php`.
