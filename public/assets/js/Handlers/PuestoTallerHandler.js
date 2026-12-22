import {
    listarPuestos,
    obtenerPuesto,
    registrarPuesto,
    modificarPuesto,
    eliminarPuesto,
    registrarEspecialidadPuestoAtajo,
} from '../Controllers/PuestoTallerController.js';
import { validarCampo, vincularCamposValidados, capitalizarTexto, limpiarValidacion } from '../Helpers/ValidadorHelper.js';
import { mostrarToast, confirmarAccion, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import { renderDataTable, showTableSkeleton } from '../Helpers/DataTableHelper.js';

const BADGE_ESTADO = {
    Disponible: '<span class="badge s13-badge-success">Disponible</span>',
    Mantenimiento: '<span class="badge s13-badge-warning">En Mantenimiento</span>',
    Inactivo: '<span class="badge s13-badge-neutral">Inactivo</span>',
};

$(() => {
    const $tabla = $('#tablaPuestos');
    if (!$tabla.length) return;

    const canEdit = String($tabla.data('canEdit')) === '1';
    const canDelete = String($tabla.data('canDelete')) === '1';
    const modalEl = document.getElementById('modalPuesto');
    const modal = modalEl ? new bootstrap.Modal(modalEl) : null;
    const modalAtajoEspEl = document.getElementById('modalAtajoEspecialidad');
    const modalAtajoEsp = modalAtajoEspEl ? new bootstrap.Modal(modalAtajoEspEl) : null;
    let espsLista = [];
    let volverAPuesto = false;

    vincularCamposValidados([
        { selector: '#codigo_puesto', patron: 'codigo_puesto', requerido: true, mayusculas: true },
        { selector: '#zona', patron: 'select', requerido: true },
        { selector: '#nombre_puesto', patron: 'nombre_objeto', requerido: true, capitalizar: true, capitalizarEstricto: false },
        { selector: '#estado_fisico', patron: 'select', requerido: true },
        { selector: '#pos_x', patron: 'numero', requerido: true, extra: { min: 1, max: 20, integer: true } },
        { selector: '#pos_y', patron: 'numero', requerido: true, extra: { min: 1, max: 20, integer: true } },
        { selector: '#atajo_nombre_especialidad', patron: 'nombre_objeto', requerido: true, capitalizar: true, capitalizarEstricto: false },
    ]);

    function poblarEspecialidades(valorSel = '') {
        const $sel = $('#especialidad_sugerida');
        const opts = ['<option value="">General / Multiuso</option>'];
        espsLista.forEach((e) => {
            opts.push(`<option value="${escapeHtml(e.id_especialidad)}">${escapeHtml(e.nombre_especialidad)}</option>`);
        });
        $sel.html(opts.join('')).val(valorSel || '');
    }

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
            ? `<span class="badge s13-badge-warning" data-bs-toggle="tooltip" tabindex="0" style="cursor:help;" title="${escapeHtml(coordTitle)}">Espera al Frente</span>`
            : `<span class="badge s13-badge-info" data-bs-toggle="tooltip" tabindex="0" style="cursor:help;" title="${escapeHtml(coordTitle)}">Galpón</span>`;
        const ocupado = Number(r.vehiculos_activos || 0) > 0;

        const btnEdit = canEdit
            ? `<button type="button" class="btn btn-sm s13-btn-ghost js-pues-edit" data-id="${escapeHtml(r.id_puesto)}" title="Editar puesto"><i class="bi bi-pencil-square"></i><span>Editar</span></button>`
            : '';
        const btnDel = canDelete
            ? `<button type="button" class="btn btn-sm s13-btn-ghost s13-btn-danger-soft js-pues-del" data-id="${escapeHtml(r.id_puesto)}" data-cod="${escapeHtml(r.codigo_puesto)}" ${ocupado ? 'disabled title="Tiene un vehículo estacionado"' : 'title="Mover a papelera"'}><i class="bi bi-trash3"></i><span>Borrar</span></button>`
            : '';

        return `<tr>
            <td><span class="fw-bold">${escapeHtml(r.codigo_puesto)}</span>${ocupado ? ' <span class="badge s13-badge-info ms-1">Ocupado</span>' : ''}</td>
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
        const rows = Array.isArray(res.data) ? res.data : (res.data?.puestos || []);
        espsLista = Array.isArray(res.data?.especialidades) ? res.data.especialidades : [];
        poblarEspecialidades($('#especialidad_sugerida').val() || '');
        $tabla.off('draw.dt.puesTip').on('draw.dt.puesTip', inicializarTooltipsZona);
        renderDataTable('#tablaPuestos', rows, renderFila, {
            order: [[0, 'asc']],
            externalSearchSelector: '#filtroPuesto',
        });
        inicializarTooltipsZona();
    }

    $(modalAtajoEspEl).on('hidden.bs.modal', () => {
        if (volverAPuesto) {
            volverAPuesto = false;
            modal?.show();
        }
    });

    $('#btnPuestoAtajoEspecialidad').on('click', () => {
        $('#formAtajoEspecialidad')[0]?.reset();
        limpiarValidacion('#formAtajoEspecialidad');
        volverAPuesto = true;
        modal?.hide();
        window.setTimeout(() => modalAtajoEsp?.show(), 180);
    });

    $('#formAtajoEspecialidad').on('submit', async (e) => {
        e.preventDefault();
        $('#atajo_nombre_especialidad').val(capitalizarTexto($('#atajo_nombre_especialidad').val(), false));
        if (!validarCampo('#atajo_nombre_especialidad', 'nombre_objeto', true)) return;

        const res = await registrarEspecialidadPuestoAtajo($('#atajo_nombre_especialidad').val(), $('#atajo_desc_especialidad').val());
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo registrar la especialidad.', 'error');
            return;
        }
        espsLista.push(res.data);
        espsLista.sort((a, b) => String(a.nombre_especialidad).localeCompare(String(b.nombre_especialidad)));
        poblarEspecialidades(res.data.id_especialidad);
        mostrarToast('Especialidad creada y seleccionada.', 'success');
        modalAtajoEsp?.hide();
    });

    $('#btnNuevoPuesto').on('click', () => {
        $('#formPuesto')[0].reset();
        limpiarValidacion('#formPuesto');
        $('#puesto_modo').val('registrar');
        $('#puesto_id').val('');
        poblarEspecialidades('');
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
        limpiarValidacion('#formPuesto');
        $('#puesto_modo').val('modificar');
        $('#puesto_id').val(r.id_puesto);
        $('#codigo_puesto').val(r.codigo_puesto);
        $('#nombre_puesto').val(r.nombre_puesto);
        $('#zona').val(r.zona);
        poblarEspecialidades(r.id_especialidad || '');
        $('#estado_fisico').val(r.estado_fisico);
        $('#pos_x').val(r.pos_x || 1);
        $('#pos_y').val(r.pos_y || 1);
        $('#modalPuestoTitulo').text(`Editar Puesto ${r.codigo_puesto}`);
        modal?.show();
    });

    $('#formPuesto').on('submit', async function (e) {
        e.preventDefault();
        $('#codigo_puesto').val(String($('#codigo_puesto').val() ?? '').toUpperCase().trim());
        $('#nombre_puesto').val(capitalizarTexto($('#nombre_puesto').val(), false));
        const okCod = validarCampo('#codigo_puesto', 'codigo_puesto', true);
        const okZona = validarCampo('#zona', 'select', true);
        const okNom = validarCampo('#nombre_puesto', 'nombre_objeto', true);
        const okEst = validarCampo('#estado_fisico', 'select', true);
        const okX = validarCampo('#pos_x', 'numero', true, '', { min: 1, max: 20, integer: true });
        const okY = validarCampo('#pos_y', 'numero', true, '', { min: 1, max: 20, integer: true });
        if (!okCod || !okZona || !okNom || !okEst || !okX || !okY) {
            mostrarToast('Revisa los campos marcados en rojo antes de guardar.', 'warning');
            return;
        }
        const payload = {
            id_puesto: $('#puesto_id').val(),
            codigo_puesto: $('#codigo_puesto').val(),
            nombre_puesto: $('#nombre_puesto').val(),
            zona: $('#zona').val(),
            id_especialidad: $('#especialidad_sugerida').val(),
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
