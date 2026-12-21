<?php renderBlock('layouts/app_top', ['activePage' => 'Notificacion', 'pageTitle' => 'Centro de Notificaciones']); ?>

<section class="card border-0 shadow-sm" aria-label="Listado de notificaciones">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h6 fw-bold mb-0"><i class="bi bi-bell me-2 text-primary"></i>Tus Avisos y Notificaciones</h2>
            <small class="s13-muted">Tienes <strong id="notifPageUnread"><?= (int) $noLeidas ?></strong> avisos sin leer.</small>
        </div>
        <button type="button" id="btnNotifPageMarcarTodas" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-check2-all me-1"></i>Marcar todas como leídas
        </button>
    </div>

    <div class="card-body p-0">
        <div class="list-group list-group-flush" id="notifPageList">
            <?php if (empty($notificaciones)): ?>
                <div class="p-4 text-center text-muted small">No tienes notificaciones registradas todavía.</div>
            <?php else: ?>
                <?php foreach ($notificaciones as $n):
                    $leida = (int) $n['leida'] === 1;
                ?>
                <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-3 py-3 px-4 s13-notif-item <?= $leida ? '' : 'unread' ?>"
                     data-id="<?= e($n['id_notificacion']) ?>">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge <?= $leida ? 'bg-secondary-subtle text-secondary-emphasis' : 'bg-primary text-white' ?>">
                                <?= $leida ? 'Leída' : 'Nueva' ?>
                            </span>
                            <strong class="small"><?= e($n['titulo']) ?></strong>
                            <small class="text-muted">· <?= e(formatearFecha((string) $n['fecha_creacion'], 'd/m/Y g:i a')) ?></small>
                        </div>
                        <div class="small text-muted"><?= e($n['mensaje']) ?></div>
                    </div>
                    <?php if (!$leida): ?>
                    <button type="button" class="btn btn-sm btn-outline-primary btn-marcar-leida" data-id="<?= e($n['id_notificacion']) ?>">
                        <i class="bi bi-check2 me-1"></i>Marcar leída
                    </button>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<script type="module" src="<?= assetUrl('js/Handlers/NotificacionHandler.js') ?>"></script>
<?php renderBlock('layouts/app_bottom'); ?>
