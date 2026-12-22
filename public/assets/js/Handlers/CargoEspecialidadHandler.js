import {
    listarCargosYEspecialidades,
    obtenerCargo,
    registrarCargo,
    modificarCargo,
    eliminarCargo,
    obtenerEspecialidad,
    registrarEspecialidad,
    modificarEspecialidad,
    eliminarEspecialidad,
} from '../Controllers/CargoEspecialidadController.js';
import {
    validarCampo,
    vincularCamposValidados,
    capitalizarTexto,
    limpiarValidacion,
} from '../Helpers/ValidadorHelper.js';
import { mostrarToast, confirmarAccion, setBotonCargando, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import { renderDataTable, showTableSkeleton } from '../Helpers/DataTableHelper.js';

$(() => {
    const $tabEsp = $('#tablaEspecialidadesTrabajador');
    const $tabCargos = $('#tablaCargosTrabajador');
    if (!$tabEsp.length || !$tabCargos.length) return;

    const canEdit = String($tabEsp.data('canEdit')) === '1';
    const canDelete = String($tabEsp.data('canDelete')) === '1';

    const modalCargoEl = document.getElementById('modalCargoTrabajador');
    const modalEspEl = document.getElementById('modalEspecialidadTrabajador');
    const modalCargo = modalCargoEl ? new bootstrap.Modal(modalCargoEl) : null;
    const modalEsp = modalEspEl ? new bootstrap.Modal(modalEspEl) : null;

    vincularCamposValidados([
        { selector: '#carg_nombre', patron: 'nombre_objeto', requerido: true, capitalizar: true, capitalizarEstricto: false },
        { selector: '#carg_desc', patron: 'descripcion', requerido: false },
        { selector: '#esp_nombre', patron: 'nombre_objeto', requerido: true, capitalizar: true, capitalizarEstricto: false },
        { selector: '#esp_desc', patron: 'descripcion', requerido: false },
    ]);

    function renderFilaEspecialidad(r) {
        const activo = Number(r.estado) === 1;
        const cnt = Number(r.trabajadores_count || 0);
        const btns = [];
        if (canEdit) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-ghost js-esp-editar" data-id="${escapeHtml(r.id_especialidad)}"><i class="bi bi-pencil-square"></i><span>Editar</span></button>`);
        }
        if (canDelete) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-ghost s13-btn-danger-soft js-esp-borrar" data-id="${escapeHtml(r.id_especialidad)}" data-nombre="${escapeHtml(r.nombre_especialidad)}"><i class="bi bi-trash3"></i><span>Borrar</span></button>`);
        }

        return `
            <tr data-row-id="${escapeHtml(r.id_especialidad)}">
                <td>
                    <div class="fw-semibold">${escapeHtml(r.nombre_especialidad)}</div>
                    <div class="small s13-muted text-truncate" style="max-width: 360px;" data-bs-toggle="tooltip" title="${escapeHtml(r.descripcion || 'Sin descripción registrada')}">${escapeHtml(r.descripcion || 'Sin descripción')}</div>
                </td>
                <td><span class="badge s13-badge-info s13-tabular">${cnt} asignado${cnt === 1 ? '' : 's'}</span></td>
                <td><span class="badge ${activo ? 's13-badge-success' : 's13-badge-neutral'}">${activo ? 'Activa' : 'Inactiva'}</span></td>
                <td class="text-end text-nowrap"><div class="d-inline-flex gap-1">${btns.join('')}</div></td>
            </tr>
        `;
    }

    function renderFilaCargo(r) {
        const activo = Number(r.estado) === 1;
        const operativo = Number(r.es_operativo_taller) === 1;
        const cnt = Number(r.trabajadores_count || 0);
        const btns = [];
        if (canEdit) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-ghost js-carg-editar" data-id="${escapeHtml(r.id_cargo)}"><i class="bi bi-pencil-square"></i><span>Editar</span></button>`);
        }
        if (canDelete) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-ghost s13-btn-danger-soft js-carg-borrar" data-id="${escapeHtml(r.id_cargo)}" data-nombre="${escapeHtml(r.nombre_cargo)}"><i class="bi bi-trash3"></i><span>Borrar</span></button>`);
        }

        return `
            <tr data-row-id="${escapeHtml(r.id_cargo)}">
                <td>
                    <div class="fw-semibold">${escapeHtml(r.nombre_cargo)}</div>
                    <div class="small s13-muted text-truncate" style="max-width: 300px;" data-bs-toggle="tooltip" title="${escapeHtml(r.descripcion || 'Sin descripción registrada')}">${escapeHtml(r.descripcion || 'Sin descripción')}</div>
                </td>
                <td><span class="badge ${operativo ? 's13-badge-info' : 's13-badge-neutral'}">${operativo ? 'Taller / Bahías' : 'Administración'}</span></td>
                <td><span class="badge s13-badge-info s13-tabular">${cnt} asignado${cnt === 1 ? '' : 's'}</span></td>
                <td><span class="badge ${activo ? 's13-badge-success' : 's13-badge-neutral'}">${activo ? 'Activo' : 'Inactivo'}</span></td>
                <td class="text-end text-nowrap"><div class="d-inline-flex gap-1">${btns.join('')}</div></td>
            </tr>
        `;
    }

    async function cargarTodo() {
        showTableSkeleton($tabEsp, 4, 5);
        showTableSkeleton($tabCargos, 5, 5);

        const res = await listarCargosYEspecialidades();
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo cargar el catálogo.', 'error');
            return;
        }

        const esps = Array.isArray(res.data.especialidades) ? res.data.especialidades : [];
        const cargos = Array.isArray(res.data.cargos) ? res.data.cargos : [];

        $('#cntCatEsp').text(String(esps.length));
        $('#cntCatCargos').text(String(cargos.length));

        renderDataTable($tabEsp, esps, renderFilaEspecialidad, {
            order: [[0, 'asc']],
            emptyMessage: 'Aún no hay especialidades técnicas registradas.',
        });

        renderDataTable($tabCargos, cargos, renderFilaCargo, {
            order: [[0, 'asc']],
            emptyMessage: 'Aún no hay cargos registrados.',
        });
    }

    $('button[data-bs-target="#paneCatCargos"], button[data-bs-target="#paneCatEsp"]').on('shown.bs.tab', () => {
        if ($.fn?.dataTable) {
            $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
        }
    });

    // === CARGOS ===
    $('#btnNuevoCargo').on('click', () => {
        $('#formCargoTrabajador')[0].reset();
        limpiarValidacion('#formCargoTrabajador');
        $('#carg_id').val('');
        $('#carg_operativo').val('1');
        $('#carg_estado').val('1');
        $('#wrapCargOperativo').removeClass('col-sm-6').addClass('col-12');
        $('#wrapCargEstado').addClass('d-none');
        $('#modalCargoTrabajadorTitulo').text('Registrar Cargo');
        $('#btnGuardarCargo .s13-btn-label').text('Guardar Cargo');
        modalCargo?.show();
    });

    $tabCargos.on('click', '.js-carg-editar', async function () {
        const res = await obtenerCargo(String($(this).data('id') || ''));
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo cargar el cargo.', 'error');
            return;
        }
        const c = res.data;
        limpiarValidacion('#formCargoTrabajador');
        $('#carg_id').val(c.id_cargo);
        $('#carg_nombre').val(c.nombre_cargo);
        $('#carg_desc').val(c.descripcion || '');
        $('#carg_operativo').val(String(c.es_operativo_taller ?? 1));
        $('#carg_estado').val(String(c.estado ?? 1));
        $('#wrapCargOperativo').removeClass('col-12').addClass('col-sm-6');
        $('#wrapCargEstado').removeClass('d-none');
        $('#modalCargoTrabajadorTitulo').text('Editar Cargo');
        $('#btnGuardarCargo .s13-btn-label').text('Guardar Cambios');
        modalCargo?.show();
    });

    $('#formCargoTrabajador').on('submit', async (e) => {
        e.preventDefault();
        $('#carg_nombre').val(capitalizarTexto($('#carg_nombre').val(), false));
        if (!validarCampo('#carg_nombre', 'nombre_objeto', true) || !validarCampo('#carg_desc', 'descripcion', false)) return;

        const id = String($('#carg_id').val() || '');
        const payload = {
            id_cargo: id,
            nombre_cargo: String($('#carg_nombre').val() || '').trim(),
            descripcion: String($('#carg_desc').val() || '').trim(),
            es_operativo_taller: $('#carg_operativo').val(),
            estado: $('#carg_estado').val(),
        };
        const $btn = $('#btnGuardarCargo');
        setBotonCargando($btn, true);
        try {
            const res = id ? await modificarCargo(payload) : await registrarCargo(payload);
            if (!res.ok) {
                mostrarToast(res.mensaje || 'No se pudo guardar el cargo.', 'error');
                return;
            }
            mostrarToast(res.mensaje || 'Cargo guardado.', 'success');
            modalCargo?.hide();
            await cargarTodo();
        } finally {
            setBotonCargando($btn, false);
        }
    });

    $tabCargos.on('click', '.js-carg-borrar', async function () {
        const id = String($(this).data('id') || '');
        const nom = String($(this).data('nombre') || 'este cargo');
        const ok = await confirmarAccion('¿Enviar cargo a papelera?', `Se moverá "${nom}" a la Papelera de Reciclaje.`, 'Sí, enviar a papelera', 'warning');
        if (!ok) return;

        const res = await eliminarCargo(id);
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo eliminar el cargo.', 'error');
            return;
        }
        mostrarToast(res.mensaje || 'Cargo enviado a la Papelera.', 'success');
        await cargarTodo();
    });

    // === ESPECIALIDADES ===
    $('#btnNuevaEspecialidad').on('click', () => {
        $('#formEspecialidadTrabajador')[0].reset();
        limpiarValidacion('#formEspecialidadTrabajador');
        $('#esp_id').val('');
        $('#esp_estado').val('1');
        $('#wrapEspEstado').addClass('d-none');
        $('#modalEspecialidadTrabajadorTitulo').text('Registrar Especialidad');
        $('#btnGuardarEspecialidad .s13-btn-label').text('Guardar Especialidad');
        modalEsp?.show();
    });

    $tabEsp.on('click', '.js-esp-editar', async function () {
        const res = await obtenerEspecialidad(String($(this).data('id') || ''));
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo cargar la especialidad.', 'error');
            return;
        }
        const sp = res.data;
        limpiarValidacion('#formEspecialidadTrabajador');
        $('#esp_id').val(sp.id_especialidad);
        $('#esp_nombre').val(sp.nombre_especialidad);
        $('#esp_desc').val(sp.descripcion || '');
        $('#esp_estado').val(String(sp.estado ?? 1));
        $('#wrapEspEstado').removeClass('d-none');
        $('#modalEspecialidadTrabajadorTitulo').text('Editar Especialidad');
        $('#btnGuardarEspecialidad .s13-btn-label').text('Guardar Cambios');
        modalEsp?.show();
    });

    $('#formEspecialidadTrabajador').on('submit', async (e) => {
        e.preventDefault();
        $('#esp_nombre').val(capitalizarTexto($('#esp_nombre').val(), false));
        if (!validarCampo('#esp_nombre', 'nombre_objeto', true) || !validarCampo('#esp_desc', 'descripcion', false)) return;

        const id = String($('#esp_id').val() || '');
        const payload = {
            id_especialidad: id,
            nombre_especialidad: String($('#esp_nombre').val() || '').trim(),
            descripcion: String($('#esp_desc').val() || '').trim(),
            estado: $('#esp_estado').val(),
        };
        const $btn = $('#btnGuardarEspecialidad');
        setBotonCargando($btn, true);
        try {
            const res = id ? await modificarEspecialidad(payload) : await registrarEspecialidad(payload);
            if (!res.ok) {
                mostrarToast(res.mensaje || 'No se pudo guardar la especialidad.', 'error');
                return;
            }
            mostrarToast(res.mensaje || 'Especialidad guardada.', 'success');
            modalEsp?.hide();
            await cargarTodo();
        } finally {
            setBotonCargando($btn, false);
        }
    });

    $tabEsp.on('click', '.js-esp-borrar', async function () {
        const id = String($(this).data('id') || '');
        const nom = String($(this).data('nombre') || 'esta especialidad');
        const ok = await confirmarAccion('¿Enviar especialidad a papelera?', `Se moverá "${nom}" a la Papelera de Reciclaje.`, 'Sí, enviar a papelera', 'warning');
        if (!ok) return;

        const res = await eliminarEspecialidad(id);
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo eliminar la especialidad.', 'error');
            return;
        }
        mostrarToast(res.mensaje || 'Especialidad enviada a la Papelera.', 'success');
        await cargarTodo();
    });

    cargarTodo();
});
