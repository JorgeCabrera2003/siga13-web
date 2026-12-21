<!-- Modal de ayuda bajo demanda para pantalla de ingreso -->
<div class="modal fade" id="modalAyudaAcceso" tabindex="-1" aria-labelledby="modalAyudaAccesoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <?php renderBlock('partials/modal_header', [
                'idTitulo' => 'modalAyudaAccesoTitulo',
                'titulo'   => '¿Problemas para ingresar?',
            ]); ?>
            <div class="modal-body small s13-muted">
                <p class="mb-2">
                    <strong style="color: var(--s13-ink);"><i class="bi bi-key me-1 text-primary"></i>¿Olvidaste tu contraseña o clave de acceso?</strong><br>
                    Por seguridad del taller, el restablecimiento de claves lo realiza directamente el <strong style="color: var(--s13-ink);">Gerente General</strong> desde el módulo de usuarios.
                </p>
                <p class="mb-0">
                    <strong style="color: var(--s13-ink);"><i class="bi bi-person-plus me-1 text-primary"></i>¿Aún no tienes usuario?</strong><br>
                    Solicita tu usuario asignado en administración para acceder según tu rol en el taller.
                </p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn s13-btn-primary btn-sm px-3" data-bs-dismiss="modal">
                    <i class="bi bi-check2 me-1"></i>Entendido
                </button>
            </div>
        </div>
    </div>
</div>
