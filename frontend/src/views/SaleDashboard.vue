<template>
  <v-container fluid class="sale-dashboard">
    <v-card class="sale-table" elevation="2">
      <v-card-title class="d-flex align-center justify-space-between">
        <div>
          <div class="text-subtitle-1 font-weight-bold">Histórico de vendas</div>
          <div class="text-caption text-medium-emphasis">
            Totais com lucro calculado
          </div>
        </div>
        <div class="d-flex align-center" style="gap: 8px">
          <v-btn color="primary" prepend-icon="mdi-plus" @click="openCreateModal">
            registrar venda
          </v-btn>
          <v-btn icon="mdi-refresh" variant="text" @click="loadSales" :loading="loading" />
        </div>
      </v-card-title>

      <v-data-table
        :headers="tableHeaders"
        :items="sales"
        :loading="loading"
        :items-per-page="5"
        no-data-text="Nenhuma venda encontrada."
        class="sale-table__grid"
      >
        <template #item.totalAmount="{ item }">
          {{ formatCurrency(item.totalAmount) }}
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
            <v-list-item
              v-for="product in item.items"
              :key="product.id"
            >
              <template #prepend>
                <v-avatar color="primary" size="28">
                  <span class="text-caption font-weight-bold">
                    {{ product.quantity }}
                  </span>
                </v-avatar>
              </template>
              <v-list-item-title class="text-body-2 font-weight-medium" style="white-space: normal; overflow: visible;">
                {{ product.product || 'Produto removido' }}
              </v-list-item-title>
              <v-list-item-subtitle class="text-caption">
                {{ formatCurrency(product.unitPrice) }} •
                Lucro {{ formatCurrency(product.profit) }}
              </v-list-item-subtitle>
            </v-list-item>
          </v-list>
        </template>
        <template #item.actions="{ item }">
          <div class="sale-table__actions">
            <v-btn icon="mdi-pencil" variant="text" color="primary" @click="openEditModal(item)" />
            <v-btn
              icon="mdi-delete"
              variant="text"
              color="error"
              :loading="deletingId === item.id"
              @click="handleDelete(item)"
            />
          </div>
        </template>
      </v-data-table>
    </v-card>

    <sale-modal
      ref="saleModal"
      :model-value="dialogVisible"
      :products="productOptions"
      :customers="customerOptions"
      :submitting="saving"
      :sale="editingSale"
      @update:model-value="handleDialogToggle"
      @save="handleSave"
    />
  </v-container>
</template>

<script>
import SaleModal from '@/components/sales/SaleModal.vue'
import { fetchProducts } from '@/services/productService'
import { fetchSales, createSale, deleteSale, updateSale } from '@/services/saleService'
import { fetchCustomers } from '@/services/customerService'

export default {
  name: 'SaleDashboard',

  components: {
    SaleModal,
  },

  inject: ['$confirm'],

  data() {
    return {
      productOptions: [],
      customerOptions: [],
      sales: [],
      loading: false,
      saving: false,
      dialogVisible: false,
      editingSale: null,
      deletingId: null,
    }
  },

  computed: {
    tableHeaders() {
      return [
        { title: 'ID', key: 'id', sortable: false, width: 60 },
        { title: 'Cliente', key: 'customer', sortable: false },
        { title: 'Receita', key: 'totalAmount', sortable: false, width: 120 },
        { title: 'Custo', key: 'totalCost', sortable: false, width: 120 },
        { title: 'Lucro', key: 'totalProfit', sortable: false, width: 120 },
        { title: 'Itens', key: 'items', sortable: false },
        { title: 'Ações', key: 'actions', sortable: false, width: 100 },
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

    async loadProducts() {
      this.productOptions = await fetchProducts()
    },

    async loadCustomers() {
      this.customerOptions = await fetchCustomers()
    },

    async loadSales() {
      this.loading = true
      try {
        this.sales = await fetchSales()
      } finally {
        this.loading = false
      }
    },

    openCreateModal() {
      this.editingSale = null
      this.dialogVisible = true
    },

    openEditModal(sale) {
      this.editingSale = JSON.parse(JSON.stringify(sale))
      this.dialogVisible = true
    },

    handleDialogToggle(value) {
      this.dialogVisible = value
      if (!value) {
        this.editingSale = null
        this.$refs.saleModal?.resetForm()
      }
    },

    async handleSave(payload) {
      this.saving = true
      try {
        if (this.editingSale) {
          await updateSale(this.editingSale.id, payload)
        } else {
          await createSale(payload)
        }
        this.handleDialogToggle(false)
        await this.loadSales()
        await this.loadProducts()
      } finally {
        this.saving = false
      }
    },

    async handleDelete(sale) {
      const confirmFn =
        this.$confirm ?? ((message) => Promise.resolve(window.confirm(message)))
      const confirmed = await confirmFn(`Deseja remover a venda #${sale.id}?`)
      if (!confirmed) {
        return
      }

      this.deletingId = sale.id
      try {
        await deleteSale(sale.id)
        await this.loadSales()
        await this.loadProducts()
      } finally {
        this.deletingId = null
      }
    },
  },

  mounted() {
    this.loadProducts()
    this.loadCustomers()
    this.loadSales()
  },
}
</script>

<style scoped>
.sale-dashboard {
  padding: 0;
}

.sale-table {
  border-radius: 2px;
  height: 100%;
  display: flex;
  flex-direction: column;
}

.sale-table__grid {
  flex: 1;
}

.sale-table__actions {
  display: flex;
  gap: 4px;
}
</style>
