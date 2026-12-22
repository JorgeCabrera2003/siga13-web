import {
    listarRecepciones,
    obtenerDetalleRecepcion,
    registrarRecepcion,
    subirEvidenciaRecepcion,
    eliminarEvidenciaRecepcion,
    registrarMarcaRec,
    registrarModeloRec,
} from '../Controllers/RecepcionController.js';
import {
    validarCampo,
    vincularCamposValidados,
    capitalizarTexto,
    formatearTelefonoInput,
    limpiarValidacion,
} from '../Helpers/ValidadorHelper.js';
import { mostrarToast, confirmarAccion, mostrarFotoAmpliada, setBotonCargando, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import { renderDataTable, showTableSkeleton } from '../Helpers/DataTableHelper.js';

const ZONAS_LABELS = {
    frontal: 'Defensa Frontal',
    capo: 'Capó',
    parabrisas: 'Parabrisas',
    techo: 'Techo',
    lateral_izq: 'Lado Izquierdo',
    lateral_der: 'Lado Derecho',
    maleta: 'Maleta / Atrás',
    llantas: 'Cauchos / Rines',
};

const CHECKLIST_LABELS = {
    gato: 'Gato hidráulico',
    caucho_repuesto: 'Caucho repuesto',
    triangulo: 'Triángulo',
    llave_cruz: 'Llave de cruz',
    reproductor: 'Radio / Pantalla',
    documentos: 'Documentos',
    luces: 'Luces',
    herramientas: 'Herramientas',
};

const ESTADOS_CERRADOS = new Set(['Entregada', 'Rechazada_Pagada']);
const ESTADO_LABELS = {
    Recepcionada: 'Recepcionada',
    En_Diagnostico: 'En Diagnóstico',
    En_Reparacion: 'En Reparación',
    Esperando_Repuesto: 'Esperando Repuesto',
    Listo_Entrega: 'Listo para Entrega',
    Entregada: 'Entregada',
    Rechazada_Pagada: 'Cerrada / Pagada',
};

$(() => {
    const $tabla = $('#tablaRecepciones');
    const $tbody = $('#tbodyRecepciones');
    const $wizardEl = $('#modalRecepcionWizard');
    const $detalleEl = $('#modalRecepcionDetalle');
    const $form = $('#formRecepcionWizard');
    if (!$tabla.length || !$wizardEl.length) return;

    const wizardModal = new bootstrap.Modal($wizardEl[0]);
    const detalleModal = $detalleEl.length ? new bootstrap.Modal($detalleEl[0]) : null;
    const modalAtajoMarcaEl = document.getElementById('modalAtajoMarca');
    const modalAtajoModeloEl = document.getElementById('modalAtajoModelo');
    const modalAtajoMarca = modalAtajoMarcaEl ? new bootstrap.Modal(modalAtajoMarcaEl) : null;
    const modalAtajoModelo = modalAtajoModeloEl ? new bootstrap.Modal(modalAtajoModeloEl) : null;

    let cacheData = { recepciones: [], vehiculos: [], puestos: [], trabajadores: [], mecanicos: [], marcas: [], modelos: [] };
    let filtroEstado = 'activos';
    let pasoActual = 1;
    let volverAWizard = false;
    let fotosCola = []; // [{ file, url, zona }]

    const optsFotoEvidencia = {
        mimes: ['image/jpeg', 'image/png', 'image/webp'],
        maxBytes: 5 * 1024 * 1024,
        msgFormato: 'Solo se permiten imágenes JPG, PNG o WebP.',
    };

    vincularCamposValidados([
        { selector: '#rec_id_vehiculo', patron: 'select', requerido: true },
        { selector: '#rec_rap_cedula_num', patron: 'cedula_num', requerido: true, soloCedulaNum: true },
        { selector: '#rec_rap_cliente', patron: 'nombre_persona', requerido: true, capitalizar: true, capitalizarEstricto: true },
        { selector: '#rec_rap_tel', patron: 'telefono', requerido: false, telefono: true },
        { selector: '#rec_rap_placa', patron: 'placa', requerido: true, mayusculas: true },
        { selector: '#rec_rap_marca', patron: 'select', requerido: true },
        { selector: '#rec_rap_modelo', patron: 'select', requerido: true },
        { selector: '#rec_rap_anio', patron: 'numero', requerido: false, extra: { min: 1970, max: new Date().getFullYear() + 1, integer: true } },
        { selector: '#rec_fecha', patron: 'fecha', requerido: true },
        { selector: '#rec_falla', patron: 'texto', requerido: true, extra: { min: 3, max: 400 } },
        { selector: '#rec_km', patron: 'numero', requerido: true, extra: { min: 0, integer: true } },
        { selector: '#det_foto_archivo', patron: 'archivo', requerido: true, extra: optsFotoEvidencia },
        { selector: '#atajo_nombre_marca', patron: 'marca_modelo', requerido: true, capitalizar: true, capitalizarEstricto: false },
        { selector: '#atajo_mod_id_marca', patron: 'select', requerido: true },
        { selector: '#atajo_nombre_modelo', patron: 'marca_modelo', requerido: true, capitalizar: true, capitalizarEstricto: false },
    ]);

    $('#rec_rap_tel').on('input', function () {
        formatearTelefonoInput($(this));
        validarCampo($(this), 'telefono', false);
    });

    function formatearFechaHora(str) {
        if (!str) return '—';
        const d = new Date(String(str).replace(' ', 'T'));
        if (Number.isNaN(d.getTime())) return str;
        return d.toLocaleString('es-VE', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });
    }

    function formatearFechaCorta(str) {
        if (!str) return '—';
        const d = new Date(String(str).replace(' ', 'T'));
        if (Number.isNaN(d.getTime())) return String(str).slice(0, 10);
        return d.toLocaleDateString('es-VE', { day: '2-digit', month: '2-digit', year: 'numeric' });
    }

    function resolverUrlImagen(url) {
        if (!url) return '';
        const raw = String(url);
        return raw.startsWith('http') ? raw : `${window.BASE_URL}${raw.replace(/^\/+/, '')}`;
    }

    function irAPaso(paso) {
        pasoActual = Math.max(1, Math.min(3, paso));
        $('.s13-wizard-pane').addClass('d-none');
        $(`.s13-wizard-pane[data-step-pane="${pasoActual}"]`).removeClass('d-none');

        $('.s13-wizard-step').each(function () {
            const p = Number($(this).data('step'));
            $(this)
                .toggleClass('active', p === pasoActual)
                .toggleClass('is-done', p < pasoActual);
        });

        $('#btnRecPasoAnterior').toggleClass('d-none', pasoActual === 1);
        $('#btnRecPasoSiguiente').toggleClass('d-none', pasoActual === 3);
        $('#btnConfirmarRecepcion').toggleClass('d-none', pasoActual !== 3);
    }

    function validarPaso1() {
        const modoRapido = $('#rec_modo_rapido').val() === '1';
        let ok = true;

        if (modoRapido) {
            $('#rec_rap_cliente').val(capitalizarTexto($('#rec_rap_cliente').val(), true));
            $('#rec_rap_placa').val(String($('#rec_rap_placa').val() || '').replace(/\s+/g, '').toUpperCase());

            ok = validarCampo('#rec_rap_cedula_num', 'cedula_num', true) && ok;
            ok = validarCampo('#rec_rap_cliente', 'nombre_persona', true) && ok;
            ok = validarCampo('#rec_rap_tel', 'telefono', false) && ok;
            ok = validarCampo('#rec_rap_placa', 'placa', true) && ok;
            ok = validarCampo('#rec_rap_marca', 'select', true) && ok;
            ok = validarCampo('#rec_rap_modelo', 'select', true) && ok;
            ok = validarCampo('#rec_rap_anio', 'numero', false, '', { min: 1970, max: new Date().getFullYear() + 1, integer: true }) && ok;
        } else {
            ok = validarCampo('#rec_id_vehiculo', 'select', true) && ok;
        }

        ok = validarCampo('#rec_fecha', 'fecha', true) && ok;
        ok = validarCampo('#rec_falla', 'texto', true, '', { min: 3, max: 400 }) && ok;

        if (!ok) {
            mostrarToast('Completa los datos obligatorios del vehículo y la falla antes de continuar.', 'warning');
        }
        return ok;
    }

    function validarPaso2() {
        const ok = validarCampo('#rec_km', 'numero', true, 'Ingresa un kilometraje válido mayor o igual a cero.', { min: 0, integer: true });
        if (!ok) {
            mostrarToast('Ingresa un kilometraje válido mayor o igual a cero.', 'warning');
        }
        return ok;
    }

    $('#btnRecPasoSiguiente').on('click', () => {
        if (pasoActual === 1 && !validarPaso1()) return;
        if (pasoActual === 2 && !validarPaso2()) return;
        irAPaso(pasoActual + 1);
    });

    $('#btnRecPasoAnterior').on('click', () => irAPaso(pasoActual - 1));

    $('.s13-wizard-step').on('click', function () {
        const target = Number($(this).data('step'));
        if (target < pasoActual) {
            irAPaso(target);
            return;
        }
        if (target >= 2 && pasoActual === 1 && !validarPaso1()) return;
        if (target === 3 && !validarPaso2()) return;
        irAPaso(target);
    });

    $('.js-rec-modo').on('click', function () {
        const modo = String($(this).data('modo') || '0');
        $('.js-rec-modo').removeClass('active').attr('aria-pressed', 'false');
        $(this).addClass('active').attr('aria-pressed', 'true');
        $('#rec_modo_rapido').val(modo);
        $('#recBloqueExistente').toggleClass('d-none', modo === '1');
        $('#recBloqueNuevo').toggleClass('d-none', modo !== '1');
    });

    $('#rec_id_vehiculo').on('change', function () {
        const idVeh = String($(this).val() || '');
        const veh = (cacheData.vehiculos || []).find((v) => v.id_vehiculo === idVeh);
        if (veh && typeof veh.kilometraje_actual !== 'undefined') {
            $('#rec_km').val(String(veh.kilometraje_actual));
        }
    });

    // Fuel bar tactile buttons
    $('.s13-fuel-btn').on('click', function () {
        const val = String($(this).data('fuel') || '1/4');
        $('.s13-fuel-btn').removeClass('active').attr('aria-pressed', 'false');
        $(this).addClass('active').attr('aria-pressed', 'true');
        $('#rec_combustible').val(val);
    });

    // Interactive damage zone buttons
    function actualizarContadorDanios() {
        const n = $('.s13-damage-zone-btn.is-marked').length;
        const $b = $('#recDaniosBadge');
        $b.text(n === 0 ? 'Sin daños' : `${n} zona${n === 1 ? '' : 's'} con detalle`);
        $b.toggleClass('s13-badge-neutral', n === 0).toggleClass('s13-badge-warning', n > 0);
    }

    $('.s13-damage-zone-btn').on('click', function () {
        const $btn = $(this);
        const marcado = !$btn.hasClass('is-marked');
        $btn.toggleClass('is-marked', marcado).attr('aria-pressed', marcado ? 'true' : 'false');
        actualizarContadorDanios();
    });

    // Photo queue preview & zone tagging
    function renderFotosCola() {
        const $grid = $('#recFotosPreviewGrid');
        if (!fotosCola.length) {
            $grid.html('<div class="col-12 text-center py-2 small s13-muted" id="recFotosEmptyMsg">Aún no has agregado fotografías de recepción.</div>');
            return;
        }
        const opcionesZona = ['Frontal', 'Lateral Izquierdo', 'Lateral Derecho', 'Trasera', 'Tablero', 'Daño previo']
            .map((z) => `<option value="${escapeHtml(z)}">${escapeHtml(z)}</option>`)
            .join('');

        $grid.html(fotosCola.map((item, idx) => `
            <div class="col-6 col-sm-4">
                <div class="p-2 rounded border h-100 d-flex flex-column gap-2" style="background: var(--s13-bg-surface);">
                    <div class="position-relative" style="aspect-ratio: 3/2; overflow: hidden; border-radius: var(--s13-radius-xs);">
                        <img src="${item.url}" alt="Previa ${idx + 1}" class="w-100 h-100 object-fit-cover">
                        <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 py-0 px-1 js-rec-quitar-foto" data-idx="${idx}" title="Quitar foto" style="min-height: 26px;">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                    <select class="form-select form-select-sm js-rec-foto-zona" data-idx="${idx}">
                        ${opcionesZona}
                    </select>
                </div>
            </div>
        `).join(''));

        $grid.find('.js-rec-foto-zona').each(function () {
            const idx = Number($(this).data('idx'));
            $(this).val(fotosCola[idx]?.zona || 'Frontal');
        });
    }

    $('#rec_fotos').on('change', function () {
        const files = Array.from(this.files || []);
        files.forEach((f) => {
            if (fotosCola.length >= 8) return;
            fotosCola.push({ file: f, url: URL.createObjectURL(f), zona: 'Frontal' });
        });
        this.value = '';
        renderFotosCola();
    });

    $('#recFotosPreviewGrid').on('change', '.js-rec-foto-zona', function () {
        const idx = Number($(this).data('idx'));
        if (fotosCola[idx]) fotosCola[idx].zona = String($(this).val() || 'Frontal');
    });

    $('#recFotosPreviewGrid').on('click', '.js-rec-quitar-foto', function () {
        const idx = Number($(this).data('idx'));
        const removed = fotosCola.splice(idx, 1)[0];
        if (removed?.url) URL.revokeObjectURL(removed.url);
        renderFotosCola();
    });

    // Populate wizard selects
    function poblarCatalogosWizard() {
        const vehOpts = '<option value="">Selecciona un vehículo...</option>' + (cacheData.vehiculos || []).map((v) =>
            `<option value="${escapeHtml(v.id_vehiculo)}">${escapeHtml(v.placa)} · ${escapeHtml(v.nombre_marca)} ${escapeHtml(v.nombre_modelo)} — ${escapeHtml(v.cliente_nombre)}</option>`
        ).join('');
        $('#rec_id_vehiculo').html(vehOpts);

        const trabOpts = '<option value="">Selecciona quien recibe...</option>' + (cacheData.trabajadores || []).map((t) =>
            `<option value="${escapeHtml(t.id_trabajador)}">${escapeHtml(t.nombre_completo)} (${escapeHtml(t.rol_oficial)})</option>`
        ).join('');
        $('#rec_receptor').html(trabOpts);

        const mecOpts = '<option value="">Sin asignar todavía</option>' + (cacheData.mecanicos || []).map((m) =>
            `<option value="${escapeHtml(m.id_trabajador)}">${escapeHtml(m.nombre_completo)} (${escapeHtml(m.especialidad_principal || m.rol_oficial)})</option>`
        ).join('');
        $('#rec_mecanico').html(mecOpts);

        const galponOpts = (cacheData.puestos || []).filter((p) => p.zona === 'Galpon').map((p) =>
            `<option value="${escapeHtml(p.id_puesto)}">${escapeHtml(p.codigo_puesto)} · ${escapeHtml(p.nombre_puesto)}</option>`
        ).join('');
        const frenteOpts = (cacheData.puestos || []).filter((p) => p.zona === 'Espera_Frente').map((p) =>
            `<option value="${escapeHtml(p.id_puesto)}">${escapeHtml(p.codigo_puesto)} · ${escapeHtml(p.nombre_puesto)}</option>`
        ).join('');
        $('#rec_id_puesto').html(
            '<option value="">Dejar en espera (sin bahía asignada)</option>'
            + (galponOpts ? `<optgroup label="Galpón Techado">${galponOpts}</optgroup>` : '')
            + (frenteOpts ? `<optgroup label="Espera al Frente">${frenteOpts}</optgroup>` : '')
        );

        poblarMarcasYModelos('', '');
    }

    function poblarMarcasYModelos(idMarcaSel = '', idModeloSel = '') {
        const optsMarca = '<option value="">Selecciona una marca...</option>' + (cacheData.marcas || []).map((m) =>
            `<option value="${escapeHtml(m.id_marca)}">${escapeHtml(m.nombre_marca)}</option>`
        ).join('');
        $('#rec_rap_marca').html(optsMarca).val(idMarcaSel);
        $('#atajo_mod_id_marca').html(optsMarca);

        const mods = idMarcaSel ? (cacheData.modelos || []).filter((m) => m.id_marca === idMarcaSel) : [];
        const optsMod = idMarcaSel
            ? '<option value="">Selecciona modelo...</option>' + mods.map((m) => `<option value="${escapeHtml(m.id_modelo)}">${escapeHtml(m.nombre_modelo)}</option>`).join('')
            : '<option value="">Elige primero marca...</option>';
        $('#rec_rap_modelo').html(optsMod).val(idModeloSel);
    }

    $('#rec_rap_marca').on('change', function () {
        poblarMarcasYModelos(String($(this).val() || ''), '');
    });

    function abrirAtajoDesdeWizard(targetModal) {
        volverAWizard = true;
        wizardModal.hide();
        window.setTimeout(() => targetModal?.show(), 180);
    }

    $(modalAtajoMarcaEl).on('hidden.bs.modal', () => {
        if (volverAWizard) {
            volverAWizard = false;
            wizardModal.show();
        }
    });
    $(modalAtajoModeloEl).on('hidden.bs.modal', () => {
        if (volverAWizard) {
            volverAWizard = false;
            wizardModal.show();
        }
    });

    $('#btnRecAtajoMarca').on('click', () => {
        $('#formAtajoMarca')[0].reset();
        limpiarValidacion('#formAtajoMarca');
        abrirAtajoDesdeWizard(modalAtajoMarca);
    });
    $('#btnRecAtajoModelo').on('click', () => {
        $('#formAtajoModelo')[0].reset();
        limpiarValidacion('#formAtajoModelo');
        $('#atajo_mod_id_marca').val($('#rec_rap_marca').val() || '');
        abrirAtajoDesdeWizard(modalAtajoModelo);
    });

    $('#formAtajoMarca').on('submit', async (e) => {
        e.preventDefault();
        $('#atajo_nombre_marca').val(capitalizarTexto($('#atajo_nombre_marca').val(), false));
        if (!validarCampo('#atajo_nombre_marca', 'marca_modelo', true)) return;

        const res = await registrarMarcaRec($('#atajo_nombre_marca').val());
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo crear la marca.', 'error');
            return;
        }
        cacheData.marcas.push(res.data);
        poblarMarcasYModelos(res.data.id_marca, '');
        mostrarToast('Marca agregada y seleccionada.', 'success');
        modalAtajoMarca?.hide();
    });

    $('#formAtajoModelo').on('submit', async (e) => {
        e.preventDefault();
        $('#atajo_nombre_modelo').val(capitalizarTexto($('#atajo_nombre_modelo').val(), false));
        const okM = validarCampo('#atajo_mod_id_marca', 'select', true);
        const okN = validarCampo('#atajo_nombre_modelo', 'marca_modelo', true);
        if (!okM || !okN) return;

        const idMarca = String($('#atajo_mod_id_marca').val() || '');
        const res = await registrarModeloRec(idMarca, $('#atajo_nombre_modelo').val());
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo crear el modelo.', 'error');
            return;
        }
        cacheData.modelos.push(res.data);
        poblarMarcasYModelos(idMarca, res.data.id_modelo);
        mostrarToast('Modelo agregado y seleccionado.', 'success');
        modalAtajoModelo?.hide();
    });

    function mapFilaRecepcion(r) {
        const estadoTxt = ESTADO_LABELS[r.estado_orden] || String(r.estado_orden || 'Recepcionada').replace(/_/g, ' ');
        const badgeEst = ESTADOS_CERRADOS.has(r.estado_orden) ? 's13-badge-neutral' : 's13-badge-info';
        const fotos = Number(r.fotos_count || 0);
        const zonaCorta = r.zona_puesto === 'Espera_Frente' ? 'Frente' : 'Galpón';
        const fullUrl = resolverUrlImagen(r.foto_portada_url);
        const thumbUrl = resolverUrlImagen(r.foto_thumb_url || r.foto_portada_url);

        const thumbHtml = fotos > 0 && thumbUrl
            ? `
                <button type="button" class="s13-rec-thumb btn-rec-detalle" data-id="${escapeHtml(r.id_orden)}" title="Ver ficha (${fotos} foto${fotos === 1 ? '' : 's'})" aria-label="Ver fotos de ${escapeHtml(r.placa)}">
                    <img src="${escapeHtml(thumbUrl)}" data-fallback="${escapeHtml(fullUrl)}" onerror="this.onerror=null;if(this.dataset.fallback){this.src=this.dataset.fallback;}" alt="Foto ${escapeHtml(r.placa)}" loading="lazy">
                    <span class="s13-rec-thumb-badge"><i class="bi bi-camera me-1" aria-hidden="true"></i>${fotos}</span>
                </button>`
            : '';

        return `
            <tr data-row-id="${escapeHtml(r.id_orden)}">
                <td>
                    <div class="fw-bold small s13-tabular text-nowrap">${escapeHtml(r.codigo_orden)}</div>
                    <div class="small s13-muted s13-tabular text-nowrap">${escapeHtml(formatearFechaCorta(r.fecha_ingreso))}</div>
                </td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        ${thumbHtml}
                        <div style="min-width: 0;">
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="s13-plate-mini">${escapeHtml(r.placa)}</span>
                                <span class="fw-semibold small text-nowrap">${escapeHtml(r.marca)} ${escapeHtml(r.modelo)}</span>
                            </div>
                            <div class="small s13-muted text-truncate" style="max-width: 245px; cursor: help;" data-bs-toggle="tooltip" title="${escapeHtml(r.falla_reportada || 'Sin descripción')}">${escapeHtml(r.falla_reportada || '')}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="fw-semibold small text-truncate" style="max-width: 210px;" title="${escapeHtml(r.cliente_nombre)}">${escapeHtml(r.cliente_nombre)}</div>
                    <div class="small s13-muted s13-tabular text-nowrap">${escapeHtml(r.cliente_cedula)}</div>
                </td>
                <td>
                    <div class="d-flex flex-column gap-1 align-items-start">
                        <span class="badge ${badgeEst}">${escapeHtml(estadoTxt)}</span>
                        <span class="small s13-muted text-nowrap">${r.codigo_puesto ? `${escapeHtml(r.codigo_puesto)} · ${escapeHtml(zonaCorta)}` : 'En cola de espera'}</span>
                    </div>
                </td>
                <td class="text-end text-nowrap">
                    <button type="button" class="btn btn-sm s13-btn-ghost s13-btn-compact btn-rec-detalle" data-id="${escapeHtml(r.id_orden)}">
                        <i class="bi bi-clipboard2-check" aria-hidden="true"></i><span>Ver Ficha</span>
                    </button>
                </td>
            </tr>
        `;
    }

    function aplicarTabla() {
        const lista = (cacheData.recepciones || []).filter((r) =>
            filtroEstado === 'todos' ? true : !ESTADOS_CERRADOS.has(r.estado_orden)
        );
        renderDataTable($tabla, lista, mapFilaRecepcion, {
            emptyMessage: filtroEstado === 'activos' ? 'No hay vehículos activos recepcionados ahora.' : 'Todavía no hay recepciones registradas.',
            zeroMessage: 'No se encontraron recepciones que coincidan.',
        });
    }

    async function cargarTodo() {
        showTableSkeleton($tabla, 5, 5);
        const res = await listarRecepciones();
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo cargar Recepción de Vehículos.', 'error');
            return;
        }
        cacheData = res.data;
        const k = res.data.kpi || {};
        $('#recKpiHoy').text(String(k.hoy ?? 0));
        $('#recKpiActivos').text(String(k.activas ?? 0));
        $('#recKpiSinDiag').text(String(k.sin_diagnostico ?? 0));
        $('#recKpiBahias').text(String(k.bahias_libres ?? 0));

        poblarCatalogosWizard();
        aplicarTabla();
    }

    $('.js-rec-filtro-estado').on('click', function () {
        filtroEstado = String($(this).data('estado') || 'activos');
        $('.js-rec-filtro-estado').removeClass('active').attr('aria-pressed', 'false');
        $(this).addClass('active').attr('aria-pressed', 'true');
        aplicarTabla();
    });

    $('#btnNuevaRecepcion').on('click', () => {
        $form[0].reset();
        limpiarValidacion($form);
        fotosCola.forEach((f) => f.url && URL.revokeObjectURL(f.url));
        fotosCola = [];
        renderFotosCola();

        $('.js-rec-modo[data-modo="0"]').trigger('click');
        $('.s13-fuel-btn[data-fuel="1/4"]').trigger('click');
        $('.s13-damage-zone-btn').removeClass('is-marked').attr('aria-pressed', 'false');
        actualizarContadorDanios();
        poblarCatalogosWizard();
        irAPaso(1);
        wizardModal.show();
    });

    $form.on('submit', async (e) => {
        e.preventDefault();
        if (!validarPaso1() || !validarPaso2()) return;

        const fd = new FormData($form[0]);
        fd.set('peticion', 'registrar');

        $('.s13-damage-zone-btn.is-marked').each((_, el) => {
            fd.append('zonas_danio[]', String($(el).data('zone') || ''));
        });

        fotosCola.forEach((item) => {
            fd.append('fotos[]', item.file);
            fd.append('foto_zonas[]', item.zona);
        });

        const $btn = $('#btnConfirmarRecepcion');
        setBotonCargando($btn, true);
        try {
            const res = await registrarRecepcion(fd);
            if (!res.ok) {
                mostrarToast(res.mensaje || 'No se pudo completar la recepción.', 'error');
                return;
            }
            mostrarToast(res.mensaje || 'Vehículo recepcionado correctamente.', 'success');
            wizardModal.hide();
            await cargarTodo();
        } finally {
            setBotonCargando($btn, false);
        }
    });

    // Ficha de detalle + fotos ImgProxy
    function renderMedidorGasolina(nivel) {
        const niveles = { Reserva: 1, '1/4': 2, '1/2': 3, '3/4': 4, Lleno: 5 };
        const activos = niveles[nivel] || 2;
        const lowCls = activos <= 1 ? ' is-low' : '';
        return Array.from({ length: 5 }, (_, i) => `<span class="s13-fuel-seg${i < activos ? ` is-on${lowCls}` : ''}"></span>`).join('');
    }

    function renderFotosDetalle(evidencias) {
        const $grid = $('#detRecFotosGrid');
        const total = evidencias.length;
        $('#detRecFotosCount').text(total === 0 ? 'Sin fotos' : `${total} foto${total === 1 ? '' : 's'}`);
        if (!total) {
            $grid.html('<div class="col-12 small s13-muted py-2">No hay fotografías adjuntas en esta recepción todavía.</div>');
            return;
        }
        $grid.html(evidencias.map((ev) => {
            const fullUrl = resolverUrlImagen(ev.foto_url);
            const thumbUrl = resolverUrlImagen(ev.thumb_url || ev.foto_url);
            const iaUrl = resolverUrlImagen(ev.ia_url || ev.foto_url);
            const notaTxt = ev.nota_foto || ev.zona_vehiculo || 'Evidencia de ingreso';
            return `
                <div class="col-6 col-md-4">
                    <div class="s13-gallery-card h-100 d-flex flex-column">
                        <button type="button"
                                class="s13-gallery-thumb border-0 p-0 js-det-ver-foto"
                                data-full="${escapeHtml(iaUrl)}"
                                data-zona="${escapeHtml(ev.zona_vehiculo || 'Recepción')}"
                                data-nota="${escapeHtml(notaTxt)}"
                                aria-label="Ampliar foto de ${escapeHtml(ev.zona_vehiculo || 'recepción')}">
                            <img src="${escapeHtml(thumbUrl)}"
                                 data-fallback="${escapeHtml(fullUrl)}"
                                 onerror="this.onerror=null;if(this.dataset.fallback){this.src=this.dataset.fallback;}"
                                 alt="${escapeHtml(ev.zona_vehiculo || 'Foto de recepción')}">
                            <span class="s13-gallery-badge">${escapeHtml(ev.zona_vehiculo)}</span>
                        </button>
                        <div class="p-2 d-flex justify-content-between align-items-center gap-2 mt-auto">
                            <span class="small s13-muted text-truncate" title="${escapeHtml(notaTxt)}">${escapeHtml(notaTxt)}</span>
                            <button type="button" class="btn btn-sm s13-btn-ghost s13-btn-danger-soft py-0 px-2 flex-shrink-0 js-det-del-foto" data-id="${escapeHtml(ev.id_evidencia)}" title="Quitar foto" aria-label="Quitar foto" style="min-height: 30px;">
                                <i class="bi bi-trash3" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }).join(''));
    }

    async function abrirDetalleOrden(idOrden) {
        const res = await obtenerDetalleRecepcion(idOrden);
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo cargar la ficha.', 'error');
            return;
        }
        const d = res.data;
        const o = d.orden || {};
        const f = d.ficha || {};
        const v = d.vehiculo || {};
        const c = d.cliente || {};

        const estadoTxt = ESTADO_LABELS[o.estado_orden] || String(o.estado_orden || 'Recepcionada').replace(/_/g, ' ');
        const esCerrada = ESTADOS_CERRADOS.has(o.estado_orden);

        $('#det_id_recepcion').val(f.id_recepcion || '');
        $('#det_id_orden').val(o.id_orden || '');
        $('#detRecPlaca').text(v.placa || '—');
        $('#detRecCodigo').text(o.codigo_orden || '—');
        $('#detRecEstado')
            .text(estadoTxt)
            .toggleClass('s13-badge-neutral', esCerrada)
            .toggleClass('s13-badge-info', !esCerrada);
        $('#detRecFecha').text(`Ingreso: ${formatearFechaHora(o.fecha_ingreso)}`);

        $('#detRecVehiculo').text(`${v.nombre_marca || ''} ${v.nombre_modelo || ''}`.trim() || 'Vehículo');
        const vehMetaPartes = [v.anio, v.color, v.tipo_combustible].filter(Boolean);
        if (v.serial_carroceria) vehMetaPartes.push(`Serial: ${v.serial_carroceria}`);
        $('#detRecVehMeta').text(vehMetaPartes.join(' · ') || 'Sin detalles técnicos');

        $('#detRecCliente').text(c.nombre_completo || c.nombre_razon_social || 'Cliente');
        $('#detRecClienteMeta').text([c.cedula_rif, c.telefono || 'Sin teléfono'].filter(Boolean).join(' · '));

        $('#detRecBahia').text(d.puesto?.codigo_puesto ? `${d.puesto.codigo_puesto} · ${d.puesto.nombre_puesto}` : 'Sin bahía asignada');
        $('#detRecFalla').text(o.falla_reportada || 'Sin descripción');

        const recTxt = d.recibido_por?.nombre_completo ? `Recibió: ${d.recibido_por.nombre_completo}` : 'Recibió: Personal de turno';
        const mecTxt = d.mecanico?.nombre_completo ? ` · Mecánico: ${d.mecanico.nombre_completo}` : ' · Sin mecánico asignado';
        $('#detRecResponsables').text(`${recTxt}${mecTxt}`);

        const nivelGas = f.nivel_combustible || '1/4';
        $('#detRecKm').text(`${Number(f.kilometraje_ingreso ?? v.kilometraje_actual ?? 0).toLocaleString('es-VE')} km`);
        $('#detRecGas').text(nivelGas);
        $('#detRecGasMeter').html(renderMedidorGasolina(nivelGas));

        let danios = [];
        try { danios = f.zonas_danio_json ? JSON.parse(f.zonas_danio_json) : []; } catch {}
        $('#detRecDaniosResumen')
            .text(danios.length ? `${danios.length} zona${danios.length === 1 ? '' : 's'} con detalle` : 'Sin daños visibles')
            .toggleClass('s13-badge-warning', danios.length > 0)
            .toggleClass('s13-badge-success', danios.length === 0);
        $('#detRecDanios').html(
            danios.length
                ? danios.map((z) => `<span class="badge s13-badge-warning"><i class="bi bi-exclamation-diamond me-1"></i>${escapeHtml(ZONAS_LABELS[z] || z)}</span>`).join('')
                : '<span class="badge s13-badge-success"><i class="bi bi-check-circle me-1"></i>Sin daños externos reportados</span>'
        );

        let chk = {};
        try { chk = f.checklist_json ? JSON.parse(f.checklist_json) : {}; } catch {}
        const entriesChk = Object.entries(CHECKLIST_LABELS);
        const presentCount = entriesChk.filter(([k]) => Boolean(chk[k])).length;
        $('#detRecChecklistCount').text(`${presentCount} de ${entriesChk.length} ítems`);
        $('#detRecChecklist').html(
            entriesChk.map(([k, lbl]) => {
                const ok = Boolean(chk[k]);
                return `<span class="badge ${ok ? 's13-badge-success' : 's13-badge-neutral'}"><i class="bi ${ok ? 'bi-check-lg' : 'bi-dash'} me-1"></i>${escapeHtml(lbl)}</span>`;
            }).join('')
        );

        const fallaNorm = String(o.falla_reportada || '').trim().toLowerCase();
        const notasUnicas = [f.accesorios_notas, f.observaciones_cliente]
            .map((x) => String(x || '').trim())
            .filter((txt, idx, arr) => txt !== '' && txt.toLowerCase() !== fallaNorm && arr.indexOf(txt) === idx);
        const notas = notasUnicas.join(' · ');
        $('#detRecNotasWrap').toggleClass('d-none', !notas);
        $('#detRecNotas').text(notas);

        $('#formRecAgregarFoto')[0]?.reset();
        limpiarValidacion('#formRecAgregarFoto');
        $('#formRecAgregarFoto').toggleClass('d-none', !f.id_recepcion);
        renderFotosDetalle(d.evidencias || []);
        detalleModal?.show();
    }

    $('#detRecFotosGrid').on('click', '.js-det-ver-foto', function () {
        const $btn = $(this);
        mostrarFotoAmpliada($btn.data('full'), $btn.data('zona'), $btn.data('nota'));
    });

    $tbody.on('click', '.btn-rec-detalle', function () {
        abrirDetalleOrden(String($(this).data('id') || ''));
    });

    $('#formRecAgregarFoto').on('submit', async function (e) {
        e.preventDefault();
        const idRec = String($('#det_id_recepcion').val() || '');
        const okArchivo = validarCampo('#det_foto_archivo', 'archivo', true, 'Selecciona primero una imagen para adjuntar.', optsFotoEvidencia);
        const fileEl = $('#det_foto_archivo')[0];
        if (!idRec || !okArchivo || !fileEl?.files?.length) {
            mostrarToast('Selecciona primero una imagen válida para adjuntar.', 'warning');
            return;
        }
        const fd = new FormData();
        fd.set('peticion', 'subir_evidencia');
        fd.set('id_recepcion', idRec);
        fd.set('zona_vehiculo', String($('#det_foto_zona').val() || 'General'));
        fd.set('foto', fileEl.files[0]);

        const $btn = $('#btnDetSubirFoto');
        setBotonCargando($btn, true);
        try {
            const res = await subirEvidenciaRecepcion(fd);
            if (!res.ok) {
                mostrarToast(res.mensaje || 'No se pudo subir la foto.', 'error');
                return;
            }
            mostrarToast(res.mensaje || 'Foto adjuntada.', 'success');
            this.reset();
            await abrirDetalleOrden(String($('#det_id_orden').val() || ''));
            await cargarTodo();
        } finally {
            setBotonCargando($btn, false);
        }
    });

    $('#detRecFotosGrid').on('click', '.js-det-del-foto', async function () {
        const idEv = String($(this).data('id') || '');
        const ok = await confirmarAccion('¿Quitar foto de la ficha?', 'Se desvinculará esta imagen de la recepción.', 'Sí, quitar', 'warning');
        if (!ok) return;

        const res = await eliminarEvidenciaRecepcion(idEv);
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo quitar la foto.', 'error');
            return;
        }
        mostrarToast('Foto desvinculada.', 'success');
        await abrirDetalleOrden(String($('#det_id_orden').val() || ''));
        await cargarTodo();
    });

    cargarTodo();
});
