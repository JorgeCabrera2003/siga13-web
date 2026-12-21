import { listarBitacora, obtenerEventoBitacora } from '../Controllers/BitacoraController.js';
import { mostrarToast, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import { renderDataTable, showTableSkeleton } from '../Helpers/DataTableHelper.js';

const ACCION_META = {
    LOGIN:               { label: 'Inicio de sesión', badge: 'bg-success-subtle text-success-emphasis', icon: 'bi-box-arrow-in-right' },
    LOGOUT:              { label: 'Cierre de sesión', badge: 'bg-secondary-subtle text-secondary-emphasis', icon: 'bi-box-arrow-left' },
    REGISTRAR:           { label: 'Registro nuevo', badge: 'bg-primary-subtle text-primary-emphasis', icon: 'bi-plus-circle' },
    REGISTRAR_SUBIDA:    { label: 'Foto subida', badge: 'bg-primary-subtle text-primary-emphasis', icon: 'bi-cloud-arrow-up' },
    REGISTRAR_MANUAL:    { label: 'Registro manual', badge: 'bg-primary-subtle text-primary-emphasis', icon: 'bi-pencil' },
    MODIFICAR:           { label: 'Actualización', badge: 'bg-info-subtle text-info-emphasis', icon: 'bi-pencil-square' },
    CAMBIAR_ESTADO_FISICO: { label: 'Cambio de estado', badge: 'bg-warning-subtle text-warning-emphasis', icon: 'bi-toggles' },
    CAMBIAR_ESTADO_PUESTO: { label: 'Estado de bahía', badge: 'bg-warning-subtle text-warning-emphasis', icon: 'bi-toggles' },
    MANIPULAR:           { label: 'Edición de imagen', badge: 'bg-info-subtle text-info-emphasis', icon: 'bi-aspect-ratio' },
    ELIMINAR:            { label: 'Enviado a papelera', badge: 'bg-danger-subtle text-danger-emphasis', icon: 'bi-trash3' },
    RESTAURAR:           { label: 'Restaurado', badge: 'bg-success-subtle text-success-emphasis', icon: 'bi-arrow-counterclockwise' },
    ELIMINAR_DEFINITIVO: { label: 'Borrado definitivo', badge: 'bg-danger-subtle text-danger-emphasis', icon: 'bi-x-octagon' },
    INGRESAR:            { label: 'Ingreso de vehículo', badge: 'bg-primary-subtle text-primary-emphasis', icon: 'bi-car-front' },
    INGRESAR_RAPIDO:     { label: 'Ingreso rápido', badge: 'bg-primary-subtle text-primary-emphasis', icon: 'bi-car-front-fill' },
    TRASLADAR:           { label: 'Traslado de bahía', badge: 'bg-info-subtle text-info-emphasis', icon: 'bi-arrows-move' },
    LIBERAR:             { label: 'Salida de vehículo', badge: 'bg-success-subtle text-success-emphasis', icon: 'bi-box-arrow-right' },
    ACTUALIZAR_ORDEN:    { label: 'Estado de orden', badge: 'bg-warning-subtle text-warning-emphasis', icon: 'bi-tools' },
    SINCRONIZAR_API:     { label: 'Sincronización BCV', badge: 'bg-info-subtle text-info-emphasis', icon: 'bi-arrow-repeat' },
};

function describirAccion(accionRaw) {
    const key = String(accionRaw || '').toUpperCase();
    return ACCION_META[key] || {
        label: key.replaceAll('_', ' ').toLowerCase().replace(/^\w/, (c) => c.toUpperCase()),
        badge: 'bg-secondary-subtle text-secondary-emphasis',
        icon: 'bi-activity',
    };
}

function formatearFechaHora(iso) {
    if (!iso) return '—';
    const d = new Date(String(iso).replace(' ', 'T'));
    if (Number.isNaN(d.getTime())) return String(iso);
    return d.toLocaleString('es-VE', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        hour12: true,
    });
}

