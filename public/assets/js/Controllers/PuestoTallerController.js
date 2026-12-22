import { postForm } from '../Helpers/AjaxHelper.js';

export const listarPuestos = () => postForm('PuestoTaller', { peticion: 'listar' });
export const obtenerPuesto = (id) => postForm('PuestoTaller', { peticion: 'obtener', id_puesto: id });
export const registrarPuesto = (payload) => postForm('PuestoTaller', { peticion: 'registrar', ...payload });
export const modificarPuesto = (payload) => postForm('PuestoTaller', { peticion: 'modificar', ...payload });
export const cambiarEstadoPuesto = (id, estado) => postForm('PuestoTaller', { peticion: 'cambiar_estado_fisico', id_puesto: id, estado_fisico: estado });
export const eliminarPuesto = (id) => postForm('PuestoTaller', { peticion: 'eliminar', id_puesto: id });
export const registrarEspecialidadPuestoAtajo = (nombreEspecialidad, descripcion = '') => postForm('PuestoTaller', { peticion: 'registrar_especialidad', nombre_especialidad: nombreEspecialidad, descripcion });
