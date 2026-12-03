import { peticion } from './http'

export const listarContactos = () => peticion('contactos/listar.php')

export const obtenerContacto = (id) =>
  peticion(`contactos/detalle.php?id=${encodeURIComponent(id)}`)

export const crearContacto = (formulario) =>
  peticion('contactos/crear.php', { metodo: 'POST', cuerpo: formulario })

export const actualizarContacto = (formulario) =>
  peticion('contactos/actualizar.php', { metodo: 'POST', cuerpo: formulario })

export const eliminarContacto = (id) =>
  peticion('contactos/eliminar.php', { metodo: 'POST', cuerpo: { id: Number(id) } })
