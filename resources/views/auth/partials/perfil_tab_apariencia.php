<!-- Pestaña 5 de Perfil: Apariencia del Sistema -->
<section class="tab-pane fade" id="tabPerfilApariencia" role="tabpanel" aria-labelledby="tabBtnApariencia">
    <div class="card">
        <div class="card-header">
            <h3 class="h6 fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-palette" style="color: var(--s13-orange);" aria-hidden="true"></i>
                <span>Tema Visual del Sistema</span>
            </h3>
            <small class="s13-muted">Elige cómo prefieres trabajar en el taller o deja que el sistema se adapte a tu dispositivo.</small>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-12 col-sm-6 col-xl-3">
                    <button type="button" class="s13-theme-card s13-theme-btn" data-theme-value="light">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <div class="d-flex align-items-center gap-2 fw-bold">
                                <i class="bi bi-sun" style="color: var(--s13-status-warning-text);" aria-hidden="true"></i>
                                <span>Modo Claro</span>
                            </div>
                            <span class="s13-theme-status"></span>
                        </div>
                        <div class="small s13-muted">Tarjetas nítidas sobre fondo suave para oficinas iluminadas.</div>
                    </button>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <button type="button" class="s13-theme-card s13-theme-btn" data-theme-value="dark">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <div class="d-flex align-items-center gap-2 fw-bold">
                                <i class="bi bi-moon-stars s13-topbar-icon" aria-hidden="true"></i>
                                <span>Modo Oscuro</span>
                            </div>
                            <span class="s13-theme-status"></span>
                        </div>
                        <div class="small s13-muted">Descansa la vista con tonos oscuros neutros en jornadas largas.</div>
                    </button>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <button type="button" class="s13-theme-card s13-theme-btn" data-theme-value="workshop">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <div class="d-flex align-items-center gap-2 fw-bold">
                                <i class="bi bi-brightness-high-fill" style="color: var(--s13-orange);" aria-hidden="true"></i>
                                <span>Alto Contraste</span>
                            </div>
                            <span class="s13-theme-status"></span>
                        </div>
                        <div class="small s13-muted">Pensado para el piso del taller bajo luz solar fuerte (&gt; 7:1).</div>
                    </button>
                </div>
                <div class="col-12 col-sm-6 col-xl-3">
                    <button type="button" class="s13-theme-card s13-theme-btn" data-theme-value="auto">
                        <div class="d-flex justify-content-between align-items-center w-100">
                            <div class="d-flex align-items-center gap-2 fw-bold">
                                <i class="bi bi-laptop" style="color: var(--s13-status-success-text);" aria-hidden="true"></i>
                                <span>Automático</span>
                            </div>
                            <span class="s13-theme-status"></span>
                        </div>
                        <div class="small s13-muted">Cambia solo según la configuración de tu Windows o teléfono.</div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
