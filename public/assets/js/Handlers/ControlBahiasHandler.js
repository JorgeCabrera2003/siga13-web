import {
    obtenerMapaBahias,
    ingresarVehiculoBahia,
    ingresarVehiculoRapido,
    trasladarVehiculoBahia,
    actualizarOrdenBahia,
    liberarBahia,
    cambiarEstadoPuestoMapa,
    registrarMarcaRapida,
    registrarModeloRapido,
} from '../Controllers/ControlBahiasController.js';
import {
    mostrarToast,
    confirmarAccion,
    escapeHtml,
} from '../Helpers/MensajeriaHelper.js';
import {
    validarCampo,
    vincularCamposValidados,
    capitalizarTexto,
    limpiarValidacion,
} from '../Helpers/ValidadorHelper.js';

const COLOR_MAP = {
    blanco: '#F8FAFC',
    perla: '#F1F5F9',
    plata: '#CBD5E1',
    gris: '#64748B',
    plomo: '#475569',
    negro: '#1E293B',
    rojo: '#DC2626',
    vinotinto: '#7F1D1D',
    azul: '#2563EB',
    marino: '#1E3A8A',
    verde: '#16A34A',
    amarillo: '#EAB308',
    naranja: '#EA580C',
    dorado: '#CA8A04',
    beige: '#D6C7A9',
    marron: '#78350F',
};

const ESTADO_ORDEN_META = {
    Recepcionada: { label: 'En Espera', cls: 's13-badge-warning', icon: 'bi-hourglass-split' },
    En_Diagnostico: { label: 'Diagnóstico', cls: 's13-badge-info', icon: 'bi-activity' },
    Presupuestada: { label: 'Presupuesto', cls: 's13-badge-info', icon: 'bi-receipt' },
    En_Reparacion: { label: 'En Reparación', cls: 's13-badge-info', icon: 'bi-wrench-adjustable' },
    Listo_Entrega: { label: 'Listo Entrega', cls: 's13-badge-success', icon: 'bi-check-circle-fill' },
};

function resolverColorHex(nombreColor) {
    const k = String(nombreColor || '').trim().toLowerCase();
    for (const [nombre, hex] of Object.entries(COLOR_MAP)) {
        if (k.includes(nombre)) return hex;
    }
    return '#3B82F6';
}

function autoSvg(colorNombre, idOrden, compact = false) {
    const hex = resolverColorHex(colorNombre);
    const esClaro = ['#F8FAFC', '#F1F5F9', '#CBD5E1', '#EAB308', '#D6C7A9'].includes(hex);
    const borde = esClaro ? '#64748B' : '#0F172A';
    const w = compact ? 28 : 30;
    const h = compact ? 48 : 50;
    return `
    <div class="s13-car-sprite" data-flip-id="car-${escapeHtml(idOrden)}">
        <svg viewBox="0 0 68 118" width="${w}" height="${h}" aria-hidden="true" class="s13-car-svg">
            <!-- Sombra en el piso -->
            <ellipse cx="34" cy="61" rx="25" ry="52" fill="rgba(0,0,0,0.22)" />
            <!-- Cauchos -->
            <rect x="6" y="18" width="6" height="19" rx="2" fill="#0F172A" />
            <rect x="56" y="18" width="6" height="19" rx="2" fill="#0F172A" />
            <rect x="6" y="79" width="6" height="19" rx="2" fill="#0F172A" />
            <rect x="56" y="79" width="6" height="19" rx="2" fill="#0F172A" />
            <!-- Carrocería -->
            <rect x="10" y="7" width="48" height="104" rx="15" fill="${hex}" stroke="${borde}" stroke-width="2" />
            <!-- Faros delanteros -->
            <ellipse cx="18" cy="12" rx="5" ry="2.6" fill="#FEF08A" class="s13-headlight" />
            <ellipse cx="50" cy="12" rx="5" ry="2.6" fill="#FEF08A" class="s13-headlight" />
            <!-- Luces traseras -->
            <rect x="14" y="105" width="11" height="3" rx="1.5" fill="#EF4444" />
            <rect x="43" y="105" width="11" height="3" rx="1.5" fill="#EF4444" />
            <!-- Parabrisas y cabina -->
            <path d="M16 32 Q34 24 52 32 L49 48 Q34 44 19 48 Z" fill="#0F172A" opacity="0.82" />
            <rect x="18" y="48" width="32" height="29" rx="5" fill="${hex}" stroke="${borde}" stroke-width="1.2" opacity="0.95" />
            <path d="M19 78 Q34 81 49 78 L51 92 Q34 97 17 92 Z" fill="#0F172A" opacity="0.78" />
            <!-- Espejos -->
            <rect x="5" y="34" width="6" height="5" rx="2" fill="${hex}" stroke="${borde}" stroke-width="1" />
            <rect x="57" y="34" width="6" height="5" rx="2" fill="${hex}" stroke="${borde}" stroke-width="1" />
        </svg>
    </div>`;
}

function fmtHora12(ts) {
    if (!ts) return '—';
    const d = new Date(String(ts).replace(' ', 'T'));
    if (Number.isNaN(d.getTime())) return String(ts);
    return d.toLocaleString('es-VE', {
        day: '2-digit',
        month: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true,
    });
}

function fmtFechaCorta(ts) {
    if (!ts) return '—';
    const d = new Date(String(ts).replace(' ', 'T'));
    if (Number.isNaN(d.getTime())) return String(ts).slice(0, 10);
    return d.toLocaleDateString('es-VE', { day: '2-digit', month: '2-digit', year: 'numeric' });
}

