# Iteración 1 — hallazgos

Herramienta: Claude Opus 5.5 (sesión nueva sin contexto). Duración de la generación: ~21.5 min, 29 archivos (~3 000 líneas).
Prueba: Apache 2.4 + PHP 8.3 + MariaDB 10.11, script importado sin errores; 17 pruebas automáticas (Playwright).

## Resultado de las pruebas automáticas: 16/17
- Única "falla": descripciones de mantenimientos en español con la interfaz en inglés -> son datos de la BD, no textos de la interfaz (aceptable).

## Errores y omisiones encontrados (revisión manual contra el enunciado)
1. Credenciales dentro de la carpeta pública: config/config.php vive en la raíz web y solo lo protege un .htaccess (depende de AllowOverride). No hay config.example.php ni .gitignore: al subir a GitHub se publicaría la configuración.
2. Datos justo en el mínimo: exactamente 100 equipos y 50 mantenimientos. Si en la demostración se elimina un equipo, la entidad fuerte baja a 99 y deja de cumplir.
3. Datos poco variados: equipos generados en lotes idénticos (los 10 primeros: mismo modelo, fecha y costo). 34 modelos, 33 costos y 24 fechas distintos en 100 registros.
4. Laboratorio guardado como texto (VARCHAR con códigos y catálogo fijo en PHP): no hay tabla de laboratorios ni integridad referencial para ese dato.
5. La entidad débil solo se consulta: no se pueden registrar ni eliminar mantenimientos desde la app (la propia IA lo advierte).
6. A 1366 px la columna "Acciones" queda fuera de la vista; hay que desplazar la tabla horizontalmente (scrollWidth 1221 > 1114).
7. Identidad visual genérica: azul por defecto de Bootstrap; nombre "LabInventory" elegido por la IA.
8. El prompt no pedía formato de entrega ni criterios de aceptación: la IA decidió estructura, nombre y alcance por su cuenta.
9. Mantenimientos con solo dos tipos (preventivo/correctivo).

## Lo que sí resolvió sin pedirlo explícitamente
PK compuesta (id_equipo, num_mantenimiento) con ON DELETE CASCADE, PDO preparado, escape XSS, token CSRF, validación cliente/servidor, tema persistente (localStorage), idioma persistente (sesión + cookie, archivos lang), modal de confirmación, SRI en CDN, cabeceras de seguridad.
