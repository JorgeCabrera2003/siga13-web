<!-- Modal Atajo Rápido: Nueva Especialidad sin salir del formulario -->
<div class="modal fade" id="modalAtajoEspecialidad" tabindex="-1" aria-labelledby="modalAtajoEspecialidadTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <form id="formAtajoEspecialidad" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalAtajoEspecialidadTitulo', 'titulo' => 'Nueva Especialidad']); ?>
            <div class="modal-body">
                <div class="mb-2">
                    <label for="atajo_nombre_especialidad" class="form-label fw-semibold small">Nombre de la especialidad <span class="s13-req">*</span></label>
                    <input type="text" id="atajo_nombre_especialidad" class="form-control" maxlength="80" placeholder="Ej. Inyección Electrónica" required>
                    <div class="invalid-feedback">Escribe un nombre válido (mínimo 3 letras).</div>
                </div>
                <div>
                    <label for="atajo_desc_especialidad" class="form-label fw-semibold small">Detalle corto <span class="s13-muted fw-normal">(opc.)</span></label>
                    <input type="text" id="atajo_desc_especialidad" class="form-control form-control-sm" maxlength="160" placeholder="Ej. Diagnóstico computarizado">
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarAtajoEspecialidad', 'textoGuardar' => 'Crear y Usar']); ?>
        </form>
    </div>
</div>
