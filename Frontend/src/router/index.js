import { createRouter, createWebHistory } from 'vue-router'

// importa sua página inicial
import MarketSearch from '../pages/MarketSearch.vue'
import MarketDetails from '../pages/MarketDetails.vue'

const routes = [
  {
    path: '/',               // rota raiz
    name: 'market-search',
    component: MarketSearch  // define como inicial
  },
  {
    path: '/market/:id',               // rota raiz
    name: 'market-details',
    component: MarketDetails  // define como inicial
  }
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes
})

export default router
