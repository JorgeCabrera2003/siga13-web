import {
    listarBackups,
    crearBackup,
    subirBackupZip,
    restaurarBackup,
    eliminarBackup,
    limpiarBackupsAntiguos,
    urlDescargaBackup,
} from '../Controllers/BackupController.js';
import { mostrarToast, confirmarAccion, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import { renderDataTable, showTableSkeleton } from '../Helpers/DataTableHelper.js';

const ALCANCE_BADGE = {
    completo:  '<span class="badge bg-primary-subtle text-primary-emphasis">Base Completa</span>',
    sistema:   '<span class="badge bg-info-subtle text-info-emphasis">Solo Taller</span>',
    seguridad: '<span class="badge bg-secondary-subtle text-secondary-emphasis">Solo Seguridad</span>',
};

const ORIGEN_TEXTO = {
    manual:           '',
    automatico:       '<span class="badge bg-info-subtle text-info-emphasis ms-1">Automático</span>',
    pre_restauracion: '<span class="badge bg-warning-subtle text-warning-emphasis ms-1">Punto Previo</span>',
    subido:           '<span class="badge bg-secondary-subtle text-secondary-emphasis ms-1">Subido</span>',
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

    function renderFila(r) {
        const fh = formatearFechaHora(r.creado_en);
        const alcanceBadge = ALCANCE_BADGE[r.alcance] || ALCANCE_BADGE.completo;
        const mediaBadge = Number(r.incluye_media) === 1
            ? '<span class="badge bg-success-subtle text-success-emphasis ms-1">Con Fotos</span>'
            : '<span class="badge bg-secondary-subtle text-secondary-emphasis ms-1">Sin Fotos</span>';
        const origenBadge = ORIGEN_TEXTO[r.origen] || '';
        const estadoHtml = r.integro
            ? '<span class="badge s13-badge-success"><i class="bi bi-check-circle me-1"></i>Verificado</span>'
            : '<span class="badge bg-danger-subtle text-danger-emphasis"><i class="bi bi-exclamation-triangle me-1"></i>Archivo ausente o alterado</span>';

        const btnDescargar = r.archivo_existe
            ? `<a href="${escapeHtml(urlDescargaBackup(r.id_respaldo))}" class="btn btn-sm s13-btn-secondary" title="Descargar copia (.zip)"><i class="bi bi-download"></i><span>Descargar</span></a>`
            : `<button type="button" class="btn btn-sm s13-btn-secondary" disabled title="Archivo ausente en disco"><i class="bi bi-download"></i><span>Descargar</span></button>`;

        const btnRestaurar = canEdit
            ? `<button type="button" class="btn btn-sm s13-btn-secondary js-bk-restaurar" data-id="${escapeHtml(r.id_respaldo)}" data-fecha="${escapeHtml(fh)}" ${!r.integro ? 'disabled title="No verificada"' : 'title="Restaurar esta copia"'}><i class="bi bi-arrow-counterclockwise text-primary"></i><span>Restaurar</span></button>`
            : '';

        const btnEliminar = canDelete
            ? `<button type="button" class="btn btn-sm btn-outline-danger js-bk-eliminar" data-id="${escapeHtml(r.id_respaldo)}" data-fecha="${escapeHtml(fh)}" title="Eliminar respaldo del servidor"><i class="bi bi-trash3"></i><span>Borrar</span></button>`
            : '';

        return `
            <tr>
                <td>
                    <div class="fw-bold s13-tabular">${escapeHtml(fh)} ${origenBadge}</div>
                    <div class="small s13-muted">${escapeHtml(r.nota || 'Copia de seguridad')}</div>
                </td>
                <td>${alcanceBadge}${mediaBadge}</td>
                <td>
                    <div class="fw-semibold small s13-tabular mb-1">${escapeHtml(formatearBytes(r.tamano_bytes))}</div>
                    ${estadoHtml}
                </td>
                <td class="small s13-muted">@${escapeHtml(r.usuario_tag || 'sistema')}</td>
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
            ? (sum.ultimo_integro ? 'Copia más reciente íntegra y lista' : 'La copia más reciente necesita revisión')
            : 'Recomendado crear una copia hoy');
        $('#kpiBkTotal').text(String(sum.total_copias ?? 0));
        $('#kpiBkPesoTotal').text(`${formatearBytes(sum.tamano_total_bytes ?? 0)} ocupados en disco`);
        $('#kpiBkIntegridad').text(`${sum.copias_integras ?? 0} de ${sum.total_copias ?? 0} íntegras`);

        const $bar = $('#barLimpiarBackups');
        if ($bar.length) {
            $bar.toggleClass('d-none', !sum.puede_limpiar).toggleClass('d-flex', Boolean(sum.puede_limpiar));
        }

        renderDataTable('#tablaBackups', data.items || [], renderFila, {
            externalSearchSelector: '#filtroBackup',
            order: [],
            emptyMessage: 'Todavía no hay copias de seguridad guardadas. Pulsa "Crear Respaldo" para generar la primera.',
            zeroMessage: 'Ningún respaldo coincide con tu búsqueda.',
        });
    }

    $('#btnCrearBackup').on('click', () => {
        $('#formCrearBackup')[0].reset();
        $('#bk_media').prop('checked', true);
        modalCrear?.show();
    });

    $('#btnSubirBackup').on('click', () => {
        $('#formSubirBackup')[0].reset();
        $('#formSubirBackup').removeClass('was-validated');
        modalSubir?.show();
    });

    $('#formCrearBackup').on('submit', async function (e) {
        e.preventDefault();
        const $btn = $('#btnConfirmarCrearBackup');
        $btn.prop('disabled', true).find('.s13-btn-spinner').removeClass('d-none');

        const res = await crearBackup({
            alcance: $('#bk_alcance').val() || 'completo',
            incluye_media: $('#bk_media').is(':checked') ? 1 : 0,
            nota: $('#bk_nota').val().trim(),
        });

        $btn.prop('disabled', false).find('.s13-btn-spinner').addClass('d-none');
        mostrarToast(res.mensaje || (res.ok ? 'Respaldo creado.' : 'No se pudo generar el respaldo.'), res.ok ? 'success' : 'error');
        if (res.ok) {
            modalCrear?.hide();
            cargarBackups();
        }
    });

    $('#formSubirBackup').on('submit', async function (e) {
        e.preventDefault();
        const file = $('#bk_archivo_zip')[0]?.files?.[0];
        if (!file) {
            this.classList.add('was-validated');
            mostrarToast('Selecciona primero el archivo .zip de respaldo.', 'warning');
            return;
        }
        const $btn = $('#btnConfirmarSubirBackup');
        $btn.prop('disabled', true).find('.s13-btn-spinner').removeClass('d-none');

        const res = await subirBackupZip(file, $('#bk_nota_subida').val().trim());
        $btn.prop('disabled', false).find('.s13-btn-spinner').addClass('d-none');

        mostrarToast(res.mensaje || (res.ok ? 'Copia cargada.' : 'Archivo inválido.'), res.ok ? 'success' : 'error');
        if (res.ok) {
            modalSubir?.hide();
            cargarBackups();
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
