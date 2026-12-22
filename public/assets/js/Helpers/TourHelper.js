import { mostrarToast, confirmarAccion } from './MensajeriaHelper.js';

/**
 * Motor Replicable de Tutoriales y Simulaciones CRUD con Driver.js + SweetAlert2 (100% local).
 * Enseña con ejemplos vivos paso a paso y muestra las alertas esperadas sin tocar la base de datos.
 */
function crearDriver(steps, onFinishCleanup = null) {
    const driverFn = window.driver?.js?.driver;
    if (!driverFn) {
        mostrarToast('No se pudo cargar la librería de tutoriales.', 'error');
        return null;
    }

    return driverFn({
        showProgress: true,
        animate: true,
        allowClose: true,
        nextBtnText: 'Siguiente →',
        prevBtnText: '← Anterior',
        doneBtnText: 'Finalizar',
        progressText: '{{current}} de {{total}}',
        steps,
        onDestroyed: () => {
            if (typeof onFinishCleanup === 'function') {
                onFinishCleanup();
            }
        },
    });
}

/**
 * Plantilla reutilizable para simular formularios modales (Registrar / Modificar) en cualquier módulo CRUD.
 */
function ejecutarSimulacionModal({
    modalSelector,
    formSelector,
    buildSteps,
    onCleanup,
}) {
    const $modalEl = $(modalSelector);
    const $form = $(formSelector);
    if (!$modalEl.length || !$form.length) {
        mostrarToast('Abre primero la pantalla del módulo para iniciar esta práctica.', 'error');
        return;
    }

    const modal = bootstrap.Modal.getOrCreateInstance($modalEl[0]);
    const limpiar = () => {
        modal.hide();
        $form[0].reset();
        $form.find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
        onCleanup?.($modalEl, $form);
    };

    const controller = { d: null };
    const steps = buildSteps({
        $modalEl,
        $form,
        modal,
        limpiar,
        refresh: () => controller.d?.refresh(),
        openModalAndFill: (callback) => {
            if ($modalEl.hasClass('show')) {
                callback();
                controller.d?.refresh();
                return;
            }
            $modalEl.one('shown.bs.modal', () => {
                callback();
                controller.d?.refresh();
            });
            modal.show();
        },
    });

    controller.d = crearDriver(steps, limpiar);
    controller.d?.drive();
}

/**
 * Registro replicable de simulaciones CRUD por módulo.
 */
