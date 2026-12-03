// Validaciones del lado del cliente. Coinciden con las del API para que el
// usuario vea el error antes de enviar el formulario.

export const TIPOS_IMAGEN = ['image/jpeg', 'image/png', 'image/webp']
export const ACEPTAR_IMAGEN = TIPOS_IMAGEN.join(',')
const EXTENSIONES = /\.(jpe?g|png|webp)$/i
const TAMANO_MAXIMO = 5 * 1024 * 1024

export function validarImagen(archivo) {
  if (!archivo) return ''
  if (!TIPOS_IMAGEN.includes(archivo.type) || !EXTENSIONES.test(archivo.name)) {
    return 'La imagen debe ser JPG, PNG o WEBP.'
  }
  if (archivo.size > TAMANO_MAXIMO) return 'La imagen no debe superar 5 MB.'
  return ''
}

const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
const TELEFONO = /^\+?[0-9\s\-().]{7,20}$/

export function validarUsuario({ nombre, clave, confirmacion }, { claveOpcional = false } = {}) {
  const errores = {}
  const usuario = nombre.trim()
  if (!usuario) errores.nombre = 'El nombre de usuario es obligatorio.'
  else if (usuario.length < 3 || usuario.length > 50) errores.nombre = 'Debe tener entre 3 y 50 caracteres.'

  if (!clave) {
    if (!claveOpcional) errores.clave = 'La contraseña es obligatoria.'
  } else if (clave.length < 6 || clave.length > 72) {
    errores.clave = 'Debe tener entre 6 y 72 caracteres.'
  }
  if (clave && clave !== confirmacion) errores.confirmacion = 'Las contraseñas no coinciden.'
  return errores
}

export function validarContacto(contacto, { fotoObligatoria = false, foto = null } = {}) {
  const errores = {}
  const nombre = contacto.nombre.trim()
  const telefono = contacto.telefono.trim()
  const email = contacto.email.trim()

  if (!nombre) errores.nombre = 'El nombre es obligatorio.'
  else if (nombre.length > 100) errores.nombre = 'Máximo 100 caracteres.'
  if (contacto.apellido.trim().length > 100) errores.apellido = 'Máximo 100 caracteres.'

  if (!telefono) errores.telefono = 'El teléfono es obligatorio.'
  else if (!TELEFONO.test(telefono)) {
    errores.telefono = 'Usa de 7 a 20 dígitos; se permiten espacios, guiones, paréntesis y un + inicial.'
  }

  if (email && !EMAIL.test(email)) errores.email = 'El correo electrónico no es válido.'
  else if (email.length > 120) errores.email = 'Máximo 120 caracteres.'
  if (contacto.direccion.trim().length > 255) errores.direccion = 'Máximo 255 caracteres.'
  if (contacto.notas.trim().length > 5000) errores.notas = 'Máximo 5000 caracteres.'

  if (fotoObligatoria && !foto) errores.foto = 'La foto es obligatoria.'
  else if (foto) {
    const error = validarImagen(foto)
    if (error) errores.foto = error
  }
  return errores
}
