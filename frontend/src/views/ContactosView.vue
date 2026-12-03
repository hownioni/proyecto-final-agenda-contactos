<script setup>
import { computed, onMounted, ref } from 'vue'
import { RouterLink } from 'vue-router'
import DialogoConfirmacion from '@/components/DialogoConfirmacion.vue'
import FotoPerfil from '@/components/FotoPerfil.vue'
import { eliminarContacto, listarContactos } from '@/services/contactos'
import { useAvisosStore } from '@/stores/avisos'
import { nombreCompleto, normalizarContacto } from '@/utils/texto'

const avisos = useAvisosStore()
const contactos = ref([])
const cargando = ref(true)
const errorCarga = ref('')
const busqueda = ref('')

const porEliminar = ref(null)
const dialogoAbierto = ref(false)
const eliminando = ref(false)

async function cargar() {
  cargando.value = true
  errorCarga.value = ''
  const respuesta = await listarContactos()
  cargando.value = false
  if (!respuesta.success) {
    errorCarga.value = respuesta.message
    return
  }
  contactos.value = (Array.isArray(respuesta.data) ? respuesta.data : []).map(normalizarContacto)
}
onMounted(cargar)

const filtrados = computed(() => {
  const texto = busqueda.value.trim().toLowerCase()
  if (!texto) return contactos.value
  return contactos.value.filter((c) =>
    [c.nombre, c.apellido, c.telefono, c.email].some((campo) => campo.toLowerCase().includes(texto)),
  )
})

function pedirEliminar(contacto) {
  porEliminar.value = contacto
  dialogoAbierto.value = true
}

async function confirmarEliminar() {
  eliminando.value = true
  const respuesta = await eliminarContacto(porEliminar.value.id)
  eliminando.value = false
  dialogoAbierto.value = false
  if (!respuesta.success) {
    avisos.error(respuesta.message)
    return
  }
  avisos.exito(respuesta.message || 'Contacto eliminado correctamente')
  contactos.value = contactos.value.filter((c) => c.id !== porEliminar.value.id)
}
</script>

<template>
  <section>
    <div class="encabezado">
      <div>
        <h1>Mis contactos</h1>
        <p class="subtitulo" v-if="!cargando && !errorCarga">
          {{ contactos.length === 1 ? '1 contacto' : `${contactos.length} contactos` }}
        </p>
      </div>
      <RouterLink :to="{ name: 'contacto-nuevo' }" class="boton boton--primario">+ Nuevo contacto</RouterLink>
    </div>

    <input
      v-if="contactos.length"
      v-model="busqueda"
      type="search"
      class="buscador"
      placeholder="Buscar por nombre, teléfono o correo…"
      aria-label="Buscar contactos"
    />

    <p v-if="cargando" class="estado">Cargando contactos…</p>
    <div v-else-if="errorCarga" class="estado estado--error">
      <p>{{ errorCarga }}</p>
      <button type="button" class="boton boton--secundario" @click="cargar">Reintentar</button>
    </div>
    <div v-else-if="!contactos.length" class="estado">
      <p>Aún no tienes contactos.</p>
      <RouterLink :to="{ name: 'contacto-nuevo' }" class="boton boton--primario">Agregar el primero</RouterLink>
    </div>
    <p v-else-if="!filtrados.length" class="estado">Ningún contacto coincide con «{{ busqueda }}».</p>

    <ul v-else class="rejilla">
      <li v-for="contacto in filtrados" :key="contacto.id" class="tarjeta tarjeta--contacto">
        <RouterLink :to="{ name: 'contacto-detalle', params: { id: contacto.id } }" class="contacto-resumen">
          <FotoPerfil :foto="contacto.foto" :nombre="nombreCompleto(contacto)" :tamano="56" />
          <div class="contacto-resumen__texto">
            <strong>{{ nombreCompleto(contacto) }}</strong>
            <span>{{ contacto.telefono }}</span>
            <span v-if="contacto.email" class="tenue">{{ contacto.email }}</span>
          </div>
        </RouterLink>
        <div class="tarjeta__acciones">
          <RouterLink :to="{ name: 'contacto-editar', params: { id: contacto.id } }" class="boton boton--secundario boton--chico">Editar</RouterLink>
          <button type="button" class="boton boton--peligro-suave boton--chico" @click="pedirEliminar(contacto)">Eliminar</button>
        </div>
      </li>
    </ul>

    <DialogoConfirmacion
      v-model:abierto="dialogoAbierto"
      titulo="¿Eliminar contacto?"
      :mensaje="porEliminar ? `Se eliminará a ${nombreCompleto(porEliminar)} de forma permanente.` : ''"
      :procesando="eliminando"
      @confirmar="confirmarEliminar"
    />
  </section>
</template>
