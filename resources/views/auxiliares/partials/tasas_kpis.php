<!-- Indicadores KPI en vivo de Tasa BCV y USDT -->
<section aria-label="Indicadores de tasa cambiaria" class="row g-2 mb-3 s13-stagger">
    <?php
    renderBlock('partials/kpi_mini', [
        'colClass' => 'col-12 col-sm-6 col-xl-3',
        'iconBg'   => 'royal',
        'icon'     => 'bi-bank',
        'label'    => 'Dólar Oficial (BCV)',
        'valHtml'  => '<span id="kpiTasaBcv">Bs —</span>',
        'subHtml'  => '<span id="kpiFechaBcv">Cargando...</span>',
    ]);
    renderBlock('partials/kpi_mini', [
        'colClass'  => 'col-12 col-sm-6 col-xl-3',
        'cardClass' => 'accent',
        'iconBg'    => 'accent',
        'icon'      => 'bi-currency-dollar',
        'label'     => 'Dólar USDT (Binance)',
        'valHtml'   => '<span id="kpiTasaUsdt">Bs —</span>',
        'subHtml'   => '<span id="kpiFuenteUsdt">Mercado cripto</span>',
    ]);
    renderBlock('partials/kpi_mini', [
        'colClass'  => 'col-12 col-sm-6 col-xl-3',
        'cardClass' => 'neutral',
        'iconBg'    => 'neutral',
        'icon'      => 'bi-percent',
        'label'     => 'Brecha USDT vs BCV',
        'valHtml'   => '<span id="kpiBrecha">—</span>',
        'subHtml'   => '<span id="kpiBrechaBs">Diferencia actual</span>',
    ]);
    renderBlock('partials/kpi_mini', [
        'colClass'  => 'col-12 col-sm-6 col-xl-3',
        'cardClass' => 'success',
        'iconBg'    => 'success',
        'icon'      => 'bi-clock-history',
        'label'     => 'Sincronización (VET)',
        'valHtml'   => '2 veces al día',
        'subHtml'   => '09:05 a.m. · 05:05 p.m.',
    ]);
    ?>
</section>
