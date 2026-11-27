# Respuesta de la IA a la iteración 1

Mensaje final que devolvió la IA al terminar. Se omitieron el árbol de directorios (el código está en `codigo/`) y algunas líneas repetidas.

Listo. Te generé la aplicación completa **LabInventory** en la carpeta `inventario-labs/`, con 29 archivos.

**Qué incluye**
- **CRUD de equipos:** registrar, ver el detalle, editar y eliminar. Antes de eliminar aparece un modal de confirmación.
- **Búsqueda y listado:** búsqueda por texto (inventario, marca, modelo o serie), filtros por tipo, laboratorio y estado, columnas ordenables y paginación de 10, 25 o 50 por página.
- **Formulario de 10 campos:** los 9 que pediste más observaciones.
- **Validaciones en el navegador y otra vez en el servidor:**
  - formato y longitud de cada campo
  - que los valores pertenezcan a los catálogos
  - que la fecha no sea futura
  - costo con máximo 2 decimales
  - que el número de inventario y el de serie no se repitan
- **Mensajes:** alertas de éxito y de error con íconos. Los errores aparecen debajo de cada campo.
- **Base de datos:**
  - `equipos`
  - `mantenimientos` como entidad débil: clave primaria compuesta `(id_equipo, num_mantenimiento)` y llave foránea con `ON DELETE CASCADE`
  - 100 equipos y 50 mantenimientos de ejemplo
- **Página Mantenimientos:**
  - consulta `INNER JOIN` entre equipos y mantenimientos, con filtros por texto, tipo, laboratorio y rango de fechas, y paginación
  - resumen por laboratorio con `LEFT JOIN + GROUP BY`
  - botón para ver el SQL que se usa
- **Detalle del equipo:** muestra su historial de mantenimientos.
- **Interfaz:** diseño responsivo, barra de navegación, Bootstrap Icons, modo oscuro (se recuerda en el navegador) y selector español/inglés.

**Seguridad**
- **Inyección SQL:** PDO con sentencias preparadas y lista blanca de columnas para `ORDER BY`.
- **XSS:** toda la salida se escapa con `htmlspecialchars`, y hay una Content-Security-Policy sin scripts en línea.
- **CSRF:** token en todos los formularios. Eliminar solo funciona por POST.
- **Otras medidas:**
  - cabeceras contra clickjacking y MIME sniffing
  - cookie de sesión HttpOnly y SameSite
  - los errores van al log y el usuario solo ve un mensaje genérico
  - `.htaccess` que bloquea `config/`, `includes/`, `lang/` y `database/`
  - Bootstrap cargado con verificación de integridad (SRI)

**Cómo ejecutarla**
1. Copia la carpeta `inventario-labs` en `C:\xampp\htdocs\`.
2. En el panel de XAMPP inicia **Apache** y **MySQL**.
3. Abre `http://localhost/phpmyadmin`, entra a **Importar**, elige `database/inventario_labs.sql` y pulsa **Importar**.
4. Si tu MySQL tiene contraseña o usas otro usuario, cámbialo en `config/config.php`.
5. Entra a `http://localhost/inventario-labs/`.

**Para tomar en cuenta**
- **No tiene inicio de sesión.** Cualquiera que abra la página puede modificar el inventario.
- **Los mantenimientos solo se consultan.** No hay formulario para registrarlos desde la app, así que solo están los 50 de ejemplo.
- **No pude ejecutar el código aquí**, así que no está probado en un XAMPP real.
