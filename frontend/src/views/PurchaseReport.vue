<template>
  <v-container fluid class="report-page">
    <v-card class="report-card" elevation="2">
      <v-card-title class="text-subtitle-1 font-weight-bold">
        Relatório de compras
      </v-card-title>

      <v-card-text>
        <v-form @submit.prevent="loadPurchases">
          <v-row dense>
            <v-col cols="12" sm="6">
              <v-autocomplete
                v-model="selectedSupplierId"
                :items="suppliers"
                item-title="name"
                item-value="id"
                label="Fornecedor"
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
            @click="loadPurchases"
          >
            Filtrar
          </v-btn>
        </v-form>
      </v-card-text>

      <v-data-table
        class="report-table"
        :headers="tableHeaders"
        :items="purchases"
        :loading="loading"
        :items-per-page="5"
        no-data-text="Nenhuma compra encontrada."
      >
        <template #item.totalAmount="{ item }">
          {{ formatCurrency(item.totalAmount) }}
        </template>
        <template #item.createdAt="{ item }">
          {{ formatDate(item.createdAt) }}
        </template>
        <template #item.items="{ item }">
          <v-list density="compact">
            <v-list-item v-for="product in item.items" :key="product.id">
              <v-list-item-title class="text-body-2 font-weight-medium">
                {{ product.product || 'Produto removido' }}
              </v-list-item-title>
              <v-list-item-subtitle class="text-caption">
                {{ product.quantity }} un •
                {{ formatCurrency(product.unitCost) }}
              </v-list-item-subtitle>
            </v-list-item>
          </v-list>
        </template>
      </v-data-table>
    </v-card>
  </v-container>
</template>

<script>
import { fetchPurchases } from '@/services/purchaseService'
import { fetchSuppliers } from '@/services/supplierService'

export default {
  name: 'PurchaseReport',

  data() {
    return {
      purchases: [],
      loading: false,
      filters: {
        supplier: '',
        dateStart: '',
        dateEnd: '',
      },
      suppliers: [],
      selectedSupplierId: null,
    }
  },

  computed: {
    tableHeaders() {
      return [
        { title: 'ID', key: 'id', sortable: false, width: 60 },
        { title: 'Fornecedor', key: 'supplier', sortable: false },
        { title: 'Data', key: 'createdAt', sortable: false, width: 160 },
        { title: 'Total', key: 'totalAmount', sortable: false, width: 120 },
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

    async loadSuppliers() {
      this.suppliers = await fetchSuppliers()
    },

    async loadPurchases() {
      this.loading = true
      try {
        this.purchases = await fetchPurchases({
          supplier: this.filters.supplier,
          dateStart: this.filters.dateStart,
          dateEnd: this.filters.dateEnd,
        })
      } finally {
        this.loading = false
      }
    },
  },

  watch: {
    selectedSupplierId(value) {
      const supplier = this.suppliers.find((item) => item.id === value)
      this.filters.supplier = supplier?.name ?? ''
    },
  },

  mounted() {
    this.loadSuppliers()
    this.loadPurchases()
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
