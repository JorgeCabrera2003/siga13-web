import { postForm, postMultipart } from '../Helpers/AjaxHelper.js';

export const listarTrabajadores = () => postForm('Trabajador', { peticion: 'listar' });
export const obtenerTrabajador = (idTrabajador) => postForm('Trabajador', { peticion: 'obtener', id_trabajador: idTrabajador });
export const guardarTrabajadorForm = (formData) => postMultipart('Trabajador', formData);
export const eliminarTrabajador = (idTrabajador) => postForm('Trabajador', { peticion: 'eliminar', id_trabajador: idTrabajador });
export const registrarCargoAtajo = (nombreCargo, esOperativo = 1) => postForm('Trabajador', { peticion: 'registrar_cargo', nombre_cargo: nombreCargo, es_operativo_taller: esOperativo });
export const registrarEspecialidadAtajo = (nombreEspecialidad, descripcion = '') => postForm('Trabajador', { peticion: 'registrar_especialidad', nombre_especialidad: nombreEspecialidad, descripcion });
