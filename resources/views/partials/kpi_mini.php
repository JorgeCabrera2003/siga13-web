<?php
/**
 * Componente reutilizable: Tarjeta KPI compacta (.s13-kpi-mini).
 * Parámetros:
 *  - colClass (ej. 'col-12 col-sm-6 col-xl-3')
 *  - cardClass (ej. 'success', 'accent', 'neutral', '')
 *  - iconBg (ej. 'royal', 'success', 'accent', 'orange', 'neutral')
 *  - icon (ej. 'bi-bank')
 *  - label, valHtml (HTML seguro armado en el caller), subHtml (opcional)
 *  - cardId, tooltip (opcionales)
 */
$colClass = $colClass ?? 'col-12 col-md-4';
$cardClass = trim('s13-kpi-mini h-100 ' . ($cardClass ?? ''));
$iconBg = $iconBg ?? 'royal';
$cardIdAttr = !empty($cardId) ? ' id="' . e($cardId) . '"' : '';
$tooltipAttr = !empty($tooltip) ? ' data-bs-toggle="tooltip" title="' . e($tooltip) . '"' : '';
?>
<article class="<?= e($colClass) ?>">
    <div class="<?= e($cardClass) ?>"<?= $cardIdAttr . $tooltipAttr ?>>
        <span class="s13-kpi-icon <?= e($iconBg) ?>"><i class="bi <?= e($icon ?? 'bi-bar-chart') ?>"></i></span>
        <div class="min-width-0">
            <div class="s13-kpi-mini-label"><?= e($label ?? '') ?></div>
            <div class="s13-kpi-mini-val s13-tabular"><?= $valHtml ?? '—' ?></div>
            <?php if (!empty($subHtml)): ?>
                <div class="s13-kpi-mini-sub text-truncate"><?= $subHtml ?></div>
            <?php endif; ?>
        </div>
    </div>
</article>
