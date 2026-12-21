import { postForm, postMultipart } from '../Helpers/AjaxHelper.js';

export const actualizarPerfil = (payload) => postForm('Perfil', { peticion: 'actualizar_perfil', ...payload });
export const cambiarPassword = (payload) => postForm('Perfil', { peticion: 'cambiar_password', ...payload });
export const subirFotoPerfil = (formData) => postMultipart('Perfil', formData);
export const quitarFotoPerfil = (objetivo) => postForm('Perfil', { peticion: 'quitar_foto', objetivo });
