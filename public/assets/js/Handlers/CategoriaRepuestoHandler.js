import {
    listarCategorias,
    obtenerCategoria,
    registrarCategoria,
    modificarCategoria,
    eliminarCategoria,
} from '../Controllers/CategoriaRepuestoController.js';
import { validarCampo, limpiarValidacion } from '../Helpers/ValidadorHelper.js';
import { mostrarToast, confirmarAccion, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import { renderDataTable, showTableSkeleton } from '../Helpers/DataTableHelper.js';

$(() => {
    const $tabla = $('#tablaCategorias');
    const $tbody = $('#tbodyCategorias');
    const $btnNueva = $('#btnNuevaCategoria');
    const $modalEl = $('#modalCategoria');
    const $form = $('#formCategoria');
    const $modalTitulo = $('#modalCategoriaTitulo');
    const $wrapEstado = $('#wrapEstado');

    const $inpId = $('#id_categoria');
    const $inpNombre = $('#nombre_categoria');
    const $inpTipo = $('#tipo');
    const $inpEstado = $('#estado');
    const $inpDesc = $('#descripcion');

    if (!$tabla.length || !$modalEl.length) return;
    const modal = new bootstrap.Modal($modalEl[0]);

    $inpNombre.on('input', () => validarCampo($inpNombre, 'nombre_objeto', true));
    $inpDesc.on('input', () => validarCampo($inpDesc, 'descripcion', false));

    const mapFilaCategoria = (r) => {
        const esConsumible = r.tipo === 'consumible';
        const esActivo = Number(r.estado) === 1;
        return `
            <tr>
                <td class="fw-semibold">${escapeHtml(r.nombre_categoria)}</td>
                <td><span class="badge ${esConsumible ? 'bg-warning-subtle text-warning' : 'bg-primary-subtle text-primary'}">${esConsumible ? 'Material de taller' : 'Repuesto'}</span></td>
                <td class="small text-muted">${escapeHtml(r.descripcion || 'Sin nota')}</td>
                <td><span class="badge ${esActivo ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-dark'}">${esActivo ? 'Activo' : 'Desactivado'}</span></td>
                <td class="text-end text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-primary me-1 btn-editar" data-id="${escapeHtml(r.id_categoria)}">
                        <i class="bi bi-pencil me-1"></i>Editar
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar" data-id="${escapeHtml(r.id_categoria)}" data-nombre="${escapeHtml(r.nombre_categoria)}">
                        <i class="bi bi-trash me-1"></i>Eliminar
                    </button>
                </td>
            </tr>
        `;
    };

    async function cargar() {
        showTableSkeleton('#tablaCategorias', 5, 4);
        const res = await listarCategorias();
        if (!res.ok) {
            mostrarToast(res.mensaje || 'Error al cargar los grupos.', 'error');
            return;
        }
        renderDataTable('#tablaCategorias', res.data || [], mapFilaCategoria, {
            externalSearchSelector: '#filtroCategoria',
            emptyMessage: 'Todavía no hay grupos de repuestos registrados.',
            zeroMessage: 'No se encontraron grupos que coincidan con tu búsqueda.',
        });
    }

    $btnNueva.on('click', () => {
        $form[0].reset();
        limpiarValidacion($form);
        $inpId.val('');
        $modalTitulo.text('Agregar Grupo');
        $wrapEstado.addClass('d-none');
        modal.show();
    });

    $tbody.on('click', '.btn-editar', async function () {
        const id = $(this).data('id');
        const res = await obtenerCategoria(id);
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo cargar el grupo.', 'error');
            return;
        }
        const r = res.data;
        $form[0].reset();
        limpiarValidacion($form);
        $inpId.val(r.id_categoria);
        $inpNombre.val(r.nombre_categoria);
        $inpTipo.val(r.tipo);
        $inpEstado.val(String(r.estado));
        $inpDesc.val(r.descripcion || '');
        $modalTitulo.text('Editar Grupo');
        $wrapEstado.removeClass('d-none');
        modal.show();
    });

    $tbody.on('click', '.btn-eliminar', async function () {
        const id = $(this).data('id');
        const nombre = $(this).data('nombre');
        const confirmado = await confirmarAccion(
            `¿Eliminar el grupo "${nombre}"?`,
            'Esta acción quitará el grupo de la lista si no tiene repuestos asociados.',
            'Sí, eliminar',
            'warning'
        );
        if (!confirmado) return;

        const res = await eliminarCategoria(id);
        mostrarToast(res.mensaje || (res.ok ? 'Grupo eliminado.' : 'No se pudo eliminar.'), res.ok ? 'success' : 'error');
        if (res.ok) await cargar();
    });

    $form.on('submit', async (e) => {
        e.preventDefault();
        const ok1 = validarCampo($inpNombre, 'nombre_objeto', true);
        const ok2 = validarCampo($inpDesc, 'descripcion', false);
        if (!ok1 || !ok2) return;

        const id = String($inpId.val() ?? '').trim();
        const payload = {
            nombre_categoria: String($inpNombre.val() ?? '').trim(),
            tipo: String($inpTipo.val() ?? 'repuesto'),
            descripcion: String($inpDesc.val() ?? '').trim(),
        };

        const res = id
            ? await modificarCategoria({ ...payload, id_categoria: id, estado: String($inpEstado.val() ?? '1') })
            : await registrarCategoria(payload);

        mostrarToast(res.mensaje || (res.ok ? 'Guardado.' : 'Error al guardar.'), res.ok ? 'success' : 'error');
        if (res.ok) {
            modal.hide();
            await cargar();
        }
    });

    cargar();
});
