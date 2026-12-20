import {
    listarCategorias,
    obtenerCategoria,
    registrarCategoria,
    modificarCategoria,
    eliminarCategoria,
} from '../Controllers/CategoriaRepuestoController.js';
import { validarCampo, limpiarValidacion } from '../Helpers/ValidadorHelper.js';
import { mostrarToast, escapeHtml } from '../Helpers/MensajeriaHelper.js';

document.addEventListener('DOMContentLoaded', () => {
    const tbody = document.getElementById('tbodyCategorias');
    const filtro = document.getElementById('filtroCategoria');
    const btnNueva = document.getElementById('btnNuevaCategoria');
    const modalEl = document.getElementById('modalCategoria');
    const form = document.getElementById('formCategoria');
    const modalTitulo = document.getElementById('modalCategoriaTitulo');
    const wrapEstado = document.getElementById('wrapEstado');

    const inpId = document.getElementById('id_categoria');
    const inpNombre = document.getElementById('nombre_categoria');
    const inpTipo = document.getElementById('tipo');
    const inpEstado = document.getElementById('estado');
    const inpDesc = document.getElementById('descripcion');

    if (!tbody || !modalEl) return;
    const modal = new bootstrap.Modal(modalEl);
    let cacheCategorias = [];

    inpNombre.addEventListener('input', () => validarCampo(inpNombre, 'nombre_objeto', true));
    inpDesc.addEventListener('input', () => validarCampo(inpDesc, 'descripcion', false));

    function renderTabla(rows) {
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">No hay categorías registradas.</td></tr>';
            return;
        }
        tbody.innerHTML = rows.map((r) => `
            <tr>
                <td><code>${escapeHtml(r.id_categoria)}</code></td>
                <td class="fw-semibold">${escapeHtml(r.nombre_categoria)}</td>
                <td><span class="badge ${r.tipo === 'consumible' ? 'text-bg-warning' : 'text-bg-primary'}">${escapeHtml(r.tipo)}</span></td>
                <td class="small text-muted">${escapeHtml(r.descripcion || '—')}</td>
                <td><span class="badge ${Number(r.estado) === 1 ? 'text-bg-success' : 'text-bg-secondary'}">${Number(r.estado) === 1 ? 'Activo' : 'Inactivo'}</span></td>
                <td class="text-end text-nowrap">
                    <button class="btn btn-sm btn-outline-primary me-1 btn-editar" data-id="${escapeHtml(r.id_categoria)}" title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger btn-eliminar" data-id="${escapeHtml(r.id_categoria)}" data-nombre="${escapeHtml(r.nombre_categoria)}" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    async function cargar() {
        const res = await listarCategorias();
        if (res.ok) {
            cacheCategorias = res.data || [];
            aplicarFiltro();
        } else {
            mostrarToast(res.mensaje || 'Error al cargar categorías.', 'error');
        }
    }

    function aplicarFiltro() {
        const q = (filtro?.value || '').trim().toLowerCase();
        if (!q) {
            renderTabla(cacheCategorias);
            return;
        }
        renderTabla(cacheCategorias.filter((r) =>
            r.nombre_categoria.toLowerCase().includes(q) ||
            r.id_categoria.toLowerCase().includes(q) ||
            r.tipo.toLowerCase().includes(q)
        ));
    }

    filtro?.addEventListener('input', aplicarFiltro);

    btnNueva?.addEventListener('click', () => {
        form.reset();
        limpiarValidacion(form);
        inpId.value = '';
        modalTitulo.textContent = 'Nueva Categoría';
        wrapEstado.classList.add('d-none');
        modal.show();
    });

    tbody.addEventListener('click', async (e) => {
        const btnEd = e.target.closest('.btn-editar');
        if (btnEd) {
            const res = await obtenerCategoria(btnEd.dataset.id);
            if (!res.ok) {
                mostrarToast(res.mensaje || 'No se pudo cargar la categoría.', 'error');
                return;
            }
            const r = res.data;
            form.reset();
            limpiarValidacion(form);
            inpId.value = r.id_categoria;
            inpNombre.value = r.nombre_categoria;
            inpTipo.value = r.tipo;
            inpEstado.value = String(r.estado);
            inpDesc.value = r.descripcion || '';
            modalTitulo.textContent = 'Editar Categoría';
            wrapEstado.classList.remove('d-none');
            modal.show();
            return;
        }

        const btnDel = e.target.closest('.btn-eliminar');
        if (btnDel) {
            if (!confirm(`¿Eliminar la categoría "${btnDel.dataset.nombre}"?`)) return;
            const res = await eliminarCategoria(btnDel.dataset.id);
            mostrarToast(res.mensaje || (res.ok ? 'Eliminada' : 'Error'), res.ok ? 'success' : 'error');
            if (res.ok) await cargar();
        }
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const ok1 = validarCampo(inpNombre, 'nombre_objeto', true);
        const ok2 = validarCampo(inpTipo, 'tipo_cat', true);
        const ok3 = validarCampo(inpDesc, 'descripcion', false);
        if (!ok1 || !ok2 || !ok3) return;

        const payload = {
            id_categoria: inpId.value.trim(),
            nombre_categoria: inpNombre.value.trim(),
            tipo: inpTipo.value,
            descripcion: inpDesc.value.trim(),
            estado: inpEstado.value,
        };

        const res = payload.id_categoria
            ? await modificarCategoria(payload)
            : await registrarCategoria(payload);

        mostrarToast(res.mensaje || (res.ok ? 'Guardado' : 'Error'), res.ok ? 'success' : 'error');
        if (res.ok) {
            modal.hide();
            await cargar();
        }
    });

    cargar();
});
