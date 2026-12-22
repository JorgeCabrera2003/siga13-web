import {
    listarTasas,
    sincronizarTasasApi,
    registrarTasaManual,
} from '../Controllers/TasaBcvController.js';
import { validarCampo, vincularCamposValidados, limpiarValidacion } from '../Helpers/ValidadorHelper.js';
import { mostrarToast, setBotonCargando, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import { renderDataTable, showTableSkeleton } from '../Helpers/DataTableHelper.js';

const VENTANA_BADGE = {
    MANANA: '<span class="badge s13-badge-info">Mañana (09:05 a.m.)</span>',
    TARDE: '<span class="badge s13-badge-info">Tarde (05:05 p.m.)</span>',
    MANUAL: '<span class="badge s13-badge-neutral">Manual</span>',
};

function fmtBs(val) {
    const n = Number(val);
    if (!Number.isFinite(n) || n <= 0) return '—';
    return `Bs ${n.toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 4 })}`;
}

function fmtHora12(fechaHora) {
    const txt = String(fechaHora || '').trim();
    if (!txt) return '—';
    const d = new Date(txt.replace(' ', 'T'));
    if (Number.isNaN(d.getTime())) return txt;
    return d.toLocaleString('es-VE', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true,
    });
}

$(() => {
    const $tabla = $('#tablaTasas');
    if (!$tabla.length) return;

    const modalEl = document.getElementById('modalTasaManual');
    const modalManual = modalEl ? new bootstrap.Modal(modalEl) : null;

    let tasaBcvActual = 0;
    let tasaUsdtActual = 0;

    vincularCamposValidados([
        { selector: '#man_fecha', patron: 'fecha', requerido: true },
        { selector: '#man_bcv', patron: 'numero', requerido: true, extra: { min: 0.01 } },
        { selector: '#man_usdt', patron: 'numero', requerido: false, extra: { min: 0.01 } },
    ]);

    function recalcularDesdeUsd() {
        const usd = Math.max(0, Number($('#calcMontoUsd').val()) || 0);
        const bsBcv = usd * tasaBcvActual;
        const bsUsdt = usd * tasaUsdtActual;
        $('#calcResBcv').text(tasaBcvActual > 0 ? fmtBs(bsBcv) : 'Sin tasa BCV');
        $('#calcResUsdt').text(tasaUsdtActual > 0 ? fmtBs(bsUsdt) : 'Sin tasa USDT');
        $('#calcSubBcv').text(`Equivalente: $${usd.toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} a tasa BCV`);
        $('#calcSubUsdt').text(`Equivalente: ${usd.toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} USDT`);
        if (tasaBcvActual > 0 && document.activeElement?.id !== 'calcMontoBs') {
            $('#calcMontoBs').val(bsBcv > 0 ? bsBcv.toFixed(2) : '');
        }
    }

    function recalcularDesdeBs() {
        const bs = Math.max(0, Number($('#calcMontoBs').val()) || 0);
        const usd = tasaBcvActual > 0 ? bs / tasaBcvActual : 0;
        $('#calcMontoUsd').val(usd > 0 ? usd.toFixed(2) : '0');
        $('#calcResBcv').text(fmtBs(bs));
        $('#calcResUsdt').text(tasaUsdtActual > 0 ? fmtBs(usd * tasaUsdtActual) : 'Sin tasa USDT');
        $('#calcSubBcv').text(`Equivalente a BCV: $${usd.toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`);
        const usdtEq = tasaUsdtActual > 0 ? bs / tasaUsdtActual : 0;
        $('#calcSubUsdt').text(`Equivalente a USDT: ${usdtEq.toLocaleString('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} USDT`);
    }

    function actualizarKpis(ultima) {
        if (!ultima) return;
        tasaBcvActual = Number(ultima.tasa_bs_por_usd) || 0;
        tasaUsdtActual = Number(ultima.tasa_usdt) || 0;
        $('#kpiTasaBcv').text(fmtBs(tasaBcvActual));
        $('#kpiFechaBcv').text(`Vigencia: ${ultima.fecha_vigencia || '—'}`);
        $('#kpiTasaUsdt').text(tasaUsdtActual > 0 ? fmtBs(tasaUsdtActual) : 'No disponible');
        $('#kpiFuenteUsdt').text(ultima.fuente || 'Referencia mercado cripto');

        if (tasaBcvActual > 0 && tasaUsdtActual > 0) {
            const diffBs = tasaUsdtActual - tasaBcvActual;
            const brecha = (diffBs / tasaBcvActual) * 100;
            const signo = brecha >= 0 ? '+' : '';
            $('#kpiBrecha').text(`${signo}${brecha.toFixed(2).replace('.', ',')}%`);
            $('#kpiBrechaBs').text(`Diferencia: ${fmtBs(Math.abs(diffBs))} por dólar`);
        } else {
            $('#kpiBrecha').text('—');
            $('#kpiBrechaBs').text('Sin referencia USDT');
        }
        recalcularDesdeUsd();
    }

    function renderFila(r) {
        const brecha = r.brecha_pct !== null && r.brecha_pct !== undefined
            ? `<span class="badge s13-badge-warning s13-tabular">${Number(r.brecha_pct) >= 0 ? '+' : ''}${Number(r.brecha_pct).toFixed(2).replace('.', ',')}%</span>`
            : '<span class="s13-muted">—</span>';

        return `<tr>
            <td class="s13-tabular"><span class="fw-semibold">${escapeHtml(fmtHora12(r.hora_registro || r.fecha_vigencia))}</span></td>
            <td class="text-end s13-tabular"><span class="fw-bold">${escapeHtml(fmtBs(r.tasa_bs_por_usd))}</span></td>
            <td class="text-end s13-tabular"><span class="fw-semibold">${escapeHtml(fmtBs(r.tasa_usdt))}</span></td>
            <td class="text-end">${brecha}</td>
            <td>${VENTANA_BADGE[r.ventana_actualizacion] || VENTANA_BADGE.MANUAL}</td>
            <td><span class="small s13-muted">${escapeHtml(r.fuente || '')}</span></td>
        </tr>`;
    }

    async function cargarTasas() {
        showTableSkeleton($tabla, 6, 5);
        const res = await listarTasas();
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo cargar el historial de tasas.', 'error');
            return;
        }
        const rows = Array.isArray(res.data) ? res.data : [];
        if (rows.length) actualizarKpis(rows[0]);

        renderDataTable('#tablaTasas', rows, renderFila, {
            order: [[0, 'desc']],
            externalSearchSelector: '#filtroTasas',
        });
    }

    $('#calcMontoUsd').on('input', recalcularDesdeUsd);
    $('#calcMontoBs').on('input', recalcularDesdeBs);

    $(document).on('click', '.js-calc-chip', function () {
        const usd = Number($(this).data('usd')) || 0;
        $('#calcMontoUsd').val(usd);
        recalcularDesdeUsd();
    });

    $(document).on('click', '.js-copy-calc', async function () {
        const target = String($(this).data('target') || '');
        const txt = $(target).text().trim();
        if (!txt || txt === '—') return;
        try {
            await navigator.clipboard.writeText(txt);
            mostrarToast(`Copiado: ${txt}`, 'success');
        } catch {
            mostrarToast('No se pudo copiar automáticamente al portapapeles.', 'warning');
        }
    });

    $('#btnSyncTasas').on('click', async function () {
        const $btn = $(this);
        setBotonCargando($btn, true);
        try {
            const res = await sincronizarTasasApi();
            if (!res.ok) {
                mostrarToast(res.mensaje || 'No se pudo consultar la API de tasas.', 'error');
                return;
            }
            mostrarToast(res.mensaje || 'Tasas actualizadas correctamente.', 'success');
            await cargarTasas();
        } finally {
            setBotonCargando($btn, false);
        }
    });

    $('#btnManualTasa').on('click', () => {
        limpiarValidacion('#formTasaManual');
        if (tasaBcvActual > 0) $('#man_bcv').val(tasaBcvActual);
        if (tasaUsdtActual > 0) $('#man_usdt').val(tasaUsdtActual);
        modalManual?.show();
    });

    $('#formTasaManual').on('submit', async function (e) {
        e.preventDefault();
        const okFecha = validarCampo('#man_fecha', 'fecha', true);
        const okBcv = validarCampo('#man_bcv', 'numero', true, 'Ingresa una tasa BCV válida mayor a cero.', { min: 0.01 });
        const okUsdt = validarCampo('#man_usdt', 'numero', false, 'Ingresa una tasa USDT válida mayor a cero.', { min: 0.01 });
        if (!okFecha || !okBcv || !okUsdt) {
            mostrarToast('Revisa los campos marcados en rojo antes de guardar.', 'warning');
            return;
        }
        const res = await registrarTasaManual({
            fecha_vigencia: $('#man_fecha').val(),
            tasa_bs_por_usd: $('#man_bcv').val(),
            tasa_usdt: $('#man_usdt').val(),
        });
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo guardar la tasa manual.', 'error');
            return;
        }
        mostrarToast(res.mensaje || 'Tasa guardada en el histórico.', 'success');
        modalManual?.hide();
        await cargarTasas();
    });

    cargarTasas();
});
