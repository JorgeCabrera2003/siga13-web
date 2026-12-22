import {
    listarTrabajadores,
    obtenerTrabajador,
    guardarTrabajadorForm,
    eliminarTrabajador,
} from '../Controllers/TrabajadorController.js';
import {
    validarCampo,
    vincularCamposValidados,
    capitalizarTexto,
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

    const $inpId = $('#trab_id');
    const $selDocTipo = $('#trab_cedula_tipo');
    const $inpDocNum = $('#trab_cedula_num');
    const $inpNombre = $('#trab_nombre');
    const $selRol = $('#trab_rol');
    const $inpEsp = $('#trab_especialidad');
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
        { selector: '#trab_especialidad', patron: 'nombre_objeto', requerido: false, capitalizar: true, capitalizarEstricto: false },
    ]);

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
            .toggleClass('col-sm-12', !esFijo && !esEdicion)
            .toggleClass('col-sm-6', esFijo || esEdicion);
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
                    <div class="fw-semibold small">${escapeHtml(t.rol_oficial)}</div>
                    <div class="small s13-muted text-truncate" style="max-width: 170px;">${escapeHtml(t.especialidad_principal || 'General')}</div>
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
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudieron cargar los trabajadores.', 'error');
            return;
        }
        renderDataTable($tabla, res.data || [], mapFilaTrabajador, {
            emptyMessage: 'Todavía no hay trabajadores registrados.',
            zeroMessage: 'No se encontraron trabajadores con esa búsqueda.',
        });
    }

    $('#btnNuevoTrabajador').on('click', () => {
        $form[0].reset();
        limpiarValidacion($form);
        $inpId.val('');
        $selDocTipo.val('V');
        $selRol.val('Mecánico General');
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
        $selRol.val(t.rol_oficial || 'Mecánico General');
        $inpEsp.val(t.especialidad_principal || '');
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

        const okCed = validarCampo($inpDocNum, 'cedula_num', true);
        const okNom = validarCampo($inpNombre, 'nombre_persona', true);
        const okEsp = validarCampo($inpEsp, 'nombre_objeto', false);
        if (!okCed || !okNom || !okEsp) {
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
