import { postForm } from '../Helpers/AjaxHelper.js';

const RUTA = 'CargoEspecialidad';

export const listarCargosYEspecialidades = () => postForm(RUTA, { peticion: 'listar' });

export const obtenerCargo = (idCargo) => postForm(RUTA, { peticion: 'obtener_cargo', id_cargo: idCargo });
export const registrarCargo = (payload) => postForm(RUTA, { peticion: 'registrar_cargo', ...payload });
export const modificarCargo = (payload) => postForm(RUTA, { peticion: 'modificar_cargo', ...payload });
export const eliminarCargo = (idCargo) => postForm(RUTA, { peticion: 'eliminar_cargo', id_cargo: idCargo });

export const obtenerEspecialidad = (idEsp) => postForm(RUTA, { peticion: 'obtener_especialidad', id_especialidad: idEsp });
export const registrarEspecialidad = (payload) => postForm(RUTA, { peticion: 'registrar_especialidad', ...payload });
export const modificarEspecialidad = (payload) => postForm(RUTA, { peticion: 'modificar_especialidad', ...payload });
export const eliminarEspecialidad = (idEsp) => postForm(RUTA, { peticion: 'eliminar_especialidad', id_especialidad: idEsp });
