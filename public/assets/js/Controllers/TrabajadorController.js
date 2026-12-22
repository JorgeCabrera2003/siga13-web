import { postForm, postMultipart } from '../Helpers/AjaxHelper.js';

export const listarTrabajadores = () => postForm('Trabajador', { peticion: 'listar' });
export const obtenerTrabajador = (idTrabajador) => postForm('Trabajador', { peticion: 'obtener', id_trabajador: idTrabajador });
export const guardarTrabajadorForm = (formData) => postMultipart('Trabajador', formData);
export const eliminarTrabajador = (idTrabajador) => postForm('Trabajador', { peticion: 'eliminar', id_trabajador: idTrabajador });
