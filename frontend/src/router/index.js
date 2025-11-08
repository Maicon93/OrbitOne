import { createRouter, createWebHistory } from 'vue-router'

const routes = [
  {
    path: '/',
    redirect: '/products',
  },
  {
    path: '/products',
    name: 'products',
    component: import('@/views/ProductDashboard.vue'),
    meta: { title: 'Produtos' },
  },
  {
    path: '/compras',
    name: 'purchases',
    component: import('@/views/PurchaseDashboard.vue'),
    meta: { title: 'Compras' },
  },
  {
    path: '/customers',
    name: 'customers',
    component: import('@/views/CustomerDashboard.vue'),
    meta: { title: 'Clientes' },
  },
  {
    path: '/suppliers',
    name: 'suppliers',
    component: import('@/views/SupplierDashboard.vue'),
    meta: { title: 'Fornecedores' },
  },
  {
    path: '/vendas',
    name: 'sales',
    component: import('@/views/SaleDashboard.vue'),
    meta: { title: 'Vendas' },
  },
  {
    path: '/relatorios',
    redirect: '/relatorios/compras',
  },
  {
    path: '/relatorios/compras',
    name: 'report-purchases',
    component: import('@/views/PurchaseReport.vue'),
    meta: { title: 'Relatórios • Compras' },
  },
  {
    path: '/relatorios/vendas',
    name: 'report-sales',
    component: import('@/views/SaleReport.vue'),
    meta: { title: 'Relatórios • Vendas' },
  },
  {
    path: '/relatorios/produtos',
    name: 'report-products',
    component: import('@/views/ProductReport.vue'),
    meta: { title: 'Relatórios • Produtos' },
  },
]

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
})

router.afterEach((to) => {
  if (to.meta?.title) {
    document.title = `OrbitOne • ${to.meta.title}`
  }
})

export default router
