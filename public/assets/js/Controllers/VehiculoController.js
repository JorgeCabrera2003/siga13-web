import { postForm } from '../Helpers/AjaxHelper.js';

export const listarVehiculos = () => postForm('Vehiculo', { peticion: 'listar' });
export const buscarClientesVehiculo = (q = '', limit = 25) => postForm('Vehiculo', { peticion: 'buscar_clientes', q, limit });
export const buscarModelosVehiculo = (idMarca, q = '', limit = 25) => postForm('Vehiculo', { peticion: 'buscar_modelos', id_marca: idMarca, q, limit });
export const obtenerVehiculo = (idVehiculo) => postForm('Vehiculo', { peticion: 'obtener', id_vehiculo: idVehiculo });
export const obtenerDetalleVehiculo = (idVehiculo) => postForm('Vehiculo', { peticion: 'detalle', id_vehiculo: idVehiculo });
export const registrarVehiculo = (datos) => postForm('Vehiculo', { peticion: 'registrar', ...datos });
export const modificarVehiculo = (datos) => postForm('Vehiculo', { peticion: 'modificar', ...datos });
export const eliminarVehiculo = (idVehiculo) => postForm('Vehiculo', { peticion: 'eliminar', id_vehiculo: idVehiculo });
export const registrarMarcaAtajo = (nombreMarca) => postForm('Vehiculo', { peticion: 'registrar_marca', nombre_marca: nombreMarca });
export const registrarModeloAtajo = (idMarca, nombreModelo) => postForm('Vehiculo', { peticion: 'registrar_modelo', id_marca: idMarca, nombre_modelo: nombreModelo });
