import {
    listarUsuarios,
    obtenerEmpleadosDisponibles,
    obtenerUsuario,
    registrarUsuario,
    modificarUsuario,
    eliminarUsuario,
} from '../Controllers/UsuarioController.js';
import { validarCampo, vincularCamposValidados, capitalizarTexto, limpiarValidacion } from '../Helpers/ValidadorHelper.js';
import { mostrarToast, confirmarAccion, setBotonCargando, escapeHtml } from '../Helpers/MensajeriaHelper.js';
import { renderDataTable, showTableSkeleton } from '../Helpers/DataTableHelper.js';

function formatearUltimoAcceso(iso) {
    if (!iso) return 'Sin entradas aún';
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

$(() => {
    const $tabla = $('#tablaUsuarios');
    if (!$tabla.length) return;

    const canEdit = String($tabla.data('canEdit')) === '1';
    const canDelete = String($tabla.data('canDelete')) === '1';
    const selfId = String($tabla.data('selfId') || '');
    const modalEl = document.getElementById('modalUsuario');
    const modal = modalEl ? new bootstrap.Modal(modalEl) : null;

    let rolesCatalogo = [];
    let empleadosMapa = new Map();

    const esRegistroUsuario = () => $('#usu_modo').val() !== 'modificar';
    const reglaPassConf = {
        selector: '#usu_password_conf',
        patron: 'coincide',
        requerido: () => esRegistroUsuario() || String($('#usu_password').val() ?? '') !== '',
        mensaje: 'Las contraseñas no coinciden.',
        extra: { target: '#usu_password', min: 4 },
    };

    vincularCamposValidados([
        { selector: '#usu_trabajador', patron: 'select', requerido: esRegistroUsuario },
        { selector: '#usu_nombre', patron: 'nombre_persona', requerido: true, capitalizar: true, capitalizarEstricto: true },
        { selector: '#usu_rol', patron: 'select', requerido: true },
        { selector: '#usu_username', patron: 'usuario', requerido: true },
        { selector: '#usu_correo', patron: 'correo', requerido: true },
        { selector: '#usu_password', patron: 'password', requerido: esRegistroUsuario, revalidarCon: reglaPassConf },
        reglaPassConf,
    ]);

    function poblarRoles(roles) {
        rolesCatalogo = Array.isArray(roles) ? roles : [];
        const $sel = $('#usu_rol');
        $sel.html('<option value="">Selecciona un rol...</option>');
        rolesCatalogo.forEach((r) => {
            $sel.append(`<option value="${escapeHtml(r.id_rol)}">${escapeHtml(r.nombre_rol)}</option>`);
        });
    }

    async function cargarEmpleadosDisponiblesSelect() {
        const $sel = $('#usu_trabajador');
        $sel.html('<option value="">Cargando empleados...</option>');
        const res = await obtenerEmpleadosDisponibles();
        empleadosMapa.clear();

        if (!res.ok) {
            $sel.html('<option value="">Error al cargar empleados</option>');
            return;
        }
        const lista = Array.isArray(res.data) ? res.data : [];
        if (!lista.length) {
            $sel.html('<option value="">No hay empleados sin cuenta en este momento</option>');
            $('#usuTrabInfo').text('Todos los empleados activos ya tienen su usuario asignado.');
            return;
        }

        $sel.html('<option value="">Selecciona un empleado del taller...</option>');
        lista.forEach((emp) => {
            empleadosMapa.set(emp.id_trabajador, emp);
            $sel.append(`<option value="${escapeHtml(emp.id_trabajador)}">${escapeHtml(emp.nombre_completo)} · ${escapeHtml(emp.cedula)} (${escapeHtml(emp.rol_oficial)})</option>`);
        });
        $('#usuTrabInfo').text('Solo aparecen empleados activos que aún no tienen cuenta de acceso.');
    }

    function renderFila(r) {
        const activo = Number(r.estado) === 1;
        const esPropio = r.id_usuario === selfId;
        const protegido = esPropio || r.id_usuario === 'USUA-ADM-001' || r.id_usuario === 'USUA-GER-001';
        const iniciales = String(r.nombre_completo || 'U').trim().slice(0, 2).toUpperCase();
        const avatar = r.foto_url
            ? `<img src="${escapeHtml(r.foto_url)}" alt="${escapeHtml(r.nombre_completo)}" class="rounded-circle object-fit-cover flex-shrink-0" style="width:36px;height:36px;">`
            : `<span class="s13-avatar-fallback rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width:36px;height:36px;font-size:0.78rem;">${escapeHtml(iniciales)}</span>`;

        const btnEdit = canEdit
            ? `<button type="button" class="btn btn-sm s13-btn-ghost js-usu-edit" data-id="${escapeHtml(r.id_usuario)}" title="Editar cuenta o cambiar clave"><i class="bi bi-pencil-square"></i><span>Editar</span></button>`
            : '';
        const btnDel = canDelete
            ? `<button type="button" class="btn btn-sm s13-btn-ghost s13-btn-danger-soft js-usu-del" data-id="${escapeHtml(r.id_usuario)}" data-nom="${escapeHtml(r.nombre_completo)}" ${protegido ? `disabled title="${esPropio ? 'Tu cuenta actual' : 'Usuario principal protegido'}"` : 'title="Enviar a papelera"'}><i class="bi bi-trash3"></i><span>Borrar</span></button>`
            : '';

        return `
            <tr>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        ${avatar}
                        <div>
                            <div class="fw-bold">${escapeHtml(r.nombre_completo)} ${esPropio ? '<span class="badge s13-badge-info ms-1">Tú</span>' : ''}</div>
                            <div class="small s13-muted">${escapeHtml(r.cedula)} · ${escapeHtml(r.rol_oficial || 'Empleado')}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="fw-semibold">@${escapeHtml(r.username)}</div>
                    <div class="small s13-muted">${escapeHtml(r.correo)}</div>
                </td>
                <td><span class="badge s13-badge-info">${escapeHtml(r.nombre_rol)}</span></td>
                <td class="small s13-muted s13-tabular">${escapeHtml(formatearUltimoAcceso(r.ultimo_acceso))}</td>
                <td><span class="badge ${activo ? 's13-badge-success' : 's13-badge-neutral'}">${activo ? 'Activo' : 'Suspendido'}</span></td>
                <td class="text-end text-nowrap"><div class="d-inline-flex flex-nowrap justify-content-end gap-1">${btnEdit}${btnDel}</div></td>
            </tr>
        `;
    }

    async function cargarUsuarios() {
        showTableSkeleton($tabla, 6, 4);
        const res = await listarUsuarios();
        if (!res.ok) {
            mostrarToast(res.mensaje || 'No se pudieron cargar los usuarios.', 'error');
            return;
        }
        poblarRoles(res.data?.roles || []);
        renderDataTable('#tablaUsuarios', res.data?.usuarios || [], renderFila, {
            externalSearchSelector: '#filtroUsuario',
            emptyMessage: 'No hay usuarios registrados.',
            zeroMessage: 'Ningún usuario coincide con tu búsqueda.',
        });
    }

    $('#usu_trabajador').on('change', function () {
        const emp = empleadosMapa.get($(this).val());
        if (!emp) return;
        $('#usu_nombre').val(emp.nombre_completo);
        const sugUsername = String(emp.nombre_completo || '')
            .toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9\s]/g, '')
            .trim()
            .split(/\s+/)
            .slice(0, 2)
            .join('.');
        if (!$('#usu_username').val()) {
            $('#usu_username').val(sugUsername);
        }
        if (!$('#usu_correo').val() && sugUsername) {
            $('#usu_correo').val(`${sugUsername}@auto2013.local`);
        }
        validarCampo('#usu_nombre', 'nombre_persona', true);
        validarCampo('#usu_username', 'usuario', true);
        validarCampo('#usu_correo', 'correo', true);
    });

    $('.js-toggle-pass').on('click', function () {
        const $inp = $($(this).data('target'));
        const isPass = $inp.attr('type') === 'password';
        $inp.attr('type', isPass ? 'text' : 'password');
        $(this).find('i').toggleClass('bi-eye', !isPass).toggleClass('bi-eye-slash', isPass);
    });

    $('#btnNuevoUsuario').on('click', async () => {
        $('#formUsuario')[0].reset();
        limpiarValidacion('#formUsuario');
        $('#usu_id').val('');
        $('#usu_modo').val('registrar');
        $('#wrapUsuTrabajador').removeClass('d-none');
        $('#wrapUsuFichaFija, #wrapUsuEstado').addClass('d-none');
        $('#usu_trabajador').prop('required', true);
        $('#usu_password, #usu_password_conf').prop('required', true).attr('placeholder', 'Mínimo 4 caracteres');
        $('#lblUsuPassword').html('Contraseña <span class="s13-req">*</span>');
        $('#lblUsuPasswordConf').html('Confirmar contraseña <span class="s13-req">*</span>');
        $('#modalUsuarioTitulo').text('Registrar Usuario desde Empleado');
        await cargarEmpleadosDisponiblesSelect();
        modal?.show();
    });

    $tabla.on('click', '.js-usu-edit', async function () {
        const id = $(this).data('id');
        const res = await obtenerUsuario(id);
        if (!res.ok || !res.data) {
            mostrarToast(res.mensaje || 'No se pudo cargar el usuario.', 'error');
            return;
        }
        const u = res.data;
        const esPropio = u.id_usuario === selfId || u.id_usuario === 'USUA-ADM-001' || u.id_usuario === 'USUA-GER-001';
        $('#formUsuario')[0].reset();
        limpiarValidacion('#formUsuario');
        $('#usu_id').val(u.id_usuario);
        $('#usu_modo').val('modificar');
        $('#wrapUsuTrabajador').addClass('d-none');
        $('#wrapUsuFichaFija, #wrapUsuEstado').removeClass('d-none');
        $('#usu_trabajador').prop('required', false);
        $('#usuFichaNombre').text(`${u.nombre_completo} · ${u.cedula}`);
        $('#usuFichaDetalle').text(`Cargo en taller: ${u.rol_oficial || 'Empleado'} (${u.especialidad_principal || 'General'})`);
        $('#usu_nombre').val(u.nombre_completo);
        $('#usu_rol').val(u.id_rol);
        $('#usu_username').val(u.username);
        $('#usu_correo').val(u.correo);
        $('#usu_estado').val(String(u.estado ?? 1)).prop('disabled', esPropio);
        $('#usu_password, #usu_password_conf').prop('required', false).attr('placeholder', 'Dejar vacío para conservar la actual');
        $('#lblUsuPassword').text('Nueva contraseña (opcional)');
        $('#lblUsuPasswordConf').text('Confirmar nueva contraseña');
        $('#modalUsuarioTitulo').text(`Editar Usuario: @${u.username}`);
        modal?.show();
    });

    $tabla.on('click', '.js-usu-del', async function () {
        const id = $(this).data('id');
        const nom = $(this).data('nom');
        const ok = await confirmarAccion(
            `¿Enviar el usuario de "${nom}" a la papelera?`,
            'El empleado seguirá registrado en el taller, pero su cuenta de acceso quedará suspendida hasta restaurarla.',
            'Sí, enviar a papelera'
        );
        if (!ok) return;
        const res = await eliminarUsuario(id);
        mostrarToast(res.mensaje || (res.ok ? 'Usuario enviado a la papelera.' : 'No se pudo eliminar.'), res.ok ? 'success' : 'error');
        if (res.ok) cargarUsuarios();
    });

    $('#formUsuario').on('submit', async function (e) {
        e.preventDefault();
        const modo = $('#usu_modo').val();
        const esReg = modo !== 'modificar';
        $('#usu_nombre').val(capitalizarTexto($('#usu_nombre').val(), true));

        const pass = String($('#usu_password').val() ?? '');
        const conf = String($('#usu_password_conf').val() ?? '');
        const requierePass = esReg || pass !== '' || conf !== '';

        let ok = true;
        if (esReg) {
            ok = validarCampo('#usu_trabajador', 'select', true) && ok;
        }
        ok = validarCampo('#usu_nombre', 'nombre_persona', true) && ok;
        ok = validarCampo('#usu_rol', 'select', true) && ok;
        ok = validarCampo('#usu_username', 'usuario', true) && ok;
        ok = validarCampo('#usu_correo', 'correo', true) && ok;
        ok = validarCampo('#usu_password', 'password', esReg) && ok;
        if (requierePass) {
            ok = validarCampo('#usu_password_conf', 'coincide', true, 'Las contraseñas no coinciden.', { target: '#usu_password', min: 4 }) && ok;
        }
        if (!ok) {
            mostrarToast('Revisa los campos marcados en rojo antes de guardar.', 'warning');
            return;
        }

        const $btn = $('#btnGuardarUsuario');
        setBotonCargando($btn, true);
        try {
            const payload = modo === 'modificar'
                ? {
                    id_usuario: $('#usu_id').val(),
                    id_rol: $('#usu_rol').val(),
                    nombre_completo: $('#usu_nombre').val().trim(),
                    username: $('#usu_username').val().trim(),
                    correo: $('#usu_correo').val().trim(),
                    estado: $('#usu_estado').prop('disabled') ? '1' : ($('#usu_estado').val() || '1'),
                    password_nueva: pass,
                    password_confirmar: conf,
                }
                : {
                    id_trabajador: $('#usu_trabajador').val(),
                    id_rol: $('#usu_rol').val(),
                    nombre_completo: $('#usu_nombre').val().trim(),
                    username: $('#usu_username').val().trim(),
                    correo: $('#usu_correo').val().trim(),
                    password: pass,
                    password_confirmar: conf,
                };

            const res = modo === 'modificar' ? await modificarUsuario(payload) : await registrarUsuario(payload);
            mostrarToast(res.mensaje || (res.ok ? 'Guardado.' : 'Revisa los datos.'), res.ok ? 'success' : 'error');
            if (res.ok) {
                modal?.hide();
                cargarUsuarios();
            }
        } finally {
            setBotonCargando($btn, false);
        }
    });

    cargarUsuarios();
});
