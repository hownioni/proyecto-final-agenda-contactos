<script setup>
import { computed, ref, watch } from 'vue'

// Foto redonda; si no hay URL o la imagen no carga, muestra las iniciales.
const props = defineProps({
  foto: { type: String, default: '' },
  nombre: { type: String, default: '' },
  tamano: { type: Number, default: 48 },
})

const fallo = ref(false)
watch(() => props.foto, () => (fallo.value = false))

const iniciales = computed(() =>
  props.nombre
    .split(/\s+/)
    .filter(Boolean)
    .slice(0, 2)
    .map((parte) => parte[0].toUpperCase())
    .join('') || '?',
)
const estilo = computed(() => ({
  width: `${props.tamano}px`,
  height: `${props.tamano}px`,
  fontSize: `${Math.round(props.tamano * 0.38)}px`,
}))
</script>

<template>
  <img
    v-if="foto && !fallo"
    :src="foto"
    :alt="`Foto de ${nombre}`"
    class="foto-perfil"
    :style="estilo"
    @error="fallo = true"
  />
  <span v-else class="foto-perfil foto-perfil--iniciales" :style="estilo" aria-hidden="true">
    {{ iniciales }}
  </span>
</template>
