import { ref } from 'vue'
import { defineStore } from 'pinia'

// Mensajes temporales de éxito o error que se muestran en toda la aplicación.
export const useAvisosStore = defineStore('avisos', () => {
  const lista = ref([])
  let siguienteId = 1

  function quitar(id) {
    lista.value = lista.value.filter((aviso) => aviso.id !== id)
  }

  function agregar(tipo, texto, duracion = 5000) {
    const id = siguienteId++
    // Sin repetidos y como máximo tres a la vez.
    lista.value = [...lista.value.filter((aviso) => aviso.texto !== texto), { id, tipo, texto }].slice(-3)
    setTimeout(() => quitar(id), duracion)
  }

  return {
    lista,
    quitar,
    exito: (texto) => agregar('exito', texto),
    error: (texto) => agregar('error', texto, 7000),
  }
})
