<!-- Modal Atajo Rápido: Nuevo Cargo sin salir del formulario -->
<div class="modal fade" id="modalAtajoCargo" tabindex="-1" aria-labelledby="modalAtajoCargoTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <form id="formAtajoCargo" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalAtajoCargoTitulo', 'titulo' => 'Nuevo Cargo']); ?>
            <div class="modal-body">
                <div class="mb-2">
                    <label for="atajo_nombre_cargo" class="form-label fw-semibold small">Nombre del cargo <span class="s13-req">*</span></label>
                    <input type="text" id="atajo_nombre_cargo" class="form-control" maxlength="80" placeholder="Ej. Electricista Senior" required>
                    <div class="invalid-feedback">Escribe un nombre válido (mínimo 3 letras).</div>
                </div>
                <div>
                    <label for="atajo_cargo_operativo" class="form-label fw-semibold small">Área de trabajo</label>
                    <select id="atajo_cargo_operativo" class="form-select form-select-sm">
                        <option value="1">Operativo en taller</option>
                        <option value="0">Administrativo / Oficina</option>
                    </select>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarAtajoCargo', 'textoGuardar' => 'Crear y Usar']); ?>
        </form>
    </div>
</div>
