import {
    listarBackups,
    crearBackup,
    subirBackupZip,
    restaurarBackup,
    eliminarBackup,
    limpiarBackupsAntiguos,
    urlDescargaBackup,
} from '../Controllers/BackupController.js';
import { validarCampo, vincularCamposValidados, limpiarValidacion } from '../Helpers/ValidadorHelper.js';
import { mostrarToast, confirmarAccion, setBotonCargando, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import { renderDataTable, showTableSkeleton } from '../Helpers/DataTableHelper.js';

const ALCANCE_META = {
    completo:  { label: 'Base Completa', badge: 's13-badge-info', desc: 'Bases de Seguridad y Taller' },
    sistema:   { label: 'Solo Taller', badge: 's13-badge-info', desc: 'Solo Base Operativa del Taller' },
    seguridad: { label: 'Solo Seguridad', badge: 's13-badge-neutral', desc: 'Solo Usuarios, Roles y Bitácora' },
};

const ORIGEN_LABEL = {
    manual:           'Creado manualmente',
    automatico:       'Respaldo automático programado',
    pre_restauracion: 'Punto preventivo pre-restauración',
    subido:           'Archivo externo verificado',
};

function formatearBytes(bytes) {
    const b = Number(bytes || 0);
    if (b < 1024) return `${b} B`;
    if (b < 1048576) return `${(b / 1024).toFixed(1)} KB`;
    return `${(b / 1048576).toFixed(2)} MB`;
}

function formatearFechaHora(iso) {
    if (!iso) return '—';
    const d = new Date(String(iso).replace(' ', 'T'));
    if (Number.isNaN(d.getTime())) return String(iso);
    return d.toLocaleString('es-VE', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        hour12: true,
    });
}

