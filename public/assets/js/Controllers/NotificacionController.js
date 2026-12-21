import { postForm } from '../Helpers/AjaxHelper.js';

export const listarNotificaciones = () => postForm('Notificacion', { peticion: 'listar' });
export const marcarNotificacionLeida = (id) => postForm('Notificacion', { peticion: 'marcar_leida', id_notificacion: id });
export const marcarTodasLeidas = () => postForm('Notificacion', { peticion: 'marcar_todas' });
