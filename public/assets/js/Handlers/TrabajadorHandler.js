import {
    listarTrabajadores,
    obtenerTrabajador,
    guardarTrabajadorForm,
    eliminarTrabajador,
    registrarCargoAtajo,
    registrarEspecialidadAtajo,
} from '../Controllers/TrabajadorController.js';
import {
    validarCampo,
    vincularCamposValidados,
    capitalizarTexto,
    formatearTelefonoInput,
    limpiarValidacion,
} from '../Helpers/ValidadorHelper.js';
import { mostrarToast, confirmarAccion, setBotonCargando, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import {
    renderDataTable,
    showTableSkeleton,
    upsertDataTableRow,
    removeDataTableRow,
} from '../Helpers/DataTableHelper.js';

const ETIQUETA_PAGO = {
    '50_porciento': '50% Mano de obra',
    sueldo_fijo: 'Sueldo semanal',
    gerencia: 'Gerencia',
};

$(() => {
    const $tabla = $('#tablaTrabajadores');
    const $tbody = $('#tbodyTrabajadores');
    const $modalEl = $('#modalTrabajador');
    const $form = $('#formTrabajador');
    if (!$tabla.length || !$modalEl.length) return;

    const canEdit = String($tabla.data('canEdit')) === '1';
    const canDelete = String($tabla.data('canDelete')) === '1';
    const modal = new bootstrap.Modal($modalEl[0]);
    const modalAtajoCargoEl = document.getElementById('modalAtajoCargo');
    const modalAtajoEspEl = document.getElementById('modalAtajoEspecialidad');
    const modalAtajoCargo = modalAtajoCargoEl ? new bootstrap.Modal(modalAtajoCargoEl) : null;
    const modalAtajoEsp = modalAtajoEspEl ? new bootstrap.Modal(modalAtajoEspEl) : null;

    let cargosLista = [];
    let espsLista = [];
    let volverATrabajador = false;

    const $inpId = $('#trab_id');
    const $selDocTipo = $('#trab_cedula_tipo');
    const $inpDocNum = $('#trab_cedula_num');
    const $inpNombre = $('#trab_nombre');
    const $inpTel = $('#trab_telefono');
    const $selCargo = $('#trab_cargo');
    const $selEsp = $('#trab_especialidad');
    const $selPago = $('#trab_tipo_pago');
    const $inpMonto = $('#trab_monto');
    const $selEstado = $('#trab_estado');
    const $inpFoto = $('#trab_foto');
    const $preview = $('#trabFotoPreview');
    const $wrapPago = $('#wrapTrabTipoPago');
    const $wrapMonto = $('#wrapTrabMonto');
    const $wrapEstado = $('#wrapTrabEstado');
    const $btnGuardar = $('#btnGuardarTrabajador');

    vincularCamposValidados([
        { selector: '#trab_cedula_num', patron: 'cedula_num', requerido: true },
        { selector: '#trab_nombre', patron: 'nombre_persona', requerido: true, capitalizar: true, capitalizarEstricto: true },
        { selector: '#trab_telefono', patron: 'telefono', requerido: false },
        { selector: '#trab_cargo', patron: 'select', requerido: true },
        { selector: '#trab_tipo_pago', patron: 'select', requerido: true },
        { selector: '#trab_monto', patron: 'numero', requerido: () => $('#trab_tipo_pago').val() === 'sueldo_fijo', extra: { min: 0 } },
        { selector: '#trab_foto', patron: 'archivo', requerido: false, extra: { mimes: ['image/jpeg', 'image/png', 'image/webp'], maxBytes: 5 * 1024 * 1024 } },
        { selector: '#atajo_nombre_cargo', patron: 'nombre_objeto', requerido: true, capitalizar: true, capitalizarEstricto: false },
        { selector: '#atajo_nombre_especialidad', patron: 'nombre_objeto', requerido: true, capitalizar: true, capitalizarEstricto: false },
    ]);

    $inpTel.on('input', () => {
        formatearTelefonoInput($inpTel);
        validarCampo($inpTel, 'telefono', false);
    });

    function poblarCatalogosTrabajador(idCargoSel = '', idEspSel = '') {
        const optsCargo = '<option value="">Selecciona un cargo...</option>'
            + cargosLista.map((c) => `<option value="${escapeHtml(c.id_cargo)}">${escapeHtml(c.nombre_cargo)}</option>`).join('');
        $selCargo.html(optsCargo);
        if (idCargoSel) {
            $selCargo.val(idCargoSel);
        }

        const optsEsp = '<option value="">Sin especialidad específica</option>'
            + espsLista.map((e) => `<option value="${escapeHtml(e.id_especialidad)}">${escapeHtml(e.nombre_especialidad)}</option>`).join('');
        $selEsp.html(optsEsp);
        if (idEspSel) {
            $selEsp.val(idEspSel);
        }
    }

    function renderPreview(fotoUrl, nombre = 'TR') {
        if (fotoUrl) {
            const fullUrl = fotoUrl.startsWith('http') ? fotoUrl : `${window.BASE_URL}${fotoUrl.replace(/^\/+/, '')}`;
            $preview.html(`<img src="${escapeHtml(fullUrl)}" alt="${escapeHtml(nombre)}">`);
            return;
        }
        const ini = String(nombre || 'TR').trim().split(/\s+/).slice(0, 2).map((p) => p[0] || '').join('').toUpperCase() || 'TR';
        $preview.text(ini);
    }

    function actualizarBloquesPagoYEdicion(esEdicion) {
        const esFijo = String($selPago.val() || '') === 'sueldo_fijo';
        $wrapMonto.toggleClass('d-none', !esFijo);
        $wrapEstado.toggleClass('d-none', !esEdicion);
        $wrapPago
            .toggleClass('col-sm-6', true);
    }

    $selPago.on('change', () => {
        const esEdicion = String($inpId.val() || '') !== '';
        actualizarBloquesPagoYEdicion(esEdicion);
    });

    $inpFoto.on('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
            if (ev.target?.result) {
                $preview.html(`<img src="${ev.target.result}" alt="Vista previa">`);
            }
        };
        reader.readAsDataURL(file);
    });

    function mapFilaTrabajador(t) {
        const activo = Number(t.estado ?? 1) === 1;
        const pagoTxt = ETIQUETA_PAGO[t.tipo_pago] || t.tipo_pago || '50%';
        const pagoExtra = t.tipo_pago === 'sueldo_fijo' ? ` ($${Number(t.monto_fijo_semanal_usd || 0).toFixed(2)})` : '';
        const ini = String(t.nombre_completo || 'TR').trim().split(/\s+/).slice(0, 2).map((p) => p[0] || '').join('').toUpperCase() || 'TR';
        const fotoHtml = t.foto_url
            ? `<img src="${escapeHtml(t.foto_url.startsWith('http') ? t.foto_url : window.BASE_URL + String(t.foto_url).replace(/^\/+/, ''))}" alt="${escapeHtml(t.nombre_completo)}">`
            : escapeHtml(ini);

        const btns = [];
        if (canEdit) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-ghost btn-trab-editar" data-id="${escapeHtml(t.id_trabajador)}"><i class="bi bi-pencil-square"></i><span>Editar</span></button>`);
        }
        if (canDelete) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-ghost s13-btn-danger-soft btn-trab-eliminar" data-id="${escapeHtml(t.id_trabajador)}" data-nombre="${escapeHtml(t.nombre_completo)}"><i class="bi bi-trash3"></i><span>Borrar</span></button>`);
        }

        const espTexto = String(t.especialidad_principal || 'General');
        const espDesc = String(t.especialidad_descripcion || '').trim();
        const espTip = espDesc && espDesc.toLowerCase() !== espTexto.toLowerCase()
            ? `${espTexto} — ${espDesc}`
            : espTexto;
        const cargoTexto = String(t.rol_oficial || '');
        const cargoDesc = String(t.cargo_descripcion || '').trim();

        return `
            <tr data-row-id="${escapeHtml(t.id_trabajador)}">
                <td>
                    <div class="d-flex align-items-center gap-2">
                        <span class="s13-avatar-badge">${fotoHtml}</span>
                        <div>
                            <div class="fw-semibold">${escapeHtml(t.nombre_completo)}</div>
                            <div class="small s13-muted s13-tabular">${escapeHtml(t.cedula)}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="fw-semibold small" ${cargoDesc ? `data-bs-toggle="tooltip" title="${escapeHtml(cargoDesc)}" style="cursor:help;"` : ''}>${escapeHtml(cargoTexto)}</div>
                    <div class="small s13-muted text-truncate" style="max-width: 175px; cursor: help;"
                         data-bs-toggle="tooltip" tabindex="0" title="${escapeHtml(espTip)}">
                        ${escapeHtml(espTexto)}
                    </div>
                </td>
                <td><span class="badge s13-badge-info s13-tabular">${escapeHtml(pagoTxt + pagoExtra)}</span></td>
                <td>
                    <div class="d-flex flex-wrap gap-1">
                        <span class="badge ${activo ? 's13-badge-success' : 's13-badge-neutral'}">${activo ? 'Activo' : 'Inactivo'}</span>
                        <span class="badge ${t.tiene_usuario ? 's13-badge-info' : 's13-badge-neutral'}">${t.tiene_usuario ? 'Con cuenta' : 'Solo ficha'}</span>
                    </div>
                </td>
                <td class="text-end text-nowrap"><div class="d-inline-flex gap-1">${btns.join('')}</div></td>
            </tr>
        `;
    }

    async function cargarTrabajadores() {
        showTableSkeleton($tabla, 5, 5);
        const res = await listarTrabajadores();
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudieron cargar los trabajadores.', 'error');
            return;
        }
        const lista = Array.isArray(res.data) ? res.data : (res.data.trabajadores || []);
        cargosLista = Array.isArray(res.data.cargos) ? res.data.cargos : [];
        espsLista = Array.isArray(res.data.especialidades) ? res.data.especialidades : [];
        poblarCatalogosTrabajador();

        renderDataTable($tabla, lista, mapFilaTrabajador, {
            emptyMessage: 'Todavía no hay trabajadores registrados.',
            zeroMessage: 'No se encontraron trabajadores con esa búsqueda.',
        });
    }

    function abrirAtajoDesdeTrabajador(targetModal) {
        volverATrabajador = true;
        modal.hide();
        window.setTimeout(() => targetModal?.show(), 180);
    }

    $(modalAtajoCargoEl).on('hidden.bs.modal', () => {
        if (volverATrabajador) {
            volverATrabajador = false;
            modal.show();
        }
    });
    $(modalAtajoEspEl).on('hidden.bs.modal', () => {
        if (volverATrabajador) {
            volverATrabajador = false;
            modal.show();
        }
    });

    $('#btnTrabAtajoCargo').on('click', () => {
        $('#formAtajoCargo')[0]?.reset();
        limpiarValidacion('#formAtajoCargo');
        abrirAtajoDesdeTrabajador(modalAtajoCargo);
    });

    $('#btnTrabAtajoEspecialidad').on('click', () => {
        $('#formAtajoEspecialidad')[0]?.reset();
        limpiarValidacion('#formAtajoEspecialidad');
        abrirAtajoDesdeTrabajador(modalAtajoEsp);
    });

    $('#formAtajoCargo').on('submit', async (e) => {
        e.preventDefault();
        $('#atajo_nombre_cargo').val(capitalizarTexto($('#atajo_nombre_cargo').val(), false));
        if (!validarCampo('#atajo_nombre_cargo', 'nombre_objeto', true)) return;

        const res = await registrarCargoAtajo($('#atajo_nombre_cargo').val(), $('#atajo_cargo_operativo').val());
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo registrar el cargo.', 'error');
            return;
        }
        cargosLista.push(res.data);
        cargosLista.sort((a, b) => String(a.nombre_cargo).localeCompare(String(b.nombre_cargo)));
        poblarCatalogosTrabajador(res.data.id_cargo, String($selEsp.val() || ''));
        validarCampo($selCargo, 'select', true);
        mostrarToast('Cargo creado y seleccionado.', 'success');
        modalAtajoCargo?.hide();
    });

    $('#formAtajoEspecialidad').on('submit', async (e) => {
        e.preventDefault();
        $('#atajo_nombre_especialidad').val(capitalizarTexto($('#atajo_nombre_especialidad').val(), false));
        if (!validarCampo('#atajo_nombre_especialidad', 'nombre_objeto', true)) return;

        const res = await registrarEspecialidadAtajo($('#atajo_nombre_especialidad').val(), $('#atajo_desc_especialidad').val());
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo registrar la especialidad.', 'error');
            return;
        }
        espsLista.push(res.data);
        espsLista.sort((a, b) => String(a.nombre_especialidad).localeCompare(String(b.nombre_especialidad)));
        poblarCatalogosTrabajador(String($selCargo.val() || ''), res.data.id_especialidad);
        mostrarToast('Especialidad creada y seleccionada.', 'success');
        modalAtajoEsp?.hide();
    });

    $('#btnNuevoTrabajador').on('click', () => {
        $form[0].reset();
        limpiarValidacion($form);
        $inpId.val('');
        $selDocTipo.val('V');
        const mecDef = cargosLista.find((c) => c.nombre_cargo === 'Mecánico General');
        poblarCatalogosTrabajador(mecDef ? mecDef.id_cargo : (cargosLista[0]?.id_cargo || ''), '');
        $selPago.val('50_porciento');
        $inpMonto.val('0.00');
        $selEstado.val('1');
        renderPreview(null, 'TR');
        actualizarBloquesPagoYEdicion(false);
        $('#modalTrabajadorTitulo').text('Registrar Trabajador');
        $btnGuardar.find('.s13-btn-label').text('Guardar Trabajador');
        modal.show();
    });

    $tbody.on('click', '.btn-trab-editar', async function () {
        const id = String($(this).data('id') || '');
        const res = await obtenerTrabajador(id);
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo cargar el trabajador.', 'error');
            return;
        }
        const t = res.data;
        $form[0].reset();
        limpiarValidacion($form);

        const parts = String(t.cedula || '').split('-');
        const tipoDoc = /^[VEPJG]$/.test(parts[0] || '') ? parts[0] : 'V';
        const numDoc = parts.slice(1).join('-');

        $inpId.val(t.id_trabajador);
        $selDocTipo.val(tipoDoc);
        $inpDocNum.val(numDoc);
        $inpNombre.val(t.nombre_completo);
        $inpTel.val(t.telefono || '');
        const cargoMatch = t.id_cargo || cargosLista.find((c) => c.nombre_cargo === t.rol_oficial)?.id_cargo || '';
        const espMatch = t.id_especialidad || espsLista.find((e) => e.nombre_especialidad === t.especialidad_principal)?.id_especialidad || '';
        poblarCatalogosTrabajador(cargoMatch, espMatch);
        $selPago.val(t.tipo_pago || '50_porciento');
        $inpMonto.val(Number(t.monto_fijo_semanal_usd || 0).toFixed(2));
        $selEstado.val(String(t.estado ?? 1));
        renderPreview(t.foto_url || null, t.nombre_completo);
        actualizarBloquesPagoYEdicion(true);
        $('#modalTrabajadorTitulo').text('Editar Trabajador');
        $btnGuardar.find('.s13-btn-label').text('Guardar Cambios');
        modal.show();
    });

    $tbody.on('click', '.btn-trab-eliminar', async function () {
        const id = String($(this).data('id') || '');
        const nombre = String($(this).data('nombre') || 'este trabajador');
        const ok = await confirmarAccion(
            '¿Enviar trabajador a papelera?',
            `Se moverá la ficha de "${nombre}" a la Papelera de Reciclaje.`,
            'Sí, enviar a papelera',
            'warning'
        );
        if (!ok) return;

        const res = await eliminarTrabajador(id);
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo eliminar el trabajador.', 'error');
            return;
        }
        mostrarToast(res.mensaje || 'Trabajador enviado a la papelera.', 'success');
        removeDataTableRow($tabla, id);
    });

    $form.on('submit', async (e) => {
        e.preventDefault();
        $inpNombre.val(capitalizarTexto($inpNombre.val(), true));
        formatearTelefonoInput($inpTel);

        const okCed = validarCampo($inpDocNum, 'cedula_num', true);
        const okNom = validarCampo($inpNombre, 'nombre_persona', true);
        const okTel = validarCampo($inpTel, 'telefono', false);
        const okCar = validarCampo($selCargo, 'select', true);
        const okMonto = validarCampo('#trab_monto', 'numero', () => $('#trab_tipo_pago').val() === 'sueldo_fijo', '', { min: 0 });
        if (!okCed || !okNom || !okTel || !okCar || !okMonto) {
            mostrarToast('Revisa los campos marcados en rojo antes de guardar.', 'warning');
            return;
        }

        const id = String($inpId.val() || '');
        const fd = new FormData($form[0]);
        fd.set('peticion', id ? 'modificar' : 'registrar');
        fd.set('nombre_completo', String($inpNombre.val() || '').trim());

        setBotonCargando($btnGuardar, true);
        try {
            const res = await guardarTrabajadorForm(fd);
            if (!res.ok || !res.data) {
                mostrarToast(res.mensaje || 'No se pudo guardar el trabajador.', 'error');
                return;
            }
            mostrarToast(res.mensaje || 'Guardado correctamente.', 'success');
            upsertDataTableRow($tabla, res.data.id_trabajador, res.data, mapFilaTrabajador);
            modal.hide();
        } finally {
            setBotonCargando($btnGuardar, false);
        }
    });

    cargarTrabajadores();
});
