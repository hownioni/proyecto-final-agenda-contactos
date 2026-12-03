<script setup>
import { reactive, ref } from 'vue'
import { RouterLink, useRouter } from 'vue-router'
import CampoFoto from '@/components/CampoFoto.vue'
import { iniciarSesion, registrar } from '@/services/auth'
import { useAvisosStore } from '@/stores/avisos'
import { useSesionStore } from '@/stores/sesion'
import { normalizarUsuario } from '@/utils/texto'
import { validarImagen, validarUsuario } from '@/utils/validacion'

const sesion = useSesionStore()
const avisos = useAvisosStore()
const router = useRouter()

const formulario = reactive({ nombre: '', clave: '', confirmacion: '' })
const foto = ref(null)
const errores = ref({})
const enviando = ref(false)

async function enviar() {
  errores.value = validarUsuario(formulario)
  const errorFoto = validarImagen(foto.value)
  if (errorFoto) errores.value.foto = errorFoto
  if (Object.keys(errores.value).length) return

  const datos = new FormData()
  datos.append('nombre_de_usuario', formulario.nombre.trim())
  datos.append('password', formulario.clave)
  if (foto.value) datos.append('foto', foto.value)

  enviando.value = true
  const respuesta = await registrar(datos)
  if (!respuesta.success) {
    enviando.value = false
    avisos.error(respuesta.message)
    return
  }
  avisos.exito(respuesta.message || 'Usuario registrado correctamente')

  // Se inicia sesión con los mismos datos; si falla, se va al login.
  const sesionNueva = await iniciarSesion(formulario.nombre.trim(), formulario.clave)
  enviando.value = false
  if (sesionNueva.success && sesionNueva.token) {
    sesion.iniciar(sesionNueva.token, normalizarUsuario(sesionNueva.usuario))
    router.push({ name: 'contactos' })
  } else {
    router.push({ name: 'login' })
  }
}
</script>

<template>
  <section class="tarjeta tarjeta--estrecha">
    <h1>Crear cuenta</h1>
    <p class="subtitulo">Regístrate para empezar tu agenda.</p>

    <form novalidate @submit.prevent="enviar">
      <div class="campo">
        <label class="campo__etiqueta" for="usuario">Nombre de usuario <span class="obligatorio">*</span></label>
        <input id="usuario" v-model="formulario.nombre" type="text" maxlength="50" autocomplete="username" :class="{ invalido: errores.nombre }" />
        <small v-if="errores.nombre" class="campo__error">{{ errores.nombre }}</small>
      </div>
      <div class="campo">
        <label class="campo__etiqueta" for="clave">Contraseña <span class="obligatorio">*</span></label>
        <input id="clave" v-model="formulario.clave" type="password" autocomplete="new-password" :class="{ invalido: errores.clave }" />
        <small v-if="errores.clave" class="campo__error">{{ errores.clave }}</small>
        <small v-else class="ayuda">Mínimo 6 caracteres.</small>
      </div>
      <div class="campo">
        <label class="campo__etiqueta" for="confirmacion">Confirmar contraseña <span class="obligatorio">*</span></label>
        <input id="confirmacion" v-model="formulario.confirmacion" type="password" autocomplete="new-password" :class="{ invalido: errores.confirmacion }" />
        <small v-if="errores.confirmacion" class="campo__error">{{ errores.confirmacion }}</small>
      </div>
      <CampoFoto v-model="foto" etiqueta="Foto de perfil (opcional)" :nombre="formulario.nombre" :error="errores.foto" />
      <button type="submit" class="boton boton--primario boton--ancho" :disabled="enviando">
        {{ enviando ? 'Registrando…' : 'Registrarme' }}
      </button>
    </form>

    <p class="pie-formulario">¿Ya tienes cuenta? <RouterLink :to="{ name: 'login' }">Inicia sesión</RouterLink></p>
  </section>
</template>
