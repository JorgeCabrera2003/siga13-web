import { postForm } from '../Helpers/AjaxHelper.js';

export const listarPapelera = () => postForm('Papelera', { peticion: 'listar' });
export const restaurarElemento = (entidad, idRegistro) => postForm('Papelera', {
    peticion: 'restaurar',
    entidad,
    id_registro: idRegistro,
});
export const eliminarDefinitivoElemento = (entidad, idRegistro) => postForm('Papelera', {
    peticion: 'eliminar_definitivo',
    entidad,
    id_registro: idRegistro,
});