$(() => {
    const $tabla = $('#tablaBackups');
    if (!$tabla.length) return;

    const canEdit = String($tabla.data('canEdit')) === '1';
    const canDelete = String($tabla.data('canDelete')) === '1';

    const modalCrearEl = document.getElementById('modalCrearBackup');
    const modalCrear = modalCrearEl ? new bootstrap.Modal(modalCrearEl) : null;
    const modalSubirEl = document.getElementById('modalSubirBackup');
    const modalSubir = modalSubirEl ? new bootstrap.Modal(modalSubirEl) : null;

    vincularCamposValidados([
        { selector: '#bk_alcance', patron: 'select', requerido: true },
        { selector: '#bk_nota', patron: 'descripcion', requerido: false },
        { selector: '#bk_archivo_zip', patron: 'archivo', requerido: true, extra: { exts: ['.zip'], maxBytes: 100 * 1024 * 1024, msgFormato: 'Solo se permiten archivos comprimidos .zip.' } },
        { selector: '#bk_nota_subida', patron: 'descripcion', requerido: false },
    ]);

    function inicializarTooltips(scope = document) {
        $(scope).find('[data-bs-toggle="tooltip"]').each(function () {
            if (!bootstrap.Tooltip.getInstance(this)) {
                new bootstrap.Tooltip(this, { container: 'body', placement: 'top', trigger: 'hover focus' });
            }
        });
    }

    function renderFila(r) {
        const fh = formatearFechaHora(r.creado_en);
        const alc = ALCANCE_META[r.alcance] || ALCANCE_META.completo;
        const conFotos = Number(r.incluye_media) === 1;
        const origenTxt = ORIGEN_LABEL[r.origen] || 'Manual';
        const tipContenido = `${alc.desc} · ${conFotos ? 'Incluye fotos del taller y galería' : 'Sin archivos de fotos'} · ${origenTxt}`;
        const notaTxt = r.nota || 'Copia de seguridad';
        const shaCorto = r.sha256 ? String(r.sha256).slice(0, 12) : '—';
        const estadoHtml = r.integro
            ? `<span class="badge s13-badge-success" data-bs-toggle="tooltip" tabindex="0" style="cursor:help;" title="Integridad verificada · Huella ${escapeHtml(shaCorto)}"><i class="bi bi-check-circle me-1"></i>Verificado</span>`
            : '<span class="badge s13-badge-danger" data-bs-toggle="tooltip" tabindex="0" title="El archivo no existe o fue modificado"><i class="bi bi-exclamation-triangle"></i>Alterado</span>';

        const btnDescargar = r.archivo_existe
            ? `<a href="${escapeHtml(urlDescargaBackup(r.id_respaldo))}" class="btn btn-sm s13-btn-ghost" title="Descargar copia (.zip)"><i class="bi bi-download"></i><span>Descargar</span></a>`
            : `<button type="button" class="btn btn-sm s13-btn-ghost" disabled title="Archivo ausente en disco"><i class="bi bi-download"></i><span>Descargar</span></button>`;

        const btnRestaurar = canEdit
            ? `<button type="button" class="btn btn-sm s13-btn-ghost js-bk-restaurar" data-id="${escapeHtml(r.id_respaldo)}" data-fecha="${escapeHtml(fh)}" ${!r.integro ? 'disabled title="No verificada"' : 'title="Restaurar esta copia"'}><i class="bi bi-arrow-counterclockwise s13-topbar-icon"></i><span>Restaurar</span></button>`
            : '';

        const btnEliminar = canDelete
            ? `<button type="button" class="btn btn-sm s13-btn-ghost s13-btn-danger-soft js-bk-eliminar" data-id="${escapeHtml(r.id_respaldo)}" data-fecha="${escapeHtml(fh)}" title="Eliminar respaldo del servidor"><i class="bi bi-trash3"></i><span>Borrar</span></button>`
            : '';

        return `
            <tr>
                <td>
                    <div class="fw-bold small s13-tabular text-nowrap">${escapeHtml(fh)}</div>
                    <div class="small s13-muted text-truncate" style="max-width: 150px;" data-bs-toggle="tooltip" title="${escapeHtml(`${notaTxt} · ${origenTxt}`)}">${escapeHtml(notaTxt)}</div>
                </td>
                <td>
                    <span class="badge ${alc.badge}" data-bs-toggle="tooltip" tabindex="0" style="cursor:help;" title="${escapeHtml(tipContenido)}">
                        ${escapeHtml(alc.label)}${conFotos ? ' · Con fotos' : ''}
                    </span>
                </td>
                <td class="text-nowrap">
                    <div class="fw-semibold small s13-tabular">${escapeHtml(formatearBytes(r.tamano_bytes))}</div>
                    ${estadoHtml}
                </td>
                <td class="small s13-muted text-nowrap">@${escapeHtml(r.usuario_tag || 'sistema')}</td>
                <td class="text-end text-nowrap">
                    <div class="d-inline-flex flex-nowrap justify-content-end gap-1">${btnDescargar}${btnRestaurar}${btnEliminar}</div>
                </td>
            </tr>
        `;
    }

    async function cargarBackups() {
        showTableSkeleton($tabla, 5, 4);
        const res = await listarBackups();
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudieron cargar los respaldos.', 'error');
            return;
        }

        const data = res.data || {};
        const sum = data.resumen || {};
        $('#kpiBkUltimo').text(sum.ultimo_creado_en ? formatearFechaHora(sum.ultimo_creado_en) : 'Sin respaldos aún');
        $('#kpiBkEstadoTxt').text(sum.ultimo_creado_en
            ? (sum.ultimo_integro ? 'Íntegro y listo para restaurar' : 'Necesita revisión')
            : 'Recomendado crear uno hoy');
        $('#kpiBkTotal').text(String(sum.total_copias ?? 0));
        $('#kpiBkPesoTotal').text(`· ${formatearBytes(sum.tamano_total_bytes ?? 0)} en disco`);
        $('#kpiBkIntegridad').text(`${sum.copias_integras ?? 0} de ${sum.total_copias ?? 0} íntegras`);

        const $bar = $('#barLimpiarBackups');
        if ($bar.length) {
            $bar.toggleClass('d-none', !sum.puede_limpiar).toggleClass('d-flex', Boolean(sum.puede_limpiar));
        }

        $tabla.off('draw.dt.bkTip').on('draw.dt.bkTip', () => inicializarTooltips($tabla));
        renderDataTable('#tablaBackups', data.items || [], renderFila, {
            externalSearchSelector: '#filtroBackup',
            order: [],
            emptyMessage: 'Todavía no hay copias de seguridad guardadas. Pulsa "Crear Respaldo" para generar la primera.',
            zeroMessage: 'Ningún respaldo coincide con tu búsqueda.',
        });
        inicializarTooltips(document);
    }

    $('#btnCrearBackup').on('click', () => {
        $('#formCrearBackup')[0].reset();
        limpiarValidacion('#formCrearBackup');
        $('#bk_media').prop('checked', true);
        modalCrear?.show();
    });

    $('#btnSubirBackup').on('click', () => {
        $('#formSubirBackup')[0].reset();
        limpiarValidacion('#formSubirBackup');
        modalSubir?.show();
    });

    $('#formCrearBackup').on('submit', async function (e) {
        e.preventDefault();
        if (!validarCampo('#bk_alcance', 'select', true) || !validarCampo('#bk_nota', 'descripcion', false)) {
            mostrarToast('Revisa los datos antes de generar el respaldo.', 'warning');
            return;
        }
        const $btn = $('#btnConfirmarCrearBackup');
        setBotonCargando($btn, true);
        try {
            const res = await crearBackup({
                alcance: $('#bk_alcance').val() || 'completo',
                incluye_media: $('#bk_media').is(':checked') ? 1 : 0,
                nota: $('#bk_nota').val().trim(),
            });
            mostrarToast(res.mensaje || (res.ok ? 'Respaldo creado.' : 'No se pudo generar el respaldo.'), res.ok ? 'success' : 'error');
            if (res.ok) {
                modalCrear?.hide();
                cargarBackups();
            }
        } finally {
            setBotonCargando($btn, false);
        }
    });

    $('#formSubirBackup').on('submit', async function (e) {
        e.preventDefault();
        const okZip = validarCampo('#bk_archivo_zip', 'archivo', true, 'Selecciona primero el archivo .zip de respaldo.', {
            exts: ['.zip'],
            maxBytes: 100 * 1024 * 1024,
            msgFormato: 'Solo se permiten archivos comprimidos .zip.',
        });
        const okNota = validarCampo('#bk_nota_subida', 'descripcion', false);
        if (!okZip || !okNota) {
            mostrarToast('Selecciona un archivo .zip válido antes de cargar.', 'warning');
            return;
        }
        const file = $('#bk_archivo_zip')[0]?.files?.[0];
        const $btn = $('#btnConfirmarSubirBackup');
        setBotonCargando($btn, true);
        try {
            const res = await subirBackupZip(file, $('#bk_nota_subida').val().trim());
            mostrarToast(res.mensaje || (res.ok ? 'Copia cargada.' : 'Archivo inválido.'), res.ok ? 'success' : 'error');
            if (res.ok) {
                modalSubir?.hide();
                cargarBackups();
            }
        } finally {
            setBotonCargando($btn, false);
        }
    });

    $tabla.on('click', '.js-bk-restaurar', async function () {
        const id = $(this).data('id');
        const fecha = $(this).data('fecha');
        const ok = await confirmarAccion(
            `¿Restaurar el sistema al respaldo del ${fecha}?`,
            'Los datos actuales volverán a ese punto. Antes de restaurar, SIGA13 guardará automáticamente una copia preventiva del estado actual por seguridad.',
            'Sí, restaurar ahora'
        );
        if (!ok) return;

        mostrarToast('Verificando integridad y restaurando copia de seguridad...', 'info');
        const res = await restaurarBackup(id);
        mostrarToast(res.mensaje || (res.ok ? 'Restaurado correctamente.' : 'No se pudo restaurar.'), res.ok ? 'success' : 'error');
        if (res.ok) {
            cargarBackups();
        }
    });

    $tabla.on('click', '.js-bk-eliminar', async function () {
        const id = $(this).data('id');
        const fecha = $(this).data('fecha');
        const ok = await confirmarAccion(
            `¿Borrar el respaldo del ${fecha}?`,
            'El archivo comprimido se eliminará permanentemente del servidor para liberar espacio.',
            'Sí, borrar archivo'
        );
        if (!ok) return;
        const res = await eliminarBackup(id);
        mostrarToast(res.mensaje || (res.ok ? 'Respaldo eliminado.' : 'No se pudo eliminar.'), res.ok ? 'success' : 'error');
        if (res.ok) {
            cargarBackups();
        }
    });

    $('#btnLimpiarBackups').on('click', async () => {
        const ok = await confirmarAccion(
            '¿Eliminar copias antiguas?',
            'Se conservarán intactas las 5 copias más recientes y se borrarán las anteriores para liberar disco.',
            'Sí, conservar últimas 5'
        );
        if (!ok) return;
        const res = await limpiarBackupsAntiguos();
        mostrarToast(res.mensaje || (res.ok ? 'Copias antiguas eliminadas.' : 'No se pudo limpiar.'), res.ok ? 'success' : 'error');
        if (res.ok) {
            cargarBackups();
        }
    });

    cargarBackups();
});
