<!-- Atajo Modal: Agregar Nueva Marca sin salir del Control de Bahías -->
<div class="modal fade" id="modalAtajoMarca" tabindex="-1" aria-labelledby="modalAtajoMarcaTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
        <form id="formAtajoMarca" class="modal-content" novalidate>
            <?php renderBlock('partials/modal_header', ['idTitulo' => 'modalAtajoMarcaTitulo', 'titulo' => 'Agregar Nueva Marca']); ?>
            <div class="modal-body">
                <label for="atajo_nombre_marca" class="form-label fw-semibold small">Nombre de la marca <span class="s13-req">*</span></label>
                <div class="input-group has-validation">
                    <span class="input-group-text"><i class="bi bi-tag" aria-hidden="true"></i></span>
                    <input type="text" id="atajo_nombre_marca" class="form-control" maxlength="50" required placeholder="Ej. Mazda, Jeep, Suzuki">
                    <div class="invalid-feedback">Usa entre 2 y 60 caracteres válidos.</div>
                </div>
            </div>
            <?php renderBlock('partials/modal_footer', ['btnGuardarId' => 'btnGuardarAtajoMarca', 'textoGuardar' => 'Guardar Marca']); ?>
        </form>
    </div>
</div>
