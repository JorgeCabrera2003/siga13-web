import { postForm } from '../Helpers/AjaxHelper.js';

export const obtenerMapaBahias = () => postForm('ControlBahias', { peticion: 'mapa' });
export const ingresarVehiculoBahia = (payload) => postForm('ControlBahias', { peticion: 'ingresar', ...payload });
export const ingresarVehiculoRapido = (payload) => postForm('ControlBahias', { peticion: 'ingresar_rapido', ...payload });
export const trasladarVehiculoBahia = (payload) => postForm('ControlBahias', { peticion: 'trasladar', ...payload });
export const actualizarOrdenBahia = (payload) => postForm('ControlBahias', { peticion: 'actualizar_orden', ...payload });
export const liberarBahia = (payload) => postForm('ControlBahias', { peticion: 'liberar', ...payload });
export const cambiarEstadoPuestoMapa = (idPuesto, estadoFisico) =>
    postForm('ControlBahias', { peticion: 'cambiar_estado_puesto', id_puesto: idPuesto, estado_fisico: estadoFisico });
export const registrarMarcaRapida = (nombreMarca) =>
    postForm('ControlBahias', { peticion: 'registrar_marca', nombre_marca: nombreMarca });
export const registrarModeloRapido = (idMarca, nombreModelo) =>
    postForm('ControlBahias', { peticion: 'registrar_modelo', id_marca: idMarca, nombre_modelo: nombreModelo });
