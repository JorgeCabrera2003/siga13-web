import {
    listarMetodosPago,
    obtenerMetodoPago,
    registrarMetodoPago,
    modificarMetodoPago,
    eliminarMetodoPago,
} from '../Controllers/MetodoPagoController.js';
import { validarCampo, vincularCamposValidados, capitalizarTexto, limpiarValidacion } from '../Helpers/ValidadorHelper.js';
import { mostrarToast, confirmarAccion, setBotonCargando, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import { renderDataTable, showTableSkeleton } from '../Helpers/DataTableHelper.js';

$(() => {
    const $tabla = $('#tablaMetodosPago');
    if (!$tabla.length) return;

    const canEdit = String($tabla.data('canEdit')) === '1';
    const canDelete = String($tabla.data('canDelete')) === '1';
    const modalEl = document.getElementById('modalMetodoPago');
    const modal = modalEl ? new bootstrap.Modal(modalEl) : null;

    vincularCamposValidados([
        { selector: '#mpag_nombre', patron: 'nombre_objeto', requerido: true, capitalizar: true, capitalizarEstricto: false },
        { selector: '#mpag_moneda', patron: 'select', requerido: true },
    ]);

    function renderFila(r) {
        const esUsd = r.moneda_base === 'USD';
        const esCuotas = Number(r.es_credito_cuotas || 0) === 1;
        const activo = Number(r.estado) === 1;

        const btnEdit = canEdit
            ? `<button type="button" class="btn btn-sm s13-btn-ghost js-mpag-edit" data-id="${escapeHtml(r.id_metodo_pago)}" title="Editar método"><i class="bi bi-pencil-square"></i><span>Editar</span></button>`
            : '';
        const btnDel = canDelete
            ? `<button type="button" class="btn btn-sm s13-btn-ghost s13-btn-danger-soft js-mpag-del" data-id="${escapeHtml(r.id_metodo_pago)}" data-nom="${escapeHtml(r.nombre)}" title="Enviar a papelera"><i class="bi bi-trash3"></i><span>Borrar</span></button>`
            : '';

        return `
            <tr>
                <td class="fw-bold">${escapeHtml(r.nombre)}</td>
                <td><span class="badge ${esUsd ? 's13-badge-success' : 's13-badge-info'}">${esUsd ? 'Dólares (USD)' : 'Bolívares (Bs)'}</span></td>
                <td><span class="badge ${esCuotas ? 's13-badge-warning' : 's13-badge-neutral'}">${esCuotas ? 'Cuotas / Crédito' : 'De contado'}</span></td>
                <td><span class="badge ${activo ? 's13-badge-success' : 's13-badge-neutral'}">${activo ? 'Activo' : 'Desactivado'}</span></td>
                <td class="text-end text-nowrap"><div class="d-inline-flex flex-nowrap justify-content-end gap-1">${btnEdit}${btnDel}</div></td>
            </tr>
        `;
    }

    async function cargarMetodos() {
        showTableSkeleton($tabla, 5, 5);
        const res = await listarMetodosPago();
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudieron cargar los métodos de pago.', 'error');
            return;
        }
        renderDataTable('#tablaMetodosPago', Array.isArray(res.data) ? res.data : [], renderFila, {
            externalSearchSelector: '#filtroMetodoPago',
            emptyMessage: 'No hay métodos de pago configurados.',
            zeroMessage: 'Ningún método de pago coincide con tu búsqueda.',
        });
    }

    $('#btnNuevoMetodoPago').on('click', () => {
        $('#formMetodoPago')[0].reset();
        limpiarValidacion('#formMetodoPago');
        $('#mpag_id').val('');
        $('#mpag_modo').val('registrar');
        $('#wrapMpagEstado').addClass('d-none');
        $('#mpag_estado').val('1');
        $('#modalMetodoPagoTitulo').text('Registrar Método de Pago');
        modal?.show();
    });

    $tabla.on('click', '.js-mpag-edit', async function () {
        const res = await obtenerMetodoPago($(this).data('id'));
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo cargar el método.', 'error');
            return;
        }
        const m = res.data;
        limpiarValidacion('#formMetodoPago');
        $('#mpag_id').val(m.id_metodo_pago);
        $('#mpag_modo').val('modificar');
        $('#mpag_nombre').val(m.nombre);
        $('#mpag_moneda').val(m.moneda_base);
        $('#mpag_credito').val(String(m.es_credito_cuotas ?? 0));
        $('#mpag_estado').val(String(m.estado ?? 1));
        $('#wrapMpagEstado').removeClass('d-none');
        $('#modalMetodoPagoTitulo').text(`Editar: ${m.nombre}`);
        modal?.show();
    });

    $tabla.on('click', '.js-mpag-del', async function () {
        const id = $(this).data('id');
        const nom = $(this).data('nom');
        const ok = await confirmarAccion(
            `¿Enviar "${nom}" a la papelera?`,
            'Dejará de mostrarse en caja y podrás recuperarlo desde la Papelera.',
            'Sí, enviar a papelera'
        );
        if (!ok) return;
        const res = await eliminarMetodoPago(id);
        mostrarToast(res.mensaje || (res.ok ? 'Método enviado a la papelera.' : 'No se pudo eliminar.'), res.ok ? 'success' : 'error');
        if (res.ok) cargarMetodos();
    });

    $('#formMetodoPago').on('submit', async function (e) {
        e.preventDefault();
        $('#mpag_nombre').val(capitalizarTexto($('#mpag_nombre').val(), false));
        const okNom = validarCampo('#mpag_nombre', 'nombre_objeto', true);
        const okMon = validarCampo('#mpag_moneda', 'select', true);
        if (!okNom || !okMon) {
            mostrarToast('Revisa los campos marcados en rojo antes de guardar.', 'warning');
            return;
        }
        const $btn = $('#btnGuardarMetodoPago');
        setBotonCargando($btn, true);
        try {
            const modo = $('#mpag_modo').val();
            const payload = {
                id_metodo_pago: $('#mpag_id').val(),
                nombre: $('#mpag_nombre').val().trim(),
                moneda_base: $('#mpag_moneda').val(),
                es_credito_cuotas: $('#mpag_credito').val(),
                estado: $('#mpag_estado').val() || '1',
            };
            const res = modo === 'modificar' ? await modificarMetodoPago(payload) : await registrarMetodoPago(payload);

            mostrarToast(res.mensaje || (res.ok ? 'Guardado.' : 'Revisa los datos.'), res.ok ? 'success' : 'error');
            if (res.ok) {
                modal?.hide();
                cargarMetodos();
            }
        } finally {
            setBotonCargando($btn, false);
        }
    });

    cargarMetodos();
});
