import { postForm } from '../Helpers/AjaxHelper.js';

export async function autenticarUsuario(identificador, password) {
    return postForm('Login', {
        peticion: 'autenticar',
        identificador,
        password,
    });
}
