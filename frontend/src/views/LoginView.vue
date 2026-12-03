<script setup>
import { reactive, ref } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import { iniciarSesion } from '@/services/auth'
import { useAvisosStore } from '@/stores/avisos'
import { useSesionStore } from '@/stores/sesion'
import { normalizarUsuario } from '@/utils/texto'

const sesion = useSesionStore()
const avisos = useAvisosStore()
const router = useRouter()
const route = useRoute()

const formulario = reactive({ nombre: '', clave: '' })
const errores = ref({})
const enviando = ref(false)

async function enviar() {
  errores.value = {}
  if (!formulario.nombre.trim()) errores.value.nombre = 'Escribe tu nombre de usuario.'
  if (!formulario.clave) errores.value.clave = 'Escribe tu contraseña.'
  if (Object.keys(errores.value).length) return

  enviando.value = true
  const respuesta = await iniciarSesion(formulario.nombre.trim(), formulario.clave)
  enviando.value = false

  if (!respuesta.success || !respuesta.token) {
    avisos.error(respuesta.message || 'No se pudo iniciar sesión.')
    return
  }
  sesion.iniciar(respuesta.token, normalizarUsuario(respuesta.usuario))
  avisos.exito(respuesta.message || 'Inicio de sesión exitoso')
  const destino = typeof route.query.redirect === 'string' ? route.query.redirect : null
  router.push(destino || { name: 'contactos' })
}
</script>

<template>
  <section class="tarjeta tarjeta--estrecha">
    <h1>Iniciar sesión</h1>
    <p class="subtitulo">Entra para ver y administrar tus contactos.</p>

    <form novalidate @submit.prevent="enviar">
      <div class="campo">
        <label class="campo__etiqueta" for="usuario">Nombre de usuario</label>
        <input id="usuario" v-model="formulario.nombre" type="text" autocomplete="username" :class="{ invalido: errores.nombre }" />
        <small v-if="errores.nombre" class="campo__error">{{ errores.nombre }}</small>
      </div>
      <div class="campo">
        <label class="campo__etiqueta" for="clave">Contraseña</label>
        <input id="clave" v-model="formulario.clave" type="password" autocomplete="current-password" :class="{ invalido: errores.clave }" />
        <small v-if="errores.clave" class="campo__error">{{ errores.clave }}</small>
      </div>
      <button type="submit" class="boton boton--primario boton--ancho" :disabled="enviando">
        {{ enviando ? 'Entrando…' : 'Entrar' }}
      </button>
    </form>

    <p class="pie-formulario">¿No tienes cuenta? <RouterLink :to="{ name: 'registro' }">Regístrate</RouterLink></p>
  </section>
</template>
