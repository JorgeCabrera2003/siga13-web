import { postForm } from '../Helpers/AjaxHelper.js';

export const listarCategorias = () => postForm('CategoriaRepuesto', { peticion: 'listar' });
export const obtenerCategoria = (id) => postForm('CategoriaRepuesto', { peticion: 'obtener', id_categoria: id });
export const registrarCategoria = (payload) => postForm('CategoriaRepuesto', { peticion: 'registrar', ...payload });
export const modificarCategoria = (payload) => postForm('CategoriaRepuesto', { peticion: 'modificar', ...payload });
export const eliminarCategoria = (id) => postForm('CategoriaRepuesto', { peticion: 'eliminar', id_categoria: id });
