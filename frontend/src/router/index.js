import { createRouter, createWebHashHistory } from 'vue-router'
import { useSesionStore } from '@/stores/sesion'

// Historial con hash: GitHub Pages no reescribe rutas de una SPA a index.html.
const router = createRouter({
  history: createWebHashHistory(),
  routes: [
    { path: '/', redirect: { name: 'contactos' } },
    {
      path: '/login',
      name: 'login',
      component: () => import('@/views/LoginView.vue'),
      meta: { soloInvitado: true, titulo: 'Iniciar sesión' },
    },
    {
      path: '/registro',
      name: 'registro',
      component: () => import('@/views/RegistroView.vue'),
      meta: { soloInvitado: true, titulo: 'Registro' },
    },
    {
      path: '/contactos',
      name: 'contactos',
      component: () => import('@/views/ContactosView.vue'),
      meta: { requiereAuth: true, titulo: 'Contactos' },
    },
    {
      path: '/contactos/nuevo',
      name: 'contacto-nuevo',
      component: () => import('@/views/ContactoFormularioView.vue'),
      meta: { requiereAuth: true, titulo: 'Nuevo contacto' },
    },
    {
      path: '/contactos/:id(\\d+)',
      name: 'contacto-detalle',
      component: () => import('@/views/ContactoDetalleView.vue'),
      props: true,
      meta: { requiereAuth: true, titulo: 'Detalle del contacto' },
    },
    {
      path: '/contactos/:id(\\d+)/editar',
      name: 'contacto-editar',
      component: () => import('@/views/ContactoFormularioView.vue'),
      props: true,
      meta: { requiereAuth: true, titulo: 'Editar contacto' },
    },
    {
      path: '/perfil',
      name: 'perfil',
      component: () => import('@/views/PerfilView.vue'),
      meta: { requiereAuth: true, titulo: 'Mi perfil' },
    },
    { path: '/:pathMatch(.*)*', redirect: { name: 'contactos' } },
  ],
  scrollBehavior: () => ({ top: 0 }),
})

router.beforeEach((destino) => {
  const sesion = useSesionStore()
  if (destino.meta.requiereAuth && !sesion.autenticado) {
    return { name: 'login', query: destino.fullPath !== '/contactos' ? { redirect: destino.fullPath } : {} }
  }
  if (destino.meta.soloInvitado && sesion.autenticado) return { name: 'contactos' }
})

router.afterEach((destino) => {
  document.title = destino.meta.titulo ? `${destino.meta.titulo} · Agenda de Contactos` : 'Agenda de Contactos'
})

export default router
