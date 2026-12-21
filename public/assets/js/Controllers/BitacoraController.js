import { postForm } from '../Helpers/AjaxHelper.js';

export const listarBitacora = (filtros = {}) => postForm('Bitacora', { peticion: 'listar', ...filtros });
export const obtenerEventoBitacora = (id) => postForm('Bitacora', { peticion: 'obtener', id_bitacora: id });
