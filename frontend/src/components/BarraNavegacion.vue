<script setup>
import { ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import FotoPerfil from './FotoPerfil.vue'
import { cerrarSesion } from '@/services/auth'
import { useAvisosStore } from '@/stores/avisos'
import { useSesionStore } from '@/stores/sesion'

const sesion = useSesionStore()
const avisos = useAvisosStore()
const router = useRouter()
const menuAbierto = ref(false)
const saliendo = ref(false)

async function salir() {
  saliendo.value = true
  const respuesta = await cerrarSesion()
  // La sesión local se cierra aunque el servidor falle.
  sesion.cerrar()
  saliendo.value = false
  menuAbierto.value = false
  avisos.exito(respuesta.success ? respuesta.message : 'Sesión cerrada.')
  router.push({ name: 'login' })
}
</script>

<template>
  <header class="barra">
    <div class="barra__contenido">
      <RouterLink :to="sesion.autenticado ? { name: 'contactos' } : { name: 'login' }" class="marca">
        <span class="marca__icono" aria-hidden="true">✆</span> Agenda
      </RouterLink>

      <button
        v-if="sesion.autenticado"
        type="button"
        class="barra__menu"
        :aria-expanded="menuAbierto"
        aria-label="Menú"
        @click="menuAbierto = !menuAbierto"
      >
        ☰
      </button>

      <nav class="barra__enlaces" :class="{ 'barra__enlaces--abierto': menuAbierto }" @click="menuAbierto = false">
        <template v-if="sesion.autenticado">
          <RouterLink :to="{ name: 'contactos' }">Contactos</RouterLink>
          <RouterLink :to="{ name: 'contacto-nuevo' }">Nuevo contacto</RouterLink>
          <RouterLink :to="{ name: 'perfil' }" class="barra__usuario">
            <FotoPerfil :foto="sesion.usuario?.foto" :nombre="sesion.usuario?.nombre_de_usuario" :tamano="28" />
            {{ sesion.usuario?.nombre_de_usuario }}
          </RouterLink>
          <button type="button" class="boton boton--texto" :disabled="saliendo" @click.stop="salir">
            Cerrar sesión
          </button>
        </template>
        <template v-else>
          <RouterLink :to="{ name: 'login' }">Iniciar sesión</RouterLink>
          <RouterLink :to="{ name: 'registro' }">Registrarse</RouterLink>
        </template>
      </nav>
    </div>
  </header>
</template>