const SIMULACIONES_MODULO = {
    CategoriaRepuesto: {
        registrar: () => {
            ejecutarSimulacionModal({
                modalSelector: '#modalCategoria',
                formSelector: '#formCategoria',
                onCleanup: () => {
                    $('#id_categoria').val('');
                    $('#wrapTipo').removeClass('col-sm-7').addClass('col-12');
                    $('#wrapEstado').addClass('d-none');
                    $('#modalCategoriaTitulo').text('Agregar Grupo');
                },
                buildSteps: ({ limpiar, openModalAndFill }) => [
                    {
                        element: '#btnNuevaCategoria',
                        popover: {
                            title: '1. Abrir ventana de registro',
                            description: 'Haz clic en "Agregar Nuevo Grupo" para abrir el formulario.',
                            side: 'bottom',
                        },
                        onHighlightStarted: () => limpiar(),
                    },
                    {
                        element: '#nombre_categoria',
                        popover: {
                            title: '2. Escribir el nombre del grupo',
                            description: 'Ejemplo: escribimos "Bujías y Encendido". El borde verde confirma que es válido.',
                            side: 'bottom',
                        },
                        onHighlightStarted: () => {
                            openModalAndFill(() => {
                                $('#modalCategoriaTitulo').text('Agregar Grupo (Ejemplo)');
                                $('#wrapTipo').removeClass('col-sm-7').addClass('col-12');
                                $('#wrapEstado').addClass('d-none');
                                $('#nombre_categoria').val('Bujías y Encendido').trigger('input');
                            });
                        },
                    },
                    {
                        element: '#tipo',
                        popover: {
                            title: '3. Elegir qué agrupa',
                            description: 'Selecciona "Repuesto" si se vende o instala, o "Material de uso en taller" si es consumible (ej. silicón).',
                            side: 'bottom',
                        },
                        onHighlightStarted: () => {
                            $('#tipo').val('repuesto');
                        },
                    },
                    {
                        element: '#descripcion',
                        popover: {
                            title: '4. Nota corta (opcional)',
                            description: 'Ejemplo: escribimos una referencia rápida para ubicar piezas al instante.',
                            side: 'top',
                        },
                        onHighlightStarted: () => {
                            $('#descripcion').val('Bujías de iridio, bobinas y cables de encendido').trigger('input');
                        },
                    },
                    {
                        element: '#btnGuardarCategoria',
                        popover: {
                            title: '5. Guardar y alerta esperada',
                            description: 'Mira arriba a la derecha: ese es el aviso que verás cuando registres un grupo real. (En esta práctica no guardamos nada).',
                            side: 'top',
                        },
                        onHighlightStarted: () => {
                            mostrarToast('Grupo registrado correctamente. (Ejemplo visual)', 'success');
                        },
                    },
                ],
            });
        },

        modificar: () => {
            ejecutarSimulacionModal({
                modalSelector: '#modalCategoria',
                formSelector: '#formCategoria',
                onCleanup: () => {
                    $('#id_categoria').val('');
                    $('#wrapTipo').removeClass('col-sm-7').addClass('col-12');
                    $('#wrapEstado').addClass('d-none');
                    $('#modalCategoriaTitulo').text('Agregar Grupo');
                },
                buildSteps: ({ limpiar, openModalAndFill }) => [
                    {
                        element: '.btn-editar',
                        popover: {
                            title: '1. Elegir el grupo a modificar',
                            description: 'En la fila del grupo que quieras cambiar, pulsa el botón azul "Editar". Ahora abriremos el formulario con un ejemplo.',
                            side: 'left',
                        },
                        onHighlightStarted: () => limpiar(),
                    },
                    {
                        element: '#nombre_categoria',
                        popover: {
                            title: '2. Cambiar nombre o nota',
                            description: 'El formulario carga los datos actuales. Por ejemplo, corregimos "Frenos y Pastillas" a "Frenos, Pastillas y Discos".',
                            side: 'bottom',
                        },
                        onHighlightStarted: () => {
                            openModalAndFill(() => {
                                $('#modalCategoriaTitulo').text('Editar Grupo (Ejemplo)');
                                $('#wrapTipo').removeClass('col-12').addClass('col-12 col-sm-7');
                                $('#wrapEstado').removeClass('d-none');
                                $('#nombre_categoria').val('Frenos, Pastillas y Discos').trigger('input');
                                $('#tipo').val('repuesto');
                                $('#descripcion').val('Pastillas, discos, bandas, bombas y ligas').trigger('input');
                                $('#estado').val('1');
                            });
                        },
                    },
                    {
                        element: '#wrapEstado',
                        popover: {
                            title: '3. Activar o desactivar sin borrar',
                            description: 'Si un grupo deja de usarse temporalmente, aquí puedes cambiarlo a "No, desactivado" conservando su historial.',
                            side: 'bottom',
                        },
                        onHighlightStarted: () => {
                            $('#estado').val('0');
                        },
                    },
                    {
                        element: '#btnGuardarCategoria',
                        popover: {
                            title: '4. Guardar cambios y alerta esperada',
                            description: 'Al pulsar Guardar verás este aviso de confirmación arriba a la derecha. (En esta práctica no modificamos datos reales).',
                            side: 'top',
                        },
                        onHighlightStarted: () => {
                            mostrarToast('Grupo actualizado correctamente. (Ejemplo visual)', 'success');
                        },
                    },
                ],
            });
        },

        eliminar: () => {
            let finalizoConExito = false;
            const limpiarFiltro = () => {
                $('#filtroCategoria').val('').trigger('input');
            };

            const d = crearDriver([
                {
                    element: '#filtroCategoria',
                    popover: {
                        title: '1. Buscar por nombre en vivo',
                        description: 'Ejemplo: escribimos "Frenos" y la tabla filtra al instante sin presionar Enter.',
                        side: 'bottom',
                    },
                    onHighlightStarted: () => {
                        $('#filtroCategoria').val('Frenos').trigger('input');
                    },
                },
                {
                    element: '.btn-eliminar',
                    popover: {
                        title: '2. Botón Eliminar y diálogo de seguridad',
                        description: 'Al pulsar "Eliminar" nunca borra de golpe: primero abre una ventana de confirmación. Pulsa "Finalizar" para ver el ejemplo de esa alerta.',
                        side: 'left',
                        onNextClick: async () => {
                            finalizoConExito = true;
                            d.destroy();
                            const simOk = await confirmarAccion(
                                '¿Eliminar el grupo "Frenos y Pastillas"?',
                                'Ejemplo visual: esta alerta protege contra borrados accidentales. Pulsa cualquier botón para terminar sin borrar nada.',
                                'Simular eliminación',
                                'warning'
                            );
                            if (simOk) {
                                mostrarToast('Grupo eliminado correctamente. (Ejemplo visual)', 'success');
                            } else {
                                mostrarToast('Eliminación cancelada. (Ejemplo visual)', 'info');
                            }
                            limpiarFiltro();
                        },
                    },
                },
            ], () => {
                if (!finalizoConExito) {
                    limpiarFiltro();
                }
            });

            d?.drive();
        },
    },

    ControlBahias: {
        ingresar: () => {
            ejecutarSimulacionModal({
                modalSelector: '#modalEstacionar',
                formSelector: '#formEstacionar',
                onCleanup: () => {
                    $('#est_id_puesto').val('');
                    $('#estBadgePuesto').text('B-01');
                    $('#estNombrePuesto').text('Bahía libre');
                },
                buildSteps: ({ limpiar, openModalAndFill }) => [
                    {
                        element: '.s13-parking-stall.is-free, .s13-parking-stall.is-wait-free, #galponGrid',
                        popover: {
                            title: '1. Elegir un puesto libre',
                            description: 'Toca cualquier puesto con borde verde (Galpón) o naranja (Frente) para abrir la ventana de ingreso.',
                            side: 'top',
                        },
                        onHighlightStarted: () => limpiar(),
                    },
                    {
                        element: '#tabBtnVehNuevo',
                        popover: {
                            title: '2. Vehículo registrado o cliente nuevo',
                            description: 'Puedes elegir un carro ya registrado o usar "Cliente y Vehículo Nuevo" si acaba de llegar por primera vez.',
                            side: 'bottom',
                        },
                        onHighlightStarted: () => {
                            openModalAndFill(() => {
                                $('#estBadgePuesto').text('B-05 (Ejemplo)');
                                $('#estNombrePuesto').text('Bahía 5 (Electricidad)');
                            });
                        },
                    },
                    {
                        element: '#est_falla',
                        popover: {
                            title: '3. Llenar campos obligatorios (*)',
                            description: 'Los campos con asterisco rojo (*) son obligatorios. Ejemplo: anotamos la falla reportada.',
                            side: 'top',
                        },
                        onHighlightStarted: () => {
                            $('#est_falla').val('Revisión de alternador y escaneo eléctrico (Ejemplo)');
                        },
                    },
                    {
                        element: '#btnConfirmarEstacionar',
                        popover: {
                            title: '4. Ingresar y ver animación',
                            description: 'Al pulsar "Ingresar Vehículo", el carro SVG entra animado a la bahía y aparece este aviso. (En esta práctica no guardamos nada).',
                            side: 'top',
                        },
                        onHighlightStarted: () => {
                            mostrarToast('Vehículo estacionado en B-05. (Ejemplo visual)', 'success');
                        },
                    },
                ],
            });
        },

        trasladar: () => {
            const limpiarTargets = () => {
                $('.s13-parking-stall').removeClass('is-drop-ready');
            };
            const $ocupado = $('.s13-parking-stall[draggable="true"]').first();
            const d = crearDriver([
                {
                    element: $ocupado.length ? $ocupado[0] : '#galponGrid',
                    popover: {
                        title: '1. Arrastrar directamente (Drag & Drop)',
                        description: 'Si te equivocaste de puesto o vas a mover un carro, mantén presionada cualquier tarjeta ocupada y arrástrala con el mouse.',
                        side: 'top',
                    },
                    onHighlightStarted: () => {
                        $('.s13-parking-stall.is-free, .s13-parking-stall.is-wait-free').addClass('is-drop-ready');
                    },
                },
                {
                    element: '.s13-parking-stall.is-free, .s13-parking-stall.is-wait-free, #galponGrid',
                    popover: {
                        title: '2. Soltar en cualquier bahía verde',
                        description: 'Mientras arrastras, todos los puestos libres se iluminan en verde. Al soltar encima, el carro se mueve con animación.',
                        side: 'top',
                    },
                },
                {
                    element: '#galponGrid, .s13-parking-stall.is-occupied',
                    popover: {
                        title: '3. En tablet o teléfono: "Mover de Puesto"',
                        description: 'En pantallas táctiles, solo toca el carro para abrir su panel lateral, pulsa "Mover de Puesto" y luego toca el destino libre.',
                        side: 'top',
                    },
                    onHighlightStarted: () => limpiarTargets(),
                },
            ], limpiarTargets);
            d?.drive();
        },

        avance: () => {
            const drawerEl = document.getElementById('offcanvasBahia');
            if (!drawerEl) {
                mostrarToast('Abre primero Control de Bahías para iniciar esta práctica.', 'error');
                return;
            }
            const drawer = bootstrap.Offcanvas.getOrCreateInstance(drawerEl);
            let finalizo = false;

            const rellenarEjemploDrawer = () => {
                $('#drawerCodigoPuesto').text('B-01 (Ejemplo)');
                $('#drawerNombrePuesto').text('Bahía 1 (En Reparación)');
                $('#drawerPlaca').text('ABC-123');
                $('#drawerVehiculo').text('Toyota Corolla 2018');
                $('#drawerColorKm').text('Color: Azul · 115.000 km');
                $('#drawerCodigoOrden').text('OT-EJEMPLO');
                $('#drawerCliente').text('Carlos Mendoza');
                $('#drawerTelefono').text('0414-0000000');
                $('#drawerFalla').text('Cambio de pastillas de freno delanteras.');
                $('#adv_estado_orden').val('En_Reparacion');
                $('#adv_diagnostico').val('Discos rectificados y pastillas nuevas instaladas.');
            };

            const d = crearDriver([
                {
                    element: '.s13-parking-stall.is-occupied, #galponGrid',
                    popover: {
                        title: '1. Tocar un vehículo estacionado',
                        description: 'Al tocar cualquier carro del mapa se abre su panel lateral con toda la información y botones de control.',
                        side: 'top',
                    },
                    onHighlightStarted: () => drawer.hide(),
                },
                {
                    element: '#adv_estado_orden',
                    popover: {
                        title: '2. Cambiar estado y mecánico',
                        description: 'Actualiza si está En Diagnóstico, En Reparación o Listo para Entregar, y guarda la nota técnica con "Guardar Avance".',
                        side: 'left',
                    },
                    onHighlightStarted: () => {
                        rellenarEjemploDrawer();
                        drawer.show();
                    },
                },
                {
                    element: '#btnLiberarBahia',
                    popover: {
                        title: '3. Sacar Vehículo al entregar',
                        description: 'Al terminar, pulsa "Sacar Vehículo". Siempre pide confirmación antes de liberar el puesto. Pulsa Finalizar para ver el diálogo.',
                        side: 'left',
                        onNextClick: async () => {
                            finalizo = true;
                            drawer.hide();
                            d.destroy();
                            const ok = await confirmarAccion(
                                '¿Sacar vehículo ABC-123?',
                                'Ejemplo visual: al confirmar, el carro sale animado por el portón y la bahía queda Libre.',
                                'Simular salida',
                                'question'
                            );
                            mostrarToast(
                                ok ? 'Puesto liberado correctamente. (Ejemplo visual)' : 'Salida cancelada. (Ejemplo visual)',
                                ok ? 'success' : 'info'
                            );
                        },
                    },
                },
            ], () => {
                if (!finalizo) drawer.hide();
            });
            d?.drive();
        },
    },

    PuestoTaller: {
        registrar: () => {
            ejecutarSimulacionModal({
                modalSelector: '#modalPuesto',
                formSelector: '#formPuesto',
                onCleanup: () => {
                    $('#puesto_id').val('');
                    $('#puesto_modo').val('registrar');
                    $('#modalPuestoTitulo').text('Registrar Puesto');
                },
                buildSteps: ({ limpiar, openModalAndFill }) => [
                    {
                        element: '#btnNuevoPuesto',
                        popover: {
                            title: '1. Abrir formulario de puesto',
                            description: 'Pulsa "Nuevo Puesto" para añadir otra bahía de trabajo o espacio frontal.',
                            side: 'bottom',
                        },
                        onHighlightStarted: () => limpiar(),
                    },
                    {
                        element: '#codigo_puesto',
                        popover: {
                            title: '2. Código y zona obligatorios (*)',
                            description: 'Escribe un código corto (ej. "B-09") y elige si pertenece al Galpón o al Frente del local.',
                            side: 'bottom',
                        },
                        onHighlightStarted: () => {
                            openModalAndFill(() => {
                                $('#modalPuestoTitulo').text('Registrar Puesto (Ejemplo)');
                                $('#codigo_puesto').val('B-09');
                                $('#zona').val('Galpon');
                            });
                        },
                    },
                    {
                        element: '#nombre_puesto',
                        popover: {
                            title: '3. Nombre y especialidad',
                            description: 'Asigna un nombre claro para el personal del taller y la posición (X, Y) donde se mostrará en el plano.',
                            side: 'bottom',
                        },
                        onHighlightStarted: () => {
                            $('#nombre_puesto').val('Bahía 9 (Alineación y Balanceo)');
                            $('#especialidad_sugerida').val('Alineación');
                            $('#pos_x').val(1);
                            $('#pos_y').val(3);
                        },
                    },
                    {
                        element: '#btnGuardarPuesto',
                        popover: {
                            title: '4. Guardar y alerta esperada',
                            description: 'Al guardar aparecerá en el Plano del Taller y verás este aviso arriba a la derecha. (En esta práctica no guardamos nada).',
                            side: 'top',
                        },
                        onHighlightStarted: () => {
                            mostrarToast('Puesto B-09 creado correctamente. (Ejemplo visual)', 'success');
                        },
                    },
                ],
            });
        },

        modificar: () => {
            ejecutarSimulacionModal({
                modalSelector: '#modalPuesto',
                formSelector: '#formPuesto',
                onCleanup: () => {
                    $('#puesto_id').val('');
                    $('#puesto_modo').val('registrar');
                    $('#modalPuestoTitulo').text('Registrar Puesto');
                },
                buildSteps: ({ limpiar, openModalAndFill }) => [
                    {
                        element: '.js-pues-edit, #tablaPuestos',
                        popover: {
                            title: '1. Elegir el puesto a editar',
                            description: 'Pulsa el botón "Editar" en la fila del puesto que quieras modificar.',
                            side: 'left',
                        },
                        onHighlightStarted: () => limpiar(),
                    },
                    {
                        element: '#estado_fisico',
                        popover: {
                            title: '2. Cambiar estado físico o datos',
                            description: 'Puedes poner un puesto en "En Mantenimiento" o "Inactivo" para ocultarlo del mapa (si no tiene un carro adentro).',
                            side: 'bottom',
                        },
                        onHighlightStarted: () => {
                            openModalAndFill(() => {
                                $('#modalPuestoTitulo').text('Editar Puesto B-04 (Ejemplo)');
                                $('#codigo_puesto').val('B-04');
                                $('#nombre_puesto').val('Bahía 4 (Frenos)');
                                $('#estado_fisico').val('Mantenimiento');
                            });
                        },
                    },
                    {
                        element: '#btnGuardarPuesto',
                        popover: {
                            title: '3. Confirmar actualización',
                            description: 'Al guardar verás este aviso. (En esta práctica no modificamos datos reales).',
                            side: 'top',
                        },
                        onHighlightStarted: () => {
                            mostrarToast('Puesto B-04 actualizado. (Ejemplo visual)', 'success');
                        },
                    },
                ],
            });
        },

        eliminar: () => {
            let finalizo = false;
            const limpiarFiltro = () => $('#filtroPuesto').val('').trigger('input');
            const d = crearDriver([
                {
                    element: '#filtroPuesto',
                    popover: {
                        title: '1. Buscar al instante',
                        description: 'Escribe el código o nombre (ej. "Espera") para ubicar rápido el puesto.',
                        side: 'bottom',
                    },
                    onHighlightStarted: () => $('#filtroPuesto').val('Espera').trigger('input'),
                },
                {
                    element: '.js-pues-del, #tablaPuestos',
                    popover: {
                        title: '2. Enviar a papelera con protección',
                        description: 'El sistema impide borrar un puesto mientras tenga un carro estacionado. Pulsa Finalizar para ver la alerta de confirmación.',
                        side: 'left',
                        onNextClick: async () => {
                            finalizo = true;
                            d.destroy();
                            const ok = await confirmarAccion(
                                '¿Enviar puesto a la papelera?',
                                'Ejemplo visual: el puesto dejará de verse en el plano hasta que se restaure en Papelera.',
                                'Simular envío',
                                'warning'
                            );
                            mostrarToast(
                                ok ? 'Puesto enviado a la papelera. (Ejemplo visual)' : 'Acción cancelada. (Ejemplo visual)',
                                ok ? 'success' : 'info'
                            );
                            limpiarFiltro();
                        },
                    },
                },
            ], () => {
                if (!finalizo) limpiarFiltro();
            });
            d?.drive();
        },
    },
};

