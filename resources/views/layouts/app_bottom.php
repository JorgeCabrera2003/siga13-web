        </main>
    </div>
</div>

<?php renderBlock('partials/help_drawer', ['activePage' => $activePage ?? 'Dashboard', 'pageTitle' => $pageTitle ?? 'Panel']); ?>

<!-- Contenedor global de notificaciones Toast (100% local) -->
<div class="toast-container position-fixed top-0 end-0 p-3 mt-5" id="s13ToastContainer" style="z-index: 1080;"></div>

<script>
window.BASE_URL = <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>;
window.CURRENT_PAGE = <?= json_encode($activePage ?? 'Dashboard') ?>;
</script>
<script src="<?= assetUrl('vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= assetUrl('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= assetUrl('vendor/tom-select/tom-select.complete.min.js') ?>"></script>
<script src="<?= assetUrl('vendor/datatables/dataTables.min.js') ?>"></script>
<script src="<?= assetUrl('vendor/datatables/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?= assetUrl('vendor/driverjs/driver.js.iife.js') ?>"></script>
<script src="<?= assetUrl('vendor/sweetalert2/sweetalert2.all.min.js') ?>"></script>
<script src="<?= assetUrl('vendor/gsap/gsap.min.js') ?>"></script>
<script src="<?= assetUrl('vendor/gsap/Flip.min.js') ?>"></script>
<script type="module" src="<?= assetUrl('js/Handlers/LayoutHandler.js') ?>"></script>
</body>
</html>
