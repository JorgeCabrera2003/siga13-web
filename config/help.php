<?php

declare(strict_types=1);

/**
 * Registro centralizado de Ayuda Contextual por Módulo (OCP / SRP).
 * Cada módulo define únicamente su resumen y sus guías aplicables.
 */
return [
    'modules' => [
        'Dashboard' => [
            'titulo'    => 'Panel Principal',
            'icono'     => 'bi-speedometer2',
            'resumen'   => 'Consulta de un vistazo la tasa del día, los puestos del galpón y las formas de cobro disponibles.',
            'secciones' => [
                [
                    'id'            => 'rapido',
                    'titulo'        => 'Vistazo rápido al Panel',
                    'icono'         => 'bi-compass',
                    'tono'          => 'royal',
                    'descripcion'   => 'Recorre los 4 indicadores principales y el estado general de los espacios del taller.',
                    'tour_page'     => 'Dashboard',
                    'tour_mode'     => 'rapido',
                    'es_simulacion' => false,
                    'texto_boton'   => 'Ver recorrido',
                ],
                [
                    'id'            => 'puestos',
                    'titulo'        => 'Cómo leer los puestos del galpón',
                    'icono'         => 'bi-grid-3x3-gap',
                    'tono'          => 'orange',
                    'descripcion'   => 'Distingue las 8 bahías internas de trabajo y los 2 puestos frontales de espera según su disponibilidad.',
                    'tour_page'     => 'Dashboard',
                    'tour_mode'     => 'puestos',
                    'es_simulacion' => false,
                    'texto_boton'   => 'Señalar puestos',
                ],
            ],
        ],
        'CategoriaRepuesto' => [
            'titulo'    => 'Grupos de Repuestos y Materiales',
            'icono'     => 'bi-tags',
            'resumen'   => 'Organiza las piezas y materiales del taller en grupos claros para encontrarlos rápido en el mostrador.',
            'secciones' => [
                [
                    'id'            => 'rapido',
                    'titulo'        => 'Vistazo rápido al módulo',
                    'icono'         => 'bi-compass',
                    'tono'          => 'royal',
                    'descripcion'   => 'Ubica el buscador instantáneo, el botón para agregar grupos y la tabla con paginación.',
                    'tour_page'     => 'CategoriaRepuesto',
                    'tour_mode'     => 'rapido',
                    'es_simulacion' => false,
                    'texto_boton'   => 'Ver recorrido',
                ],
                [
                    'id'            => 'registrar',
                    'titulo'        => 'Registrar un grupo nuevo',
                    'icono'         => 'bi-plus-circle',
                    'tono'          => 'success',
                    'descripcion'   => 'Abre la ventana de registro, llena un ejemplo paso a paso y te muestra el aviso de éxito que verás al guardar.',
                    'tour_page'     => 'CategoriaRepuesto',
                    'tour_mode'     => 'registrar',
                    'es_simulacion' => true,
                    'texto_boton'   => 'Iniciar práctica',
                ],
                [
                    'id'            => 'modificar',
                    'titulo'        => 'Editar o desactivar un grupo',
                    'icono'         => 'bi-pencil-square',
                    'tono'          => 'orange',
                    'descripcion'   => 'Abre el formulario en modo edición con un ejemplo real, muestra cómo desactivar sin borrar y enseña el aviso final.',
                    'tour_page'     => 'CategoriaRepuesto',
                    'tour_mode'     => 'modificar',
                    'es_simulacion' => true,
                    'texto_boton'   => 'Iniciar práctica',
                ],
                [
                    'id'            => 'eliminar',
                    'titulo'        => 'Buscar al instante y eliminar',
                    'icono'         => 'bi-search',
                    'tono'          => 'danger',
                    'descripcion'   => 'Filtra la tabla escribiendo un ejemplo en vivo y te muestra la ventana de confirmación previa al borrado.',
                    'tour_page'     => 'CategoriaRepuesto',
                    'tour_mode'     => 'eliminar',
                    'es_simulacion' => true,
                    'texto_boton'   => 'Iniciar práctica',
                ],
            ],
        ],
        'Perfil' => [
            'titulo'    => 'Mi Perfil de Usuario',
            'icono'     => 'bi-person-badge',
            'resumen'   => 'Consulta tu ficha de empleado vinculada, ajusta la apariencia del sistema o cambia tu contraseña.',
            'secciones' => [
                [
                    'id'            => 'rapido',
                    'titulo'        => 'Vistazo rápido a tu Perfil',
                    'icono'         => 'bi-compass',
                    'tono'          => 'royal',
                    'descripcion'   => 'Recorre tu resumen de usuario, el selector Claro/Oscuro/Sistema y tus formularios.',
                    'tour_page'     => 'Perfil',
                    'tour_mode'     => 'rapido',
                    'es_simulacion' => false,
                    'texto_boton'   => 'Ver recorrido',
                ],
                [
                    'id'            => 'clave',
                    'titulo'        => 'Cómo cambiar tu contraseña',
                    'icono'         => 'bi-shield-lock',
                    'tono'          => 'orange',
                    'descripcion'   => 'Ingresa tu clave actual y la nueva; usa el botón del ojo para comprobar lo que escribes.',
                    'tour_page'     => 'Perfil',
                    'tour_mode'     => 'clave',
                    'es_simulacion' => false,
                    'texto_boton'   => 'Señalar campos',
                ],
            ],
        ],
        'Notificacion' => [
            'titulo'    => 'Centro de Notificaciones',
            'icono'     => 'bi-bell',
            'resumen'   => 'Revisa tus avisos pendientes del taller y márcalos como leídos de forma individual o masiva.',
            'secciones' => [
                [
                    'id'            => 'rapido',
                    'titulo'        => 'Vistazo rápido a Notificaciones',
                    'icono'         => 'bi-bell',
                    'tono'          => 'royal',
                    'descripcion'   => 'Distingue las notificaciones nuevas de las ya leídas y mantén tu bandeja limpia.',
                    'tour_page'     => 'Notificacion',
                    'tour_mode'     => 'rapido',
                    'es_simulacion' => false,
                    'texto_boton'   => 'Ver recorrido',
                ],
            ],
        ],
    ],

    'general' => [
        [
            'id'            => 'menu',
            'titulo'        => 'Menú lateral, buscador y plegado',
            'icono'         => 'bi-layout-sidebar',
            'tono'          => 'neutral',
            'descripcion'   => 'Filtra módulos escribiendo arriba a la izquierda y usa el botón de plegado para recoger las categorías.',
            'tour_page'     => 'Dashboard',
            'tour_mode'     => 'menu',
            'es_simulacion' => false,
            'texto_boton'   => 'Ver en pantalla',
        ],
        [
            'id'            => 'topbar',
            'titulo'        => 'Avisos, tema y menú de usuario',
            'icono'         => 'bi-sliders',
            'tono'          => 'neutral',
            'descripcion'   => 'Cambia entre modo Claro, Oscuro o Automático, revisa avisos o cierra sesión desde arriba a la derecha.',
            'tour_page'     => 'Dashboard',
            'tour_mode'     => 'topbar',
            'es_simulacion' => false,
            'texto_boton'   => 'Ver en pantalla',
        ],
    ],
];
