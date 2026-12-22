<!-- Drawer lateral al tocar una bahía ocupada (cero hover, táctil) -->
<?php $canEdit = $canEdit ?? false; ?>
<div class="offcanvas offcanvas-end s13-bahia-drawer" tabindex="-1" id="offcanvasBahia" aria-labelledby="offcanvasBahiaTitulo">
    <div class="offcanvas-header border-bottom">
        <div>
            <span class="badge s13-badge-info mb-1 s13-tabular" id="drawerCodigoPuesto">B-01</span>
            <h5 class="offcanvas-title fw-bold mb-0" id="drawerNombrePuesto">Bahía</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column gap-3">
        <!-- Tarjeta del vehículo -->
        <div class="s13-locked-field">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div>
                    <span class="s13-plate-tag" id="drawerPlaca">ABC-123</span>
                    <div class="fw-bold fs-6 mt-2" id="drawerVehiculo">—</div>
                    <div class="small s13-muted s13-tabular" id="drawerColorKm">—</div>
                </div>
                <span class="badge s13-badge-neutral s13-tabular" id="drawerCodigoOrden">OT-000</span>
            </div>
            <div class="small pt-2 border-top d-flex flex-column gap-1">
                <div class="d-flex align-items-center gap-1"><i class="bi bi-person s13-topbar-icon" aria-hidden="true"></i><strong>Cliente:</strong> <span id="drawerCliente">—</span></div>
                <div class="d-flex align-items-center gap-1"><i class="bi bi-telephone" style="color: var(--s13-status-success-text);" aria-hidden="true"></i><strong>Teléfono:</strong> <span id="drawerTelefono" class="s13-tabular">—</span></div>
                <div class="d-flex align-items-center gap-1"><i class="bi bi-clock s13-muted" aria-hidden="true"></i><strong>Ingreso:</strong> <span id="drawerIngreso" class="s13-tabular">—</span></div>
            </div>
        </div>

        <!-- Falla reportada -->
        <div>
            <div class="small fw-semibold mb-1">Falla reportada al ingresar</div>
            <div class="s13-locked-field small s13-muted py-2 px-3" id="drawerFalla">—</div>
        </div>

        <!-- Formulario rápido de avance -->
        <form id="formAvanceBahia" class="d-flex flex-column gap-3">
            <input type="hidden" id="adv_id_orden">
            <input type="hidden" id="adv_id_puesto">
            <div>
                <label for="adv_estado_orden" class="form-label mb-1">Estado del trabajo</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-flag" aria-hidden="true"></i></span>
                    <select id="adv_estado_orden" class="form-select">
                        <option value="Recepcionada">Recepcionada (en espera)</option>
                        <option value="En_Diagnostico">En Diagnóstico Técnico</option>
                        <option value="Presupuestada">Presupuestada</option>
                        <option value="En_Reparacion">En Reparación</option>
                        <option value="Listo_Entrega">Listo para Entregar</option>
                    </select>
                </div>
            </div>
            <div>
                <label for="adv_mecanico" class="form-label mb-1">Mecánico responsable</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-wrench-adjustable" aria-hidden="true"></i></span>
                    <select id="adv_mecanico" class="form-select"></select>
                </div>
            </div>
            <div>
                <label for="adv_fecha_ingreso" class="form-label mb-1">Fecha de ingreso al taller</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-calendar-event" aria-hidden="true"></i></span>
                    <input type="date" id="adv_fecha_ingreso" class="form-control" max="<?= date('Y-m-d') ?>">
                </div>
            </div>
            <div>
                <label for="adv_diagnostico" class="form-label mb-1">Nota técnica <span class="s13-muted fw-normal">(opcional)</span></label>
                <div class="input-group s13-input-group-top">
                    <span class="input-group-text"><i class="bi bi-clipboard2-pulse" aria-hidden="true"></i></span>
                    <textarea id="adv_diagnostico" class="form-control" rows="2" maxlength="800" placeholder="Ej. Pastillas delanteras listas."></textarea>
                </div>
            </div>
            <?php if ($canEdit): ?>
            <button type="submit" class="btn s13-btn-primary s13-btn-lg w-100">
                <i class="bi bi-check2-circle" aria-hidden="true"></i><span>Guardar Avance</span>
            </button>
            <?php endif; ?>
        </form>

        <!-- Acciones físicas del puesto -->
        <?php if ($canEdit): ?>
        <div class="mt-auto pt-3 border-top d-flex flex-column gap-2">
            <button type="button" id="btnIniciarTraslado" class="btn s13-btn-secondary s13-btn-lg w-100">
                <i class="bi bi-arrows-move" aria-hidden="true"></i><span>Mover de Puesto</span>
            </button>
            <button type="button" id="btnLiberarBahia" class="btn s13-btn-secondary s13-btn-danger-soft s13-btn-lg w-100">
                <i class="bi bi-box-arrow-right" aria-hidden="true"></i><span>Sacar Vehículo</span>
            </button>
        </div>
        <?php endif; ?>
    </div>
</div>
