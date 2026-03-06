import { createRouter, createWebHistory } from 'vue-router'
import ProdutosView from '@/views/ProdutosView.vue'
import ComprasView from '@/views/ComprasView.vue'
import VendasView from '@/views/VendasView.vue'
import RelatoriosView from '@/views/RelatoriosView.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      redirect: '/produtos'
    },
    {
      path: '/produtos',
      name: 'produtos',
      component: ProdutosView
    },
    {
      path: '/compras',
      name: 'compras',
      component: ComprasView
    },
    {
      path: '/vendas',
      name: 'vendas',
      component: VendasView
    },
    {
      path: '/relatorios',
      name: 'relatorios',
      component: RelatoriosView
    }
  ],
})

export default router
