import {
    listarPuestos,
    obtenerPuesto,
    registrarPuesto,
    modificarPuesto,
    eliminarPuesto,
} from '../Controllers/PuestoTallerController.js';
import { mostrarToast, confirmarAccion, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import { renderDataTable, showTableSkeleton } from '../Helpers/DataTableHelper.js';

const BADGE_ESTADO = {
    Disponible: '<span class="badge bg-success-subtle text-success-emphasis">Disponible</span>',
    Mantenimiento: '<span class="badge bg-warning-subtle text-warning-emphasis">En Mantenimiento</span>',
    Inactivo: '<span class="badge bg-secondary-subtle text-secondary-emphasis">Inactivo</span>',
};

$(() => {
    const $tabla = $('#tablaPuestos');
    if (!$tabla.length) return;

    const canEdit = String($tabla.data('canEdit')) === '1';
    const canDelete = String($tabla.data('canDelete')) === '1';
    const modalEl = document.getElementById('modalPuesto');
    const modal = modalEl ? new bootstrap.Modal(modalEl) : null;

    function inicializarTooltipsZona() {
        $tabla.find('[data-bs-toggle="tooltip"]').each(function () {
            if (!bootstrap.Tooltip.getInstance(this)) {
                new bootstrap.Tooltip(this, { container: 'body', placement: 'top', trigger: 'hover focus' });
            }
        });
    }

    function renderFila(r) {
        const coordTitle = `Coordenadas: (${Number(r.pos_x)}, ${Number(r.pos_y)})`;
        const zonaTxt = r.zona === 'Espera_Frente'
            ? `<span class="badge bg-warning-subtle text-warning-emphasis" data-bs-toggle="tooltip" tabindex="0" style="cursor:help;" title="${escapeHtml(coordTitle)}">Espera al Frente</span>`
            : `<span class="badge bg-primary-subtle text-primary-emphasis" data-bs-toggle="tooltip" tabindex="0" style="cursor:help;" title="${escapeHtml(coordTitle)}">Galpón</span>`;
        const ocupado = Number(r.vehiculos_activos || 0) > 0;

        const btnEdit = canEdit
            ? `<button type="button" class="btn btn-sm s13-btn-secondary js-pues-edit" data-id="${escapeHtml(r.id_puesto)}" title="Editar puesto"><i class="bi bi-pencil-square"></i><span>Editar</span></button>`
            : '';
        const btnDel = canDelete
            ? `<button type="button" class="btn btn-sm s13-btn-secondary s13-btn-danger-soft js-pues-del" data-id="${escapeHtml(r.id_puesto)}" data-cod="${escapeHtml(r.codigo_puesto)}" ${ocupado ? 'disabled title="Tiene un vehículo estacionado"' : 'title="Mover a papelera"'}><i class="bi bi-trash3"></i><span>Borrar</span></button>`
            : '';

        return `<tr>
            <td><span class="fw-bold">${escapeHtml(r.codigo_puesto)}</span>${ocupado ? ' <span class="badge bg-info-subtle text-info-emphasis ms-1">Ocupado</span>' : ''}</td>
            <td><span class="fw-semibold">${escapeHtml(r.nombre_puesto)}</span></td>
            <td>${zonaTxt}</td>
            <td><span class="small s13-muted">${escapeHtml(r.especialidad_sugerida || 'General')}</span></td>
            <td>${BADGE_ESTADO[r.estado_fisico] || BADGE_ESTADO.Disponible}</td>
            <td class="text-end text-nowrap"><div class="d-inline-flex flex-nowrap justify-content-end gap-1">${btnEdit}${btnDel}</div></td>
        </tr>`;
    }

    async function cargarTabla() {
        showTableSkeleton($tabla, 6, 5);
        const res = await listarPuestos();
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudieron cargar los puestos.', 'error');
            return;
        }
        const rows = Array.isArray(res.data) ? res.data : [];
        $tabla.off('draw.dt.puesTip').on('draw.dt.puesTip', inicializarTooltipsZona);
        renderDataTable('#tablaPuestos', rows, renderFila, {
            order: [[0, 'asc']],
            externalSearchSelector: '#filtroPuesto',
        });
        inicializarTooltipsZona();
    }

    $('#btnNuevoPuesto').on('click', () => {
        $('#formPuesto')[0].reset();
        $('#puesto_modo').val('registrar');
        $('#puesto_id').val('');
        $('#modalPuestoTitulo').text('Registrar Puesto');
        modal?.show();
    });

    $(document).on('click', '.js-pues-edit', async function () {
        const id = String($(this).data('id') || '');
        const res = await obtenerPuesto(id);
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se encontró el puesto.', 'error');
            return;
        }
        const r = res.data;
        $('#puesto_modo').val('modificar');
        $('#puesto_id').val(r.id_puesto);
        $('#codigo_puesto').val(r.codigo_puesto);
        $('#nombre_puesto').val(r.nombre_puesto);
        $('#zona').val(r.zona);
        $('#especialidad_sugerida').val(r.especialidad_sugerida || '');
        $('#estado_fisico').val(r.estado_fisico);
        $('#pos_x').val(r.pos_x || 1);
        $('#pos_y').val(r.pos_y || 1);
        $('#modalPuestoTitulo').text(`Editar Puesto ${r.codigo_puesto}`);
        modal?.show();
    });

    $('#formPuesto').on('submit', async function (e) {
        e.preventDefault();
        const payload = {
            id_puesto: $('#puesto_id').val(),
            codigo_puesto: $('#codigo_puesto').val(),
            nombre_puesto: $('#nombre_puesto').val(),
            zona: $('#zona').val(),
            especialidad_sugerida: $('#especialidad_sugerida').val(),
            estado_fisico: $('#estado_fisico').val(),
            pos_x: $('#pos_x').val(),
            pos_y: $('#pos_y').val(),
        };
        const res = $('#puesto_modo').val() === 'modificar'
            ? await modificarPuesto(payload)
            : await registrarPuesto(payload);

        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo guardar el puesto.', 'error');
            return;
        }
        mostrarToast(res.mensaje || 'Puesto guardado.', 'success');
        modal?.hide();
        await cargarTabla();
    });

    $(document).on('click', '.js-pues-del', async function () {
        const id = String($(this).data('id') || '');
        const cod = String($(this).data('cod') || '');
        const ok = await confirmarAccion(
            '¿Enviar puesto a la papelera?',
            `El puesto "${cod}" dejará de mostrarse en el mapa de bahías hasta que sea restaurado.`,
            'Sí, mover a papelera',
            'warning'
        );
        if (!ok) return;

        const res = await eliminarPuesto(id);
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo eliminar el puesto.', 'error');
            return;
        }
        mostrarToast(res.mensaje || 'Puesto movido a papelera.', 'success');
        await cargarTabla();
    });

    cargarTabla();
});
