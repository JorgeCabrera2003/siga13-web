import { postForm } from '../Helpers/AjaxHelper.js';

export const actualizarPerfil = (payload) => postForm('Perfil', { peticion: 'actualizar_perfil', ...payload });
export const cambiarPassword = (payload) => postForm('Perfil', { peticion: 'cambiar_password', ...payload });
