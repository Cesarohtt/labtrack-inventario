# LabInventory · Inventario de equipos de cómputo

Reto **"Del prompt a una aplicación web funcional"**. Es una aplicación web CRUD generada con IA (Claude) a partir de un prompt maestro iterado. Administra los equipos de cómputo de los laboratorios de una universidad ficticia y el historial de mantenimientos de cada equipo.

**Autor:** César Octavio Hurtado Torres · Ingeniería en Computación, CUAltos (UdeG)

## Tecnologías
HTML5 · CSS3 · Bootstrap 5.3 · Bootstrap Icons · PHP 8 (PDO) · JavaScript · MySQL/MariaDB · Apache (XAMPP)

## Funcionalidades
- **CRUD de equipos:** crear, consultar, ver detalle, editar y eliminar con modal de confirmación.
- **Formulario de 10 campos:** inventario, tipo, estado, marca, modelo, serie, laboratorio, fecha, costo y observaciones.
- **Búsqueda, filtros y paginación:** búsqueda por texto; filtros por tipo, laboratorio y estado; paginación de 10, 25 o 50 registros que conserva búsqueda y filtros.
- **Validación en el cliente y en el servidor:** HTML5 + JS en el navegador y PHP en el servidor.
- **Mensajes:** éxito, error y advertencia.
- **Vista "Mantenimientos":** muestra el resultado de un `INNER JOIN` entre equipos y mantenimientos, además de un resumen con `LEFT JOIN + GROUP BY`.
- **Tema y idioma:** tema claro/oscuro e idioma español/inglés. Ambos se aplican a toda la interfaz y se conservan al navegar.
- **Seguridad:**
  - consultas preparadas con PDO (contra inyección SQL)
  - salida escapada con `htmlspecialchars` (contra XSS)
  - token CSRF en todos los formularios POST
  - `.htaccess` que bloquean `config/`, `includes/`, `lang/` y `database/`
  - cabeceras de seguridad y SRI en el CDN

## Base de datos
- `equipos`: entidad fuerte, **120 registros**.
- `mantenimientos`: entidad débil, **80 registros**. Su relación con `equipos` es **identificadora**:
  `PRIMARY KEY (id_equipo, num_mantenimiento)` + `FOREIGN KEY (id_equipo) REFERENCES equipos ON DELETE CASCADE ON UPDATE CASCADE`.

```mermaid
erDiagram
    EQUIPOS ||--o{ MANTENIMIENTOS : "recibe (identificadora)"
    EQUIPOS {
        INT id_equipo PK
        VARCHAR num_inventario UK
        ENUM tipo
        VARCHAR marca
        VARCHAR modelo
        VARCHAR num_serie UK
        VARCHAR laboratorio
        DATE fecha_adquisicion
        DECIMAL costo
        ENUM estado
        VARCHAR observaciones
    }
    MANTENIMIENTOS {
        INT id_equipo PK, FK
        SMALLINT num_mantenimiento PK
        DATE fecha
        ENUM tipo
        VARCHAR descripcion
        VARCHAR tecnico
        DECIMAL costo
    }
```

El diagrama en notación de Chen está en [`docs/03-diagrama-er/`](docs/03-diagrama-er/).

## Instalación (XAMPP en Windows)
1. Instala XAMPP con PHP 8 o superior. Inicia **Apache** y **MySQL** desde el panel.
2. Copia el contenido de la carpeta `app/` a `C:\xampp\htdocs\labinventory\`.
3. Crea la configuración: copia `config/config.example.php` como `config/config.php`. Si tu MySQL tiene contraseña, cámbiala ahí; con XAMPP por defecto el usuario es `root` sin contraseña.
4. Abre `http://localhost/phpmyadmin` → **Importar** → elige `app/database/inventario_labs.sql` → **Importar**. Esto crea la base `inventario_labs` con todos los registros.
5. Entra a `http://localhost/labinventory/`.

> Bootstrap y los íconos se cargan desde el CDN de jsDelivr, así que se necesita conexión a internet.

## Estructura del repositorio
```
app/                      Código de la aplicación (lo que se copia a htdocs)
  config/                 config.example.php (config.php no se sube)
  includes/               Conexión, funciones, CSRF, validación, vistas parciales
  lang/                   es.php y en.php (todos los textos de la interfaz)
  assets/                 CSS, JS (tema, validación, modales) e íconos
  database/               inventario_labs.sql
  index.php crear.php editar.php ver.php eliminar.php mantenimientos.php
docs/
  01-prompt-maestro/      v1-inicial.md, v2.md, v3-final.md
  02-bitacora-ia.md       Herramienta, resultados, errores y mejoras por iteración
  03-diagrama-er/         Diagrama E-R (PNG y SVG)
  04-evidencias/          Capturas y resultados de las pruebas
iteraciones/v1/           Código tal como lo generó la IA en la iteración 1, con sus pruebas
CHANGELOG.md              Historial de cambios
```

## Pruebas
Las pruebas automáticas se hicieron con Playwright sobre Apache, PHP 8.3 y MariaDB 10.11. Los resultados están en [`docs/04-evidencias/resultados-pruebas.txt`](docs/04-evidencias/resultados-pruebas.txt).

Pasan **16 de 17**. La única marcada como falla corresponde a descripciones de mantenimientos en español con la interfaz en inglés: son datos de la base, no textos de la interfaz.
