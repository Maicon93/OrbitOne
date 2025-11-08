<template>
  <v-container fluid class="report-page">
    <v-card class="report-card" elevation="2">
      <v-card-title class="text-subtitle-1 font-weight-bold">
        Relatório de produtos
      </v-card-title>

      <v-card-text>
        <v-form @submit.prevent="loadReport">
          <v-row dense>
            <v-col cols="12" sm="6">
              <v-text-field
                v-model="filters.product"
                label="Produto"
                variant="outlined"
                density="compact"
                clearable
              />
            </v-col>
            <v-col cols="12" sm="3">
              <v-text-field
                v-model="filters.dateStart"
                label="Data inicial"
                variant="outlined"
                density="compact"
                type="date"
              />
            </v-col>
            <v-col cols="12" sm="3">
              <v-text-field
                v-model="filters.dateEnd"
                label="Data final"
                variant="outlined"
                density="compact"
                type="date"
              />
            </v-col>
          </v-row>
          <v-btn
            color="primary"
            variant="tonal"
            prepend-icon="mdi-filter"
            :loading="loading"
            @click="loadReport"
          >
            Filtrar
          </v-btn>
        </v-form>
      </v-card-text>

      <v-data-table
        class="report-table"
        :headers="tableHeaders"
        :items="products"
        :loading="loading"
        :items-per-page="10"
        no-data-text="Nenhum produto encontrado."
      >
        <template #item.salePrice="{ item }">
          {{ formatCurrency(item.salePrice) }}
        </template>
        <template #item.averageCost="{ item }">
          {{ formatCurrency(item.averageCost) }}
        </template>
        <template #item.totalRevenue="{ item }">
          {{ formatCurrency(item.totalRevenue) }}
        </template>
        <template #item.totalCost="{ item }">
          {{ formatCurrency(item.totalCost) }}
        </template>
        <template #item.totalProfit="{ item }">
          <v-chip
            :color="item.totalProfit >= 0 ? 'success' : 'error'"
            variant="tonal"
            density="comfortable"
          >
            {{ formatCurrency(item.totalProfit) }}
          </v-chip>
        </template>
        <template #item.profitMargin="{ item }">
          <v-chip
            :color="getProfitMarginColor(item.profitMargin)"
            variant="tonal"
            density="comfortable"
          >
            {{ formatPercent(item.profitMargin) }}
          </v-chip>
        </template>
      </v-data-table>
    </v-card>
  </v-container>
</template>

<script>
import { fetchProductReport } from '@/services/productService'

export default {
  name: 'ProductReport',

  data() {
    return {
      products: [],
      loading: false,
      filters: {
        product: '',
        dateStart: '',
        dateEnd: '',
      },
    }
  },

  computed: {
    tableHeaders() {
      return [
        { title: 'ID', key: 'id', sortable: true, width: 60 },
        { title: 'Produto', key: 'name', sortable: true },
        { title: 'Preço Venda', key: 'salePrice', sortable: true, width: 120 },
        { title: 'Custo Médio', key: 'averageCost', sortable: true, width: 120 },
        { title: 'Estoque', key: 'stockQuantity', sortable: true, width: 100 },
        { title: 'Qtd. Vendida', key: 'quantitySold', sortable: true, width: 120 },
        { title: 'Receita Total', key: 'totalRevenue', sortable: true, width: 140 },
        { title: 'Custo Total', key: 'totalCost', sortable: true, width: 140 },
        { title: 'Lucro Total', key: 'totalProfit', sortable: true, width: 140 },
        { title: 'Margem', key: 'profitMargin', sortable: true, width: 100 },
      ]
    },
  },

  methods: {
    formatCurrency(value) {
      return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL',
      }).format(Number(value) || 0)
    },

    formatPercent(value) {
      return new Intl.NumberFormat('pt-BR', {
        style: 'percent',
        minimumFractionDigits: 1,
        maximumFractionDigits: 1,
      }).format(Number(value) || 0)
    },

    getProfitMarginColor(margin) {
      if (margin >= 0.3) return 'success'
      if (margin >= 0.15) return 'warning'
      return 'error'
    },

    async loadReport() {
      this.loading = true
      try {
        const data = await fetchProductReport({
          product: this.filters.product,
          dateStart: this.filters.dateStart,
          dateEnd: this.filters.dateEnd,
        })
        this.products = data.map((product) => ({
          ...product,
          profitMargin:
            product.totalRevenue > 0 ? product.totalProfit / product.totalRevenue : 0,
        }))
      } finally {
        this.loading = false
      }
    },
  },

  mounted() {
    this.loadReport()
  },
}
</script>

<style scoped>
.report-page {
  padding: 24px;
}

.report-card {
  border-radius: 8px;
  overflow: hidden;
}

.report-table {
  font-size: 0.875rem;
}
</style>
