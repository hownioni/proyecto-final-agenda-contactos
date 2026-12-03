import { createRouter, createWebHashHistory } from 'vue-router'
import { useSesionStore } from '@/stores/sesion'

// Historial con hash: GitHub Pages no reescribe rutas de una SPA a index.html.
const router = createRouter({
  history: createWebHashHistory(),
  routes: [
    // Las vistas se agregan aquí. Las protegidas llevan meta: { requiereAuth: true }
    // y las de invitado (login, registro) meta: { soloInvitado: true }.
  ],
})

router.beforeEach((destino) => {
  const sesion = useSesionStore()
  if (destino.meta.requiereAuth && !sesion.autenticado) return { name: 'login' }
  if (destino.meta.soloInvitado && sesion.autenticado) return { name: 'contactos' }
})

export default router
