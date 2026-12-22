$(() => {
    const $grid = $('#dashBaysGrid');
    const $empty = $('#dashBaysEmpty');
    const $buttons = $('.js-dash-bay-filter');

    if (!$grid.length || !$buttons.length) return;

    function aplicarFiltro(filtro) {
        let visibles = 0;
        $grid.find('[data-dash-bay]').each(function () {
            const $card = $(this);
            const estado = String($card.attr('data-bay-estado') || '');
            const mostrar =
                filtro === 'todos' ||
                (filtro === 'ocupados' && estado === 'ocupado') ||
                (filtro === 'disponibles' && estado === 'disponible');

            $card.toggleClass('d-none', !mostrar);
            if (mostrar) visibles++;
        });

        $empty.toggleClass('d-none', visibles > 0);
    }

    $buttons.on('click', function () {
        const $btn = $(this);
        const filtro = String($btn.attr('data-dash-filter') || 'todos');

        $buttons.removeClass('active').attr('aria-pressed', 'false');
        $btn.addClass('active').attr('aria-pressed', 'true');
        aplicarFiltro(filtro);
    });
});
