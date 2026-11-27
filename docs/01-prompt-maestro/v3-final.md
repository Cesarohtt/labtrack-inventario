# Prompt maestro v3 (versión final, de corrección)

> Se aplicó sobre el código generado en la iteración 1 (la generación de la v2 no terminó dentro del tiempo de entrega; ver la bitácora).

**Rol:** Actúa como el mismo desarrollador web senior en PHP 8, MySQL y Bootstrap 5 que generó la aplicación LabInventory.

**Contexto:** La aplicación generada (carpeta `app/`) ya pasa 16 de 17 pruebas funcionales y de seguridad. La revisión contra el enunciado del reto encontró los problemas siguientes.

**Objetivo:** Corregirlos sin romper nada de lo que ya funciona.

**Correcciones que debes aplicar:**
1. **Datos:** la base tiene exactamente 100 equipos y 50 mantenimientos. Si se borra uno durante la demostración, queda por debajo del mínimo. Agrega 20 equipos (ids 101–120) y 30 mantenimientos (dos por equipo para los equipos 101–115). Todo con INSERT explícitos y datos variados: marcas, modelos, fechas entre 2019 y 2025, costos según el tipo, estados y laboratorios distintos entre registros consecutivos. Respeta la llave compuesta `(id_equipo, num_mantenimiento)`.
2. **Interfaz:** a 1366 px la columna "Acciones" del listado queda fuera de la vista. Muestra "No. de serie" y "Fecha de adquisición" solo a partir de 1400 px (`d-xxl-table-cell`) para que la tabla entre completa sin desplazamiento horizontal.
3. **Credenciales:** no se debe subir `config/config.php` al repositorio. Crea `config/config.example.php` con los mismos valores de ejemplo, excluye `config.php` en `.gitignore` y explica en el README que hay que copiar el archivo de ejemplo. Mantén los `.htaccess` que bloquean `config/`, `includes/`, `lang/` y `database/`.

**Restricciones:** no cambies nombres de tablas, columnas, rutas ni claves de traducción. Sigue usando consultas preparadas, escape de salida y token CSRF.

**Formato de entrega:** los archivos modificados completos y el script SQL completo.

**Criterios de aceptación:**
- El script se importa sin errores y deja 120 equipos y 80 mantenimientos.
- `scrollWidth == clientWidth` en la tabla del listado a 1366 px.
- `git status` no muestra `app/config/config.php`.
- Las 17 pruebas automáticas siguen igual o mejor.
