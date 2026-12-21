import { postForm } from '../Helpers/AjaxHelper.js';

export const listarMarcasYModelos = () => postForm('MarcaModelo', { peticion: 'listar' });
export const obtenerMarcaVehiculo = (id) => postForm('MarcaModelo', { peticion: 'obtener_marca', id_marca: id });
export const guardarMarcaVehiculo = (datos) => postForm('MarcaModelo', datos);
export const eliminarMarcaVehiculo = (id) => postForm('MarcaModelo', { peticion: 'eliminar_marca', id_marca: id });

export const obtenerModeloVehiculo = (id) => postForm('MarcaModelo', { peticion: 'obtener_modelo', id_modelo: id });
export const guardarModeloVehiculo = (datos) => postForm('MarcaModelo', datos);
export const eliminarModeloVehiculo = (id) => postForm('MarcaModelo', { peticion: 'eliminar_modelo', id_modelo: id });
