import { getApiUrl } from '@/config/api'
import router from '@/router'
import { useSesionStore } from '@/stores/sesion'

// Petición al API. `cuerpo` puede ser FormData (multipart, sin fijar
// Content-Type para que el navegador ponga el boundary) o un objeto (JSON).
// Siempre devuelve el JSON del API, sea cual sea el código HTTP, porque otros
// back-ends pueden responder los errores con 200 o con 4xx.
export async function peticion(ruta, { metodo = 'GET', cuerpo } = {}) {
  const sesion = useSesionStore()
  const opciones = { method: metodo, headers: {} }

  if (sesion.token) {
    opciones.headers.Authorization = `Bearer ${sesion.token}`
  }
  if (cuerpo instanceof FormData) {
    opciones.body = cuerpo
  } else if (cuerpo !== undefined) {
    opciones.headers['Content-Type'] = 'application/json'
    opciones.body = JSON.stringify(cuerpo)
  }

  let respuesta
  try {
    const apiUrl = await getApiUrl()
    respuesta = await fetch(`${apiUrl}/${ruta}`, opciones)
  } catch {
    return { success: false, message: 'No se pudo conectar con el servidor.' }
  }

  let datos
  try {
    datos = await respuesta.json()
  } catch {
    datos = { success: false, message: `Respuesta inválida del servidor (HTTP ${respuesta.status}).` }
  }
  if (!datos || typeof datos !== 'object') {
    datos = { success: false, message: 'Respuesta inválida del servidor.' }
  }
  if (datos.success !== true && !datos.message) {
    datos.message = 'Ocurrió un error inesperado.'
  }

  // Token vencido o inválido: se cierra la sesión local y se vuelve al login.
  if (respuesta.status === 401 && sesion.token && ruta !== 'auth/login.php') {
    sesion.cerrar()
    router.push({ name: 'login' })
  }
  return datos
}
