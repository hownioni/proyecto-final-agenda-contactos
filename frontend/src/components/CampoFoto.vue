<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue'
import FotoPerfil from './FotoPerfil.vue'
import { ACEPTAR_IMAGEN, validarImagen } from '@/utils/validacion'

// Selector de imagen con vista previa. Valida el tipo y el tamaño al elegir.
const modelo = defineModel({ type: [File, null], default: null })
const props = defineProps({
  etiqueta: { type: String, default: 'Foto' },
  fotoActual: { type: String, default: '' },
  nombre: { type: String, default: '' },
  obligatorio: { type: Boolean, default: false },
  error: { type: String, default: '' },
})

const entrada = ref(null)
const vistaPrevia = ref('')
const errorLocal = ref('')

watch(modelo, (archivo) => {
  if (vistaPrevia.value) URL.revokeObjectURL(vistaPrevia.value)
  vistaPrevia.value = archivo ? URL.createObjectURL(archivo) : ''
  if (!archivo && entrada.value) entrada.value.value = ''
})
onBeforeUnmount(() => vistaPrevia.value && URL.revokeObjectURL(vistaPrevia.value))

function elegir(evento) {
  const archivo = evento.target.files[0] || null
  errorLocal.value = validarImagen(archivo)
  if (errorLocal.value) {
    evento.target.value = ''
    modelo.value = null
    return
  }
  modelo.value = archivo
}

const mensaje = computed(() => errorLocal.value || props.error)
</script>

<template>
  <div class="campo">
    <span class="campo__etiqueta">
      {{ etiqueta }} <span v-if="obligatorio" class="obligatorio" title="Obligatorio">*</span>
    </span>
    <div class="campo-foto">
      <FotoPerfil :foto="vistaPrevia || fotoActual" :nombre="nombre" :tamano="88" />
      <div class="campo-foto__acciones">
        <label class="boton boton--secundario">
          {{ modelo || fotoActual ? 'Cambiar imagen' : 'Elegir imagen' }}
          <input ref="entrada" type="file" :accept="ACEPTAR_IMAGEN" class="oculto" @change="elegir" />
        </label>
        <button v-if="modelo" type="button" class="boton boton--texto" @click="modelo = null">
          Quitar
        </button>
        <small class="ayuda">JPG, PNG o WEBP, hasta 5 MB.</small>
      </div>
    </div>
    <small v-if="mensaje" class="campo__error">{{ mensaje }}</small>
  </div>
</template>
