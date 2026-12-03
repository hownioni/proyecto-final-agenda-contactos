import { computed, ref } from 'vue'
import { defineStore } from 'pinia'

const CLAVE = 'agenda_sesion'

function leerGuardado() {
  try {
    return JSON.parse(localStorage.getItem(CLAVE)) || {}
  } catch {
    return {}
  }
}

export const useSesionStore = defineStore('sesion', () => {
  const guardado = leerGuardado()
  const token = ref(guardado.token || '')
  const usuario = ref(guardado.usuario || null)

  const autenticado = computed(() => token.value !== '')

  function guardar() {
    localStorage.setItem(CLAVE, JSON.stringify({ token: token.value, usuario: usuario.value }))
  }

  function iniciar(nuevoToken, datosUsuario) {
    token.value = nuevoToken
    usuario.value = datosUsuario
    guardar()
  }

  function actualizarUsuario(datosUsuario) {
    usuario.value = { ...usuario.value, ...datosUsuario }
    guardar()
  }

  function cerrar() {
    token.value = ''
    usuario.value = null
    localStorage.removeItem(CLAVE)
  }

  return { token, usuario, autenticado, iniciar, actualizarUsuario, cerrar }
})
