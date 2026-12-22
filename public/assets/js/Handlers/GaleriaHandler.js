import {
    listarImagenes,
    obtenerImagen,
    subirImagen,
    modificarImagen,
    manipularImagen,
    eliminarImagen,
    restaurarImagen,
    eliminarImagenDefinitivo,
} from '../Controllers/GaleriaController.js';
import { validarCampo, vincularCamposValidados, capitalizarTexto, limpiarValidacion } from '../Helpers/ValidadorHelper.js';
import {
    mostrarToast,
    confirmarAccion,
    setBotonCargando,
    escapeHtml,
} from '../Helpers/MensajeriaHelper.js';

const CAT_LABELS = {
    general: 'General',
    empleado: 'Empleado',
    usuario: 'Usuario',
    vehiculo: 'Vehículo',
    repuesto: 'Repuesto',
    branding: 'Marca',
};

function withCacheBust(url) {
    if (!url) return '';
    const clean = url.replace(/[?&]t=\d+/g, '');
    return `${clean}${clean.includes('?') ? '&' : '?'}t=${Date.now()}`;
}

function formatearPeso(bytes) {
    const n = Number(bytes) || 0;
    if (n < 1024) return `${n} B`;
    if (n < 1048576) return `${(n / 1024).toFixed(1)} KB`;
    return `${(n / 1048576).toFixed(2)} MB`;
}

