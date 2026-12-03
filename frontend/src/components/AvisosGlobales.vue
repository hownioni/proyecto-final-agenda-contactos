<script setup>
import { useAvisosStore } from '@/stores/avisos'

const avisos = useAvisosStore()
</script>

<template>
  <div class="avisos" aria-live="polite">
    <TransitionGroup name="aviso">
      <div
        v-for="aviso in avisos.lista"
        :key="aviso.id"
        class="aviso"
        :class="`aviso--${aviso.tipo}`"
        :role="aviso.tipo === 'error' ? 'alert' : 'status'"
      >
        <span>{{ aviso.texto }}</span>
        <button type="button" class="aviso__cerrar" aria-label="Cerrar" @click="avisos.quitar(aviso.id)">×</button>
      </div>
    </TransitionGroup>
  </div>
</template>
