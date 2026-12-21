<?php
/**
 * Centro de Ayuda Lateral (Offcanvas derecha -> izquierda) con Manual de Usuario + Tutoriales Driver.js.
 */
$currentPage = $activePage ?? 'Dashboard';
?>
<aside class="offcanvas offcanvas-end s13-help-drawer" tabindex="-1" id="s13HelpDrawer" aria-labelledby="s13HelpDrawerLabel">
    <div class="offcanvas-header border-bottom">
        <div>
            <div class="small text-primary fw-semibold"><i class="bi bi-life-preserver me-1"></i>Guía Interactiva</div>
            <h2 class="offcanvas-title h5 fw-bold mb-0" id="s13HelpDrawerLabel">Centro de Ayuda y Tutoriales</h2>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>

    <div class="offcanvas-body p-4">
        <div class="alert alert-primary d-flex align-items-center justify-content-between gap-2 py-2 px-3 small mb-4">
            <span><i class="bi bi-compass me-1"></i>Pantalla actual: <strong><?= e($pageTitle ?? $currentPage) ?></strong></span>
            <button type="button" class="btn btn-primary btn-sm s13-tour-trigger" data-tour-page="<?= e($currentPage) ?>" data-tour-mode="rapido">
                <i class="bi bi-play-circle me-1"></i>Vistazo rápido
            </button>
        </div>

        <p class="small text-muted mb-3">
            Elige una sección para leer cómo funciona o inicia un tutorial paso a paso en pantalla (las prácticas nunca envían ni borran datos reales).
        </p>

        <div class="accordion" id="s13HelpAccordion">
            <!-- Sección 1: Dashboard y Menú -->
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button <?= $currentPage === 'Dashboard' ? '' : 'collapsed' ?> fw-semibold" type="button"
                            data-bs-toggle="collapse" data-bs-target="#helpSecDashboard">
                        <i class="bi bi-speedometer2 me-2 text-primary"></i>Inicio, Menú Lateral y Barra Superior
                    </button>
                </h3>
                <div id="helpSecDashboard" class="accordion-collapse collapse <?= $currentPage === 'Dashboard' ? 'show' : '' ?>" data-bs-parent="#s13HelpAccordion">
                    <div class="accordion-body small">
                        <p class="text-muted mb-3">
                            Desde el inicio ves la tasa BCV del día, los puestos libres en el galpón y las últimas acciones realizadas. Usa el buscador izquierdo para hallar cualquier módulo al instante o el botón de plegado para recoger las categorías.
                        </p>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm text-start s13-tour-trigger" data-tour-page="Dashboard" data-tour-mode="rapido">
                                <i class="bi bi-play-fill me-1"></i>1. Vistazo rápido del Dashboard
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm text-start s13-tour-trigger" data-tour-page="Dashboard" data-tour-mode="menu">
                                <i class="bi bi-layout-sidebar me-1"></i>2. Cómo usar el menú lateral, filtro y plegado
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm text-start s13-tour-trigger" data-tour-page="Dashboard" data-tour-mode="topbar">
                                <i class="bi bi-sliders me-1"></i>3. Usar notificaciones, perfil y modo claro/oscuro
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección 2: Grupos de Repuestos -->
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button <?= $currentPage === 'CategoriaRepuesto' ? '' : 'collapsed' ?> fw-semibold" type="button"
                            data-bs-toggle="collapse" data-bs-target="#helpSecCategorias">
                        <i class="bi bi-tags me-2 text-warning"></i>Grupos de Repuestos y Materiales
                    </button>
                </h3>
                <div id="helpSecCategorias" class="accordion-collapse collapse <?= $currentPage === 'CategoriaRepuesto' ? 'show' : '' ?>" data-bs-parent="#s13HelpAccordion">
                    <div class="accordion-body small">
                        <p class="text-muted mb-3">
                            Aquí organizas tus piezas y materiales del taller en grupos fáciles de buscar (Frenos, Aceites, Sensores, Consumibles). Puedes buscar escribiendo cualquier palabra sin usar filtros complicados.
                        </p>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm text-start s13-tour-trigger" data-tour-page="CategoriaRepuesto" data-tour-mode="rapido">
                                <i class="bi bi-play-fill me-1"></i>1. Vistazo rápido al módulo
                            </button>
                            <button type="button" class="btn btn-outline-success btn-sm text-start s13-tour-trigger" data-tour-page="CategoriaRepuesto" data-tour-mode="registrar">
                                <i class="bi bi-plus-circle me-1"></i>2. Cómo registrar un grupo nuevo (simulación)
                            </button>
                            <button type="button" class="btn btn-outline-warning btn-sm text-start s13-tour-trigger" data-tour-page="CategoriaRepuesto" data-tour-mode="modificar">
                                <i class="bi bi-pencil-square me-1"></i>3. Cómo editar un grupo existente (simulación)
                            </button>
                            <button type="button" class="btn btn-outline-danger btn-sm text-start s13-tour-trigger" data-tour-page="CategoriaRepuesto" data-tour-mode="eliminar">
                                <i class="bi bi-trash me-1"></i>4. Cómo buscar rápido o eliminar un grupo (simulación)
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección 3: Perfil y Apariencia -->
            <div class="accordion-item">
                <h3 class="accordion-header">
                    <button class="accordion-button <?= $currentPage === 'Perfil' ? '' : 'collapsed' ?> fw-semibold" type="button"
                            data-bs-toggle="collapse" data-bs-target="#helpSecPerfil">
                        <i class="bi bi-person-gear me-2 text-info"></i>Mi Perfil, Tema y Notificaciones
                    </button>
                </h3>
                <div id="helpSecPerfil" class="accordion-collapse collapse <?= $currentPage === 'Perfil' ? 'show' : '' ?>" data-bs-parent="#s13HelpAccordion">
                    <div class="accordion-body small">
                        <p class="text-muted mb-3">
                            En el menú superior derecho puedes cambiar entre <strong>Modo Claro</strong>, <strong>Modo Oscuro</strong> o <strong>Automático</strong> (se adapta a tu Windows o teléfono), entrar a tu Perfil o revisar tus avisos recientes en la campana.
                        </p>
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-outline-primary btn-sm text-start s13-tour-trigger" data-tour-page="Perfil" data-tour-mode="rapido">
                                <i class="bi bi-play-fill me-1"></i>1. Vistazo rápido a Perfil y Apariencia
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</aside>
