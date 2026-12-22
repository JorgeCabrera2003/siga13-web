import {
    listarVehiculos,
    obtenerVehiculo,
    registrarVehiculo,
    modificarVehiculo,
    eliminarVehiculo,
    registrarMarcaAtajo,
    registrarModeloAtajo,
} from '../Controllers/VehiculoController.js';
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

$(() => {
    const $tabla = $('#tablaVehiculos');
    const $tbody = $('#tbodyVehiculos');
    const $modalEl = $('#modalVehiculo');
    const $form = $('#formVehiculo');
    if (!$tabla.length || !$modalEl.length) return;

    const canEdit = String($tabla.data('canEdit')) === '1';
    const canDelete = String($tabla.data('canDelete')) === '1';
    const modal = new bootstrap.Modal($modalEl[0]);

    const modalAtajoMarcaEl = document.getElementById('modalAtajoMarca');
    const modalAtajoModeloEl = document.getElementById('modalAtajoModelo');
    const modalAtajoMarca = modalAtajoMarcaEl ? new bootstrap.Modal(modalAtajoMarcaEl) : null;
    const modalAtajoModelo = modalAtajoModeloEl ? new bootstrap.Modal(modalAtajoModeloEl) : null;

    let clientes = [];
    let marcas = [];
    let modelos = [];
    let volverAVehiculo = false;

    const $inpId = $('#veh_id');
    const $selCli = $('#veh_cliente');
    const $inpPlaca = $('#veh_placa');
    const $selMarca = $('#veh_marca');
    const $selModelo = $('#veh_modelo');
    const $inpAnio = $('#veh_anio');
    const $selColor = $('#veh_color');
    const $selComb = $('#veh_combustible');
    const $inpKm = $('#veh_km');
    const $inpSerial = $('#veh_serial');
    const $selEstado = $('#veh_estado');
    const $wrapSerial = $('#wrapVehSerial');
    const $wrapEstado = $('#wrapVehEstado');
    const $btnGuardar = $('#btnGuardarVehiculo');

    vincularCamposValidados([
        { selector: '#veh_cliente', patron: 'select', requerido: true },
        { selector: '#veh_placa', patron: 'placa', requerido: true, mayusculas: true },
        { selector: '#veh_marca', patron: 'select', requerido: true },
        { selector: '#veh_modelo', patron: 'select', requerido: true },
        { selector: '#atajo_nombre_marca', patron: 'marca_modelo', requerido: true, capitalizar: true, capitalizarEstricto: false },
        { selector: '#atajo_mod_id_marca', patron: 'select', requerido: true },
        { selector: '#atajo_nombre_modelo', patron: 'marca_modelo', requerido: true, capitalizar: true, capitalizarEstricto: false },
    ]);

    function poblarClientes(selectedId = '') {
        const opts = '<option value="">Selecciona un cliente...</option>'
            + clientes.map((c) => `<option value="${escapeHtml(c.id_cliente)}">${escapeHtml(c.nombre_razon_social)} (${escapeHtml(c.cedula_rif)})</option>`).join('');
        $selCli.html(opts).val(selectedId);
    }

    function poblarMarcasYModelos(selectedMarca = '', selectedModelo = '') {
        const optsMarca = '<option value="">Selecciona una marca...</option>'
            + marcas.map((m) => `<option value="${escapeHtml(m.id_marca)}">${escapeHtml(m.nombre_marca)}</option>`).join('');
        $selMarca.html(optsMarca).val(selectedMarca);
        $('#atajo_mod_id_marca').html(optsMarca);
        filtrarModelosPorMarca(selectedMarca, selectedModelo);
    }

    function filtrarModelosPorMarca(idMarca, selectedModelo = '') {
        const filtrados = idMarca ? modelos.filter((m) => m.id_marca === idMarca) : [];
        const opts = idMarca
            ? '<option value="">Selecciona un modelo...</option>' + filtrados.map((m) => `<option value="${escapeHtml(m.id_modelo)}">${escapeHtml(m.nombre_modelo)}</option>`).join('')
            : '<option value="">Elige primero una marca...</option>';
        $selModelo.html(opts).val(selectedModelo);
    }

    $selMarca.on('change', () => {
        filtrarModelosPorMarca(String($selMarca.val() || ''), '');
        validarCampo($selMarca, 'select', true);
    });

    function ajustarDistribucionModal(esEdicion) {
        $wrapSerial
            .toggleClass('col-sm-12', !esEdicion)
            .toggleClass('col-sm-6', esEdicion);
        $wrapEstado.toggleClass('d-none', !esEdicion);
        $('#modalVehiculoTitulo').text(esEdicion ? 'Editar Vehículo' : 'Registrar Vehículo');
        $btnGuardar.find('.s13-btn-label').text(esEdicion ? 'Guardar Cambios' : 'Guardar Vehículo');
    }

    function mapFilaVehiculo(v) {
        const activo = Number(v.estado ?? 1) === 1;
        const km = Number(v.kilometraje_actual || 0).toLocaleString('es-VE');
        const btns = [];
        if (canEdit) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-ghost btn-veh-editar" data-id="${escapeHtml(v.id_vehiculo)}"><i class="bi bi-pencil-square"></i><span>Editar</span></button>`);
        }
        if (canDelete) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-ghost s13-btn-danger-soft btn-veh-eliminar" data-id="${escapeHtml(v.id_vehiculo)}" data-nombre="${escapeHtml(v.placa)}"><i class="bi bi-trash3"></i><span>Borrar</span></button>`);
        }

        return `
            <tr data-row-id="${escapeHtml(v.id_vehiculo)}">
                <td><span class="s13-plate-mini">${escapeHtml(v.placa)}</span></td>
                <td>
                    <div class="fw-semibold">${escapeHtml(v.nombre_marca)} ${escapeHtml(v.nombre_modelo)}</div>
                    <div class="small s13-muted">${escapeHtml(v.color)} · Año ${Number(v.anio || 0)}</div>
                </td>
                <td>
                    <div class="fw-semibold small">${escapeHtml(v.cliente_nombre)}</div>
                    <div class="small s13-muted s13-tabular">${escapeHtml(v.cliente_cedula)}</div>
                </td>
                <td class="small s13-tabular fw-semibold">${km} km</td>
                <td><span class="badge s13-badge-neutral">${escapeHtml(v.tipo_combustible || 'Gasolina')}</span></td>
                <td><span class="badge ${activo ? 's13-badge-success' : 's13-badge-neutral'}">${activo ? 'Activo' : 'Inactivo'}</span></td>
                <td class="text-end text-nowrap"><div class="d-inline-flex gap-1">${btns.join('')}</div></td>
            </tr>
        `;
    }

    async function cargarVehiculos() {
        showTableSkeleton($tabla, 7, 5);
        const res = await listarVehiculos();
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudieron cargar los vehículos.', 'error');
            return;
        }
        clientes = res.data.clientes || [];
        marcas = res.data.marcas || [];
        modelos = res.data.modelos || [];

        renderDataTable($tabla, res.data.vehiculos || [], mapFilaVehiculo, {
            emptyMessage: 'Todavía no hay vehículos registrados.',
            zeroMessage: 'No se encontraron vehículos que coincidan.',
        });
    }

    $('#btnNuevoVehiculo').on('click', () => {
        $form[0].reset();
        limpiarValidacion($form);
        $inpId.val('');
        poblarClientes('');
        poblarMarcasYModelos('', '');
        $inpAnio.val(String(new Date().getFullYear()));
        $selColor.val('Blanco');
        $selComb.val('Gasolina');
        $inpKm.val('0');
        $selEstado.val('1');
        ajustarDistribucionModal(false);
        modal.show();
    });

    function abrirAtajoDesdeVehiculo(targetModal) {
        volverAVehiculo = true;
        modal.hide();
        window.setTimeout(() => targetModal?.show(), 180);
    }

    $(modalAtajoMarcaEl).on('hidden.bs.modal', () => {
        if (volverAVehiculo) {
            volverAVehiculo = false;
            modal.show();
        }
    });
    $(modalAtajoModeloEl).on('hidden.bs.modal', () => {
        if (volverAVehiculo) {
            volverAVehiculo = false;
            modal.show();
        }
    });

    $('#btnVehAtajoMarca').on('click', () => {
        $('#formAtajoMarca')[0].reset();
        limpiarValidacion('#formAtajoMarca');
        abrirAtajoDesdeVehiculo(modalAtajoMarca);
    });

    $('#btnVehAtajoModelo').on('click', () => {
        $('#formAtajoModelo')[0].reset();
        limpiarValidacion('#formAtajoModelo');
        $('#atajo_mod_id_marca').val($selMarca.val() || '');
        abrirAtajoDesdeVehiculo(modalAtajoModelo);
    });

    $('#formAtajoMarca').on('submit', async (e) => {
        e.preventDefault();
        $('#atajo_nombre_marca').val(capitalizarTexto($('#atajo_nombre_marca').val(), false));
        if (!validarCampo('#atajo_nombre_marca', 'marca_modelo', true)) return;

        const res = await registrarMarcaAtajo($('#atajo_nombre_marca').val());
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo registrar la marca.', 'error');
            return;
        }
        marcas.push(res.data);
        marcas.sort((a, b) => String(a.nombre_marca).localeCompare(String(b.nombre_marca)));
        poblarMarcasYModelos(res.data.id_marca, '');
        validarCampo($selMarca, 'select', true);
        mostrarToast(res.mensaje || 'Marca creada y seleccionada.', 'success');
        modalAtajoMarca?.hide();
    });

    $('#formAtajoModelo').on('submit', async (e) => {
        e.preventDefault();
        $('#atajo_nombre_modelo').val(capitalizarTexto($('#atajo_nombre_modelo').val(), false));
        const okM = validarCampo('#atajo_mod_id_marca', 'select', true);
        const okN = validarCampo('#atajo_nombre_modelo', 'marca_modelo', true);
        if (!okM || !okN) return;

        const idMarca = String($('#atajo_mod_id_marca').val() || '');
        const res = await registrarModeloAtajo(idMarca, $('#atajo_nombre_modelo').val());
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo registrar el modelo.', 'error');
            return;
        }
        modelos.push(res.data);
        modelos.sort((a, b) => String(a.nombre_modelo).localeCompare(String(b.nombre_modelo)));
        poblarMarcasYModelos(idMarca, res.data.id_modelo);
        validarCampo($selMarca, 'select', true);
        validarCampo($selModelo, 'select', true);
        mostrarToast(res.mensaje || 'Modelo creado y seleccionado.', 'success');
        modalAtajoModelo?.hide();
    });

    $tbody.on('click', '.btn-veh-editar', async function () {
        const id = String($(this).data('id') || '');
        const res = await obtenerVehiculo(id);
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo cargar el vehículo.', 'error');
            return;
        }
        const v = res.data;
        $form[0].reset();
        limpiarValidacion($form);

        $inpId.val(v.id_vehiculo);
        poblarClientes(v.id_cliente || '');
        poblarMarcasYModelos(v.id_marca || '', v.id_modelo || '');
        $inpPlaca.val(v.placa);
        $inpAnio.val(v.anio);
        $selColor.val(v.color || 'Blanco');
        $selComb.val(v.tipo_combustible || 'Gasolina');
        $inpKm.val(v.kilometraje_actual ?? 0);
        $inpSerial.val(v.serial_carroceria || '');
        $selEstado.val(String(v.estado ?? 1));
        ajustarDistribucionModal(true);
        modal.show();
    });

    $tbody.on('click', '.btn-veh-eliminar', async function () {
        const id = String($(this).data('id') || '');
        const placa = String($(this).data('nombre') || 'este vehículo');
        const ok = await confirmarAccion(
            '¿Enviar vehículo a papelera?',
            `Se enviará la ficha de la placa "${placa}" a la Papelera de Reciclaje.`,
            'Sí, enviar a papelera',
            'warning'
        );
        if (!ok) return;

        const res = await eliminarVehiculo(id);
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo eliminar el vehículo.', 'error');
            return;
        }
        mostrarToast(res.mensaje || 'Vehículo enviado a la papelera.', 'success');
        removeDataTableRow($tabla, id);
    });

    $form.on('submit', async (e) => {
        e.preventDefault();
        $inpPlaca.val(String($inpPlaca.val() || '').replace(/\s+/g, '').toUpperCase());

        const okCli = validarCampo($selCli, 'select', true);
        const okPla = validarCampo($inpPlaca, 'placa', true);
        const okMar = validarCampo($selMarca, 'select', true);
        const okMod = validarCampo($selModelo, 'select', true);
        if (!okCli || !okPla || !okMar || !okMod) {
            mostrarToast('Completa todos los campos obligatorios con formato válido.', 'warning');
            return;
        }

        const id = String($inpId.val() || '');
        const payload = {
            id_cliente: String($selCli.val() || ''),
            placa: String($inpPlaca.val() || ''),
            id_modelo: String($selModelo.val() || ''),
            anio: $inpAnio.val(),
            color: $selColor.val(),
            tipo_combustible: $selComb.val(),
            kilometraje_actual: $inpKm.val() || 0,
            serial_carroceria: String($inpSerial.val() || '').trim().toUpperCase(),
        };

        setBotonCargando($btnGuardar, true);
        try {
            const res = id
                ? await modificarVehiculo({ id_vehiculo: id, ...payload, estado: $selEstado.val() })
                : await registrarVehiculo(payload);

            if (!res.ok || !res.data) {
                mostrarToast(res.mensaje || 'No se pudo guardar el vehículo.', 'error');
                return;
            }
            mostrarToast(res.mensaje || 'Guardado correctamente.', 'success');
            upsertDataTableRow($tabla, res.data.id_vehiculo, res.data, mapFilaVehiculo);
            modal.hide();
        } finally {
            setBotonCargando($btnGuardar, false);
        }
    });

    cargarVehiculos();
});
