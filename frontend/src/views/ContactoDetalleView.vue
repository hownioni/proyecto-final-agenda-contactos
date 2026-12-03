<script setup>
import { onMounted, ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import DialogoConfirmacion from '@/components/DialogoConfirmacion.vue'
import FotoPerfil from '@/components/FotoPerfil.vue'
import { eliminarContacto, obtenerContacto } from '@/services/contactos'
import { useAvisosStore } from '@/stores/avisos'
import { nombreCompleto, normalizarContacto } from '@/utils/texto'

const props = defineProps({ id: { type: String, required: true } })
const avisos = useAvisosStore()
const router = useRouter()

const contacto = ref(null)
const cargando = ref(true)
const errorCarga = ref('')
const dialogoAbierto = ref(false)
const eliminando = ref(false)

onMounted(async () => {
  const respuesta = await obtenerContacto(props.id)
  cargando.value = false
  if (!respuesta.success || !respuesta.data) {
    errorCarga.value = respuesta.message || 'No se encontró el contacto.'
    return
  }
  contacto.value = normalizarContacto(respuesta.data)
})

async function confirmarEliminar() {
  eliminando.value = true
  const respuesta = await eliminarContacto(props.id)
  eliminando.value = false
  dialogoAbierto.value = false
  if (!respuesta.success) {
    avisos.error(respuesta.message)
    return
  }
  avisos.exito(respuesta.message || 'Contacto eliminado correctamente')
  router.push({ name: 'contactos' })
}
</script>

<template>
  <section>
    <RouterLink :to="{ name: 'contactos' }" class="volver">← Volver a contactos</RouterLink>

    <p v-if="cargando" class="estado">Cargando contacto…</p>
    <div v-else-if="errorCarga" class="estado estado--error"><p>{{ errorCarga }}</p></div>

    <article v-else class="tarjeta detalle">
      <div class="detalle__cabecera">
        <FotoPerfil :foto="contacto.foto" :nombre="nombreCompleto(contacto)" :tamano="120" />
        <h1>{{ nombreCompleto(contacto) }}</h1>
      </div>

      <dl class="detalle__datos">
        <div>
          <dt>Teléfono</dt>
          <dd><a :href="`tel:${contacto.telefono.replace(/[^0-9+]/g, '')}`">{{ contacto.telefono }}</a></dd>
        </div>
        <div>
          <dt>Correo electrónico</dt>
          <dd><a v-if="contacto.email" :href="`mailto:${contacto.email}`">{{ contacto.email }}</a><span v-else class="tenue">Sin correo</span></dd>
        </div>
        <div>
          <dt>Dirección</dt>
          <dd>{{ contacto.direccion || '—' }}</dd>
        </div>
        <div class="detalle__notas">
          <dt>Notas</dt>
          <dd>{{ contacto.notas || '—' }}</dd>
        </div>
      </dl>

      <div class="tarjeta__acciones">
        <RouterLink :to="{ name: 'contacto-editar', params: { id } }" class="boton boton--primario">Editar</RouterLink>
        <button type="button" class="boton boton--peligro-suave" @click="dialogoAbierto = true">Eliminar</button>
      </div>
    </article>

    <DialogoConfirmacion
      v-model:abierto="dialogoAbierto"
      titulo="¿Eliminar contacto?"
      :mensaje="contacto ? `Se eliminará a ${nombreCompleto(contacto)} de forma permanente.` : ''"
      :procesando="eliminando"
      @confirmar="confirmarEliminar"
    />
  </section>
</template>
