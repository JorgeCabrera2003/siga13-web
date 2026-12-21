<!-- Modal Detalle Legible de Auditoría -->
<div class="modal fade" id="modalDetalleBitacora" tabindex="-1" aria-labelledby="modalDetalleBitacoraTitulo" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 620px;">
        <div class="modal-content">
            <?php renderBlock('partials/modal_header', [
                'idTitulo'   => 'modalDetalleBitacoraTitulo',
                'titulo'     => 'Detalle del Movimiento',
                'tag'        => 'h2',
                'titleClass' => 'modal-title h6 fw-bold mb-0',
            ]); ?>
            <div class="modal-body" id="bitaDetalleBody">
                <div class="text-center py-4 s13-muted small">Cargando información...</div>
            </div>
            <?php renderBlock('partials/modal_footer', ['soloCerrar' => true]); ?>
        </div>
    </div>
</div>
