import {
    listarRoles,
    obtenerRol,
    registrarRol,
    modificarRol,
    eliminarRol,
} from '../Controllers/RolController.js';
import { validarCampo, vincularCamposValidados, capitalizarTexto, limpiarValidacion } from '../Helpers/ValidadorHelper.js';
import { mostrarToast, confirmarAccion, setBotonCargando, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import { renderDataTable, showTableSkeleton } from '../Helpers/DataTableHelper.js';

$(() => {
    const $tabla = $('#tablaRoles');
    if (!$tabla.length) return;

    const canEdit = String($tabla.data('canEdit')) === '1';
    const canDelete = String($tabla.data('canDelete')) === '1';
    const modalEl = document.getElementById('modalRol');
    const modal = modalEl ? new bootstrap.Modal(modalEl) : null;

    let modulosCatalogo = [];

    vincularCamposValidados([
        { selector: '#nombre_rol', patron: 'nombre_objeto', requerido: true, capitalizar: true, capitalizarEstricto: false, extra: { min: 3 } },
        { selector: '#rol_descripcion', patron: 'descripcion', requerido: false },
    ]);

    function renderMatrizPermisos(permisosRol = [], esRolPrincipal = false) {
        const mapa = new Map(permisosRol.map((p) => [p.id_modulo, p]));
        const codCriticos = new Set(['DASH', 'ROLE', 'USUA', 'BITA']);

        const html = modulosCatalogo.map((m) => {
            const p = mapa.get(m.id_modulo) || {};
            const bloqueado = esRolPrincipal && codCriticos.has(m.codigo_modulo);
            const checked = (flag) => (bloqueado || Number(p[flag] || 0) === 1 ? 'checked' : '');
            const disAttr = bloqueado ? 'disabled' : '';

            return `
                <tr data-mod-id="${escapeHtml(m.id_modulo)}" data-mod-cod="${escapeHtml(m.codigo_modulo)}">
                    <td>
                        <div class="fw-semibold small">${escapeHtml(m.nombre_modulo)}</div>
                        ${bloqueado ? '<span class="small s13-muted">Protegido en Gerencia</span>' : ''}
                    </td>
                    <td class="text-center"><input type="checkbox" class="form-check-input js-perm-chk" data-acc="ver" ${checked('puede_ver')} ${disAttr} aria-label="Ver ${escapeHtml(m.nombre_modulo)}"></td>
                    <td class="text-center"><input type="checkbox" class="form-check-input js-perm-chk" data-acc="crear" ${checked('puede_crear')} ${disAttr} aria-label="Registrar en ${escapeHtml(m.nombre_modulo)}"></td>
                    <td class="text-center"><input type="checkbox" class="form-check-input js-perm-chk" data-acc="editar" ${checked('puede_editar')} ${disAttr} aria-label="Editar en ${escapeHtml(m.nombre_modulo)}"></td>
                    <td class="text-center"><input type="checkbox" class="form-check-input js-perm-chk" data-acc="eliminar" ${checked('puede_eliminar')} ${disAttr} aria-label="Eliminar en ${escapeHtml(m.nombre_modulo)}"></td>
                </tr>
            `;
        }).join('');

        $('#tbodyPermisosMatriz').html(html);
    }

    function recolectarPermisos() {
        const res = {};
        $('#tbodyPermisosMatriz tr').each(function () {
            const $tr = $(this);
            const idMod = String($tr.data('modId'));
            const ver = $tr.find('[data-acc="ver"]').is(':checked') ? 1 : 0;
            const crear = $tr.find('[data-acc="crear"]').is(':checked') ? 1 : 0;
            const editar = $tr.find('[data-acc="editar"]').is(':checked') ? 1 : 0;
            const eliminar = $tr.find('[data-acc="eliminar"]').is(':checked') ? 1 : 0;
            res[idMod] = { ver: ver || crear || editar || eliminar ? 1 : 0, crear, editar, eliminar };
        });
        return JSON.stringify(res);
    }

    function renderFila(r) {
        const esPrincipal = r.id_rol === 'ROL-GER-001';
        const usuarios = Number(r.usuarios_count || 0);
        const activo = Number(r.estado) === 1;
        const protegidoBorrar = esPrincipal || usuarios > 0;
        const motivoBloqueo = esPrincipal
            ? 'Rol principal protegido'
            : (usuarios > 0 ? 'Tiene usuarios asignados' : 'Mover a papelera');

        const btnEdit = canEdit
            ? `<button type="button" class="btn btn-sm s13-btn-ghost js-rol-edit" data-id="${escapeHtml(r.id_rol)}" title="Editar rol y permisos"><i class="bi bi-pencil-square"></i><span>Editar</span></button>`
            : '';
        const btnDel = canDelete
            ? `<button type="button" class="btn btn-sm s13-btn-ghost s13-btn-danger-soft js-rol-del" data-id="${escapeHtml(r.id_rol)}" data-nom="${escapeHtml(r.nombre_rol)}" ${protegidoBorrar ? `disabled title="${motivoBloqueo}"` : 'title="Mover a papelera"'}><i class="bi bi-trash3"></i><span>Borrar</span></button>`
            : '';

        return `
            <tr>
                <td>
                    <div class="fw-bold">${escapeHtml(r.nombre_rol)}</div>
                    ${esPrincipal ? '<span class="badge s13-badge-info">Control Total</span>' : ''}
                </td>
                <td class="small s13-muted">${escapeHtml(r.descripcion || 'Sin descripción')}</td>
                <td><span class="badge s13-badge-info">${Number(r.modulos_count || 0)} módulos</span></td>
                <td><span class="small fw-semibold s13-tabular">${usuarios}</span></td>
                <td><span class="badge ${activo ? 's13-badge-success' : 's13-badge-neutral'}">${activo ? 'Activo' : 'Suspendido'}</span></td>
                <td class="text-end text-nowrap"><div class="d-inline-flex flex-nowrap justify-content-end gap-1">${btnEdit}${btnDel}</div></td>
            </tr>
        `;
    }

    async function cargarRoles() {
        showTableSkeleton($tabla, 6, 4);
        const res = await listarRoles();
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudieron cargar los roles.', 'error');
            return;
        }
        modulosCatalogo = Array.isArray(res.data?.modulos) ? res.data.modulos : [];
        const roles = Array.isArray(res.data?.roles) ? res.data.roles : [];
        renderDataTable('#tablaRoles', roles, renderFila, {
            externalSearchSelector: '#filtroRol',
            emptyMessage: 'No hay roles creados todavía.',
            zeroMessage: 'Ningún rol coincide con tu búsqueda.',
        });
    }

    $('#tbodyPermisosMatriz').on('change', '.js-perm-chk', function () {
        const $chk = $(this);
        const acc = $chk.data('acc');
        const $tr = $chk.closest('tr');
        if (acc !== 'ver' && $chk.is(':checked')) {
            $tr.find('[data-acc="ver"]').prop('checked', true);
        }
        if (acc === 'ver' && !$chk.is(':checked')) {
            $tr.find('.js-perm-chk').prop('checked', false);
        }
    });

    $('.js-rol-preset').on('click', function () {
        const preset = $(this).data('preset');
        $('#tbodyPermisosMatriz tr').each(function () {
            const $chks = $(this).find('.js-perm-chk:not(:disabled)');
            if (preset === 'todo') {
                $chks.prop('checked', true);
            } else if (preset === 'lectura') {
                $chks.prop('checked', false);
                $(this).find('[data-acc="ver"]:not(:disabled)').prop('checked', true);
            } else {
                $chks.prop('checked', false);
            }
        });
    });

    $('#btnNuevoRol').on('click', () => {
        $('#formRol')[0].reset();
        limpiarValidacion('#formRol');
        $('#rol_id').val('');
        $('#rol_modo').val('registrar');
        $('#wrapRolEstado').addClass('d-none');
        $('#rol_estado').val('1');
        $('#modalRolTitulo').text('Nuevo Rol y Permisos');
        renderMatrizPermisos([], false);
        modal?.show();
    });

    $tabla.on('click', '.js-rol-edit', async function () {
        const id = $(this).data('id');
        const res = await obtenerRol(id);
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo cargar el rol.', 'error');
            return;
        }
        const r = res.data;
        const esPrincipal = r.id_rol === 'ROL-GER-001';
        limpiarValidacion('#formRol');
        $('#rol_id').val(r.id_rol);
        $('#rol_modo').val('modificar');
        $('#nombre_rol').val(r.nombre_rol);
        $('#rol_descripcion').val(r.descripcion || '');
        $('#rol_estado').val(String(r.estado ?? 1)).prop('disabled', esPrincipal);
        $('#wrapRolEstado').removeClass('d-none');
        $('#modalRolTitulo').text(`Editar Rol: ${r.nombre_rol}`);
        renderMatrizPermisos(r.permisos || [], esPrincipal);
        modal?.show();
    });

    $tabla.on('click', '.js-rol-del', async function () {
        const id = $(this).data('id');
        const nom = $(this).data('nom');
        const ok = await confirmarAccion(
            `¿Enviar el rol "${nom}" a la papelera?`,
            'Podrás recuperarlo luego desde la Papelera de Reciclaje.',
            'Sí, enviar a papelera'
        );
        if (!ok) return;
        const res = await eliminarRol(id);
        mostrarToast(res.mensaje || (res.ok ? 'Rol enviado a la papelera.' : 'No se pudo eliminar.'), res.ok ? 'success' : 'error');
        if (res.ok) cargarRoles();
    });

    $('#formRol').on('submit', async function (e) {
        e.preventDefault();
        $('#nombre_rol').val(capitalizarTexto($('#nombre_rol').val(), false));
        const okNom = validarCampo('#nombre_rol', 'texto', true, 'Escribe un nombre válido (mínimo 3 caracteres).', { min: 3, max: 80 })
            && validarCampo('#nombre_rol', 'nombre_objeto', true);
        const okDesc = validarCampo('#rol_descripcion', 'descripcion', false);
        if (!okNom || !okDesc) {
            mostrarToast('Revisa los campos marcados en rojo.', 'warning');
            return;
        }
        const nom = $('#nombre_rol').val().trim();

        const $btn = $('#btnGuardarRol');
        setBotonCargando($btn, true);
        try {
            const modo = $('#rol_modo').val();
            const payload = {
                id_rol: $('#rol_id').val(),
                nombre_rol: nom,
                descripcion: $('#rol_descripcion').val().trim(),
                estado: $('#rol_estado').prop('disabled') ? '1' : ($('#rol_estado').val() || '1'),
                permisos: recolectarPermisos(),
            };

            const res = modo === 'modificar' ? await modificarRol(payload) : await registrarRol(payload);
            mostrarToast(res.mensaje || (res.ok ? 'Guardado.' : 'Revisa los datos.'), res.ok ? 'success' : 'error');
            if (res.ok) {
                modal?.hide();
                cargarRoles();
            }
        } finally {
            setBotonCargando($btn, false);
        }
    });

    cargarRoles();
});
