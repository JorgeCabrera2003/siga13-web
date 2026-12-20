        </main>
    </div>
</div>

<!-- Contenedor global de notificaciones Toast (100% local) -->
<div class="toast-container position-fixed top-0 end-0 p-3 mt-5" id="s13ToastContainer" style="z-index: 1080;"></div>

<script>
window.BASE_URL = <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>;
document.getElementById('s13MenuFilter')?.addEventListener('input', (e) => {
    const q = e.target.value.trim().toLowerCase();
    document.querySelectorAll('#s13SidebarNav .s13-menu-group').forEach((grp) => {
        let visible = 0;
        grp.querySelectorAll('.s13-nav-link').forEach((a) => {
            const match = !q || (a.dataset.menuName || '').includes(q);
            a.classList.toggle('d-none', !match);
            if (match) visible++;
        });
        grp.classList.toggle('d-none', visible === 0);
        if (q && visible > 0) grp.querySelector('.collapse')?.classList.add('show');
    });
});
</script>
<script src="<?= BASE_URL ?>assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
