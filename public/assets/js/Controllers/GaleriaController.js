import { postForm, postMultipart } from '../Helpers/AjaxHelper.js';

export function listarImagenes(estadoVista = 'activas') {
    return postForm('Galeria', { peticion: 'listar', estado_vista: estadoVista });
}

export function obtenerImagen(idImagen) {
    return postForm('Galeria', { peticion: 'obtener', id_imagen: idImagen });
}

export function subirImagen(formData) {
    formData.set('peticion', 'subir');
    return postMultipart('Galeria', formData);
}

export function modificarImagen(formData) {
    formData.set('peticion', 'modificar');
    return postMultipart('Galeria', formData);
}

export function manipularImagen(idImagen, accion) {
    return postForm('Galeria', { peticion: 'manipular', id_imagen: idImagen, accion });
}

export function eliminarImagen(idImagen) {
    return postForm('Galeria', { peticion: 'eliminar', id_imagen: idImagen });
}

export function restaurarImagen(idImagen) {
    return postForm('Galeria', { peticion: 'restaurar', id_imagen: idImagen });
}

export function eliminarImagenDefinitivo(idImagen) {
    return postForm('Galeria', { peticion: 'eliminar_definitivo', id_imagen: idImagen });
}
