// La URL del API se lee en tiempo de ejecución desde ./config.json, para que
// pueda cambiarse en el sitio publicado sin recompilar.
let promesaUrl = null

export function getApiUrl() {
  if (!promesaUrl) {
    promesaUrl = fetch('./config.json', { cache: 'no-store' })
      .then((respuesta) => {
        if (!respuesta.ok) throw new Error('No se pudo leer config.json')
        return respuesta.json()
      })
      .then((config) => String(config.API_URL).replace(/\/+$/, ''))
      .catch((error) => {
        promesaUrl = null
        throw error
      })
  }
  return promesaUrl
}
