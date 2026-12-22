<!-- Modal de ayuda bajo demanda para pantalla de ingreso -->
<div class="modal fade" id="modalAyudaAcceso" tabindex="-1" aria-labelledby="modalAyudaAccesoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <?php renderBlock('partials/modal_header', [
                'idTitulo' => 'modalAyudaAccesoTitulo',
                'titulo'   => '¿Problemas para ingresar?',
            ]); ?>
            <div class="modal-body small s13-muted">
                <p class="mb-3">
                    <strong class="d-inline-flex align-items-center gap-1" style="color: var(--s13-text-primary);">
                        <i class="bi bi-key s13-topbar-icon" aria-hidden="true"></i>
                        <span>¿Olvidaste tu contraseña o clave de acceso?</span>
                    </strong><br>
                    Por seguridad del taller, el restablecimiento de claves lo realiza directamente el <strong style="color: var(--s13-text-primary);">Gerente General</strong> desde el módulo de usuarios.
                </p>
                <p class="mb-0">
                    <strong class="d-inline-flex align-items-center gap-1" style="color: var(--s13-text-primary);">
                        <i class="bi bi-person-plus s13-topbar-icon" aria-hidden="true"></i>
                        <span>¿Aún no tienes usuario?</span>
                    </strong><br>
                    Solicita tu usuario asignado en administración para acceder según tu rol en el taller.
                </p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn s13-btn-primary btn-sm" data-bs-dismiss="modal">
                    <i class="bi bi-check2" aria-hidden="true"></i>
                    <span>Entendido</span>
                </button>
            </div>
        </div>
    </div>
</div>
