import {
    listarCategorias,
    obtenerCategoria,
    registrarCategoria,
    modificarCategoria,
    eliminarCategoria,
} from '../Controllers/CategoriaRepuestoController.js';
import { validarCampo, limpiarValidacion } from '../Helpers/ValidadorHelper.js';
import { mostrarToast, confirmarAccion, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import {
    renderDataTable,
    showTableSkeleton,
    upsertDataTableRow,
    removeDataTableRow,
} from '../Helpers/DataTableHelper.js';

$(() => {
    const $tabla = $('#tablaCategorias');
    const $tbody = $('#tbodyCategorias');
    const $btnNueva = $('#btnNuevaCategoria');
    const $modalEl = $('#modalCategoria');
    const $form = $('#formCategoria');
    const $modalTitulo = $('#modalCategoriaTitulo');
    const $wrapTipo = $('#wrapTipo');
    const $wrapEstado = $('#wrapEstado');
    const $btnGuardar = $('#btnGuardarCategoria');

    const $inpId = $('#id_categoria');
    const $inpNombre = $('#nombre_categoria');
    const $inpTipo = $('#tipo');
    const $inpEstado = $('#estado');
    const $inpDesc = $('#descripcion');

    if (!$tabla.length || !$modalEl.length) return;
    const modal = new bootstrap.Modal($modalEl[0]);

    $inpNombre.on('input', () => validarCampo($inpNombre, 'nombre_objeto', true));
    $inpDesc.on('input', () => validarCampo($inpDesc, 'descripcion', false));

    function ajustarDistribucionModal(esEdicion) {
        $wrapTipo
            .toggleClass('col-12', !esEdicion)
            .toggleClass('col-12 col-sm-7', esEdicion);
        $wrapEstado.toggleClass('d-none', !esEdicion);
        $modalTitulo.text(esEdicion ? 'Editar Grupo' : 'Agregar Grupo');
        $btnGuardar.find('.s13-btn-label').text(esEdicion ? 'Guardar Cambios' : 'Guardar Grupo');
    }

    function toggleBotonGuardando(cargando) {
        $btnGuardar.prop('disabled', cargando);
        $btnGuardar.find('.s13-btn-spinner').toggleClass('d-none', !cargando);
    }

    const mapFilaCategoria = (r) => {
        const esConsumible = r.tipo === 'consumible';
        const esActivo = Number(r.estado) === 1;
        return `
            <tr data-row-id="${escapeHtml(r.id_categoria)}">
                <td class="fw-semibold">${escapeHtml(r.nombre_categoria)}</td>
                <td><span class="badge ${esConsumible ? 's13-badge-warning' : 'bg-primary-subtle text-primary-emphasis'}">${esConsumible ? 'Material de taller' : 'Repuesto'}</span></td>
                <td class="small text-muted">${escapeHtml(r.descripcion || 'Sin nota')}</td>
                <td><span class="badge ${esActivo ? 's13-badge-success' : 'bg-secondary-subtle text-secondary-emphasis'}">${esActivo ? 'Activo' : 'Desactivado'}</span></td>
                <td class="text-end text-nowrap">
                    <div class="d-inline-flex flex-nowrap justify-content-end gap-1">
                        <button type="button" class="btn btn-sm s13-btn-secondary btn-editar" data-id="${escapeHtml(r.id_categoria)}" title="Editar grupo">
                            <i class="bi bi-pencil-square"></i><span>Editar</span>
                        </button>
                        <button type="button" class="btn btn-sm s13-btn-secondary s13-btn-danger-soft btn-eliminar" data-id="${escapeHtml(r.id_categoria)}" data-nombre="${escapeHtml(r.nombre_categoria)}" title="Mover a papelera">
                            <i class="bi bi-trash3"></i><span>Eliminar</span>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    };

    async function cargarInicial() {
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
        ajustarDistribucionModal(false);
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
        ajustarDistribucionModal(true);
        modal.show();
    });

    $tbody.on('click', '.btn-eliminar', async function () {
        const id = String($(this).data('id'));
        const nombre = String($(this).data('nombre'));
        const confirmado = await confirmarAccion(
            `¿Enviar "${nombre}" a la papelera?`,
            'Dejará de aparecer en esta lista, pero podrás recuperarlo desde Papelera de Reciclaje.',
            'Sí, enviar a papelera',
            'warning'
        );
        if (!confirmado) return;

        const res = await eliminarCategoria(id);
        mostrarToast(res.mensaje || (res.ok ? 'Enviado a papelera.' : 'No se pudo eliminar.'), res.ok ? 'success' : 'error');
        if (res.ok) {
            removeDataTableRow('#tablaCategorias', id);
        }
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

        toggleBotonGuardando(true);
        try {
            const res = id
                ? await modificarCategoria({ ...payload, id_categoria: id, estado: String($inpEstado.val() ?? '1') })
                : await registrarCategoria(payload);

            mostrarToast(res.mensaje || (res.ok ? 'Guardado.' : 'Error al guardar.'), res.ok ? 'success' : 'error');
            if (res.ok && res.data) {
                modal.hide();
                upsertDataTableRow('#tablaCategorias', res.data.id_categoria, res.data, mapFilaCategoria);
            }
        } finally {
            toggleBotonGuardando(false);
        }
    });

    cargarInicial();
});
