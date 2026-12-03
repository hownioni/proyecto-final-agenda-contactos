<script setup>
import { onMounted, reactive, ref } from 'vue'
import CampoFoto from '@/components/CampoFoto.vue'
import FotoPerfil from '@/components/FotoPerfil.vue'
import { editarPerfil, obtenerPerfil } from '@/services/auth'
import { useAvisosStore } from '@/stores/avisos'
import { useSesionStore } from '@/stores/sesion'
import { normalizarUsuario } from '@/utils/texto'
import { validarImagen, validarUsuario } from '@/utils/validacion'

const sesion = useSesionStore()
const avisos = useAvisosStore()

const perfil = ref(null)
const fechaRegistro = ref('')
const cargando = ref(true)
const errorCarga = ref('')
const formulario = reactive({ nombre: '', clave: '', confirmacion: '' })
const foto = ref(null)
const errores = ref({})
const enviando = ref(false)

async function cargar() {
  const respuesta = await obtenerPerfil()
  cargando.value = false
  if (!respuesta.success || !respuesta.data) {
    errorCarga.value = respuesta.message || 'No se pudo cargar el perfil.'
    return
  }
  perfil.value = normalizarUsuario(respuesta.data)
  fechaRegistro.value = respuesta.data.fecha_registro || ''
  formulario.nombre = perfil.value.nombre_de_usuario
  sesion.actualizarUsuario(perfil.value)
}
onMounted(cargar)

function formatearFecha(texto) {
  const fecha = new Date(String(texto).replace(' ', 'T'))
  return Number.isNaN(fecha.getTime())
    ? texto
    : fecha.toLocaleDateString('es-MX', { year: 'numeric', month: 'long', day: 'numeric' })
}

async function enviar() {
  errores.value = validarUsuario(formulario, { claveOpcional: true })
  const errorFoto = validarImagen(foto.value)
  if (errorFoto) errores.value.foto = errorFoto
  if (Object.keys(errores.value).length) return

  const datos = new FormData()
  datos.append('nombre_de_usuario', formulario.nombre.trim())
  if (formulario.clave) datos.append('password', formulario.clave)
  if (foto.value) datos.append('foto', foto.value)

  enviando.value = true
  const respuesta = await editarPerfil(datos)
  enviando.value = false
  if (!respuesta.success) {
    avisos.error(respuesta.message)
    return
  }
  avisos.exito(respuesta.message || 'Perfil actualizado correctamente')
  formulario.clave = ''
  formulario.confirmacion = ''
  foto.value = null
  await cargar()
}
</script>

<template>
  <section>
    <p v-if="cargando" class="estado">Cargando perfil…</p>
    <div v-else-if="errorCarga" class="estado estado--error"><p>{{ errorCarga }}</p></div>

    <div v-else class="perfil">
      <aside class="tarjeta perfil__resumen">
        <FotoPerfil :foto="perfil.foto" :nombre="perfil.nombre_de_usuario" :tamano="128" />
        <h1>{{ perfil.nombre_de_usuario }}</h1>
        <p v-if="fechaRegistro" class="tenue">Miembro desde {{ formatearFecha(fechaRegistro) }}</p>
      </aside>

      <form class="tarjeta" novalidate @submit.prevent="enviar">
        <h2>Editar perfil</h2>
        <div class="campo">
          <label class="campo__etiqueta" for="usuario">Nombre de usuario <span class="obligatorio">*</span></label>
          <input id="usuario" v-model="formulario.nombre" type="text" maxlength="50" autocomplete="username" :class="{ invalido: errores.nombre }" />
          <small v-if="errores.nombre" class="campo__error">{{ errores.nombre }}</small>
        </div>
        <div class="campo">
          <label class="campo__etiqueta" for="clave">Nueva contraseña</label>
          <input id="clave" v-model="formulario.clave" type="password" autocomplete="new-password" :class="{ invalido: errores.clave }" />
          <small v-if="errores.clave" class="campo__error">{{ errores.clave }}</small>
          <small v-else class="ayuda">Déjala vacía para conservar la actual.</small>
        </div>
        <div v-if="formulario.clave" class="campo">
          <label class="campo__etiqueta" for="confirmacion">Confirmar nueva contraseña</label>
          <input id="confirmacion" v-model="formulario.confirmacion" type="password" autocomplete="new-password" :class="{ invalido: errores.confirmacion }" />
          <small v-if="errores.confirmacion" class="campo__error">{{ errores.confirmacion }}</small>
        </div>
        <CampoFoto v-model="foto" etiqueta="Foto de perfil" :foto-actual="perfil.foto" :nombre="formulario.nombre" :error="errores.foto" />
        <button type="submit" class="boton boton--primario" :disabled="enviando">
          {{ enviando ? 'Guardando…' : 'Guardar cambios' }}
        </button>
      </form>
    </div>
  </section>
</template>
