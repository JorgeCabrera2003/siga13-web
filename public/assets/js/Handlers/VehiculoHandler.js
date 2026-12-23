import {
    listarVehiculos,
    buscarClientesVehiculo,
    buscarModelosVehiculo,
    obtenerVehiculo,
    obtenerDetalleVehiculo,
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
import { crearLazySelect } from '../Helpers/LazySelectHelper.js';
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
    const modalDetalleEl = document.getElementById('modalVehiculoDetalle');
    const modalDetalle = modalDetalleEl ? new bootstrap.Modal(modalDetalleEl) : null;

    const modalAtajoMarcaEl = document.getElementById('modalAtajoMarca');
    const modalAtajoModeloEl = document.getElementById('modalAtajoModelo');
    const modalAtajoMarca = modalAtajoMarcaEl ? new bootstrap.Modal(modalAtajoMarcaEl) : null;
    const modalAtajoModelo = modalAtajoModeloEl ? new bootstrap.Modal(modalAtajoModeloEl) : null;

    let marcas = [];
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

    const lazyCliente = crearLazySelect('#veh_cliente', {
        placeholder: 'Buscar cliente por nombre o cédula...',
        requerido: true,
        fetcher: async (q) => {
            const res = await buscarClientesVehiculo(q, 25);
            return res.ok && Array.isArray(res.data) ? res.data : [];
        },
    });

    const lazyModelo = crearLazySelect('#veh_modelo', {
        placeholder: 'Elige primero una marca...',
        requerido: true,
        puedeBuscar: () => String($selMarca.val() || '') !== '',
        fetcher: async (q) => {
            const idMarca = String($selMarca.val() || '');
            if (!idMarca) return [];
            const res = await buscarModelosVehiculo(idMarca, q, 25);
            return res.ok && Array.isArray(res.data) ? res.data : [];
        },
    });
    lazyModelo?.setDeshabilitado(true);

    vincularCamposValidados([
        { selector: '#veh_placa', patron: 'placa', requerido: true, mayusculas: true },
        { selector: '#veh_marca', patron: 'select', requerido: true },
        { selector: '#veh_anio', patron: 'numero', requerido: true, extra: { min: 1970, max: new Date().getFullYear() + 1, integer: true } },
        { selector: '#veh_color', patron: 'select', requerido: true },
        { selector: '#veh_km', patron: 'numero', requerido: false, extra: { min: 0, integer: true } },
        { selector: '#veh_serial', patron: 'vin', requerido: false, mayusculas: true },
        { selector: '#atajo_nombre_marca', patron: 'marca_modelo', requerido: true, capitalizar: true, capitalizarEstricto: false },
        { selector: '#atajo_mod_id_marca', patron: 'select', requerido: true },
        { selector: '#atajo_nombre_modelo', patron: 'marca_modelo', requerido: true, capitalizar: true, capitalizarEstricto: false },
    ]);

    function poblarMarcas(selectedMarca = '') {
        const optsMarca = '<option value="">Selecciona una marca...</option>'
            + marcas.map((m) => `<option value="${escapeHtml(m.id_marca)}">${escapeHtml(m.nombre_marca)}</option>`).join('');
        $selMarca.html(optsMarca).val(selectedMarca);
        $('#atajo_mod_id_marca').html(optsMarca);
    }

    function actualizarEstadoModeloPorMarca(idMarca, modeloPre = null) {
        if (!idMarca) {
            lazyModelo?.resetear('Elige primero una marca...');
            lazyModelo?.setDeshabilitado(true);
            return;
        }
        lazyModelo?.setDeshabilitado(false);
        if (modeloPre && modeloPre.id) {
            lazyModelo?.setValor(modeloPre.id, modeloPre.nombre || modeloPre.id);
        } else {
            lazyModelo?.resetear('Buscar modelo...');
        }
    }

    $selMarca.on('change', () => {
        const idMarca = String($selMarca.val() || '');
        actualizarEstadoModeloPorMarca(idMarca);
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
        const vin = String(v.serial_carroceria || '').trim();
        const vinTip = vin ? `Serial VIN: ${vin}` : 'Sin serial VIN registrado';
        const telCli = String(v.cliente_telefono || '').trim();
        const cliTip = telCli ? `Teléfono: ${telCli}` : 'Sin teléfono registrado';

        const btns = [
            `<button type="button" class="btn btn-sm s13-btn-ghost btn-veh-ver" data-id="${escapeHtml(v.id_vehiculo)}" title="Ver ficha completa"><i class="bi bi-eye"></i><span>Ver</span></button>`,
        ];
        if (canEdit) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-ghost btn-veh-editar" data-id="${escapeHtml(v.id_vehiculo)}" title="Editar vehículo"><i class="bi bi-pencil-square"></i><span>Editar</span></button>`);
        }
        if (canDelete) {
            btns.push(`<button type="button" class="btn btn-sm s13-btn-ghost s13-btn-danger-soft btn-veh-eliminar" data-id="${escapeHtml(v.id_vehiculo)}" data-nombre="${escapeHtml(v.placa)}" title="Mover a papelera"><i class="bi bi-trash3"></i><span>Borrar</span></button>`);
        }

        return `
            <tr data-row-id="${escapeHtml(v.id_vehiculo)}">
                <td>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="s13-plate-mini" data-bs-toggle="tooltip" title="${escapeHtml(vinTip)}">${escapeHtml(v.placa)}</span>
                        <span class="fw-semibold">${escapeHtml(v.nombre_marca)} ${escapeHtml(v.nombre_modelo)}</span>
                    </div>
                    <div class="small s13-muted">${escapeHtml(v.color)} · Año ${Number(v.anio || 0)}${vin ? ' · VIN OK' : ''}</div>
                </td>
                <td>
                    <div class="fw-semibold small" data-bs-toggle="tooltip" title="${escapeHtml(cliTip)}">${escapeHtml(v.cliente_nombre)}</div>
                    <div class="small s13-muted s13-tabular">${escapeHtml(v.cliente_cedula)}</div>
                </td>
                <td>
                    <div class="small s13-tabular fw-semibold mb-1">${km} km</div>
                    <span class="badge s13-badge-neutral">${escapeHtml(v.tipo_combustible || 'Gasolina')}</span>
                </td>
                <td><span class="badge ${activo ? 's13-badge-success' : 's13-badge-neutral'}">${activo ? 'Activo' : 'Inactivo'}</span></td>
                <td class="text-end text-nowrap"><div class="d-inline-flex gap-1">${btns.join('')}</div></td>
            </tr>
        `;
    }

    async function cargarVehiculos() {
        showTableSkeleton($tabla, 5, 5);
        const res = await listarVehiculos();
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudieron cargar los vehículos.', 'error');
            return;
        }
        marcas = res.data.marcas || [];

        renderDataTable($tabla, res.data.vehiculos || [], mapFilaVehiculo, {
            emptyMessage: 'Todavía no hay vehículos registrados.',
            zeroMessage: 'No se encontraron vehículos que coincidan.',
        });
    }

    $('#btnNuevoVehiculo').on('click', () => {
        $form[0].reset();
        limpiarValidacion($form);
        $inpId.val('');
        lazyCliente?.resetear('Buscar cliente por nombre o cédula...');
        poblarMarcas('');
        actualizarEstadoModeloPorMarca('');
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
        poblarMarcas(res.data.id_marca);
        actualizarEstadoModeloPorMarca(res.data.id_marca);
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
        poblarMarcas(idMarca);
        actualizarEstadoModeloPorMarca(idMarca, {
            id: res.data.id_modelo,
            nombre: res.data.nombre_modelo,
        });
        validarCampo($selMarca, 'select', true);
        validarCampo($selModelo, 'select', true);
        mostrarToast(res.mensaje || 'Modelo creado y seleccionado.', 'success');
        modalAtajoModelo?.hide();
    });

    async function abrirEditarVehiculo(id) {
        const res = await obtenerVehiculo(id);
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo cargar el vehículo.', 'error');
            return;
        }
        const v = res.data;
        $form[0].reset();
        limpiarValidacion($form);

        $inpId.val(v.id_vehiculo);
        lazyCliente?.setValor(v.id_cliente || '', v.cliente_nombre || '', v.cliente_cedula || '');
        poblarMarcas(v.id_marca || '');
        actualizarEstadoModeloPorMarca(v.id_marca || '', {
            id: v.id_modelo || '',
            nombre: v.nombre_modelo || '',
        });
        $inpPlaca.val(v.placa);
        $inpAnio.val(v.anio);
        $selColor.val(v.color || 'Blanco');
        $selComb.val(v.tipo_combustible || 'Gasolina');
        $inpKm.val(v.kilometraje_actual ?? 0);
        $inpSerial.val(v.serial_carroceria || '');
        $selEstado.val(String(v.estado ?? 1));
        ajustarDistribucionModal(true);
        modal.show();
    }

    $tbody.on('click', '.btn-veh-ver', async function () {
        const id = String($(this).data('id') || '');
        const res = await obtenerDetalleVehiculo(id);
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo cargar la ficha del vehículo.', 'error');
            return;
        }
        const d = res.data;
        const v = d.vehiculo || {};
        const c = d.cliente || {};
        const ub = d.ubicacion_actual || null;
        const hist = Array.isArray(d.historial) ? d.historial : [];
        const activo = Number(v.estado ?? 1) === 1;

        $('#det_veh_id').val(v.id_vehiculo || '');
        $('#detVehPlaca').text(v.placa || '—');
        $('#detVehSubtitulo').text(`${v.nombre_marca || ''} ${v.nombre_modelo || ''} · ${v.color || ''} ${v.anio || ''}`.trim());
        $('#detVehEstadoBadge')
            .text(activo ? 'Vehículo Activo' : 'Vehículo Inactivo')
            .toggleClass('s13-badge-success', activo)
            .toggleClass('s13-badge-neutral', !activo);

        if (ub) {
            $('#detVehUbicacionBadge')
                .text(`En taller · ${ub.codigo_puesto ? ub.codigo_puesto + ' ' : ''}(${String(ub.estado_orden || '').replace(/_/g, ' ')})`)
                .removeClass('s13-badge-neutral').addClass('s13-badge-info');
        } else {
            $('#detVehUbicacionBadge')
                .text('Fuera del taller')
                .removeClass('s13-badge-info').addClass('s13-badge-neutral');
        }

        $('#detVehMarca').text(v.nombre_marca || '—');
        $('#detVehModelo').text(v.nombre_modelo || '—');
        $('#detVehAnio').text(String(v.anio || '—'));
        $('#detVehColor').text(v.color || '—');
        $('#detVehCombustible').text(v.tipo_combustible || 'Gasolina');
        $('#detVehKm').text(`${Number(v.kilometraje_actual || 0).toLocaleString('es-VE')} km`);
        $('#detVehSerial').text(v.serial_carroceria || 'No registrado');

        $('#detVehCliNombre').text(c.nombre_completo || c.nombre_razon_social || 'Cliente no vinculado');
        $('#detVehCliCedula').text(c.cedula_rif || '—');
        $('#detVehCliTel').text(c.telefono || 'Sin teléfono');
        const cliBadges = [];
        if (c.tipo) {
            cliBadges.push(`<span class="badge ${c.tipo === 'Flota' ? 's13-badge-info' : 's13-badge-neutral'}">${escapeHtml(c.tipo)}</span>`);
        }
        if (Number(c.es_confianza_credito || 0) === 1) {
            cliBadges.push('<span class="badge s13-badge-warning">Con crédito</span>');
        }
        $('#detVehCliBadges').html(cliBadges.join(''));

        $('#detVehHistorial').html(
            hist.length
                ? hist.map((h) => `
                    <div class="p-2 rounded border d-flex flex-wrap justify-content-between align-items-center gap-2" style="background: var(--s13-bg-surface);">
                        <div>
                            <div class="fw-semibold s13-tabular">${escapeHtml(h.codigo_orden)} <span class="badge s13-badge-info ms-1">${escapeHtml(String(h.estado_orden || '').replace(/_/g, ' '))}</span></div>
                            <div class="s13-muted">${escapeHtml(h.falla_reportada || 'Sin falla reportada')}</div>
                        </div>
                        <div class="text-end s13-muted s13-tabular">
                            <div>${escapeHtml(h.puesto_texto || '')}</div>
                            <div>${escapeHtml(String(h.fecha_ingreso || '').slice(0, 16))}</div>
                        </div>
                    </div>
                `).join('')
                : '<span class="s13-muted">Este vehículo aún no registra ingresos o visitas en el taller.</span>'
        );

        $('#btnDetVehEditar').toggleClass('d-none', !canEdit);
        modalDetalle?.show();
    });

    $('#btnDetVehEditar').on('click', async () => {
        const id = String($('#det_veh_id').val() || '');
        if (!id) return;
        modalDetalle?.hide();
        window.setTimeout(() => abrirEditarVehiculo(id), 180);
    });

    $tbody.on('click', '.btn-veh-editar', function () {
        abrirEditarVehiculo(String($(this).data('id') || ''));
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
        const okAnio = validarCampo($inpAnio, 'numero', true, '', { min: 1970, max: new Date().getFullYear() + 1, integer: true });
        const okColor = validarCampo($selColor, 'select', true);
        const okKm = validarCampo($inpKm, 'numero', false, '', { min: 0, integer: true });
        const okVin = validarCampo($inpSerial, 'vin', false);
        if (!okCli || !okPla || !okMar || !okMod || !okAnio || !okColor || !okKm || !okVin) {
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
