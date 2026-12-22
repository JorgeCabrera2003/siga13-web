import {
    listarClientes,
    obtenerCliente,
    registrarCliente,
    modificarCliente,
    eliminarCliente,
} from '../Controllers/ClienteController.js';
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

$(() => {
    const $tabla = $('#tablaClientes');
    const $tbody = $('#tbodyClientes');
    const $modalEl = $('#modalCliente');
    const $form = $('#formCliente');
    if (!$tabla.length || !$modalEl.length) return;

    const canEdit = String($tabla.data('canEdit')) === '1';
    const canDelete = String($tabla.data('canDelete')) === '1';
    const modal = new bootstrap.Modal($modalEl[0]);

    const $inpId = $('#cli_id');
    const $selDocTipo = $('#cli_cedula_tipo');
    const $inpDocNum = $('#cli_cedula_num');
    const $inpNombre = $('#cli_nombre');
    const $inpTel = $('#cli_telefono');
    const $selTipo = $('#cli_tipo');
    const $selCredito = $('#cli_credito');
    const $selEstado = $('#cli_estado');
    const $wrapCredito = $('#wrapCliCredito');
    const $wrapEstado = $('#wrapCliEstado');
    const $btnGuardar = $('#btnGuardarCliente');

    vincularCamposValidados([
        { selector: '#cli_cedula_num', patron: 'cedula_num', requerido: true },
        { selector: '#cli_nombre', patron: 'nombre_objeto', requerido: true, capitalizar: true, capitalizarEstricto: true },
        { selector: '#cli_telefono', patron: 'telefono', requerido: true },
    ]);

    $inpTel.on('input', () => {
        formatearTelefonoInput($inpTel);
        validarCampo($inpTel, 'telefono', true);
    });

    function ajustarDistribucionModal(esEdicion) {
        $wrapCredito
            .toggleClass('col-sm-12', !esEdicion)
            .toggleClass('col-sm-6', esEdicion);
        $wrapEstado.toggleClass('d-none', !esEdicion);
        $('#modalClienteTitulo').text(esEdicion ? 'Editar Cliente' : 'Registrar Cliente');
        $btnGuardar.find('.s13-btn-label').text(esEdicion ? 'Guardar Cambios' : 'Guardar Cliente');
    }

    function mapFilaCliente(c) {
        const activo = Number(c.estado) === 1;
        const flota = c.tipo === 'Flota';
        const credito = Number(c.es_confianza_credito) === 1;
        const nVeh = Number(c.vehiculos_count || 0);

        const btns = [];
        if (canEdit) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-ghost btn-cli-editar" data-id="${escapeHtml(c.id_cliente)}"><i class="bi bi-pencil-square"></i><span>Editar</span></button>`);
        }
        if (canDelete) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-ghost s13-btn-danger-soft btn-cli-eliminar" data-id="${escapeHtml(c.id_cliente)}" data-nombre="${escapeHtml(c.nombre_razon_social)}"><i class="bi bi-trash3"></i><span>Borrar</span></button>`);
        }

        const telTxt = String(c.telefono || '').trim();
        return `
            <tr data-row-id="${escapeHtml(c.id_cliente)}">
                <td>
                    <div class="fw-semibold">${escapeHtml(c.nombre_completo || c.nombre_razon_social)}</div>
                    <div class="small s13-muted s13-tabular">${escapeHtml(c.cedula_rif)}</div>
                </td>
                <td class="small s13-tabular text-nowrap"><i class="bi bi-telephone s13-muted me-1" aria-hidden="true"></i>${escapeHtml(telTxt || 'Sin teléfono')}</td>
                <td>
                    <div class="d-inline-flex flex-wrap gap-1">
                        <span class="badge ${flota ? 's13-badge-info' : 's13-badge-neutral'}">${flota ? 'Flota' : 'Particular'}</span>
                        ${credito ? '<span class="badge s13-badge-warning">Crédito</span>' : ''}
                    </div>
                </td>
                <td><span class="badge s13-badge-info s13-tabular">${nVeh} vehículo${nVeh === 1 ? '' : 's'}</span></td>
                <td><span class="badge ${activo ? 's13-badge-success' : 's13-badge-neutral'}">${activo ? 'Activo' : 'Desactivado'}</span></td>
                <td class="text-end text-nowrap"><div class="d-inline-flex gap-1">${btns.join('')}</div></td>
            </tr>
        `;
    }

    async function cargarClientes() {
        showTableSkeleton($tabla, 6, 5);
        const res = await listarClientes();
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudieron cargar los clientes.', 'error');
            return;
        }
        renderDataTable($tabla, res.data || [], mapFilaCliente, {
            emptyMessage: 'Todavía no hay clientes registrados.',
            zeroMessage: 'No se encontraron clientes con esa búsqueda.',
        });
    }

    $('#btnNuevoCliente').on('click', () => {
        $form[0].reset();
        limpiarValidacion($form);
        $inpId.val('');
        $selDocTipo.val('V');
        $selTipo.val('Particular');
        $selCredito.val('0');
        $selEstado.val('1');
        ajustarDistribucionModal(false);
        modal.show();
    });

    $tbody.on('click', '.btn-cli-editar', async function () {
        const id = String($(this).data('id') || '');
        const res = await obtenerCliente(id);
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo cargar el cliente.', 'error');
            return;
        }
        const c = res.data;
        $form[0].reset();
        limpiarValidacion($form);

        const parts = String(c.cedula_rif || '').split('-');
        const tipoDoc = /^[VEJPG]$/.test(parts[0] || '') ? parts[0] : 'V';
        const numDoc = parts.slice(1).join('-');

        $inpId.val(c.id_cliente);
        $selDocTipo.val(tipoDoc);
        $inpDocNum.val(numDoc);
        $inpNombre.val(c.nombre_completo || c.nombre_razon_social);
        $inpTel.val(c.telefono || '');
        $selTipo.val(c.tipo || 'Particular');
        $selCredito.val(String(c.es_confianza_credito ?? 0));
        $selEstado.val(String(c.estado ?? 1));
        ajustarDistribucionModal(true);
        modal.show();
    });

    $tbody.on('click', '.btn-cli-eliminar', async function () {
        const id = String($(this).data('id') || '');
        const nombre = String($(this).data('nombre') || 'este cliente');
        const ok = await confirmarAccion(
            '¿Enviar cliente a papelera?',
            `Se moverá a "${nombre}" a la Papelera de Reciclaje.`,
            'Sí, enviar a papelera',
            'warning'
        );
        if (!ok) return;

        const res = await eliminarCliente(id);
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo eliminar el cliente.', 'error');
            return;
        }
        mostrarToast(res.mensaje || 'Cliente enviado a la papelera.', 'success');
        removeDataTableRow($tabla, id);
    });

    $form.on('submit', async (e) => {
        e.preventDefault();
        $inpNombre.val(capitalizarTexto($inpNombre.val(), true));
        formatearTelefonoInput($inpTel);

        const okCed = validarCampo($inpDocNum, 'cedula_num', true);
        const okNom = validarCampo($inpNombre, 'nombre_objeto', true);
        const okTel = validarCampo($inpTel, 'telefono', true);
        if (!okCed || !okNom || !okTel) {
            mostrarToast('Revisa los campos marcados en rojo antes de guardar.', 'warning');
            return;
        }

        const id = String($inpId.val() || '');
        const payload = {
            cedula_tipo: String($selDocTipo.val() || 'V'),
            cedula_num: String($inpDocNum.val() || '').trim(),
            nombre_completo: String($inpNombre.val() || '').trim(),
            telefono: String($inpTel.val() || '').trim(),
            tipo: String($selTipo.val() || 'Particular'),
            es_confianza_credito: $selCredito.val(),
        };

        setBotonCargando($btnGuardar, true);
        try {
            const res = id
                ? await modificarCliente({ id_cliente: id, ...payload, estado: $selEstado.val() })
                : await registrarCliente(payload);

            if (!res.ok || !res.data) {
                mostrarToast(res.mensaje || 'No se pudo guardar el cliente.', 'error');
                return;
            }
            mostrarToast(res.mensaje || 'Guardado correctamente.', 'success');
            upsertDataTableRow($tabla, res.data.id_cliente, res.data, mapFilaCliente);
            modal.hide();
        } finally {
            setBotonCargando($btnGuardar, false);
        }
    });

    cargarClientes();
});
