import { postForm } from '../Helpers/AjaxHelper.js';

export const listarMetodosPago = () => postForm('MetodoPago', { peticion: 'listar' });
export const obtenerMetodoPago = (id) => postForm('MetodoPago', { peticion: 'obtener', id_metodo_pago: id });
export const registrarMetodoPago = (payload) => postForm('MetodoPago', { peticion: 'registrar', ...payload });
export const modificarMetodoPago = (payload) => postForm('MetodoPago', { peticion: 'modificar', ...payload });
export const eliminarMetodoPago = (id) => postForm('MetodoPago', { peticion: 'eliminar', id_metodo_pago: id });
