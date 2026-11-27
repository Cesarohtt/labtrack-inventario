# Bitácora de uso de IA

**Herramienta:** Claude (Anthropic), modelo Claude Opus 5.5.

**Cómo se usó:** cada versión del prompt maestro se le dio a una instancia **nueva y sin contexto** de Claude, con la única instrucción de escribir los archivos en una carpeta. Después se probó el resultado en un servidor real: Apache 2.4, PHP 8.3 y MariaDB 10.11. Para las pruebas se usó una batería automática de 17 casos con Playwright (navegador Chromium) y además se hizo una revisión manual contra el enunciado.

| Versión | Archivo | Resultado |
|---|---|---|
| v1, inicial | `01-prompt-maestro/v1-inicial.md` | App completa (29 archivos). Pasa 16/17 pruebas, pero se encontraron 9 omisiones contra el enunciado. |
| v2, estructurada | `01-prompt-maestro/v2.md` | Prompt con los 10 elementos que pide el reto. La generación no terminó dentro del tiempo de entrega (más de 30 min sin producir archivos). |
| v3, final (corrección) | `01-prompt-maestro/v3-final.md` | Se aplicó sobre el código de v1. Corrige los datos, la tabla y las credenciales. Pasa 16/17 pruebas. |

---

## Iteración 1: prompt inicial

- **Prompt:** un solo párrafo con el rol, el tema, las tecnologías y los requisitos generales.
- **Resultado:** la IA tardó unos 21 minutos y generó 29 archivos (~3 000 líneas). El SQL se importó sin errores. Las pruebas están en `iteraciones/v1/`.

**Aciertos que no se pidieron explícitamente:**
- PK compuesta `(id_equipo, num_mantenimiento)` con `ON DELETE CASCADE`
- PDO preparado
- escape XSS
- token CSRF
- validación en el cliente y en el servidor
- tema e idioma persistentes
- modal de confirmación
- SRI en el CDN

**Errores y omisiones encontrados:**
1. `config/config.php` dentro de la raíz web, sin `config.example.php` ni `.gitignore`.
2. Datos justo en el mínimo (100/50): al borrar un equipo en la demostración ya no se cumple.
3. Datos poco variados: equipos en lotes idénticos de modelo, fecha y costo.
4. Laboratorio guardado como texto, sin tabla propia.
5. La entidad débil solo se consulta; no se pueden registrar mantenimientos.
6. A 1366 px la columna "Acciones" queda fuera de la vista.
7. Identidad visual genérica (azul por defecto de Bootstrap).
8. Sin formato de entrega ni criterios de aceptación: la IA decidió nombre, estructura y alcance por su cuenta.
9. Solo dos tipos de mantenimiento.

## Iteración 2: prompt estructurado

**Cambios respecto a v1:** se reescribió con los 10 elementos que pide el reto:
- rol
- contexto
- objetivo
- tecnologías
- requerimientos funcionales
- estructura de BD (3 tablas con tipos exactos, relación identificadora explícita, 120/80 registros variados)
- diseño (paleta propia, tabla sin desplazamiento a ≥ 1200 px)
- restricciones de seguridad (`public/` como raíz web, `.gitignore`, PRG)
- formato de entrega
- criterios de aceptación medibles

**Resultado:** la instancia de IA no produjo archivos en más de 30 minutos. El prompt es mucho más largo: pide 3 tablas, más de 200 INSERT y más pantallas. Por el plazo de entrega se decidió no esperar.

**Aprendizaje:** un prompt que pide todo de una vez aumenta mucho el tiempo de generación. Para la versión final conviene un prompt de **corrección** enfocado, que parta del código que ya funciona.

## Iteración 3: prompt de corrección (final)

**Cambios respecto a v2:** en lugar de regenerar todo, se enumeraron solo los defectos medidos en v1, cada uno con su criterio de aceptación verificable.

**Resultado:**
- 120 equipos y 80 mantenimientos.
- La tabla cabe completa a 1366 px (`scrollWidth` 1114 = `clientWidth` 1114; antes era 1221).
- Se agregó `config.example.php` y `config.php` queda fuera del repositorio.
- Las pruebas siguen pasando 16/17. La única "falla" son descripciones de mantenimientos en español con la interfaz en inglés, porque son datos de la base, no textos de la interfaz.

**Pendientes conocidos, que quedan como mejora futura:**
- tabla de laboratorios
- alta de mantenimientos desde la app
- paleta de colores propia
