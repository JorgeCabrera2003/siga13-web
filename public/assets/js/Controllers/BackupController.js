import { postForm, postMultipart } from '../Helpers/AjaxHelper.js';

export const listarBackups = () => postForm('Backup', { peticion: 'listar' });
export const crearBackup = (payload) => postForm('Backup', { peticion: 'crear', ...payload });
export const restaurarBackup = (id) => postForm('Backup', { peticion: 'restaurar', id_respaldo: id });
export const eliminarBackup = (id) => postForm('Backup', { peticion: 'eliminar', id_respaldo: id });
export const limpiarBackupsAntiguos = () => postForm('Backup', { peticion: 'limpiar_antiguos' });

export function subirBackupZip(file, nota = '') {
    const fd = new FormData();
    fd.append('peticion', 'subir');
    fd.append('archivo_zip', file);
    if (nota) fd.append('nota', nota);
    return postMultipart('Backup', fd);
}

export const urlDescargaBackup = (id) => `${window.BASE_URL}?page=Backup&descargar=${encodeURIComponent(id)}`;
