import { postForm, postMultipart } from '../Helpers/AjaxHelper.js';

export const listarRecepciones = () => postForm('Recepcion', { peticion: 'listar' });
export const obtenerDetalleRecepcion = (idOrden) => postForm('Recepcion', { peticion: 'detalle', id_orden: idOrden });
export const registrarRecepcion = (formData) => postMultipart('Recepcion', formData);
export const subirEvidenciaRecepcion = (formData) => postMultipart('Recepcion', formData);
export const eliminarEvidenciaRecepcion = (idEvidencia) => postForm('Recepcion', { peticion: 'eliminar_evidencia', id_evidencia: idEvidencia });
export const registrarMarcaRec = (nombreMarca) => postForm('Recepcion', { peticion: 'registrar_marca', nombre_marca: nombreMarca });
export const registrarModeloRec = (idMarca, nombreModelo) => postForm('Recepcion', { peticion: 'registrar_modelo', id_marca: idMarca, nombre_modelo: nombreModelo });
