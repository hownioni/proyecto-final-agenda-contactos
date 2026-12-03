<script setup>
import { RouterView } from 'vue-router'
import AvisosGlobales from '@/components/AvisosGlobales.vue'
import BarraNavegacion from '@/components/BarraNavegacion.vue'
</script>

<template>
  <BarraNavegacion />
  <main class="contenedor">
    <!-- La key fuerza una instancia nueva por ruta (el formulario sirve para crear y editar). -->
    <RouterView v-slot="{ Component, route }">
      <component :is="Component" :key="route.fullPath" />
    </RouterView>
  </main>
  <AvisosGlobales />
</template>
