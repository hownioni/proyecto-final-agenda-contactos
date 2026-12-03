<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import CampoFoto from '@/components/CampoFoto.vue'
import { actualizarContacto, crearContacto, obtenerContacto } from '@/services/contactos'
import { useAvisosStore } from '@/stores/avisos'
import { nombreCompleto, normalizarContacto } from '@/utils/texto'
import { validarContacto } from '@/utils/validacion'

// Sirve para crear (sin id) y para editar (con id).
const props = defineProps({ id: { type: String, default: '' } })
const avisos = useAvisosStore()
const router = useRouter()
const editando = computed(() => props.id !== '')

const formulario = reactive({ nombre: '', apellido: '', telefono: '', email: '', direccion: '', notas: '' })
const foto = ref(null)
const fotoActual = ref('')
const errores = ref({})
const cargando = ref(editando.value)
const errorCarga = ref('')
const enviando = ref(false)

onMounted(async () => {
  if (!editando.value) return
  const respuesta = await obtenerContacto(props.id)
  cargando.value = false
  if (!respuesta.success || !respuesta.data) {
    errorCarga.value = respuesta.message || 'No se encontró el contacto.'
    return
  }
  const contacto = normalizarContacto(respuesta.data)
  Object.keys(formulario).forEach((campo) => (formulario[campo] = contacto[campo]))
  fotoActual.value = contacto.foto
})

async function enviar() {
  errores.value = validarContacto(formulario, { fotoObligatoria: !editando.value, foto: foto.value })
  if (Object.keys(errores.value).length) {
    avisos.error('Revisa los campos marcados.')
    return
  }

  const datos = new FormData()
  if (editando.value) datos.append('id', props.id)
  Object.entries(formulario).forEach(([campo, valor]) => datos.append(campo, valor.trim()))
  if (foto.value) datos.append('foto', foto.value)

  enviando.value = true
  const respuesta = editando.value ? await actualizarContacto(datos) : await crearContacto(datos)
  enviando.value = false

  if (!respuesta.success) {
    avisos.error(respuesta.message)
    return
  }
  avisos.exito(respuesta.message || 'Contacto guardado correctamente')
  router.push(editando.value ? { name: 'contacto-detalle', params: { id: props.id } } : { name: 'contactos' })
}

const campos = [
  { clave: 'nombre', etiqueta: 'Nombre', tipo: 'text', obligatorio: true, max: 100, autocompletar: 'given-name' },
  { clave: 'apellido', etiqueta: 'Apellido', tipo: 'text', max: 100, autocompletar: 'family-name' },
  { clave: 'telefono', etiqueta: 'Teléfono', tipo: 'tel', obligatorio: true, max: 20, autocompletar: 'tel' },
  { clave: 'email', etiqueta: 'Correo electrónico', tipo: 'email', max: 120, autocompletar: 'email' },
  { clave: 'direccion', etiqueta: 'Dirección', tipo: 'text', max: 255, autocompletar: 'street-address', ancho: true },
]
</script>

<template>
  <section>
    <RouterLink :to="editando ? { name: 'contacto-detalle', params: { id } } : { name: 'contactos' }" class="volver">
      ← {{ editando ? 'Volver al contacto' : 'Volver a contactos' }}
    </RouterLink>

    <p v-if="cargando" class="estado">Cargando contacto…</p>
    <div v-else-if="errorCarga" class="estado estado--error"><p>{{ errorCarga }}</p></div>

    <form v-else class="tarjeta formulario" novalidate @submit.prevent="enviar">
      <h1>{{ editando ? 'Editar contacto' : 'Nuevo contacto' }}</h1>
      <p class="subtitulo">Los campos con <span class="obligatorio">*</span> son obligatorios.</p>

      <CampoFoto
        v-model="foto"
        :foto-actual="fotoActual"
        :nombre="nombreCompleto(formulario)"
        :obligatorio="!editando"
        :error="errores.foto"
        :etiqueta="editando ? 'Foto (si no eliges otra se conserva la actual)' : 'Foto'"
      />

      <div class="formulario__rejilla">
        <div v-for="campo in campos" :key="campo.clave" class="campo" :class="{ 'campo--ancho': campo.ancho }">
          <label class="campo__etiqueta" :for="campo.clave">
            {{ campo.etiqueta }} <span v-if="campo.obligatorio" class="obligatorio">*</span>
          </label>
          <input
            :id="campo.clave"
            v-model="formulario[campo.clave]"
            :type="campo.tipo"
            :maxlength="campo.max"
            :autocomplete="campo.autocompletar"
            :class="{ invalido: errores[campo.clave] }"
          />
          <small v-if="errores[campo.clave]" class="campo__error">{{ errores[campo.clave] }}</small>
        </div>
        <div class="campo campo--ancho">
          <label class="campo__etiqueta" for="notas">Notas</label>
          <textarea id="notas" v-model="formulario.notas" rows="4" maxlength="5000" :class="{ invalido: errores.notas }"></textarea>
          <small v-if="errores.notas" class="campo__error">{{ errores.notas }}</small>
        </div>
      </div>

      <div class="tarjeta__acciones">
        <button type="submit" class="boton boton--primario" :disabled="enviando">
          {{ enviando ? 'Guardando…' : editando ? 'Guardar cambios' : 'Crear contacto' }}
        </button>
        <RouterLink :to="editando ? { name: 'contacto-detalle', params: { id } } : { name: 'contactos' }" class="boton boton--secundario">
          Cancelar
        </RouterLink>
      </div>
    </form>
  </section>
</template>
