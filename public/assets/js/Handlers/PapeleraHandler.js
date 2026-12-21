import {
    listarPapelera,
    restaurarElemento,
    eliminarDefinitivoElemento,
} from '../Controllers/PapeleraController.js';
import { mostrarToast, confirmarAccion, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import { renderDataTable, showTableSkeleton, removeDataTableRow } from '../Helpers/DataTableHelper.js';

$(() => {
    const $tabla = $('#tablaPapelera');
    const $tbody = $('#tbodyPapelera');
    if (!$tabla.length) return;

    const mapFila = (r) => {
        const key = `${r.entidad}::${r.id_registro}`;
        return `
            <tr data-row-id="${escapeHtml(key)}">
                <td><span class="badge bg-primary-subtle text-primary-emphasis">${escapeHtml(r.modulo_nombre)}</span></td>
                <td class="fw-semibold">${escapeHtml(r.nombre_elemento)}</td>
                <td class="small text-muted">${escapeHtml(r.detalle_elemento || '—')}</td>
                <td class="small">${escapeHtml(r.eliminado_por || 'sistema')}</td>
                <td class="small text-muted">${escapeHtml(r.eliminado_en || '')}</td>
                <td class="text-end text-nowrap">
                    <div class="d-inline-flex flex-nowrap justify-content-end gap-1">
                        <button type="button" class="btn btn-sm s13-btn-secondary btn-restaurar"
                                data-key="${escapeHtml(key)}"
                                data-entidad="${escapeHtml(r.entidad)}"
                                data-id="${escapeHtml(r.id_registro)}"
                                data-nombre="${escapeHtml(r.nombre_elemento)}"
                                title="Restaurar elemento">
                            <i class="bi bi-arrow-counterclockwise text-success"></i><span>Restaurar</span>
                        </button>
                        <button type="button" class="btn btn-sm s13-btn-secondary s13-btn-danger-soft btn-borrar-def"
                                data-key="${escapeHtml(key)}"
                                data-entidad="${escapeHtml(r.entidad)}"
                                data-id="${escapeHtml(r.id_registro)}"
                                data-nombre="${escapeHtml(r.nombre_elemento)}"
                                title="Borrar definitivamente">
                            <i class="bi bi-trash3"></i><span>Borrar</span>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    };

    async function cargar() {
        showTableSkeleton('#tablaPapelera', 6, 3);
        const res = await listarPapelera();
        if (!res.ok) {
            mostrarToast(res.mensaje || 'Error al cargar la papelera.', 'error');
            return;
        }
        renderDataTable('#tablaPapelera', res.data || [], mapFila, {
            externalSearchSelector: '#filtroPapelera',
            emptyMessage: 'La papelera está vacía. No hay elementos eliminados.',
            zeroMessage: 'No se encontraron elementos con ese nombre.',
        });
    }

    $tbody.on('click', '.btn-restaurar', async function () {
        const $b = $(this);
        const res = await restaurarElemento(String($b.data('entidad')), String($b.data('id')));
        mostrarToast(res.mensaje || (res.ok ? 'Elemento restaurado.' : 'No se pudo restaurar.'), res.ok ? 'success' : 'error');
        if (res.ok) {
            removeDataTableRow('#tablaPapelera', String($b.data('key')));
        }
    });

    $tbody.on('click', '.btn-borrar-def', async function () {
        const $b = $(this);
        const nombre = String($b.data('nombre'));
        const ok = await confirmarAccion(
            `¿Borrar definitivamente "${nombre}"?`,
            'Esta acción eliminará el registro permanentemente y no se podrá deshacer.',
            'Sí, borrar para siempre',
            'warning'
        );
        if (!ok) return;

        const res = await eliminarDefinitivoElemento(String($b.data('entidad')), String($b.data('id')));
        mostrarToast(res.mensaje || (res.ok ? 'Borrado definitivo.' : 'No se pudo borrar.'), res.ok ? 'success' : 'error');
        if (res.ok) {
            removeDataTableRow('#tablaPapelera', String($b.data('key')));
        }
    });

    cargar();
});
