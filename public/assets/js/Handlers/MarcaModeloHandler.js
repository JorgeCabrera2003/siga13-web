import {
    listarMarcasYModelos,
    obtenerMarcaVehiculo,
    guardarMarcaVehiculo,
    eliminarMarcaVehiculo,
    obtenerModeloVehiculo,
    guardarModeloVehiculo,
    eliminarModeloVehiculo,
} from '../Controllers/MarcaModeloController.js';
import {
    validarCampo,
    vincularCamposValidados,
    capitalizarTexto,
    limpiarValidacion,
} from '../Helpers/ValidadorHelper.js';
import { mostrarToast, confirmarAccion, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import { renderDataTable, showTableSkeleton } from '../Helpers/DataTableHelper.js';

$(() => {
    const $tabModelos = $('#tablaModelosVehiculo');
    const $tabMarcas = $('#tablaMarcasVehiculo');
    if (!$tabModelos.length || !$tabMarcas.length) return;

    const canEdit = String($tabModelos.data('canEdit')) === '1';
    const canDelete = String($tabModelos.data('canDelete')) === '1';

    const modalMarcaEl = document.getElementById('modalMarcaVehiculo');
    const modalModeloEl = document.getElementById('modalModeloVehiculo');
    const modalMarca = modalMarcaEl ? new bootstrap.Modal(modalMarcaEl) : null;
    const modalModelo = modalModeloEl ? new bootstrap.Modal(modalModeloEl) : null;

    let marcasLista = [];

    vincularCamposValidados([
        { selector: '#mv_nombre_marca', patron: 'marca_modelo', requerido: true, capitalizar: true, capitalizarEstricto: false },
        { selector: '#modv_id_marca', patron: 'select', requerido: true },
        { selector: '#modv_nombre_modelo', patron: 'marca_modelo', requerido: true, capitalizar: true, capitalizarEstricto: false },
    ]);

    function poblarSelectMarcas(selectedId = '') {
        const activas = marcasLista.filter((m) => Number(m.estado) === 1 || m.id_marca === selectedId);
        const opts = '<option value="">Selecciona una marca...</option>'
            + activas.map((m) => `<option value="${escapeHtml(m.id_marca)}">${escapeHtml(m.nombre_marca)}</option>`).join('');
        $('#modv_id_marca').html(opts).val(selectedId);
    }

    function renderFilaModelo(r) {
        const activo = Number(r.estado) === 1;
        const btns = [];
        if (canEdit) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-secondary js-modv-editar" data-id="${escapeHtml(r.id_modelo)}"><i class="bi bi-pencil-square"></i><span>Editar</span></button>`);
        }
        if (canDelete) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-secondary s13-btn-danger-soft js-modv-borrar" data-id="${escapeHtml(r.id_modelo)}" data-nombre="${escapeHtml(r.nombre_modelo)}"><i class="bi bi-trash3"></i><span>Borrar</span></button>`);
        }

        return `<tr data-row-id="${escapeHtml(r.id_modelo)}">
            <td><span class="fw-semibold">${escapeHtml(r.nombre_modelo)}</span></td>
            <td><span class="badge bg-primary-subtle text-primary-emphasis">${escapeHtml(r.nombre_marca)}</span></td>
            <td><span class="badge ${activo ? 's13-badge-success' : 'bg-secondary-subtle text-secondary-emphasis'}">${activo ? 'Activo' : 'Inactivo'}</span></td>
            <td class="text-end text-nowrap"><div class="d-inline-flex gap-1">${btns.join('')}</div></td>
        </tr>`;
    }

    function renderFilaMarca(r) {
        const activo = Number(r.estado) === 1;
        const btns = [];
        if (canEdit) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-secondary js-mv-editar" data-id="${escapeHtml(r.id_marca)}"><i class="bi bi-pencil-square"></i><span>Editar</span></button>`);
        }
        if (canDelete) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-secondary s13-btn-danger-soft js-mv-borrar" data-id="${escapeHtml(r.id_marca)}" data-nombre="${escapeHtml(r.nombre_marca)}"><i class="bi bi-trash3"></i><span>Borrar</span></button>`);
        }

        return `<tr data-row-id="${escapeHtml(r.id_marca)}">
            <td><span class="fw-semibold">${escapeHtml(r.nombre_marca)}</span></td>
            <td><span class="badge bg-info-subtle text-info-emphasis">${Number(r.modelos_count || 0)} modelos</span></td>
            <td><span class="badge ${activo ? 's13-badge-success' : 'bg-secondary-subtle text-secondary-emphasis'}">${activo ? 'Activa' : 'Inactiva'}</span></td>
            <td class="text-end text-nowrap"><div class="d-inline-flex gap-1">${btns.join('')}</div></td>
        </tr>`;
    }

    async function cargarTodo() {
        showTableSkeleton($tabModelos, 4, 5);
        showTableSkeleton($tabMarcas, 4, 5);

        const res = await listarMarcasYModelos();
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo cargar el catálogo.', 'error');
            return;
        }

        marcasLista = Array.isArray(res.data.marcas) ? res.data.marcas : [];
        const modelosLista = Array.isArray(res.data.modelos) ? res.data.modelos : [];

        $('#cntCatModelos').text(String(modelosLista.length));
        $('#cntCatMarcas').text(String(marcasLista.length));
        poblarSelectMarcas();

        renderDataTable('#tablaModelosVehiculo', modelosLista, renderFilaModelo, {
            externalSearchSelector: '#filtroModelosVeh',
            order: [[1, 'asc'], [0, 'asc']],
            emptyMessage: 'Aún no hay modelos de vehículos registrados.',
        });

        renderDataTable('#tablaMarcasVehiculo', marcasLista, renderFilaMarca, {
            externalSearchSelector: '#filtroMarcasVeh',
            order: [[0, 'asc']],
            emptyMessage: 'Aún no hay marcas registradas.',
        });
    }

    $('button[data-bs-target="#paneCatMarcas"], button[data-bs-target="#paneCatModelos"]').on('shown.bs.tab', () => {
        if ($.fn?.dataTable) {
            $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
        }
    });

    $('#btnNuevaMarca').on('click', () => {
        $('#formMarcaVehiculo')[0].reset();
        limpiarValidacion('#formMarcaVehiculo');
        $('#mv_id_marca').val('');
        $('#wrapMvEstado').addClass('d-none');
        $('#modalMarcaVehiculoTitulo').text('Registrar Marca');
        modalMarca?.show();
    });

    $('#btnNuevoModelo').on('click', () => {
        $('#formModeloVehiculo')[0].reset();
        limpiarValidacion('#formModeloVehiculo');
        $('#modv_id_modelo').val('');
        poblarSelectMarcas('');
        $('#wrapModvEstado').addClass('d-none');
        $('#modalModeloVehiculoTitulo').text('Registrar Modelo');
        modalModelo?.show();
    });

    $tabMarcas.on('click', '.js-mv-editar', async function () {
        const res = await obtenerMarcaVehiculo($(this).data('id'));
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'Marca no encontrada.', 'error');
            return;
        }
        limpiarValidacion('#formMarcaVehiculo');
        $('#mv_id_marca').val(res.data.id_marca);
        $('#mv_nombre_marca').val(res.data.nombre_marca);
        $('#mv_estado').val(String(res.data.estado ?? 1));
        $('#wrapMvEstado').removeClass('d-none');
        $('#modalMarcaVehiculoTitulo').text('Editar Marca');
        modalMarca?.show();
    });

    $tabModelos.on('click', '.js-modv-editar', async function () {
        const res = await obtenerModeloVehiculo($(this).data('id'));
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'Modelo no encontrado.', 'error');
            return;
        }
        limpiarValidacion('#formModeloVehiculo');
        $('#modv_id_modelo').val(res.data.id_modelo);
        poblarSelectMarcas(String(res.data.id_marca));
        $('#modv_nombre_modelo').val(res.data.nombre_modelo);
        $('#modv_estado').val(String(res.data.estado ?? 1));
        $('#wrapModvEstado').removeClass('d-none');
        $('#modalModeloVehiculoTitulo').text('Editar Modelo');
        modalModelo?.show();
    });

    $('#formMarcaVehiculo').on('submit', async function (e) {
        e.preventDefault();
        $('#mv_nombre_marca').val(capitalizarTexto($('#mv_nombre_marca').val(), false));
        const ok = validarCampo('#mv_nombre_marca', 'marca_modelo', true);
        if (!ok) return;

        const id = String($('#mv_id_marca').val() || '');
        const res = await guardarMarcaVehiculo({
            peticion: id ? 'modificar_marca' : 'registrar_marca',
            id_marca: id,
            nombre_marca: $('#mv_nombre_marca').val(),
            estado: $('#mv_estado').val(),
        });
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo guardar la marca.', 'error');
            return;
        }
        modalMarca?.hide();
        mostrarToast(res.mensaje || 'Marca guardada.', 'success');
        await cargarTodo();
    });

    $('#formModeloVehiculo').on('submit', async function (e) {
        e.preventDefault();
        $('#modv_nombre_modelo').val(capitalizarTexto($('#modv_nombre_modelo').val(), false));
        const okM = validarCampo('#modv_id_marca', 'select', true);
        const okN = validarCampo('#modv_nombre_modelo', 'marca_modelo', true);
        if (!okM || !okN) return;

        const id = String($('#modv_id_modelo').val() || '');
        const res = await guardarModeloVehiculo({
            peticion: id ? 'modificar_modelo' : 'registrar_modelo',
            id_modelo: id,
            id_marca: $('#modv_id_marca').val(),
            nombre_modelo: $('#modv_nombre_modelo').val(),
            estado: $('#modv_estado').val(),
        });
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo guardar el modelo.', 'error');
            return;
        }
        modalModelo?.hide();
        mostrarToast(res.mensaje || 'Modelo guardado.', 'success');
        await cargarTodo();
    });

    $tabMarcas.on('click', '.js-mv-borrar', async function () {
        const id = $(this).data('id');
        const nombre = $(this).data('nombre');
        const ok = await confirmarAccion(`¿Enviar "${nombre}" a la Papelera?`, 'Podrás recuperarla desde Papelera si lo necesitas.', 'Sí, enviar a papelera');
        if (!ok) return;
        const res = await eliminarMarcaVehiculo(id);
        mostrarToast(res.mensaje || 'Operación completada.', res.ok ? 'success' : 'error');
        if (res.ok) await cargarTodo();
    });

    $tabModelos.on('click', '.js-modv-borrar', async function () {
        const id = $(this).data('id');
        const nombre = $(this).data('nombre');
        const ok = await confirmarAccion(`¿Enviar "${nombre}" a la Papelera?`, 'El modelo dejará de aparecer en los selectores hasta restaurarse.', 'Sí, enviar a papelera');
        if (!ok) return;
        const res = await eliminarModeloVehiculo(id);
        mostrarToast(res.mensaje || 'Operación completada.', res.ok ? 'success' : 'error');
        if (res.ok) await cargarTodo();
    });

    cargarTodo();
});
