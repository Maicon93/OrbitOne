<template>
  <v-container fluid class="report-page">
    <v-card class="report-card" elevation="2">
      <v-card-title class="text-subtitle-1 font-weight-bold">
        Relatório de vendas
      </v-card-title>

      <v-card-text>
        <v-form @submit.prevent="loadSales">
          <v-row dense>
            <v-col cols="12" sm="6">
              <v-text-field
                v-model="filters.customer"
                label="Cliente"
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
            @click="loadSales"
          >
            Filtrar
          </v-btn>
        </v-form>
      </v-card-text>

      <v-data-table
        class="report-table"
        :headers="tableHeaders"
        :items="sales"
        :loading="loading"
        :items-per-page="5"
        no-data-text="Nenhuma venda encontrada."
      >
        <template #item.totalAmount="{ item }">
          {{ formatCurrency(item.totalAmount) }}
        </template>
        <template #item.createdAt="{ item }">
          {{ formatDate(item.createdAt) }}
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
        <template #item.items="{ item }">
          <v-list density="compact">
            <v-list-item v-for="product in item.items" :key="product.id">
              <v-list-item-title class="text-body-2 font-weight-medium">
                {{ product.product || 'Produto removido' }}
              </v-list-item-title>
              <v-list-item-subtitle class="text-caption">
                {{ product.quantity }} un •
                {{ formatCurrency(product.unitPrice) }}
              </v-list-item-subtitle>
            </v-list-item>
          </v-list>
        </template>
      </v-data-table>
    </v-card>
  </v-container>
</template>

<script>
import { fetchSales } from '@/services/saleService'

export default {
  name: 'SaleReport',

  data() {
    return {
      sales: [],
      loading: false,
      filters: {
        customer: '',
        dateStart: '',
        dateEnd: '',
      },
    }
  },

  computed: {
    tableHeaders() {
      return [
        { title: 'ID', key: 'id', sortable: false, width: 60 },
        { title: 'Cliente', key: 'customer', sortable: false },
        { title: 'Data', key: 'createdAt', sortable: false, width: 160 },
        { title: 'Receita', key: 'totalAmount', sortable: false, width: 120 },
        { title: 'Custo', key: 'totalCost', sortable: false, width: 120 },
        { title: 'Lucro', key: 'totalProfit', sortable: false, width: 120 },
        { title: 'Itens', key: 'items', sortable: false },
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

    formatDate(value) {
      if (!value) {
        return '—'
      }

      return new Intl.DateTimeFormat('pt-BR', {
        dateStyle: 'short',
        timeStyle: 'short',
      }).format(new Date(value))
    },

    async loadSales() {
      this.loading = true
      try {
        this.sales = await fetchSales({
          customer: this.filters.customer,
          dateStart: this.filters.dateStart,
          dateEnd: this.filters.dateEnd,
        })
      } finally {
        this.loading = false
      }
    },
  },

  mounted() {
    this.loadSales()
  },
}
</script>

<style scoped>
.report-page {
  padding: 0;
}

.report-card {
  border-radius: 2px;
}

.report-table {
  border-top-left-radius: 0;
  border-top-right-radius: 0;
}
</style>
