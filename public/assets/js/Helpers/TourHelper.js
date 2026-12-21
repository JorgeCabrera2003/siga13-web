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
        return [
            {
                element: '#galponGrid',
                popover: { title: 'Bahías internas del Galpón', description: 'Toca un puesto verde para ingresar un vehículo, o toca un carro estacionado para actualizar su avance, moverlo o darle salida.', side: 'top' },
            },
            {
                element: '#frenteGrid',
                popover: { title: 'Espera temporal al frente', description: 'Cuando el galpón esté lleno, ubica temporalmente el vehículo al frente y luego muévelo adentro.', side: 'top' },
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
