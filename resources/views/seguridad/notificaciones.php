<?php renderBlock('layouts/app_top', ['activePage' => 'Notificacion', 'pageTitle' => 'Centro de Notificaciones']); ?>

<section class="s13-panel s13-fade-in" aria-label="Listado de notificaciones">
    <div class="s13-panel-head d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h2 class="h6 fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-bell s13-topbar-icon" aria-hidden="true"></i>
                <span>Tus Avisos y Notificaciones</span>
            </h2>
            <p class="s13-muted small mb-0">Tienes <strong id="notifPageUnread" class="s13-tabular"><?= (int) $noLeidas ?></strong> avisos sin leer.</p>
        </div>
        <button type="button" id="btnNotifPageMarcarTodas" class="btn s13-btn-secondary s13-btn-compact text-nowrap">
            <i class="bi bi-check2-all" aria-hidden="true"></i><span>Marcar todas como leídas</span>
        </button>
    </div>

    <div>
        <div class="list-group list-group-flush" id="notifPageList">
            <?php if (empty($notificaciones)): ?>
                <div class="p-4 text-center s13-muted small">No tienes notificaciones registradas todavía.</div>
            <?php else: ?>
                <?php foreach ($notificaciones as $n):
                    $leida = (int) $n['leida'] === 1;
                ?>
                <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-3 py-3 px-4 s13-notif-item <?= $leida ? '' : 'unread' ?>"
                     data-id="<?= e($n['id_notificacion']) ?>">
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="badge <?= $leida ? 's13-badge-neutral' : 's13-badge-info' ?>">
                                <?= $leida ? 'Leída' : 'Nueva' ?>
                            </span>
                            <strong class="small"><?= e($n['titulo']) ?></strong>
                            <small class="s13-muted s13-tabular">· <?= e(formatearFecha((string) $n['fecha_creacion'], 'd/m/Y g:i a')) ?></small>
                        </div>
                        <div class="small s13-muted"><?= e($n['mensaje']) ?></div>
                    </div>
                    <?php if (!$leida): ?>
                    <button type="button" class="btn btn-sm s13-btn-ghost btn-marcar-leida" data-id="<?= e($n['id_notificacion']) ?>">
                        <i class="bi bi-check2" aria-hidden="true"></i><span>Marcar leída</span>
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
