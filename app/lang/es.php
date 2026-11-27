<?php
/**
 * Textos en español.
 * Los marcadores con dos puntos (:nombre) se reemplazan al traducir.
 */
declare(strict_types=1);

return [
    // General
    'app.tagline'               => 'Inventario de equipos de cómputo de laboratorios',
    'common.actions'            => 'Acciones',
    'common.view'               => 'Ver',
    'common.edit'               => 'Editar',
    'common.delete'             => 'Eliminar',
    'common.cancel'             => 'Cancelar',
    'common.close'              => 'Cerrar',
    'common.all'                => 'Todos',
    'common.breadcrumb'         => 'Ruta de navegación',

    // Navegación
    'nav.main'                  => 'Navegación principal',
    'nav.toggle'                => 'Mostrar u ocultar el menú',
    'nav.skip'                  => 'Saltar al contenido principal',
    'nav.equipos'               => 'Equipos',
    'nav.new'                   => 'Nuevo equipo',
    'nav.maintenance'           => 'Mantenimientos',
    'nav.language'              => 'Idioma',
    'theme.dark'                => 'Activar modo oscuro',
    'theme.light'               => 'Activar modo claro',

    // Pie de página
    'footer.text'               => 'Administración de laboratorios universitarios',
    'footer.built'              => 'Hecho con PHP, MySQL y Bootstrap 5',

    // Listado de equipos
    'equipos.title'             => 'Inventario de equipos',
    'equipos.subtitle'          => 'Consulta, busca y administra los equipos de cómputo de los laboratorios.',
    'stats.total'               => 'Equipos registrados',
    'stats.operativo'           => 'Operativos',
    'stats.mantenimiento'       => 'En mantenimiento',
    'stats.value'               => 'Valor del inventario (sin bajas)',
    'filter.search'             => 'Buscar',
    'filter.search_placeholder' => 'No. de inventario, marca, modelo o serie…',
    'filter.submit'             => 'Filtrar',
    'filter.clear'              => 'Limpiar filtros',
    'list.showing'              => 'Mostrando :from–:to de :total equipos',
    'list.per_page'             => 'Por página',
    'list.empty_title'          => 'No se encontraron equipos',
    'list.empty_text'           => 'Prueba con otros términos de búsqueda o limpia los filtros.',
    'pagination.label'          => 'Paginación de resultados',
    'pagination.previous'       => 'Anterior',
    'pagination.next'           => 'Siguiente',

    // Campos
    'field.num_inventario'      => 'No. de inventario',
    'field.tipo'                => 'Tipo',
    'field.marca'               => 'Marca',
    'field.modelo'              => 'Modelo',
    'field.marca_modelo'        => 'Marca / modelo',
    'field.num_serie'           => 'No. de serie',
    'field.laboratorio'         => 'Laboratorio',
    'field.fecha_adquisicion'   => 'Fecha de adquisición',
    'field.costo'               => 'Costo',
    'field.estado'              => 'Estado',
    'field.observaciones'       => 'Observaciones',
    'field.created_at'          => 'Registrado',
    'field.updated_at'          => 'Última modificación',
    'field.equipo'              => 'Equipo',

    // Formulario
    'form.create_title'         => 'Registrar nuevo equipo',
    'form.edit_title'           => 'Editar equipo :inventario',
    'form.save'                 => 'Guardar equipo',
    'form.update'               => 'Guardar cambios',
    'form.select_placeholder'   => 'Selecciona…',
    'form.required_note'        => 'Los campos marcados con * son obligatorios.',
    'form.optional'             => 'opcional',

    // Ayudas que se muestran cuando el navegador detecta un dato inválido
    'hint.num_inventario'       => 'De 3 a 20 caracteres: letras, números y guiones (ej. INV-0101).',
    'hint.tipo'                 => 'Selecciona el tipo de equipo.',
    'hint.marca'                => 'Escribe la marca (de 2 a 50 caracteres).',
    'hint.modelo'               => 'Escribe el modelo (máximo 80 caracteres).',
    'hint.num_serie'            => 'De 4 a 50 caracteres: letras, números y guiones.',
    'hint.laboratorio'          => 'Selecciona el laboratorio.',
    'hint.fecha_adquisicion'    => 'Indica una fecha válida entre 1990 y hoy.',
    'hint.costo'                => 'Indica un importe entre 0 y 9,999,999.99.',
    'hint.estado'               => 'Selecciona el estado del equipo.',
    'hint.observaciones'        => 'Máximo 500 caracteres.',

    // Validaciones del servidor
    'val.required'              => 'Este campo es obligatorio.',
    'val.length'                => 'Debe tener entre :min y :max caracteres.',
    'val.chars'                 => 'Contiene caracteres no permitidos.',
    'val.option'                => 'Selecciona una opción válida.',
    'val.max_length'            => 'Máximo :max caracteres.',
    'val.inventario_format'     => 'Formato inválido: usa de 3 a 20 letras, números o guiones (ej. INV-0101).',
    'val.inventario_duplicate'  => 'Ya existe un equipo con este número de inventario.',
    'val.serie_format'          => 'Formato inválido: usa de 4 a 50 letras, números o guiones.',
    'val.serie_duplicate'       => 'Ya existe un equipo con este número de serie.',
    'val.duplicate_generic'     => 'El número de inventario o de serie ya está registrado.',
    'val.date_invalid'          => 'Fecha inválida. Usa el formato AAAA-MM-DD.',
    'val.date_future'           => 'La fecha de adquisición no puede ser futura.',
    'val.date_min'              => 'La fecha no puede ser anterior al 01/01/1990.',
    'val.cost_format'           => 'Importe inválido: número positivo, con máximo 2 decimales y hasta 9,999,999.99.',

    // Mensajes de resultado
    'msg.created'               => 'El equipo :inventario se registró correctamente.',
    'msg.updated'               => 'Los cambios del equipo :inventario se guardaron correctamente.',
    'msg.deleted'               => 'El equipo :inventario se eliminó correctamente (junto con :count mantenimiento(s)).',
    'msg.not_found'             => 'El equipo solicitado no existe o ya fue eliminado.',
    'msg.csrf'                  => 'El formulario expiró o no es válido. Vuelve a intentarlo.',
    'msg.method'                => 'Acción no permitida.',
    'msg.form_errors_title'     => 'No se pudo guardar el equipo.',
    'msg.form_errors'           => 'Revisa los campos marcados en rojo.',

    // Detalle
    'detail.general'            => 'Datos generales',
    'detail.history'            => 'Historial de mantenimientos',
    'detail.no_history'         => 'Este equipo no tiene mantenimientos registrados.',
    'detail.total_cost'         => 'Costo total de mantenimiento',
    'detail.back'               => 'Volver al inventario',

    // Eliminación
    'delete.title'              => 'Eliminar equipo',
    'delete.question'           => '¿Seguro que deseas eliminar este equipo?',
    'delete.warning'            => 'También se eliminará su historial de mantenimientos. Esta acción no se puede deshacer.',
    'delete.confirm'            => 'Sí, eliminar',

    // Mantenimientos (consulta JOIN)
    'mant.title'                => 'Mantenimientos',
    'mant.subtitle'             => 'Consulta con INNER JOIN entre las tablas equipos y mantenimientos.',
    'mant.search_placeholder'   => 'Inventario, marca, modelo, descripción o técnico…',
    'mant.tipo'                 => 'Tipo de mantenimiento',
    'mant.from'                 => 'Desde',
    'mant.to'                   => 'Hasta',
    'mant.showing'              => 'Mostrando :from–:to de :total mantenimientos',
    'mant.total_cost'           => 'Costo total:',
    'mant.empty'                => 'No se encontraron mantenimientos con los filtros seleccionados.',
    'mant.num'                  => 'No.',
    'mant.fecha'                => 'Fecha',
    'mant.descripcion'          => 'Descripción',
    'mant.tecnico'              => 'Técnico',
    'mant.view_equipo'          => 'Ver equipo',
    'mant.summary_title'        => 'Resumen por laboratorio (LEFT JOIN + GROUP BY)',
    'mant.summary_equipos'      => 'Equipos',
    'mant.summary_mant'         => 'Mantenimientos',
    'mant.summary_cost'         => 'Costo total',
    'mant.sql_toggle'           => 'Ver consulta SQL',
    'mant.sql_title'            => 'Consulta SQL utilizada',
    'mant.sql_note'             => 'Los filtros se agregan a la cláusula WHERE con parámetros preparados (PDO), nunca concatenando el texto del usuario.',

    // Catálogos
    'tipo.escritorio'           => 'Escritorio',
    'tipo.laptop'               => 'Laptop',
    'tipo.todo_en_uno'          => 'Todo en uno',
    'tipo.servidor'             => 'Servidor',
    'tipo.monitor'              => 'Monitor',
    'tipo.impresora'            => 'Impresora',
    'tipo.proyector'            => 'Proyector',
    'tipo.switch'               => 'Switch',
    'tipo.router'               => 'Router',
    'tipo.tablet'               => 'Tableta',

    'estado.operativo'          => 'Operativo',
    'estado.mantenimiento'      => 'En mantenimiento',
    'estado.danado'             => 'Dañado',
    'estado.baja'               => 'Dado de baja',

    'mant_tipo.preventivo'      => 'Preventivo',
    'mant_tipo.correctivo'      => 'Correctivo',

    'lab.computo1'              => 'Laboratorio de Cómputo 1',
    'lab.computo2'              => 'Laboratorio de Cómputo 2',
    'lab.redes'                 => 'Laboratorio de Redes',
    'lab.electronica'           => 'Laboratorio de Electrónica',
    'lab.multimedia'            => 'Laboratorio de Multimedia',
    'lab.embebidos'             => 'Laboratorio de Sistemas Embebidos',

    // Errores
    'error.title'               => 'Ocurrió un error',
    'error.generic'             => 'No fue posible completar la operación. Inténtalo de nuevo más tarde.',
    'error.db_connection'       => 'No fue posible conectar con la base de datos. Verifica que MySQL esté iniciado en XAMPP, que importaste database/inventario_labs.sql y que los datos de config/config.php sean correctos.',
    'error.db_query'            => 'Ocurrió un error al consultar la base de datos. Verifica que importaste el script database/inventario_labs.sql.',
    'error.back_home'           => 'Volver al inicio',
];
