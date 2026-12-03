import { peticion } from './http'

export const iniciarSesion = (nombre_de_usuario, password) =>
  peticion('auth/login.php', { metodo: 'POST', cuerpo: { nombre_de_usuario, password } })

export const registrar = (formulario) =>
  peticion('auth/registrar.php', { metodo: 'POST', cuerpo: formulario })

export const obtenerPerfil = () => peticion('auth/perfil.php')

export const editarPerfil = (formulario) =>
  peticion('auth/editar.php', { metodo: 'POST', cuerpo: formulario })

export const cerrarSesion = () => peticion('auth/logout.php', { metodo: 'POST', cuerpo: {} })