function construirResumenLegible(item) {
    const d = item.detalle;
    if (d && typeof d === 'object') {
        if (d.nombre_categoria) return `Grupo: ${d.nombre_categoria}`;
        if (d.codigo_puesto && d.nombre_puesto) return `${d.codigo_puesto} — ${d.nombre_puesto}`;
        if (d.nombre_rol) return `Rol: ${d.nombre_rol}`;
        if (d.username && d.rol) return `Acceso como ${d.rol}`;
        if (d.titulo) return `Imagen: ${d.titulo}`;
        if (d.tasa_bs_por_usd) return `BCV Bs ${d.tasa_bs_por_usd}`;
        if (d.placa) return `Placa ${d.placa}`;
        if (d.accion === 'cambio_clave') return 'Cambio de contraseña personal';
        if (d.accion === 'subir_foto' || d.accion === 'quitar_foto') return `Foto de perfil (${d.objetivo || 'usuario'})`;
        const partes = Object.entries(d)
            .filter(([, v]) => v !== null && v !== '' && typeof v !== 'object')
            .slice(0, 2)
            .map(([k, v]) => `${k.replaceAll('_', ' ')}: ${v}`);
        if (partes.length) return partes.join(' · ');
    }
    return item.id_registro ? `Elemento ${item.id_registro}` : 'Operación del sistema';
}

