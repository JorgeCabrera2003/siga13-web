import { postForm } from '../Helpers/AjaxHelper.js';

export const listarTasas = () => postForm('TasaBcv', { peticion: 'listar' });
export const obtenerTasaVigente = () => postForm('TasaBcv', { peticion: 'vigente' });
export const sincronizarTasasApi = () => postForm('TasaBcv', { peticion: 'sincronizar_api' });
export const registrarTasaManual = (payload) => postForm('TasaBcv', { peticion: 'registrar_manual', ...payload });