function getSteps(page, mode) {
    if (mode === 'menu') {
        return [
            {
                element: '#s13MenuFilter',
                popover: { title: 'Buscar módulos', description: 'Escribe cualquier palabra aquí para encontrar al instante un módulo y desplegar su grupo.', side: 'right' },
            },
            {
                element: '#btnPlegarMenu',
                popover: { title: 'Plegar todo el menú', description: 'Al terminar de buscar, pulsa este botón para recoger todas las categorías y mantener el menú ordenado.', side: 'right' },
            },
            {
                element: '#s13SidebarNav',
                popover: { title: 'Categorías ordenadas', description: 'Los módulos están agrupados por área del taller (Atención, Taller, Inventario, Finanzas, Auxiliares y Seguridad).', side: 'right' },
            },
        ];
    }

    if (mode === 'topbar') {
        return [
            {
                element: '#btnAbrirAyuda',
                popover: { title: 'Botón de Ayuda', description: 'Disponible en todo el sistema para abrir el manual y tutoriales de la pantalla actual.', side: 'bottom' },
            },
            {
                element: '#s13NotifDropdownBtn',
                popover: { title: 'Centro de avisos', description: 'Aquí aparecen alertas importantes del taller. El número rojo indica los pendientes por leer.', side: 'bottom' },
            },
            {
                element: '#s13UserDropdownBtn',
                popover: { title: 'Tu usuario y apariencia', description: 'Haz clic para ver tu rol, cambiar entre Modo Claro / Oscuro / Sistema, entrar a tu Perfil o Cerrar Sesión.', side: 'bottom' },
            },
        ];
    }

    if (page === 'CategoriaRepuesto') {
        return [
            {
                element: '#filtroCategoria',
                popover: { title: 'Buscador rápido', description: 'Escribe aquí para filtrar grupos en tiempo real por nombre, tipo o nota.', side: 'bottom' },
            },
            {
                element: '#btnNuevaCategoria',
                popover: { title: 'Crear nuevo grupo', description: 'Pulsa este botón naranja cuando necesites agregar una nueva familia de repuestos o materiales.', side: 'bottom' },
            },
            {
                element: '#tablaCategorias',
                popover: { title: 'Tabla con paginación y opciones', description: 'Visualiza los grupos ordenados, navega entre páginas y edita o elimina desde la derecha.', side: 'top' },
            },
        ];
    }

    if (page === 'Perfil') {
        const activarTab = (btnSelector) => {
            const el = document.querySelector(btnSelector);
            if (el) bootstrap.Tab.getOrCreateInstance(el).show();
        };

        if (mode === 'empleado') {
            return [
                {
                    element: '#tabPerfilResumen',
                    popover: { title: 'Resumen y Empleado de Origen', description: 'Todo usuario nace de un empleado del taller. Datos como cédula, usuario y cargo oficial son de solo lectura por seguridad.', side: 'top' },
                    onHighlightStarted: () => activarTab('#tabBtnResumen'),
                },
            ];
        }
        if (mode === 'datos') {
            return [
                {
                    element: '#formPerfilDatos',
                    popover: { title: 'Editar Nombre y Correo', description: 'Aquí actualizas únicamente tu nombre visible y correo. La cédula y el usuario permanecen protegidos.', side: 'top' },
                    onHighlightStarted: () => activarTab('#tabBtnDatos'),
                },
            ];
        }
        if (mode === 'rol') {
            return [
                {
                    element: '#tabPerfilRol',
                    popover: { title: 'Tu Rol y Permisos', description: 'Aquí ves con claridad qué módulos puedes consultar, registrar, editar o enviar a papelera.', side: 'top' },
                    onHighlightStarted: () => activarTab('#tabBtnRol'),
                },
            ];
        }
        if (mode === 'clave') {
            return [
                {
                    element: '#pass_actual',
                    popover: { title: '1. Cambiar contraseña', description: 'Ingresa tu clave actual y la nueva usando el botón del ojo para verificar lo que escribes.', side: 'bottom' },
                    onHighlightStarted: () => activarTab('#tabBtnSeguridad'),
                },
                {
                    element: '#tabPerfilApariencia',
                    popover: { title: '2. Elegir apariencia', description: 'En la pestaña Apariencia eliges Modo Claro, Oscuro o Automático según tu Windows o teléfono.', side: 'top' },
                    onHighlightStarted: () => activarTab('#tabBtnApariencia'),
                },
            ];
        }
        return [
            {
                element: 'section[aria-label="Portada de perfil"]',
                popover: { title: 'Tu identidad principal', description: 'Muestra tu nombre, usuario, cargo oficial, cédula y estado de cuenta.', side: 'bottom' },
            },
            {
                element: '#perfilTabs',
                popover: { title: 'Pestañas especializadas', description: 'Cambia fácilmente entre Resumen y Empleado, Editar Datos, Mi Rol, Seguridad y Apariencia.', side: 'bottom' },
            },
        ];
    }

    if (page === 'Notificacion') {
        return [
            {
                element: '#btnNotifPageMarcarTodas',
                popover: { title: 'Limpiar bandeja rápido', description: 'Usa este botón cuando quieras marcar todos tus avisos pendientes como leídos de una sola vez.', side: 'bottom' },
            },
            {
                element: '#notifPageList',
                popover: { title: 'Lista de avisos', description: 'Las notificaciones nuevas aparecen resaltadas al inicio; puedes marcarlas una por una.', side: 'top' },
            },
        ];
    }

    if (page === 'Papelera') {
        return [
            {
                element: '#filtroPapelera',
                popover: { title: 'Buscar en papelera', description: 'Escribe el nombre o módulo del elemento eliminado que deseas encontrar.', side: 'bottom' },
            },
            {
                element: '#tablaPapelera',
                popover: { title: 'Restaurar o borrar definitivo', description: 'Pulsa Restaurar para devolver un elemento a su lista original o Borrar si deseas eliminarlo definitivamente.', side: 'top' },
            },
        ];
    }

    if (page === 'Galeria') {
        return [
            {
                element: '#galeriaFiltros',
                popover: { title: 'Filtrar por área o papelera', description: 'Separa rápidamente fotos de empleados, vehículos, repuestos o revisa las enviadas a papelera.', side: 'bottom' },
            },
            {
                element: '#btnSubirImagenGaleria',
                popover: { title: 'Subir nueva imagen', description: 'Carga fotos en JPG, PNG o WEBP con título y categoría para usarlas en todo el taller.', side: 'left' },
            },
            {
                element: '#galeriaGrid',
                popover: { title: 'Tarjetas interactivas', description: 'Haz clic en cualquier imagen para ampliarla, o usa Editar para rotarla, optimizar su peso o cambiar su descripción.', side: 'top' },
            },
        ];
    }

    if (page === 'ControlBahias') {
        if (mode === 'mantenimiento') {
            return [
                {
                    element: '.s13-parking-stall.is-free, .s13-parking-stall.is-maint, #galponGrid',
                    popover: { title: 'Poner o reactivar mantenimiento', description: 'Toca un puesto libre y pulsa "Mantenimiento" en la ventana. Para volver a habilitar un puesto gris, tócalo y confirma.', side: 'top' },
                },
            ];
        }
        return [
            {
                element: 'section[aria-label="Resumen de ocupación del taller"]',
                popover: { title: '1. Disponibilidad en vivo', description: 'Consulta de un vistazo cuántas bahías quedan libres en el Galpón, carros en espera al frente y puestos en mantenimiento.', side: 'bottom' },
            },
            {
                element: '#filtroBahias',
                popover: { title: '2. Buscador y filtros rápidos', description: 'Escribe una placa o nombre del cliente, o filtra entre Todos, Libres y Ocupados.', side: 'bottom' },
            },
            {
                element: '#galponGrid',
                popover: { title: '3. Galpón Techado', description: 'Toca un puesto libre para ingresar un vehículo, toca un carro para abrir su panel o arrástralo directo a otro puesto libre.', side: 'top' },
            },
            {
                element: '#frenteGrid',
                popover: { title: '4. Frente del Local', description: 'Espacios temporales mientras se desocupa una bahía interna.', side: 'top' },
            },
            {
                element: '#movimientosTimeline',
                popover: { title: '5. Últimos Movimientos', description: 'Historial en tiempo real de ingresos, traslados y salidas del taller.', side: 'top' },
            },
        ];
    }

    if (page === 'PuestoTaller') {
        return [
            {
                element: '#filtroPuesto',
                popover: { title: '1. Buscador rápido y acceso al mapa', description: 'Filtra puestos por código o nombre y salta directo al Plano del Taller con "Ver Mapa Visual".', side: 'bottom' },
            },
            {
                element: '#btnNuevoPuesto',
                popover: { title: '2. Crear nuevos espacios', description: 'Agrega nuevas bahías de trabajo o puestos frontales indicando su posición (X, Y).', side: 'bottom' },
            },
            {
                element: '#tablaPuestos',
                popover: { title: '3. Lista de puestos del taller', description: 'Edita nombres, cambia el estado a Mantenimiento o envía a Papelera puestos que estén vacíos.', side: 'top' },
            },
        ];
    }

    if (page === 'Bitacora') {
        return [
            {
                element: 'section[aria-label="Resumen de auditoría"]',
                popover: { title: '1. Resumen del día', description: 'Mira el total de acciones guardadas, entradas al sistema hoy y cuántos cambios se han realizado.', side: 'bottom' },
            },
            {
                element: '#filtroBitaModulo',
                popover: { title: '2. Filtros por área, acción y fecha', description: 'Combina filtros de módulo, tipo de movimiento y fechas para encontrar exactamente lo que buscas.', side: 'bottom' },
            },
            {
                element: '#tablaBitacora',
                popover: { title: '3. Registro inmutable', description: 'Pulsa "Detalle" en cualquier fila para ver exactamente quién hizo la operación, desde qué IP y qué datos cambió.', side: 'top' },
            },
        ];
    }

    if (page === 'Rol') {
        return [
            {
                element: '#btnNuevoRol',
                popover: { title: '1. Crear perfiles de acceso', description: 'Define roles como Cajero o Recepcionista y marca exactamente qué módulos pueden usar.', side: 'bottom' },
            },
            {
                element: '#tablaRoles',
                popover: { title: '2. Lista de roles del taller', description: 'Consulta cuántos módulos y usuarios tiene cada rol, edita su matriz de permisos o envíalo a Papelera si no está en uso.', side: 'top' },
            },
        ];
    }

    if (page === 'Usuario') {
        return [
            {
                element: '#btnNuevoUsuario',
                popover: { title: '1. Crear usuario desde empleado', description: 'Cada cuenta nace obligatoriamente de un empleado registrado en el taller; selecciona uno libre y asígnale su rol.', side: 'bottom' },
            },
            {
                element: '#tablaUsuarios',
                popover: { title: '2. Cuentas de acceso', description: 'Cambia roles, suspende cuentas temporalmente o restablece contraseñas olvidadas desde "Editar".', side: 'top' },
            },
        ];
    }

    if (page === 'MetodoPago') {
        return [
            {
                element: '#btnNuevoMetodoPago',
                popover: { title: '1. Formas de cobro del taller', description: 'Registra métodos en Bolívares, USD o cuotas (como Cashea) disponibles para caja.', side: 'bottom' },
            },
            {
                element: '#tablaMetodosPago',
                popover: { title: '2. Lista de vías de pago', description: 'Edita su moneda principal, modalidad o desactívalos temporalmente según necesite el taller.', side: 'top' },
            },
        ];
    }

    if (page === 'Backup') {
        return [
            {
                element: 'section[aria-label="Resumen de respaldos"]',
                popover: { title: '1. Estado de protección', description: 'Revisa cuándo se creó el último respaldo, cuántas copias hay guardadas y si pasaron la verificación de integridad.', side: 'bottom' },
            },
            {
                element: '#btnCrearBackup',
                popover: { title: '2. Generar respaldo real', description: 'Crea un archivo .zip con las bases de datos y las fotos del taller en segundos.', side: 'bottom' },
            },
            {
                element: '#tablaBackups',
                popover: { title: '3. Descargar o restaurar', description: 'Descarga cualquier copia para guardarla fuera de la PC, o restaura creando automáticamente una copia preventiva previa.', side: 'top' },
            },
        ];
    }

    if (page === 'CargoEspecialidad') {
        return [
            {
                element: '#btnNuevoCargo',
                popover: { title: '1. Registrar cargo', description: 'Agrega nuevos cargos del taller e indica si son operativos (mecánicos asignables a bahías/órdenes).', side: 'bottom' },
            },
            {
                element: '#btnNuevaEspecialidad',
                popover: { title: '2. Registrar especialidad', description: 'Define especialidades técnicas que luego aparecen en Trabajadores y Puestos del Galpón.', side: 'bottom' },
            },
            {
                element: '#tablaEspecialidadesTrabajador',
                popover: { title: '3. Catálogo organizado', description: 'Cambia entre Especialidades Técnicas y Cargos del Taller; ningún elemento asignado a trabajadores activos puede borrarse por error.', side: 'top' },
            },
        ];
    }

    if (page === 'Cliente') {
        return [
            {
                element: '#btnNuevoCliente',
                popover: { title: '1. Registrar cliente', description: 'Guarda clientes naturales (V/E/P) o empresas (J/G), capitaliza su nombre automáticamente y define si aplica crédito.', side: 'bottom' },
            },
            {
                element: '#tablaClientes',
                popover: { title: '2. Cartera y vehículos', description: 'Busca por nombre, cédula, RIF o WhatsApp. También ves cuántos carros tiene registrados cada cliente.', side: 'top' },
            },
        ];
    }

    if (page === 'Vehiculo') {
        return [
            {
                element: '#btnNuevoVehiculo',
                popover: { title: '1. Registrar vehículo', description: 'Vincula la placa a su dueño, elige marca y modelo (o créalos al vuelo con +) y guarda el kilometraje base.', side: 'bottom' },
            },
            {
                element: '#tablaVehiculos',
                popover: { title: '2. Flota del taller', description: 'Filtra al instante por placa, propietario, marca o tipo de combustible.', side: 'top' },
            },
        ];
    }

    if (page === 'Trabajador') {
        return [
            {
                element: '#btnNuevoTrabajador',
                popover: { title: '1. Ficha del trabajador', description: 'Registra al mecánico, recepcionista o administrador con su cédula, especialidad y esquema de pago (50% o fijo).', side: 'bottom' },
            },
            {
                element: '#tablaTrabajadores',
                popover: { title: '2. Personal y acceso web', description: 'Desde aquí ves quién ya tiene cuenta web en el sistema y quién puede asignarse a órdenes o bahías.', side: 'top' },
            },
        ];
    }

    if (page === 'Recepcion') {
        return [
            {
                element: 'section[aria-label="Resumen de recepción"]',
                popover: { title: '1. Estado de recepción', description: 'Mira de un vistazo cuántos carros entraron hoy, cuántos siguen en el taller y cuántas bahías hay libres.', side: 'bottom' },
            },
            {
                element: '.js-rec-filtro-estado',
                popover: { title: '2. Carros en taller o historial', description: 'Alterna entre los vehículos activos hoy y el historial completo de ingresos anteriores.', side: 'bottom' },
            },
            {
                element: '#btnNuevaRecepcion',
                popover: { title: '3. Asistente en 3 pasos', description: 'Abre la recepción guiada: 1) Vehículo y falla, 2) Gasolina, kilometraje, checklist y daños, 3) Fotos y bahía.', side: 'bottom' },
            },
            {
                element: '#tablaRecepciones',
                popover: { title: '4. Hojas de recepción', description: 'Pulsa "Ver ficha" en cualquier carro para revisar su inventario, agregar nuevas fotos o confirmar su ubicación.', side: 'top' },
            },
        ];
    }

    if (mode === 'puestos') {
        return [
            {
                element: 'section[aria-label="Puestos del taller"]',
                popover: { title: 'Espacios del taller', description: 'Aquí ves las 8 bahías internas del galpón (borde azul) y los 2 espacios frontales de espera (borde naranja) con su estado.', side: 'top' },
            },
        ];
    }

    return [
        {
            element: 'section[aria-label="Indicadores principales"]',
            popover: { title: 'Indicadores del Día', description: 'Consulta de un vistazo la tasa BCV vigente, grupos de repuestos, puestos del galpón y formas de cobro.', side: 'bottom' },
        },
        {
            element: 'section[aria-label="Puestos del taller"]',
            popover: { title: 'Espacios del Galpón y Frente', description: 'Revisa rápidamente qué bahías del taller y puestos de espera están disponibles.', side: 'top' },
        },
    ];
}

