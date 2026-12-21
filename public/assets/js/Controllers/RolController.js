import { postForm } from '../Helpers/AjaxHelper.js';

export const listarRoles = () => postForm('Rol', { peticion: 'listar' });
export const obtenerRol = (id) => postForm('Rol', { peticion: 'obtener', id_rol: id });
export const registrarRol = (payload) => postForm('Rol', { peticion: 'registrar', ...payload });
export const modificarRol = (payload) => postForm('Rol', { peticion: 'modificar', ...payload });
export const eliminarRol = (id) => postForm('Rol', { peticion: 'eliminar', id_rol: id });
