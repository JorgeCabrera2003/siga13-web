import { postForm } from '../Helpers/AjaxHelper.js';

export const listarClientes = () => postForm('Cliente', { peticion: 'listar' });
export const obtenerCliente = (idCliente) => postForm('Cliente', { peticion: 'obtener', id_cliente: idCliente });
export const registrarCliente = (datos) => postForm('Cliente', { peticion: 'registrar', ...datos });
export const modificarCliente = (datos) => postForm('Cliente', { peticion: 'modificar', ...datos });
export const eliminarCliente = (idCliente) => postForm('Cliente', { peticion: 'eliminar', id_cliente: idCliente });
