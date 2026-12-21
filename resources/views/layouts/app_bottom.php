        </main>
    </div>
</div>

<!-- Contenedor global de notificaciones Toast (100% local) -->
<div class="toast-container position-fixed top-0 end-0 p-3 mt-5" id="s13ToastContainer" style="z-index: 1080;"></div>

<script>window.BASE_URL = <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>;</script>
<script src="<?= assetUrl('vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= assetUrl('vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= assetUrl('vendor/datatables/dataTables.min.js') ?>"></script>
<script src="<?= assetUrl('vendor/datatables/dataTables.bootstrap5.min.js') ?>"></script>
<script>
$(() => {
    $('#s13MenuFilter').on('input', function () {
        const q = $(this).val().trim().toLowerCase();
        $('#s13SidebarNav .s13-menu-group').each(function () {
            const $grp = $(this);
            let visible = 0;
            $grp.find('.s13-nav-link').each(function () {
                const match = !q || String($(this).data('menuName') || '').includes(q);
                $(this).toggleClass('d-none', !match);
                if (match) visible++;
            });
            $grp.toggleClass('d-none', visible === 0);
            if (q && visible > 0) $grp.find('.collapse').addClass('show');
        });
    });
});
</script>
</body>
</html>
