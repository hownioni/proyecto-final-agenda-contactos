<script setup>
import { nextTick, ref, watch } from 'vue'

// Ventana modal para confirmar acciones destructivas.
const abierto = defineModel('abierto', { type: Boolean, default: false })
defineProps({
  titulo: { type: String, required: true },
  mensaje: { type: String, default: '' },
  textoConfirmar: { type: String, default: 'Eliminar' },
  procesando: { type: Boolean, default: false },
})
const emit = defineEmits(['confirmar'])

const botonCancelar = ref(null)
watch(abierto, async (valor) => {
  if (valor) {
    await nextTick()
    botonCancelar.value?.focus()
  }
})
</script>

<template>
  <Teleport to="body">
    <div v-if="abierto" class="dialogo-fondo" @click.self="abierto = false" @keydown.esc="abierto = false">
      <div class="dialogo" role="alertdialog" aria-modal="true" :aria-label="titulo">
        <h2>{{ titulo }}</h2>
        <p>{{ mensaje }}</p>
        <div class="dialogo__acciones">
          <button ref="botonCancelar" type="button" class="boton boton--secundario" :disabled="procesando" @click="abierto = false">
            Cancelar
          </button>
          <button type="button" class="boton boton--peligro" :disabled="procesando" @click="emit('confirmar')">
            {{ procesando ? 'Eliminando…' : textoConfirmar }}
          </button>
        </div>
      </div>
    </div>
  </Teleport>
</template>
