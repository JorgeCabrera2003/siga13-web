import { mostrarToast } from './MensajeriaHelper.js';

/**
 * Motor de Tutoriales Interactivos con Driver.js (100% local).
 * Las simulaciones muestran cómo llenar formularios y alertas sin enviar ni guardar datos en el servidor.
 */
function crearDriver(steps, onFinishCleanup = null) {
    const driverFn = window.driver?.js?.driver;
    if (!driverFn) {
        mostrarToast('No se pudo cargar la librería de tutoriales.', 'error');
        return null;
    }

    const d = driverFn({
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
    return d;
}

function simularCategoriaRegistrar() {
    const $modalEl = $('#modalCategoria');
    const $form = $('#formCategoria');
    if (!$modalEl.length || !$form.length) {
        mostrarToast('Abre primero la pantalla Grupos de Repuestos para ver este tutorial.', 'error');
        return;
    }

    const modal = bootstrap.Modal.getOrCreateInstance($modalEl[0]);
    const limpiarDemo = () => {
        modal.hide();
        $form[0].reset();
        $form.find('.is-valid, .is-invalid').removeClass('is-valid is-invalid');
        $('#id_categoria').val('');
        $('#wrapEstado').addClass('d-none');
    };

    const d = crearDriver([
        {
            element: '#btnNuevaCategoria',
            popover: {
                title: '1. Abrir formulario de registro',
                description: 'Haz clic en "Agregar Nuevo Grupo" para abrir la ventana de registro.',
                side: 'bottom',
            },
            onHighlightStarted: () => {
                limpiarDemo();
            },
        },
        {
            element: '#nombre_categoria',
            popover: {
                title: '2. Escribir un nombre claro',
                description: 'Simulación: escribimos "Bujías y Encendido". El borde verde indica que el texto es válido.',
                side: 'bottom',
            },
            onHighlightStarted: () => {
                $modalEl.one('shown.bs.modal', () => {
                    $('#modalCategoriaTitulo').text('Agregar Grupo (Simulación)');
                    $('#nombre_categoria').val('Bujías y Encendido').trigger('input');
                    d.refresh();
                });
                modal.show();
            },
        },
        {
            element: '#tipo',
            popover: {
                title: '3. Elegir qué agrupa',
                description: 'Selecciona "Repuesto" si es para vender/instalar, o "Material de uso en taller" si es consumible como silicón.',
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
                description: 'Simulación: agregamos una nota breve para identificar rápidamente qué piezas van aquí.',
                side: 'top',
            },
            onHighlightStarted: () => {
                $('#descripcion').val('Bujías de iridio, bobinas y cables de encendido').trigger('input');
            },
        },
        {
            element: '#btnGuardarCategoria',
            popover: {
                title: '5. Guardar (Fin de simulación)',
                description: 'En el uso real, al pulsar Guardar se almacena en el sistema. En esta práctica NO enviamos nada al servidor.',
                side: 'top',
            },
        },
    ], () => {
        limpiarDemo();
        mostrarToast('Simulación completada: ningún dato fue enviado ni guardado.');
    });

    d?.drive();
}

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
                popover: { title: 'Botón de Ayuda', description: 'Disponible en todo el sistema para abrir este manual y tutoriales guiados.', side: 'bottom' },
            },
            {
                element: '#s13NotifDropdownBtn',
                popover: { title: 'Centro de avisos', description: 'Aquí aparecen alertas y avisos importantes del taller. El número rojo indica los pendientes por leer.', side: 'bottom' },
            },
            {
                element: '#s13UserDropdownBtn',
                popover: { title: 'Tu usuario y apariencia', description: 'Haz clic para ver tu rol, cambiar entre Modo Claro / Oscuro / Sistema, entrar a tu Perfil o Cerrar Sesión.', side: 'bottom' },
            },
        ];
    }

    if (page === 'CategoriaRepuesto') {
        if (mode === 'modificar') {
            return [
                {
                    element: '#tablaCategorias',
                    popover: { title: '1. Ubica el grupo', description: 'Busca en la tabla el grupo que deseas corregir o actualizar.', side: 'top' },
                },
                {
                    element: '.btn-editar',
                    popover: { title: '2. Pulsa "Editar"', description: 'Se abrirá la ventana con los datos cargados y el campo "¿Sigue en uso?" por si deseas desactivarlo temporalmente.', side: 'left' },
                },
            ];
        }
        if (mode === 'eliminar') {
            return [
                {
                    element: '#filtroCategoria',
                    popover: { title: '1. Filtrado instantáneo', description: 'Solo escribe cualquier palabra (ej. "Frenos") y la tabla se filtra al instante sin presionar Enter ni elegir columnas.', side: 'bottom' },
                },
                {
                    element: '.btn-eliminar',
                    popover: { title: '2. Eliminar con confirmación', description: 'Al pulsar "Eliminar", el sistema siempre pide confirmación para evitar borrados por error.', side: 'left' },
                },
            ];
        }
        return [
            {
                element: '#filtroCategoria',
                popover: { title: 'Buscador rápido', description: 'Escribe aquí para filtrar grupos en tiempo real por nombre, tipo o descripción.', side: 'bottom' },
            },
            {
                element: '#btnNuevaCategoria',
                popover: { title: 'Crear nuevo grupo', description: 'Pulsa este botón naranja cuando necesites agregar una nueva familia de repuestos o materiales.', side: 'bottom' },
            },
            {
                element: '#tablaCategorias',
                popover: { title: 'Tabla con paginación', description: 'Visualiza los grupos ordenados, navega entre páginas y edita o elimina fácilmente desde la derecha.', side: 'top' },
            },
        ];
    }

    if (page === 'Perfil') {
        if (mode === 'clave') {
            return [
                {
                    element: '#pass_actual',
                    popover: { title: '1. Tu contraseña actual', description: 'Escribe la clave con la que entraste hoy. Puedes usar el botón del ojo para comprobarla.', side: 'left' },
                },
                {
                    element: '#pass_nueva',
                    popover: { title: '2. Nueva contraseña', description: 'Escribe la nueva clave (mínimo 4 caracteres) y pulsa Actualizar Contraseña.', side: 'left' },
                },
            ];
        }
        return [
            {
                element: 'section[aria-label="Resumen de usuario"]',
                popover: { title: 'Tu identidad en SIGA13', description: 'Muestra tu usuario, rol, cédula y fecha de último ingreso.', side: 'right' },
            },
            {
                element: 'section[aria-label="Apariencia del sistema"]',
                popover: { title: 'Modo Claro, Oscuro o Sistema', description: 'Personaliza los colores o deja que SIGA13 siga automáticamente el tema de Windows o tu teléfono.', side: 'top' },
            },
            {
                element: '#formPerfilPassword',
                popover: { title: 'Seguridad de tu clave', description: 'Aquí puedes actualizar tu contraseña cuando lo necesites.', side: 'left' },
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

    if (mode === 'puestos') {
        return [
            {
                element: 'section[aria-label="Puestos del taller"]',
                popover: { title: 'Espacios del taller', description: 'Aquí ves las 8 bahías internas del galpón (borde azul) y los 2 espacios frontales de espera (borde naranja) con su estado.', side: 'top' },
            },
        ];
    }

    // Default: Dashboard vistazo rápido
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

export function initTourManager() {
    $(document).on('click', '.s13-tour-trigger', function () {
        const targetPage = String($(this).data('tourPage') || window.CURRENT_PAGE || 'Dashboard');
        const mode = String($(this).data('tourMode') || 'rapido');

        const drawerEl = document.getElementById('s13HelpDrawer');
        if (drawerEl) {
            bootstrap.Offcanvas.getOrCreateInstance(drawerEl).hide();
        }

        // Si el usuario pide tutorial de un módulo distinto al actual (excepto menú/topbar), lo guiamos con claridad
        if (targetPage !== window.CURRENT_PAGE && !['menu', 'topbar'].includes(mode)) {
            mostrarToast(`Abriendo "${targetPage}" para iniciar el tutorial...`);
            setTimeout(() => {
                window.location.href = `${window.BASE_URL}?page=${encodeURIComponent(targetPage)}&tour=${encodeURIComponent(mode)}`;
            }, 350);
            return;
        }

        setTimeout(() => {
            if (targetPage === 'CategoriaRepuesto' && mode === 'registrar') {
                simularCategoriaRegistrar();
                return;
            }
            const steps = getSteps(targetPage, mode);
            const d = crearDriver(steps);
            d?.drive();
        }, 240);
    });

    // Auto-lanzar tutorial si viene redirigido con ?tour=...
    const params = new URLSearchParams(window.location.search);
    const autoTour = params.get('tour');
    if (autoTour) {
        setTimeout(() => {
            if (window.CURRENT_PAGE === 'CategoriaRepuesto' && autoTour === 'registrar') {
                simularCategoriaRegistrar();
            } else {
                crearDriver(getSteps(window.CURRENT_PAGE, autoTour))?.drive();
            }
        }, 450);
    }
}
