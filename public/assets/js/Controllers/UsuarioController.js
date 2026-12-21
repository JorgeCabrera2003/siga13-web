import { postForm } from '../Helpers/AjaxHelper.js';

export const listarUsuarios = () => postForm('Usuario', { peticion: 'listar_admin' });
export const obtenerEmpleadosDisponibles = () => postForm('Usuario', { peticion: 'empleados_disponibles' });
export const obtenerUsuario = (id) => postForm('Usuario', { peticion: 'obtener_admin', id_usuario: id });
export const registrarUsuario = (payload) => postForm('Usuario', { peticion: 'registrar_admin', ...payload });
export const modificarUsuario = (payload) => postForm('Usuario', { peticion: 'modificar_admin', ...payload });
export const eliminarUsuario = (id) => postForm('Usuario', { peticion: 'eliminar_admin', id_usuario: id });