$(() => {
    const $grid = $('#galeriaGrid');
    if (!$grid.length) return;

    const canWrite = String($grid.data('canWrite')) === '1';
    const modalEl = document.getElementById('modalGaleria');
    const modalVerEl = document.getElementById('modalGaleriaVer');
    const modal = modalEl ? new bootstrap.Modal(modalEl) : null;
    const modalVer = modalVerEl ? new bootstrap.Modal(modalVerEl) : null;

    let todasImagenes = [];
    let estadoActual = 'activas';
    let grupoActual = 'todas';
    let enlaceRapidoActual = '';

    const esSubidaGaleria = () => $('#gal_modo').val() === 'subir';
    const optsFotoGaleria = {
        mimes: ['image/jpeg', 'image/png', 'image/webp'],
        maxBytes: 5 * 1024 * 1024,
        msgFormato: 'Solo se permiten imágenes JPG, PNG o WebP.',
    };

    vincularCamposValidados([
        { selector: '#gal_foto', patron: 'archivo', requerido: esSubidaGaleria, extra: optsFotoGaleria },
        { selector: '#gal_titulo', patron: 'nombre_objeto', requerido: true, capitalizar: true, capitalizarEstricto: false },
        { selector: '#gal_categoria', patron: 'select', requerido: true },
        { selector: '#gal_descripcion', patron: 'descripcion', requerido: false },
    ]);

    function perteneceAGrupo(cat, grupo) {
        if (grupo === 'todas') return true;
        if (grupo === 'personal') return cat === 'empleado' || cat === 'usuario';
        if (grupo === 'marca') return cat === 'branding' || cat === 'general';
        return cat === grupo;
    }

    function renderCard(r) {
        const esPapelera = Boolean(r.eliminado_en);
        const catTxt = CAT_LABELS[r.categoria_media] || 'General';
        const thumb = r.thumb_url || r.url_completa || '';
        const full = r.url_completa || thumb;
        const peso = formatearPeso(r.peso_bytes);

        const esBloqueada = Boolean(r.bloqueada);
        const accionesHtml = !canWrite ? '' : (esPapelera ? `
            <button type="button" class="btn btn-sm s13-btn-secondary flex-fill js-gal-restaurar" data-id="${escapeHtml(r.id_imagen)}" title="Restaurar foto">
                <i class="bi bi-arrow-counterclockwise"></i><span>Restaurar</span>
            </button>
            <button type="button" class="btn btn-sm s13-btn-secondary s13-btn-danger-soft js-gal-borrar-def" data-id="${escapeHtml(r.id_imagen)}" title="Borrar para siempre">
                <i class="bi bi-trash3"></i><span>Borrar</span>
            </button>
        ` : `
            <button type="button" class="btn btn-sm s13-btn-secondary flex-fill js-gal-editar" data-id="${escapeHtml(r.id_imagen)}" title="Editar datos o girar foto">
                <i class="bi bi-pencil-square"></i><span>Editar</span>
            </button>
            ${esBloqueada ? `
            <button type="button" class="btn btn-sm s13-btn-secondary flex-fill text-nowrap" disabled title="${escapeHtml(r.motivo_bloqueo || 'Imagen protegida por el sistema')}" aria-label="Imagen protegida">
                <i class="bi bi-lock-fill" style="color: var(--s13-status-warning-text);"></i><span>Protegida</span>
            </button>
            ` : `
            <button type="button" class="btn btn-sm s13-btn-secondary s13-btn-danger-soft flex-fill text-nowrap js-gal-eliminar" data-id="${escapeHtml(r.id_imagen)}" title="Mover a papelera" aria-label="Mover a papelera">
                <i class="bi bi-trash3"></i><span>Papelera</span>
            </button>
            `}
        `);

        const badgeLock = esBloqueada
            ? `<span class="s13-gallery-badge" style="left:auto;right:0.55rem;background:rgba(180,83,9,0.9);" title="${escapeHtml(r.motivo_bloqueo || 'Protegida')}"><i class="bi bi-lock-fill me-1"></i>Protegida</span>`
            : '';

        return `
        <div class="col-12 col-sm-6 col-md-4 col-xl-3 js-gal-item" data-id="${escapeHtml(r.id_imagen)}">
            <article class="s13-gallery-card h-100 d-flex flex-column">
                <button type="button" class="s13-gallery-thumb js-gal-ver border-0 p-0" data-id="${escapeHtml(r.id_imagen)}" aria-label="Ver ${escapeHtml(r.titulo || 'foto')}">
                    <img src="${escapeHtml(thumb)}"
                         data-fallback="${escapeHtml(full)}"
                         onerror="this.onerror=null;if(this.dataset.fallback){this.src=this.dataset.fallback;}"
                         alt="${escapeHtml(r.titulo || 'Foto de galería')}"
                         loading="lazy">
                    <span class="s13-gallery-badge">${escapeHtml(catTxt)}</span>
                    ${badgeLock}
                </button>
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <h3 class="h6 fw-bold mb-1 text-truncate" title="${escapeHtml(r.titulo || '')}">${escapeHtml(r.titulo || 'Foto sin título')}</h3>
                    <p class="small s13-muted mb-2 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                        ${escapeHtml(r.descripcion || 'Optimizada para web y móvil.')}
                    </p>
                    <div class="d-flex justify-content-between align-items-center small s13-muted mb-2">
                        <span><i class="bi bi-folder2 me-1"></i>${escapeHtml(catTxt)}</span>
                        <span>${escapeHtml(peso)}</span>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-auto">
                        ${accionesHtml}
                    </div>
                </div>
            </article>
        </div>`;
    }

    function aplicarFiltros() {
        const term = String($('#filtroGaleria').val() || '').trim().toLowerCase();
        const porEstado = todasImagenes.filter((r) => (estadoActual === 'papelera' ? Boolean(r.eliminado_en) : !r.eliminado_en));

        $('#cntTabTodas').text(porEstado.length);
        $('#cntTabVehiculo').text(porEstado.filter((r) => perteneceAGrupo(r.categoria_media, 'vehiculo')).length);
        $('#cntTabRepuesto').text(porEstado.filter((r) => perteneceAGrupo(r.categoria_media, 'repuesto')).length);
        $('#cntTabPersonal').text(porEstado.filter((r) => perteneceAGrupo(r.categoria_media, 'personal')).length);
        $('#cntTabMarca').text(porEstado.filter((r) => perteneceAGrupo(r.categoria_media, 'marca')).length);

        const filtradas = porEstado.filter((r) => {
            if (!perteneceAGrupo(r.categoria_media, grupoActual)) return false;
            if (!term) return true;
            const hay = `${r.titulo || ''} ${r.descripcion || ''} ${r.categoria_media || ''} ${CAT_LABELS[r.categoria_media] || ''}`.toLowerCase();
            return hay.includes(term);
        });

        const activasCount = todasImagenes.filter((r) => !r.eliminado_en).length;
        const papeleraCount = todasImagenes.filter((r) => Boolean(r.eliminado_en)).length;
        $('#badgeGaleriaActivas').text(activasCount);
        $('#badgeGaleriaPapelera').text(papeleraCount);

        if (!filtradas.length) {
            $grid.empty();
            $('#galeriaEmptyTitle').text(estadoActual === 'papelera' ? 'La papelera de fotos está vacía' : 'Todavía no hay fotos en esta carpeta');
            $('#galeriaEmptyDesc').text(estadoActual === 'papelera'
                ? 'Las fotos que envíes a papelera aparecerán aquí para poder restaurarlas.'
                : 'Sube una foto nueva o cambia de pestaña para ver otros archivos.');
            $('#btnEmptySubirGaleria').toggleClass('d-none', estadoActual === 'papelera');
            $('#galeriaEmpty').removeClass('d-none');
            return;
        }

        $('#galeriaEmpty').addClass('d-none');
        $grid.html(filtradas.map(renderCard).join(''));
    }

    async function cargarGaleria() {
        $('#galeriaLoading').removeClass('d-none');
        $('#galeriaEmpty').addClass('d-none');
        try {
            const res = await listarImagenes('todas');
            if (!res.ok) {
                mostrarToast(res.mensaje || 'No se pudo cargar la galería.', 'error');
                return;
            }
            todasImagenes = Array.isArray(res.data) ? res.data : [];
            aplicarFiltros();
        } catch {
            mostrarToast('No pudimos conectar con el servidor para leer la galería.', 'error');
        } finally {
            $('#galeriaLoading').addClass('d-none');
        }
    }

    function abrirModalSubir() {
        $('#formGaleria')[0].reset();
        limpiarValidacion('#formGaleria');
        $('#gal_modo').val('subir');
        $('#gal_id_imagen').val('');
        $('#modalGaleriaTitulo').text('Subir Imagen a Galería');
        $('#lbl_gal_foto').html('Archivo de imagen <span class="s13-req">*</span>');
        $('#gal_preview').addClass('d-none').attr('src', '');
        $('#gal_preview_placeholder').removeClass('d-none');
        $('#gal_gd_tools').addClass('d-none');
        modal?.show();
    }

    async function abrirModalEditar(id) {
        try {
            const res = await obtenerImagen(id);
            if (!res.ok || !res.data) {
                mostrarToast(res.mensaje || 'No se encontró la imagen.', 'error');
                return;
            }
            const r = res.data;
            $('#formGaleria')[0].reset();
            limpiarValidacion('#formGaleria');
            $('#gal_modo').val('modificar');
            $('#gal_id_imagen').val(r.id_imagen);
            $('#gal_titulo').val(r.titulo || '');
            const catVal = CAT_LABELS[r.categoria_media] ? r.categoria_media : 'general';
            $('#gal_categoria').val(catVal);
            $('#gal_descripcion').val(r.descripcion || '');
            $('#modalGaleriaTitulo').text('Editar Imagen');
            $('#lbl_gal_foto').text('Reemplazar archivo (opcional)');

            const previewUrl = withCacheBust(r.url_completa || '');
            $('#gal_preview').attr('src', previewUrl).removeClass('d-none');
            $('#gal_preview_placeholder').addClass('d-none');
            $('#gal_gd_tools').removeClass('d-none');
            modal?.show();
        } catch {
            mostrarToast('Error al cargar los detalles de la imagen.', 'error');
        }
    }

    $('#gal_foto').on('change', function () {
        const file = this.files?.[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            const dataUrl = String(e.target?.result || '');
            $('#gal_preview').attr('src', dataUrl).removeClass('d-none');
            $('#gal_preview_placeholder').addClass('d-none');

            // Autocompletar título y metadatos si están vacíos
            if (!String($('#gal_titulo').val() || '').trim()) {
                const base = file.name.replace(/\.[^.]+$/, '').replace(/[-_]+/g, ' ').trim();
                const tituloAuto = base.replace(/\b\w/g, (c) => c.toUpperCase());
                $('#gal_titulo').val(tituloAuto.slice(0, 100));
                validarCampo('#gal_titulo', 'nombre_objeto', true);
            }

            const img = new Image();
            img.onload = () => {
                if (!String($('#gal_descripcion').val() || '').trim()) {
                    const cat = String($('#gal_categoria').val() || 'general');
                    const area = CAT_LABELS[cat] || 'General';
                    $('#gal_descripcion').val(
                        `Área: ${area} · ${img.naturalWidth}x${img.naturalHeight} px · Peso original ${formatearPeso(file.size)} (se optimizará a WebP al guardar).`
                    );
                    validarCampo('#gal_descripcion', 'descripcion', false);
                }
            };
            img.src = dataUrl;
        };
        reader.readAsDataURL(file);
    });

    $('#btnSubirImagenGaleria, #btnEmptySubirGaleria').on('click', abrirModalSubir);

    $('#filtroGaleria').on('input', aplicarFiltros);

    $(document).on('click', '.s13-gal-tab[data-grupo]', function () {
        $('.s13-gal-tab[data-grupo]').removeClass('active');
        $(this).addClass('active');
        grupoActual = String($(this).data('grupo') || 'todas');
        aplicarFiltros();
    });

    $(document).on('click', '.s13-seg-btn[data-estado]', function () {
        $('.s13-seg-btn[data-estado]').removeClass('active');
        $(this).addClass('active');
        estadoActual = String($(this).data('estado') || 'activas');
        aplicarFiltros();
    });

    $('#formGaleria').on('submit', async function (e) {
        e.preventDefault();
        $('#gal_titulo').val(capitalizarTexto($('#gal_titulo').val(), false));
        const okFoto = validarCampo('#gal_foto', 'archivo', esSubidaGaleria, 'Selecciona una imagen antes de guardar.', optsFotoGaleria);
        const okTitulo = validarCampo('#gal_titulo', 'nombre_objeto', true);
        const okCat = validarCampo('#gal_categoria', 'select', true);
        const okDesc = validarCampo('#gal_descripcion', 'descripcion', false);

        if (!okFoto || !okTitulo || !okCat || !okDesc) {
            mostrarToast('Revisa los campos marcados en rojo antes de guardar.', 'warning');
            return;
        }

        const $btn = $('#btnGuardarGaleria');
        setBotonCargando($btn, true, true);
        try {
            const fd = new FormData(this);
            const res = esSubidaGaleria() ? await subirImagen(fd) : await modificarImagen(fd);
            if (!res.ok) {
                mostrarToast(res.mensaje || 'No se pudo guardar la imagen.', 'error');
                return;
            }
            mostrarToast(res.mensaje || 'Imagen guardada correctamente.', 'success');
            modal?.hide();

            if (res.data?.id_imagen) {
                const idx = todasImagenes.findIndex((x) => x.id_imagen === res.data.id_imagen);
                if (idx >= 0) todasImagenes[idx] = res.data;
                else todasImagenes.unshift(res.data);
                aplicarFiltros();
            } else {
                await cargarGaleria();
            }
        } catch {
            mostrarToast('Ocurrió un error de conexión al guardar la imagen.', 'error');
        } finally {
            setBotonCargando($btn, false, true);
        }
    });

    $(document).on('click', '.js-gal-ver', function () {
        const id = String($(this).data('id') || '');
        const r = todasImagenes.find((x) => x.id_imagen === id);
        if (!r) return;
        const full = withCacheBust(r.url_completa || '');
        enlaceRapidoActual = r.ia_url || r.thumb_url || r.url_completa || '';
        $('#modalGaleriaVerTitulo').text(r.titulo || 'Vista de Imagen');
        $('#galVerImg').attr('src', full);
        $('#galVerNombre').text(r.titulo || 'Foto sin título');
        $('#galVerCat').text(CAT_LABELS[r.categoria_media] || 'General');
        $('#galVerDesc').text(r.descripcion || 'Optimizada para web y móvil.');
        $('#galVerMeta').text(`Peso: ${formatearPeso(r.peso_bytes)}`);
        $('#galVerUrl').attr('href', r.url_completa || '#');
        modalVer?.show();
    });

    $('#btnGalCopiarEnlace').on('click', async () => {
        if (!enlaceRapidoActual) return;
        try {
            await navigator.clipboard.writeText(enlaceRapidoActual);
            mostrarToast('Enlace optimizado copiado al portapapeles.', 'success');
        } catch {
            mostrarToast('No pudimos copiar automáticamente; usa "Abrir original".', 'warning');
        }
    });

    $(document).on('click', '.js-gal-editar', function () {
        abrirModalEditar(String($(this).data('id') || ''));
    });

    $(document).on('click', '.js-gal-gd', async function () {
        const id = $('#gal_id_imagen').val();
        const accion = String($(this).data('accion') || '');
        if (!id || !accion) return;

        const $btn = $(this);
        $btn.prop('disabled', true);
        try {
            const res = await manipularImagen(id, accion);
            if (!res.ok) {
                mostrarToast(res.mensaje || 'No se pudo procesar la imagen.', 'error');
                return;
            }
            mostrarToast(res.mensaje || 'Imagen procesada.', 'success');
            if (res.data?.url_completa) {
                const bustFull = withCacheBust(res.data.url_completa);
                const bustThumb = res.data.thumb_url ? withCacheBust(res.data.thumb_url) : '';
                $('#gal_preview').attr('src', bustFull);
                const idx = todasImagenes.findIndex((x) => x.id_imagen === id);
                if (idx >= 0) {
                    todasImagenes[idx] = {
                        ...res.data,
                        url_completa: bustFull,
                        thumb_url: bustThumb,
                    };
                    aplicarFiltros();
                }
            }
        } catch {
            mostrarToast('No pudimos aplicar el cambio sobre la imagen.', 'error');
        } finally {
            $btn.prop('disabled', false);
        }
    });

    $(document).on('click', '.js-gal-eliminar', async function () {
        const id = String($(this).data('id') || '');
        const r = todasImagenes.find((x) => x.id_imagen === id);
        const ok = await confirmarAccion(
            '¿Enviar imagen a la papelera?',
            `La imagen "${r?.titulo || 'seleccionada'}" se moverá a la papelera y podrás restaurarla luego.`,
            'Sí, mover a papelera',
            'warning'
        );
        if (!ok) return;

        try {
            const res = await eliminarImagen(id);
            if (!res.ok) {
                mostrarToast(res.mensaje || 'No se pudo mover a papelera.', 'error');
                return;
            }
            const idx = todasImagenes.findIndex((x) => x.id_imagen === id);
            if (idx >= 0) todasImagenes[idx].eliminado_en = new Date().toISOString();
            aplicarFiltros();
            mostrarToast(res.mensaje || 'Imagen movida a papelera.', 'success');
        } catch {
            mostrarToast('Error de conexión al mover la imagen.', 'error');
        }
    });

    $(document).on('click', '.js-gal-restaurar', async function () {
        const id = String($(this).data('id') || '');
        try {
            const res = await restaurarImagen(id);
            if (!res.ok) {
                mostrarToast(res.mensaje || 'No se pudo restaurar.', 'error');
                return;
            }
            const idx = todasImagenes.findIndex((x) => x.id_imagen === id);
            if (idx >= 0) todasImagenes[idx].eliminado_en = null;
            aplicarFiltros();
            mostrarToast(res.mensaje || 'Imagen restaurada a la galería.', 'success');
        } catch {
            mostrarToast('Error de conexión al restaurar.', 'error');
        }
    });

    $(document).on('click', '.js-gal-borrar-def', async function () {
        const id = String($(this).data('id') || '');
        const r = todasImagenes.find((x) => x.id_imagen === id);
        const ok = await confirmarAccion(
            '¿Eliminar definitivamente?',
            `Se borrará el archivo "${r?.titulo || 'seleccionado'}" del servidor y no se podrá recuperar.`,
            'Sí, borrar para siempre',
            'error'
        );
        if (!ok) return;

        try {
            const res = await eliminarImagenDefinitivo(id);
            if (!res.ok) {
                mostrarToast(res.mensaje || 'No se pudo eliminar.', 'error');
                return;
            }
            todasImagenes = todasImagenes.filter((x) => x.id_imagen !== id);
            aplicarFiltros();
            mostrarToast(res.mensaje || 'Imagen eliminada definitivamente.', 'success');
        } catch {
            mostrarToast('Error de conexión al eliminar.', 'error');
        }
    });

    cargarGaleria();
});