$(() => {
    const $tabla = $('#tablaBitacora');
    if (!$tabla.length) return;

    const modalEl = document.getElementById('modalDetalleBitacora');
    const modal = modalEl ? new bootstrap.Modal(modalEl) : null;
    let filtrosInicializados = false;

    function inicializarTooltips() {
        $tabla.find('[data-bs-toggle="tooltip"]').each(function () {
            if (!bootstrap.Tooltip.getInstance(this)) {
                new bootstrap.Tooltip(this, { container: 'body', placement: 'top', trigger: 'hover focus' });
            }
        });
    }

    function renderFila(r) {
        const meta = describirAccion(r.accion);
        const resumen = construirResumenLegible(r);
        const fh = formatearFechaHora(r.fecha_evento);
        const partesFh = fh.split(',');
        const fechaSolo = partesFh[0] ? partesFh[0].trim() : fh;
        const horaSolo = partesFh[1] ? partesFh[1].trim() : '';
        const tipUsuario = `@${r.username || 'sistema'} · ${r.nombre_rol || 'Usuario'} · IP: ${r.ip_origen || '—'}`;
        return `
            <tr>
                <td class="small s13-tabular text-nowrap">
                    <div>${escapeHtml(fechaSolo)}</div>
                    ${horaSolo ? `<div class="s13-muted">${escapeHtml(horaSolo)}</div>` : ''}
                </td>
                <td>
                    <div class="d-inline-block" data-bs-toggle="tooltip" tabindex="0" style="cursor:help;" title="${escapeHtml(tipUsuario)}">
                        <div class="fw-semibold">${escapeHtml(r.nombre_completo || r.username)}</div>
                        <div class="small s13-muted">@${escapeHtml(r.username)}</div>
                    </div>
                </td>
                <td><span class="badge bg-primary-subtle text-primary-emphasis">${escapeHtml(r.nombre_modulo)}</span></td>
                <td><span class="badge ${meta.badge}"><i class="bi ${meta.icon} me-1"></i>${escapeHtml(meta.label)}</span></td>
                <td class="small s13-muted text-truncate" style="max-width: 240px;" data-bs-toggle="tooltip" title="${escapeHtml(resumen)}">${escapeHtml(resumen)}</td>
                <td class="text-end text-nowrap">
                    <button type="button" class="btn btn-sm s13-btn-secondary js-bita-ver" data-id="${escapeHtml(r.id_bitacora)}" title="Ver detalle del movimiento">
                        <i class="bi bi-eye"></i><span>Detalle</span>
                    </button>
                </td>
            </tr>
        `;
    }

    function poblarSelects(modulos, acciones) {
        if (filtrosInicializados) return;
        const $selMod = $('#filtroBitaModulo');
        const $selAcc = $('#filtroBitaAccion');

        modulos.forEach((m) => {
            $selMod.append(`<option value="${escapeHtml(m.codigo_modulo)}">${escapeHtml(m.nombre_modulo)}</option>`);
        });
        acciones.forEach((a) => {
            const meta = describirAccion(a);
            $selAcc.append(`<option value="${escapeHtml(a)}">${escapeHtml(meta.label)}</option>`);
        });
        filtrosInicializados = true;
    }

    async function cargarBitacora() {
        showTableSkeleton($tabla, 6, 6);
        const res = await listarBitacora({
            codigo_modulo: $('#filtroBitaModulo').val() || '',
            accion: $('#filtroBitaAccion').val() || '',
            fecha_desde: $('#filtroBitaDesde').val() || '',
            fecha_hasta: $('#filtroBitaHasta').val() || '',
        });

        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudo cargar la bitácora.', 'error');
            return;
        }

        const data = res.data || {};
        const resumen = data.resumen || {};
        $('#kpiBitaTotal').text(String(resumen.total_eventos ?? 0));
        $('#kpiBitaAccesos').text(String(resumen.accesos_hoy ?? 0));
        $('#kpiBitaCambios').text(String(resumen.cambios_hoy ?? 0));
        $('#kpiBitaUsuarios').text(String(resumen.usuarios_hoy ?? 0));

        poblarSelects(data.modulos || [], data.acciones || []);

        $tabla.off('draw.dt.bitaTip').on('draw.dt.bitaTip', inicializarTooltips);
        renderDataTable('#tablaBitacora', data.items || [], renderFila, {
            externalSearchSelector: '#filtroBitacoraTexto',
            order: [],
            emptyMessage: 'No hay movimientos registrados con los filtros seleccionados.',
            zeroMessage: 'Ningún evento coincide con tu búsqueda.',
        });
        inicializarTooltips();
    }

    $('#filtroBitaModulo, #filtroBitaAccion, #filtroBitaDesde, #filtroBitaHasta').on('change', cargarBitacora);
    $('#btnBitacoraRefrescar').on('click', cargarBitacora);
    $('#btnBitaLimpiar').on('click', () => {
        $('#filtroBitaModulo').val('');
        $('#filtroBitaAccion').val('');
        $('#filtroBitaDesde').val('');
        $('#filtroBitaHasta').val('');
        $('#filtroBitacoraTexto').val('').trigger('input');
        cargarBitacora();
    });

    $tabla.on('click', '.js-bita-ver', async function () {
        const id = $(this).data('id');
        $('#bitaDetalleBody').html('<div class="text-center py-4 s13-muted small">Cargando detalle...</div>');
        modal?.show();

        const res = await obtenerEventoBitacora(id);
        if (!res.ok || !res.data) {
            $('#bitaDetalleBody').html(`<div class="alert alert-danger mb-0">${escapeHtml(res.mensaje || 'No se encontró el movimiento.')}</div>`);
            return;
        }

        const ev = res.data;
        const meta = describirAccion(ev.accion);
        const detEntries = ev.detalle && typeof ev.detalle === 'object' ? Object.entries(ev.detalle) : [];
        const detHtml = detEntries.length
            ? `<div class="list-group list-group-flush border rounded mt-2">${detEntries.map(([k, v]) => `
                <div class="list-group-item d-flex justify-content-between align-items-start gap-3 py-2 px-3 small">
                    <span class="s13-muted text-capitalize">${escapeHtml(String(k).replaceAll('_', ' '))}</span>
                    <strong class="text-end text-break">${escapeHtml(typeof v === 'object' && v !== null ? JSON.stringify(v) : String(v ?? '—'))}</strong>
                </div>`).join('')}</div>`
            : '<p class="small s13-muted mb-0 mt-2">Esta operación no registró datos adicionales.</p>';

        $('#bitaDetalleBody').html(`
            <div class="row g-3 mb-3">
                <div class="col-12 col-sm-6">
                    <div class="p-3 rounded border h-100">
                        <div class="small s13-muted mb-1">Persona responsable</div>
                        <div class="fw-bold">${escapeHtml(ev.nombre_completo || ev.username)}</div>
                        <div class="small s13-muted">@${escapeHtml(ev.username)} · ${escapeHtml(ev.nombre_rol || '')}</div>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="p-3 rounded border h-100">
                        <div class="small s13-muted mb-1">Cuándo y desde dónde</div>
                        <div class="fw-bold s13-tabular">${escapeHtml(formatearFechaHora(ev.fecha_evento))}</div>
                        <div class="small s13-muted s13-tabular">Equipo IP: ${escapeHtml(ev.ip_origen || '—')}</div>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="p-3 rounded border h-100">
                        <div class="small s13-muted mb-1">Área del sistema</div>
                        <div class="fw-bold">${escapeHtml(ev.nombre_modulo)}</div>
                        <div class="small s13-muted">${escapeHtml(ev.id_registro ? `Elemento afectado: ${ev.id_registro}` : 'Evento general')}</div>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="p-3 rounded border h-100">
                        <div class="small s13-muted mb-1">Acción ejecutada</div>
                        <span class="badge ${meta.badge}"><i class="bi ${meta.icon} me-1"></i>${escapeHtml(meta.label)}</span>
                    </div>
                </div>
            </div>
            <div>
                <h3 class="h6 fw-bold mb-1">Información registrada en la operación</h3>
                ${detHtml}
            </div>
        `);
    });

    cargarBitacora();
});