function calcularDiasTaller(p) {
    if (p && Number.isInteger(p.dias_en_taller)) {
        return Math.max(0, p.dias_en_taller);
    }
    const iso = String(p?.fecha_ingreso_iso || p?.fecha_ingreso || '').slice(0, 10);
    if (!/^\d{4}-\d{2}-\d{2}$/.test(iso)) return 0;
    const [y, m, d] = iso.split('-').map(Number);
    const ingUtc = Date.UTC(y, m - 1, d);
    const now = new Date();
    const hoyUtc = Date.UTC(now.getFullYear(), now.getMonth(), now.getDate());
    return Math.max(0, Math.round((hoyUtc - ingUtc) / 86400000));
}

function metaDiasEstadia(dias) {
    const n = Math.max(0, Number(dias) || 0);
    const texto = n === 0 ? 'Hoy' : (n === 1 ? '1 día' : `${n} días`);
    let cls = 'is-fresh';
    if (n >= 6) cls = 'is-urgent';
    else if (n >= 3) cls = 'is-warn';
    else if (n >= 1) cls = 'is-normal';
    return { n, texto, cls };
}

$(() => {
    const $floor = $('#workshopFloor');
    if (!$floor.length) return;

    const gsapApi = window.gsap || null;
    const flipPlugin = window.Flip || null;
    if (gsapApi && flipPlugin) {
        gsapApi.registerPlugin(flipPlugin);
    }

    const canCreate = String($floor.data('canCreate')) === '1';
    const canEdit = String($floor.data('canEdit')) === '1';
    const modalEstEl = document.getElementById('modalEstacionar');
    const modalEst = modalEstEl ? new bootstrap.Modal(modalEstEl) : null;
    const modalAtajoMarcaEl = document.getElementById('modalAtajoMarca');
    const modalAtajoMarca = modalAtajoMarcaEl ? new bootstrap.Modal(modalAtajoMarcaEl) : null;
    const modalAtajoModeloEl = document.getElementById('modalAtajoModelo');
    const modalAtajoModelo = modalAtajoModeloEl ? new bootstrap.Modal(modalAtajoModeloEl) : null;
    const drawerEl = document.getElementById('offcanvasBahia');
    const drawer = drawerEl ? new bootstrap.Offcanvas(drawerEl) : null;

    let mapaData = { puestos: [], vehiculos_disponibles: [], mecanicos: [], marcas: [], modelos: [], movimientos: [], resumen: {} };
    let volverAModalEst = false;
    let filtroEstado = 'todos';
    let mostrarTodosMovs = false;
    let trasladoActivo = null; // { id_orden, id_puesto_origen, codigo_origen, placa }
    let dragActivo = null;
    let puestoAnimarEntrada = null;

    function activarModoTraslado(orden) {
        trasladoActivo = {
            id_orden: orden.id_orden,
            id_puesto_origen: orden.id_puesto,
            codigo_origen: orden.codigo_puesto,
            placa: orden.placa,
        };
        $('#txtModoTraslado').html(
            `Moviendo <strong>${escapeHtml(orden.placa)}</strong> desde <strong>${escapeHtml(orden.codigo_puesto)}</strong>. Toca cualquier puesto libre (verde) para estacionarlo allí.`
        );
        $('#bannerModoTraslado').removeClass('d-none');
        drawer?.hide();
        renderPuestos();
    }

    function cancelarModoTraslado() {
        trasladoActivo = null;
        $('#bannerModoTraslado').addClass('d-none');
        renderPuestos();
    }

    function renderBayTile(p) {
        const ocupado = Boolean(p.id_orden);
        const esMant = p.estado_fisico === 'Mantenimiento';
        const esEspera = p.zona === 'Espera_Frente';
        const libre = !ocupado && !esMant;
        const esTargetTraslado = Boolean(trasladoActivo && libre);

        let stateClass = 'is-free';
        if (esMant) stateClass = 'is-maint';
        else if (ocupado && esEspera) stateClass = 'is-wait-occupied';
        else if (ocupado) stateClass = 'is-occupied';
        else if (esEspera) stateClass = 'is-wait-free';

        if (esTargetTraslado) stateClass += ' is-transfer-target';

        const estMeta = ESTADO_ORDEN_META[p.estado_orden] || { label: p.estado_orden, cls: 's13-badge-neutral', icon: 'bi-circle-fill' };
        const diasMeta = ocupado ? metaDiasEstadia(calcularDiasTaller(p)) : null;
        const headRightHtml = ocupado
            ? `<span class="s13-days-pill ${diasMeta.cls}" title="Ingresó el ${escapeHtml(fmtFechaCorta(p.fecha_ingreso))} (${escapeHtml(diasMeta.texto)} en taller)"><i class="bi bi-hourglass-split" aria-hidden="true"></i>${escapeHtml(diasMeta.texto)}</span>`
            : `<span class="s13-stall-zone">${esEspera ? 'Frente' : 'Galpón'}</span>`;

        let bodyClass = 's13-stall-body';
        let bodyHtml = '';
        if (esEspera) {
            bodyClass += ' s13-stall-body-row';
            if (esMant) {
                bodyHtml = `
                    <div class="s13-bay-empty-icon" style="color: var(--s13-status-warning-text);"><i class="bi bi-cone-striped"></i></div>
                    <div class="min-w-0 flex-grow-1">
                        <div class="small fw-semibold">En Mantenimiento</div>
                        ${canEdit ? '<div class="small s13-muted">Toca para habilitar</div>' : ''}
                    </div>`;
            } else if (ocupado) {
                bodyHtml = `
                    <div class="s13-bay-car-wrap">
                        ${autoSvg(p.color, p.id_orden, true)}
                    </div>
                    <div class="min-w-0 flex-grow-1">
                        <div class="d-flex align-items-center gap-1 flex-wrap mb-1">
                            <span class="s13-plate-tag">${escapeHtml(p.placa)}</span>
                            <span class="badge ${estMeta.cls}"><i class="bi ${estMeta.icon}" aria-hidden="true"></i>${escapeHtml(estMeta.label)}</span>
                            ${p.mecanico_nombre ? `<span class="badge s13-badge-neutral text-truncate" style="max-width: 95px;"><i class="bi bi-person" aria-hidden="true"></i>${escapeHtml(p.mecanico_nombre.split(' ')[0])}</span>` : ''}
                        </div>
                        <div class="small fw-bold text-truncate" title="${escapeHtml(`${p.marca} ${p.modelo}`)}">${escapeHtml(`${p.marca} ${p.modelo}`)}</div>
                        <div class="small s13-muted text-truncate" style="font-size: 0.75rem;">${escapeHtml(p.cliente_nombre || '')}</div>
                    </div>`;
            } else {
                bodyHtml = `
                    <div class="s13-bay-empty-icon ${esTargetTraslado ? 's13-topbar-icon' : ''}"><i class="bi ${esTargetTraslado ? 'bi-arrow-down-circle-fill' : 'bi-plus-circle'}"></i></div>
                    <div class="min-w-0 flex-grow-1">
                        <div class="small fw-semibold">${esTargetTraslado ? 'Mover aquí' : 'Disponible'}</div>
                        <div class="small s13-muted text-truncate">${escapeHtml(p.especialidad_sugerida || 'Espera rápida')}</div>
                    </div>`;
            }
        } else if (esMant) {
            bodyHtml = `
                <div class="s13-bay-empty-icon" style="color: var(--s13-status-warning-text);"><i class="bi bi-cone-striped"></i></div>
                <div class="small fw-semibold">En Mantenimiento</div>
                ${canEdit ? '<div class="small s13-muted">Toca para habilitar</div>' : ''}`;
        } else if (ocupado) {
            bodyHtml = `
                <div class="s13-bay-car-wrap">
                    ${autoSvg(p.color, p.id_orden, false)}
                </div>
                <div class="mt-1 w-100 text-center" style="line-height: 1.25;">
                    <div class="s13-plate-tag mx-auto mb-1">${escapeHtml(p.placa)}</div>
                    <div class="fw-bold text-truncate" style="font-size: 0.78rem;" title="${escapeHtml(`${p.marca} ${p.modelo} · ${p.cliente_nombre || ''}`)}">${escapeHtml(`${p.marca} ${p.modelo}`)}</div>
                    <div class="s13-muted text-truncate" style="font-size: 0.71rem;">${escapeHtml(p.cliente_nombre || '')}</div>
                    <div class="mt-1 d-flex justify-content-center align-items-center gap-1 flex-wrap">
                        <span class="badge ${estMeta.cls}"><i class="bi ${estMeta.icon}" aria-hidden="true"></i>${escapeHtml(estMeta.label)}</span>
                        ${p.mecanico_nombre ? `<span class="badge s13-badge-neutral text-truncate" style="max-width: 90px;"><i class="bi bi-person" aria-hidden="true"></i>${escapeHtml(p.mecanico_nombre.split(' ')[0])}</span>` : ''}
                    </div>
                </div>`;
        } else {
            bodyHtml = `
                <div class="s13-bay-empty-icon ${esTargetTraslado ? 's13-topbar-icon' : ''}"><i class="bi ${esTargetTraslado ? 'bi-arrow-down-circle-fill' : 'bi-plus-circle'}"></i></div>
                <div class="small fw-semibold">${esTargetTraslado ? 'Mover aquí' : 'Disponible'}</div>
                <div class="small s13-muted text-truncate w-100 text-center">${escapeHtml(p.especialidad_sugerida || 'Multiuso')}</div>`;
        }

        const dragAttrs = (ocupado && canEdit)
            ? `draggable="true" data-id-orden="${escapeHtml(p.id_orden)}"`
            : '';

        return `
        <div role="button"
             tabindex="0"
             class="s13-parking-stall ${stateClass}"
             data-id-puesto="${escapeHtml(p.id_puesto)}"
             data-ocupado="${ocupado ? '1' : '0'}"
             data-mant="${esMant ? '1' : '0'}"
             ${dragAttrs}
             aria-label="Puesto ${escapeHtml(p.codigo_puesto)} ${ocupado ? `ocupado por ${escapeHtml(p.placa)}` : (esMant ? 'en mantenimiento' : 'disponible')}">
            <div class="s13-stall-head">
                <span class="s13-stall-code">${escapeHtml(p.codigo_puesto)}</span>
                ${headRightHtml}
            </div>
            <div class="${bodyClass}">
                ${bodyHtml}
            </div>
        </div>`;
    }

    function renderPuestos() {
        const term = String($('#filtroBahias').val() || '').trim().toLowerCase();
        const puestos = Array.isArray(mapaData.puestos) ? mapaData.puestos : [];

        const filtrados = puestos.filter((p) => {
            const ocupado = Boolean(p.id_orden);
            if (filtroEstado === 'libres' && (ocupado || p.estado_fisico !== 'Disponible')) return false;
            if (filtroEstado === 'ocupados' && !ocupado) return false;
            if (!term) return true;
            const hay = `${p.codigo_puesto} ${p.nombre_puesto} ${p.placa || ''} ${p.marca || ''} ${p.modelo || ''} ${p.cliente_nombre || ''} ${p.mecanico_nombre || ''}`.toLowerCase();
            return hay.includes(term);
        });

        const galpon = filtrados.filter((p) => p.zona !== 'Espera_Frente');
        const frente = filtrados.filter((p) => p.zona === 'Espera_Frente');

        $('#galponGrid').html(
            galpon.length ? galpon.map(renderBayTile).join('') : '<div class="text-center s13-muted py-4 w-100">No hay bahías que coincidan con el filtro.</div>'
        );
        $('#frenteGrid').html(
            frente.length ? frente.map(renderBayTile).join('') : '<div class="text-center s13-muted py-3 w-100">Sin espacios frontales con este filtro.</div>'
        );

        if (puestoAnimarEntrada && gsapApi) {
            const $car = $(`.s13-parking-stall[data-id-puesto="${puestoAnimarEntrada}"] .s13-car-sprite`);
            if ($car.length) {
                gsapApi.fromTo(
                    $car[0],
                    { y: 55, opacity: 0, scale: 0.9 },
                    { y: 0, opacity: 1, scale: 1, duration: 0.55, ease: 'power3.out' }
                );
                gsapApi.fromTo(
                    $car.find('.s13-headlight').toArray(),
                    { opacity: 0.3 },
                    { opacity: 1, repeat: 3, yoyo: true, duration: 0.14 }
                );
            }
            puestoAnimarEntrada = null;
        }
    }

    function renderResumenYMovimientos() {
        const r = mapaData.resumen || {};
        $('#kpiLibresGalpon').text(r.libres_galpon ?? 0);
        $('#kpiTotalGalpon').text(`De ${r.total_galpon ?? 8} bahías`);
        $('#kpiOcupadosGalpon').text(r.ocupados_galpon ?? 0);
        $('#kpiOcupadosFrente').text(r.ocupados_frente ?? 0);
        $('#kpiLibresFrente').text(`${r.libres_frente ?? 0} libres de ${r.total_frente ?? 2}`);
        $('#kpiMantenimiento').text(r.mantenimiento ?? 0);

        const movs = Array.isArray(mapaData.movimientos) ? mapaData.movimientos : [];
        const $btnToggle = $('#btnToggleMovimientos');
        if (!movs.length) {
            $btnToggle.addClass('d-none');
            $('#movimientosTimeline').html('<div class="col-12 text-center s13-muted small py-3">Aún no se registran movimientos de bahías hoy.</div>');
            return;
        }

        if (movs.length > 6) {
            $btnToggle.removeClass('d-none').text(mostrarTodosMovs ? 'Ver solo 6 recientes' : `Ver todos (${movs.length})`);
        } else {
            $btnToggle.addClass('d-none');
        }

        const visibles = mostrarTodosMovs ? movs : movs.slice(0, 6);
        const iconMap = {
            INGRESO: { ico: 'bi-box-arrow-in-right', badge: 's13-badge-success', lbl: 'Ingreso' },
            TRASLADO: { ico: 'bi-arrows-move', badge: 's13-badge-info', lbl: 'Traslado' },
            SALIDA: { ico: 'bi-box-arrow-right', badge: 's13-badge-warning', lbl: 'Salida' },
        };

        $('#movimientosTimeline').html(visibles.map((m) => {
            const meta = iconMap[m.tipo_movimiento] || iconMap.INGRESO;
            const ruta = m.tipo_movimiento === 'TRASLADO'
                ? `${m.puesto_origen || '—'} → ${m.puesto_destino || '—'}`
                : (m.puesto_destino || m.puesto_origen || 'Taller');
            return `
            <div class="col-12 col-lg-6">
                <article class="s13-mov-card">
                    <div class="s13-mov-top">
                        <div class="s13-mov-car">
                            <span class="s13-plate-mini">${escapeHtml(m.placa)}</span>
                            <span class="fw-bold small text-truncate">${escapeHtml(`${m.marca} ${m.modelo}`)}</span>
                        </div>
                        <time class="s13-mov-time s13-tabular">${escapeHtml(fmtHora12(m.fecha_movimiento))}</time>
                    </div>
                    <div class="s13-mov-bottom">
                        <span class="badge ${meta.badge} d-inline-flex align-items-center gap-1">
                            <i class="bi ${meta.ico}"></i><span>${escapeHtml(meta.lbl)}</span>
                        </span>
                        <span class="small fw-semibold text-truncate">${escapeHtml(ruta)}</span>
                    </div>
                </article>
            </div>`;
        }).join(''));
    }

    function poblarSelectores() {
        const vehs = Array.isArray(mapaData.vehiculos_disponibles) ? mapaData.vehiculos_disponibles : [];
        const mecs = Array.isArray(mapaData.mecanicos) ? mapaData.mecanicos : [];
        const marcas = Array.isArray(mapaData.marcas) ? mapaData.marcas : [];

        const optsVeh = vehs.length
            ? vehs.map((v) => `<option value="${escapeHtml(v.id_vehiculo)}">${escapeHtml(`${v.placa} — ${v.marca} ${v.modelo} (${v.color}) · ${v.cliente_nombre}`)}</option>`).join('')
            : '<option value="">No hay carros registrados libres (usa "Cliente y Vehículo Nuevo")</option>';
        $('#est_id_vehiculo').html(optsVeh);

        const optsMec = '<option value="">Sin asignar todavía</option>' + mecs.map((m) =>
            `<option value="${escapeHtml(m.id_trabajador)}">${escapeHtml(`${m.nombre_completo} (${m.rol_oficial})`)}</option>`
        ).join('');
        $('#est_mecanico').html(optsMec);
        $('#adv_mecanico').html(optsMec);

        poblarMarcasYModelos($('#rap_id_marca').val() || '', $('#rap_id_modelo').val() || '');
    }

    function poblarMarcasYModelos(marcaSel = '', modeloSel = '') {
        const marcas = Array.isArray(mapaData.marcas) ? mapaData.marcas : [];
        const optsMarca = '<option value="">Selecciona una marca...</option>' + marcas.map((m) =>
            `<option value="${escapeHtml(m.id_marca)}">${escapeHtml(m.nombre_marca)}</option>`
        ).join('');
        $('#rap_id_marca').html(optsMarca).val(marcaSel);
        $('#atajo_mod_id_marca').html(optsMarca).val(marcaSel);
        actualizarSelectModelos(marcaSel, modeloSel);
    }

    function actualizarSelectModelos(idMarca, modeloSel = '') {
        const $sel = $('#rap_id_modelo');
        if (!idMarca) {
            $sel.html('<option value="">Elige primero la marca...</option>').prop('disabled', true);
            return;
        }
        const modelos = (Array.isArray(mapaData.modelos) ? mapaData.modelos : [])
            .filter((m) => String(m.id_marca) === String(idMarca));

        if (!modelos.length) {
            $sel.html('<option value="">Sin modelos aún (pulsa + para crear)</option>').prop('disabled', false);
            return;
        }
        const opts = '<option value="">Selecciona un modelo...</option>' + modelos.map((m) =>
            `<option value="${escapeHtml(m.id_modelo)}">${escapeHtml(m.nombre_modelo)}</option>`
        ).join('');
        $sel.html(opts).prop('disabled', false).val(modeloSel);
    }

    vincularCamposValidados([
        { selector: '#est_id_vehiculo', patron: 'select', requerido: true },
        { selector: '#est_fecha_ingreso', patron: 'fecha', requerido: true },
        { selector: '#est_falla', patron: 'texto', requerido: true, extra: { min: 3, max: 500 } },
        { selector: '#rap_cedula_num', patron: 'cedula_num', requerido: true, soloCedulaNum: true },
        { selector: '#rap_cliente', patron: 'nombre_persona', requerido: true, capitalizar: true, capitalizarEstricto: true },
        { selector: '#rap_tel', patron: 'telefono', requerido: false, telefono: true },
        { selector: '#rap_placa', patron: 'placa', requerido: true, mayusculas: true },
        { selector: '#rap_id_marca', patron: 'select', requerido: true },
        { selector: '#rap_id_modelo', patron: 'select', requerido: true },
        { selector: '#atajo_nombre_marca', patron: 'marca_modelo', requerido: true, capitalizar: true, capitalizarEstricto: false },
        { selector: '#atajo_mod_id_marca', patron: 'select', requerido: true },
        { selector: '#atajo_nombre_modelo', patron: 'marca_modelo', requerido: true, capitalizar: true, capitalizarEstricto: false },
        { selector: '#adv_fecha_ingreso', patron: 'fecha', requerido: true },
        { selector: '#adv_diagnostico', patron: 'texto', requerido: false, extra: { min: 0, max: 800 } },
    ]);

    async function cargarMapa(preserveFlip = false) {
        let state = null;
        if (preserveFlip && flipPlugin) {
            state = flipPlugin.getState('.s13-car-sprite');
        }

        const res = await obtenerMapaBahias();
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo cargar el mapa de bahías.', 'error');
            return;
        }
        mapaData = res.data;
        poblarSelectores();
        renderResumenYMovimientos();
        renderPuestos();

        if (state && flipPlugin) {
            flipPlugin.from(state, {
                duration: 0.65,
                ease: 'power2.inOut',
                scale: true,
                absolute: false,
            });
        }
    }

    async function ejecutarTraslado(idOrden, idOrigen, idDestino) {
        const res = await trasladarVehiculoBahia({
            id_orden: idOrden,
            id_puesto_origen: idOrigen,
            id_puesto_destino: idDestino,
        });
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo trasladar el vehículo.', 'error');
            return;
        }
        cancelarModoTraslado();
        mostrarToast(res.mensaje || 'Vehículo trasladado correctamente.', 'success');
        await cargarMapa(true);
    }

    function abrirDrawerOcupado(p) {
        const estMeta = ESTADO_ORDEN_META[p.estado_orden] || { label: p.estado_orden };
        $('#drawerCodigoPuesto').text(p.codigo_puesto);
        $('#drawerNombrePuesto').text(`${p.nombre_puesto} (${estMeta.label})`);
        $('#drawerPlaca').text(p.placa || '—');
        $('#drawerVehiculo').text(`${p.marca || ''} ${p.modelo || ''} ${p.anio || ''}`.trim());
        $('#drawerColorKm').text(`Color: ${p.color || '—'} · ${Number(p.kilometraje_actual || 0).toLocaleString('es-VE')} km`);
        $('#drawerCodigoOrden').text(p.codigo_orden || '');
        $('#drawerCliente').text(p.cliente_nombre || '—');
        $('#drawerTelefono').text(p.cliente_telefono || '—');
        const diasMeta = metaDiasEstadia(calcularDiasTaller(p));
        const resumenTiempo = diasMeta.n === 0 ? 'Ingresó hoy' : `${diasMeta.texto} en taller`;
        $('#drawerIngreso').html(
            `${escapeHtml(fmtHora12(p.fecha_ingreso))} <span class="s13-days-pill ${diasMeta.cls} ms-1"><i class="bi bi-hourglass-split" aria-hidden="true"></i>${escapeHtml(resumenTiempo)}</span>`
        );
        $('#drawerFalla').text(p.falla_reportada || 'Sin detalle.');

        $('#adv_id_orden').val(p.id_orden);
        $('#adv_id_puesto').val(p.id_puesto);
        $('#adv_estado_orden').val(p.estado_orden || 'En_Diagnostico');
        $('#adv_mecanico').val(p.id_trabajador_jefe || '');
        $('#adv_fecha_ingreso').val(String(p.fecha_ingreso_iso || p.fecha_ingreso || '').slice(0, 10));
        $('#adv_diagnostico').val(p.diagnostico_tecnico || '');

        drawer?.show();
    }

    function abrirModalEstacionar(p) {
        $('#formEstacionar')[0].reset();
        limpiarValidacion('#formEstacionar');
        $('#est_id_puesto').val(p.id_puesto);
        $('#estBadgePuesto').text(p.codigo_puesto);
        $('#estNombrePuesto').text(p.nombre_puesto);
        $('#est_estado_inicial').val(p.zona === 'Espera_Frente' ? 'Recepcionada' : 'En_Diagnostico');
        const hoyIso = new Date().toLocaleDateString('en-CA');
        $('#est_fecha_ingreso').val(hoyIso).attr('max', hoyIso);
        $('#est_modo_rapido').val('0');
        poblarMarcasYModelos('', '');

        const tabEx = document.getElementById('tabBtnVehExistente');
        if (tabEx) bootstrap.Tab.getOrCreateInstance(tabEx).show();
        modalEst?.show();
    }

    // Eventos de cascada y atajos modales de Marca / Modelo sin perder datos escritos
    $('#rap_id_marca').on('change', function () {
        actualizarSelectModelos($(this).val(), '');
        $('#rap_id_modelo').removeClass('is-valid is-invalid');
    });

    function abrirAtajoDesdeEstacionar(targetModal) {
        volverAModalEst = true;
        modalEst?.hide();
        window.setTimeout(() => targetModal?.show(), 180);
    }

    $(modalAtajoMarcaEl).on('hidden.bs.modal', () => {
        if (volverAModalEst) {
            volverAModalEst = false;
            modalEst?.show();
        }
    });
    $(modalAtajoModeloEl).on('hidden.bs.modal', () => {
        if (volverAModalEst) {
            volverAModalEst = false;
            modalEst?.show();
        }
    });

    $('#btnAtajoNuevaMarca').on('click', () => {
        $('#formAtajoMarca')[0].reset();
        limpiarValidacion('#formAtajoMarca');
        abrirAtajoDesdeEstacionar(modalAtajoMarca);
    });

    $('#btnAtajoNuevoModelo').on('click', () => {
        $('#formAtajoModelo')[0].reset();
        limpiarValidacion('#formAtajoModelo');
        $('#atajo_mod_id_marca').val($('#rap_id_marca').val() || '');
        abrirAtajoDesdeEstacionar(modalAtajoModelo);
    });

    $('#formAtajoMarca').on('submit', async function (e) {
        e.preventDefault();
        $('#atajo_nombre_marca').val(capitalizarTexto($('#atajo_nombre_marca').val(), false));
        if (!validarCampo('#atajo_nombre_marca', 'marca_modelo', true)) return;

        const res = await registrarMarcaRapida($('#atajo_nombre_marca').val());
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo registrar la marca.', 'error');
            return;
        }
        mapaData.marcas.push(res.data);
        mapaData.marcas.sort((a, b) => String(a.nombre_marca).localeCompare(String(b.nombre_marca)));
        poblarMarcasYModelos(res.data.id_marca, '');
        validarCampo('#rap_id_marca', 'select', true);
        mostrarToast(res.mensaje || 'Marca registrada y seleccionada.', 'success');
        modalAtajoMarca?.hide();
    });

    $('#formAtajoModelo').on('submit', async function (e) {
        e.preventDefault();
        $('#atajo_nombre_modelo').val(capitalizarTexto($('#atajo_nombre_modelo').val(), false));
        const okMarca = validarCampo('#atajo_mod_id_marca', 'select', true);
        const okModelo = validarCampo('#atajo_nombre_modelo', 'marca_modelo', true);
        if (!okMarca || !okModelo) return;

        const idMarca = String($('#atajo_mod_id_marca').val() || '');
        const res = await registrarModeloRapido(idMarca, $('#atajo_nombre_modelo').val());
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo registrar el modelo.', 'error');
            return;
        }
        mapaData.modelos.push(res.data);
        mapaData.modelos.sort((a, b) => String(a.nombre_modelo).localeCompare(String(b.nombre_modelo)));
        poblarMarcasYModelos(idMarca, res.data.id_modelo);
        validarCampo('#rap_id_marca', 'select', true);
        validarCampo('#rap_id_modelo', 'select', true);
        mostrarToast(res.mensaje || 'Modelo registrado y seleccionado.', 'success');
        modalAtajoModelo?.hide();
    });

    // Eventos de pestañas en Modal Estacionar
    $('#tabBtnVehExistente').on('shown.bs.tab', () => $('#est_modo_rapido').val('0'));
    $('#tabBtnVehNuevo').on('shown.bs.tab', () => $('#est_modo_rapido').val('1'));

    // Click en cualquier puesto del plano
    $(document).on('click', '.s13-parking-stall', async function () {
        const idPuesto = String($(this).data('idPuesto') || '');
        const p = (mapaData.puestos || []).find((x) => x.id_puesto === idPuesto);
        if (!p) return;

        // Si estamos eligiendo destino de traslado:
        if (trasladoActivo) {
            if (p.id_orden || p.estado_fisico !== 'Disponible') {
                mostrarToast('Elige un puesto disponible (borde verde) para trasladar el vehículo.', 'warning');
                return;
            }
            await ejecutarTraslado(trasladoActivo.id_orden, trasladoActivo.id_puesto_origen, p.id_puesto);
            return;
        }

        if (p.estado_fisico === 'Mantenimiento') {
            if (!canEdit) return;
            const ok = await confirmarAccion(
                `¿Habilitar puesto ${p.codigo_puesto}?`,
                'Volverá a estar disponible para recibir vehículos en el plano.',
                'Sí, habilitar',
                'question'
            );
            if (!ok) return;
            const res = await cambiarEstadoPuestoMapa(p.id_puesto, 'Disponible');
            mostrarToast(res.mensaje || 'Puesto habilitado.', res.ok ? 'success' : 'error');
            if (res.ok) await cargarMapa(false);
            return;
        }

        if (p.id_orden) {
            abrirDrawerOcupado(p);
            return;
        }

        if (!canCreate) {
            mostrarToast('No tienes permiso para ingresar vehículos a bahías.', 'warning');
            return;
        }
        abrirModalEstacionar(p);
    });

    $(document).on('keydown', '.s13-parking-stall', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            $(this).trigger('click');
        }
    });

    // Drag & Drop directo sobre toda la tarjeta de bahía ocupada
    $(document).on('dragstart', '.s13-parking-stall[draggable="true"]', function (e) {
        const idOrden = String($(this).data('idOrden') || '');
        const idOrigen = String($(this).data('idPuesto') || '');
        if (!idOrden || !idOrigen) return;

        dragActivo = { id_orden: idOrden, id_puesto_origen: idOrigen };
        const dt = e.originalEvent?.dataTransfer;
        if (dt) {
            dt.effectAllowed = 'move';
            dt.setData('text/plain', JSON.stringify(dragActivo));
        }
        $(this).addClass('is-dragging');
        $('.s13-parking-stall.is-free, .s13-parking-stall.is-wait-free').addClass('is-drop-ready');
    });

    $(document).on('dragend', '.s13-parking-stall', function () {
        dragActivo = null;
        $('.s13-parking-stall').removeClass('is-dragging is-drop-ready is-drag-over');
    });

    $(document).on('dragenter dragover', '.s13-parking-stall.is-free, .s13-parking-stall.is-wait-free', function (e) {
        e.preventDefault();
        if (e.originalEvent?.dataTransfer) {
            e.originalEvent.dataTransfer.dropEffect = 'move';
        }
        $(this).addClass('is-drag-over');
    });

    $(document).on('dragleave', '.s13-parking-stall', function (e) {
        if (!this.contains(e.relatedTarget)) {
            $(this).removeClass('is-drag-over');
        }
    });

    $(document).on('drop', '.s13-parking-stall.is-free, .s13-parking-stall.is-wait-free', async function (e) {
        e.preventDefault();
        const idDest = String($(this).data('idPuesto') || '');
        let drag = dragActivo;
        if (!drag) {
            const raw = e.originalEvent?.dataTransfer?.getData('text/plain');
            if (raw) {
                try { drag = JSON.parse(raw); } catch { drag = null; }
            }
        }
        dragActivo = null;
        $('.s13-parking-stall').removeClass('is-dragging is-drop-ready is-drag-over');
        if (drag && drag.id_orden && drag.id_puesto_origen && idDest && drag.id_puesto_origen !== idDest) {
            await ejecutarTraslado(drag.id_orden, drag.id_puesto_origen, idDest);
        }
    });

    $('#btnIniciarTraslado').on('click', () => {
        const idOrden = String($('#adv_id_orden').val() || '');
        const p = (mapaData.puestos || []).find((x) => x.id_orden === idOrden);
        if (p) activarModoTraslado(p);
    });

    $('#btnCancelarTraslado').on('click', cancelarModoTraslado);

    $('#btnMarcarMantenimiento').on('click', async () => {
        const idPuesto = String($('#est_id_puesto').val() || '');
        const cod = $('#estBadgePuesto').text();
        const ok = await confirmarAccion(
            `¿Poner ${cod} en Mantenimiento?`,
            'La bahía quedará bloqueada en gris y no recibirá carros hasta volver a habilitarla.',
            'Sí, poner en mantenimiento',
            'warning'
        );
        if (!ok) return;
        const res = await cambiarEstadoPuestoMapa(idPuesto, 'Mantenimiento');
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo cambiar el estado.', 'error');
            return;
        }
        modalEst?.hide();
        mostrarToast(res.mensaje || 'Bahía marcada en mantenimiento.', 'success');
        await cargarMapa(false);
    });

    $('#formEstacionar').on('submit', async function (e) {
        e.preventDefault();
        const esRapido = $('#est_modo_rapido').val() === '1';
        const idPuesto = String($('#est_id_puesto').val() || '');
        const falla = String($('#est_falla').val() || '').trim();
        const okFecha = validarCampo('#est_fecha_ingreso', 'fecha', true);
        const okFalla = validarCampo('#est_falla', 'texto', true, '', { min: 3, max: 500 });

        if (!okFecha || !okFalla) {
            mostrarToast('Revisa los campos marcados en rojo antes de guardar.', 'warning');
            return;
        }

        let res;
        if (esRapido) {
            $('#rap_cliente').val(capitalizarTexto($('#rap_cliente').val(), true));
            const okCed = validarCampo('#rap_cedula_num', 'cedula_num', true);
            const okNom = validarCampo('#rap_cliente', 'nombre_persona', true);
            const okTel = validarCampo('#rap_tel', 'telefono', false);
            const okPla = validarCampo('#rap_placa', 'placa', true);
            const okMar = validarCampo('#rap_id_marca', 'select', true);
            const okMod = validarCampo('#rap_id_modelo', 'select', true);
            if (!okCed || !okNom || !okTel || !okPla || !okMar || !okMod) {
                mostrarToast('Revisa los campos marcados en rojo antes de guardar.', 'warning');
                return;
            }

            const cedTipo = String($('#rap_cedula_tipo').val() || 'V');
            const cedNum = String($('#rap_cedula_num').val() || '').trim();
            res = await ingresarVehiculoRapido({
                id_puesto: idPuesto,
                cedula_tipo: cedTipo,
                cedula_num: cedNum,
                cedula_rif: `${cedTipo}-${cedNum}`,
                nombre_cliente: $('#rap_cliente').val(),
                telefono: $('#rap_tel').val(),
                placa: $('#rap_placa').val(),
                id_marca: $('#rap_id_marca').val(),
                id_modelo: $('#rap_id_modelo').val(),
                color: $('#rap_color').val(),
                id_trabajador_jefe: $('#est_mecanico').val(),
                estado_orden: $('#est_estado_inicial').val(),
                fecha_ingreso: $('#est_fecha_ingreso').val(),
                falla_reportada: falla,
            });
        } else {
            const okVeh = validarCampo('#est_id_vehiculo', 'select', true, 'Selecciona un vehículo o registra uno nuevo.');
            if (!okVeh) {
                mostrarToast('Selecciona un vehículo o registra uno nuevo en la pestaña "Cliente y Vehículo Nuevo".', 'warning');
                return;
            }
            const idVeh = String($('#est_id_vehiculo').val() || '');
            res = await ingresarVehiculoBahia({
                id_puesto: idPuesto,
                id_vehiculo: idVeh,
                id_trabajador_jefe: $('#est_mecanico').val(),
                estado_orden: $('#est_estado_inicial').val(),
                fecha_ingreso: $('#est_fecha_ingreso').val(),
                falla_reportada: falla,
            });
        }

        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo ingresar el vehículo.', 'error');
            return;
        }

        puestoAnimarEntrada = idPuesto;
        modalEst?.hide();
        mostrarToast(res.mensaje || 'Vehículo ingresado correctamente.', 'success');
        await cargarMapa(false);
    });

    $('#formAvanceBahia').on('submit', async function (e) {
        e.preventDefault();
        const res = await actualizarOrdenBahia({
            id_orden: $('#adv_id_orden').val(),
            estado_orden: $('#adv_estado_orden').val(),
            id_trabajador_jefe: $('#adv_mecanico').val(),
            fecha_ingreso: $('#adv_fecha_ingreso').val(),
            diagnostico_tecnico: $('#adv_diagnostico').val(),
        });
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo guardar el avance.', 'error');
            return;
        }
        drawer?.hide();
        mostrarToast(res.mensaje || 'Avance actualizado.', 'success');
        await cargarMapa(false);
    });

    $('#btnLiberarBahia').on('click', async () => {
        const idOrden = String($('#adv_id_orden').val() || '');
        const idPuesto = String($('#adv_id_puesto').val() || '');
        const placa = $('#drawerPlaca').text();
        const ok = await confirmarAccion(
            `¿Sacar vehículo ${placa}?`,
            'El vehículo saldrá de la bahía, la orden quedará cerrada como entregada y el puesto volverá a estar libre.',
            'Sí, sacar vehículo',
            'question'
        );
        if (!ok) return;

        drawer?.hide();

        const $car = $(`.s13-parking-stall[data-id-puesto="${idPuesto}"] .s13-car-sprite`);
        if ($car.length && gsapApi) {
            await new Promise((resolve) => {
                gsapApi.to($car[0], { y: 65, opacity: 0, duration: 0.42, ease: 'power2.in', onComplete: resolve });
            });
        }

        const res = await liberarBahia({ id_orden: idOrden, estado_salida: 'Entregada' });
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo liberar la bahía.', 'error');
            return;
        }
        mostrarToast(res.mensaje || 'Puesto liberado.', 'success');
        await cargarMapa(false);
    });

    $('#filtroBahias').on('input', renderPuestos);
    $(document).on('click', '.js-bay-filter', function () {
        $('.js-bay-filter').removeClass('active');
        $(this).addClass('active');
        filtroEstado = String($(this).data('filter') || 'todos');
        renderPuestos();
    });
    $('#btnToggleMovimientos').on('click', () => {
        mostrarTodosMovs = !mostrarTodosMovs;
        renderResumenYMovimientos();
    });

    cargarMapa(false);
});
