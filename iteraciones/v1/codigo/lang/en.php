<?php
/**
 * English texts.
 * Placeholders starting with a colon (:name) are replaced when translating.
 */
declare(strict_types=1);

return [
    // General
    'app.tagline'               => 'Computer lab equipment inventory',
    'common.actions'            => 'Actions',
    'common.view'               => 'View',
    'common.edit'               => 'Edit',
    'common.delete'             => 'Delete',
    'common.cancel'             => 'Cancel',
    'common.close'              => 'Close',
    'common.all'                => 'All',
    'common.breadcrumb'         => 'Breadcrumb',

    // Navigation
    'nav.main'                  => 'Main navigation',
    'nav.toggle'                => 'Toggle navigation',
    'nav.skip'                  => 'Skip to main content',
    'nav.equipos'               => 'Equipment',
    'nav.new'                   => 'New equipment',
    'nav.maintenance'           => 'Maintenance',
    'nav.language'              => 'Language',
    'theme.dark'                => 'Switch to dark mode',
    'theme.light'               => 'Switch to light mode',

    // Footer
    'footer.text'               => 'University lab management',
    'footer.built'              => 'Built with PHP, MySQL and Bootstrap 5',

    // Equipment list
    'equipos.title'             => 'Equipment inventory',
    'equipos.subtitle'          => 'Browse, search and manage the computer equipment in the labs.',
    'stats.total'               => 'Registered items',
    'stats.operativo'           => 'Operational',
    'stats.mantenimiento'       => 'Under maintenance',
    'stats.value'               => 'Inventory value (excl. retired)',
    'filter.search'             => 'Search',
    'filter.search_placeholder' => 'Inventory no., brand, model or serial…',
    'filter.submit'             => 'Filter',
    'filter.clear'              => 'Clear filters',
    'list.showing'              => 'Showing :from–:to of :total items',
    'list.per_page'             => 'Per page',
    'list.empty_title'          => 'No equipment found',
    'list.empty_text'           => 'Try other search terms or clear the filters.',
    'pagination.label'          => 'Results pagination',
    'pagination.previous'       => 'Previous',
    'pagination.next'           => 'Next',

    // Fields
    'field.num_inventario'      => 'Inventory no.',
    'field.tipo'                => 'Type',
    'field.marca'               => 'Brand',
    'field.modelo'              => 'Model',
    'field.marca_modelo'        => 'Brand / model',
    'field.num_serie'           => 'Serial no.',
    'field.laboratorio'         => 'Lab',
    'field.fecha_adquisicion'   => 'Purchase date',
    'field.costo'               => 'Cost',
    'field.estado'              => 'Status',
    'field.observaciones'       => 'Notes',
    'field.created_at'          => 'Created',
    'field.updated_at'          => 'Last updated',
    'field.equipo'              => 'Equipment',

    // Form
    'form.create_title'         => 'Register new equipment',
    'form.edit_title'           => 'Edit equipment :inventario',
    'form.save'                 => 'Save equipment',
    'form.update'               => 'Save changes',
    'form.select_placeholder'   => 'Select…',
    'form.required_note'        => 'Fields marked with * are required.',
    'form.optional'             => 'optional',

    // Hints shown when the browser detects invalid data
    'hint.num_inventario'       => '3 to 20 characters: letters, numbers and hyphens (e.g. INV-0101).',
    'hint.tipo'                 => 'Select the equipment type.',
    'hint.marca'                => 'Enter the brand (2 to 50 characters).',
    'hint.modelo'               => 'Enter the model (up to 80 characters).',
    'hint.num_serie'            => '4 to 50 characters: letters, numbers and hyphens.',
    'hint.laboratorio'          => 'Select the lab.',
    'hint.fecha_adquisicion'    => 'Enter a valid date between 1990 and today.',
    'hint.costo'                => 'Enter an amount between 0 and 9,999,999.99.',
    'hint.estado'               => 'Select the equipment status.',
    'hint.observaciones'        => 'Up to 500 characters.',

    // Server-side validation
    'val.required'              => 'This field is required.',
    'val.length'                => 'Must be between :min and :max characters long.',
    'val.chars'                 => 'Contains characters that are not allowed.',
    'val.option'                => 'Select a valid option.',
    'val.max_length'            => 'Up to :max characters.',
    'val.inventario_format'     => 'Invalid format: use 3 to 20 letters, numbers or hyphens (e.g. INV-0101).',
    'val.inventario_duplicate'  => 'Another item already uses this inventory number.',
    'val.serie_format'          => 'Invalid format: use 4 to 50 letters, numbers or hyphens.',
    'val.serie_duplicate'       => 'Another item already uses this serial number.',
    'val.duplicate_generic'     => 'The inventory or serial number is already registered.',
    'val.date_invalid'          => 'Invalid date. Use the YYYY-MM-DD format.',
    'val.date_future'           => 'The purchase date cannot be in the future.',
    'val.date_min'              => 'The date cannot be earlier than 01/01/1990.',
    'val.cost_format'           => 'Invalid amount: positive number, up to 2 decimals and no more than 9,999,999.99.',

    // Result messages
    'msg.created'               => 'Equipment :inventario was registered successfully.',
    'msg.updated'               => 'Changes to equipment :inventario were saved successfully.',
    'msg.deleted'               => 'Equipment :inventario was deleted successfully (along with :count maintenance record(s)).',
    'msg.not_found'             => 'The requested equipment does not exist or was already deleted.',
    'msg.csrf'                  => 'The form expired or is not valid. Please try again.',
    'msg.method'                => 'Action not allowed.',
    'msg.form_errors_title'     => 'The equipment could not be saved.',
    'msg.form_errors'           => 'Please check the fields marked in red.',

    // Details
    'detail.general'            => 'General information',
    'detail.history'            => 'Maintenance history',
    'detail.no_history'         => 'This item has no maintenance records.',
    'detail.total_cost'         => 'Total maintenance cost',
    'detail.back'               => 'Back to inventory',

    // Delete
    'delete.title'              => 'Delete equipment',
    'delete.question'           => 'Are you sure you want to delete this item?',
    'delete.warning'            => 'Its maintenance history will also be deleted. This action cannot be undone.',
    'delete.confirm'            => 'Yes, delete',

    // Maintenance (JOIN query)
    'mant.title'                => 'Maintenance',
    'mant.subtitle'             => 'INNER JOIN query between the equipos and mantenimientos tables.',
    'mant.search_placeholder'   => 'Inventory, brand, model, description or technician…',
    'mant.tipo'                 => 'Maintenance type',
    'mant.from'                 => 'From',
    'mant.to'                   => 'To',
    'mant.showing'              => 'Showing :from–:to of :total maintenance records',
    'mant.total_cost'           => 'Total cost:',
    'mant.empty'                => 'No maintenance records match the selected filters.',
    'mant.num'                  => 'No.',
    'mant.fecha'                => 'Date',
    'mant.descripcion'          => 'Description',
    'mant.tecnico'              => 'Technician',
    'mant.view_equipo'          => 'View equipment',
    'mant.summary_title'        => 'Summary by lab (LEFT JOIN + GROUP BY)',
    'mant.summary_equipos'      => 'Equipment',
    'mant.summary_mant'         => 'Maintenance',
    'mant.summary_cost'         => 'Total cost',
    'mant.sql_toggle'           => 'Show SQL query',
    'mant.sql_title'            => 'SQL query used',
    'mant.sql_note'             => 'Filters are added to the WHERE clause with prepared parameters (PDO), never by concatenating user input.',

    // Catalogs
    'tipo.escritorio'           => 'Desktop',
    'tipo.laptop'               => 'Laptop',
    'tipo.todo_en_uno'          => 'All-in-one',
    'tipo.servidor'             => 'Server',
    'tipo.monitor'              => 'Monitor',
    'tipo.impresora'            => 'Printer',
    'tipo.proyector'            => 'Projector',
    'tipo.switch'               => 'Switch',
    'tipo.router'               => 'Router',
    'tipo.tablet'               => 'Tablet',

    'estado.operativo'          => 'Operational',
    'estado.mantenimiento'      => 'Under maintenance',
    'estado.danado'             => 'Damaged',
    'estado.baja'               => 'Retired',

    'mant_tipo.preventivo'      => 'Preventive',
    'mant_tipo.correctivo'      => 'Corrective',

    'lab.computo1'              => 'Computer Lab 1',
    'lab.computo2'              => 'Computer Lab 2',
    'lab.redes'                 => 'Networking Lab',
    'lab.electronica'           => 'Electronics Lab',
    'lab.multimedia'            => 'Multimedia Lab',
    'lab.embebidos'             => 'Embedded Systems Lab',

    // Errors
    'error.title'               => 'Something went wrong',
    'error.generic'             => 'The operation could not be completed. Please try again later.',
    'error.db_connection'       => 'Could not connect to the database. Make sure MySQL is running in XAMPP, that you imported database/inventario_labs.sql and that config/config.php is correct.',
    'error.db_query'            => 'A database error occurred. Make sure you imported database/inventario_labs.sql.',
    'error.back_home'           => 'Back to home',
];