function ejecutarTutorial(page, mode) {
    const simFn = SIMULACIONES_MODULO[page]?.[mode];
    if (typeof simFn === 'function') {
        simFn();
        return;
    }
    crearDriver(getSteps(page, mode))?.drive();
}

export function initTourManager() {
    $(document).on('click', '.s13-tour-trigger', function () {
        const targetPage = String($(this).data('tourPage') || window.CURRENT_PAGE || 'Dashboard');
        const mode = String($(this).data('tourMode') || 'rapido');

        const drawerEl = document.getElementById('s13HelpDrawer');
        if (drawerEl) {
            bootstrap.Offcanvas.getOrCreateInstance(drawerEl).hide();
        }

        if (targetPage !== window.CURRENT_PAGE && !['menu', 'topbar'].includes(mode)) {
            mostrarToast(`Abriendo "${targetPage}" para iniciar la guía...`, 'info');
            setTimeout(() => {
                window.location.href = `${window.BASE_URL}?page=${encodeURIComponent(targetPage)}&tour=${encodeURIComponent(mode)}`;
            }, 350);
            return;
        }

        setTimeout(() => ejecutarTutorial(targetPage, mode), 240);
    });

    const params = new URLSearchParams(window.location.search);
    const autoTour = params.get('tour');
    if (autoTour) {
        setTimeout(() => ejecutarTutorial(window.CURRENT_PAGE, autoTour), 450);
    }
}
