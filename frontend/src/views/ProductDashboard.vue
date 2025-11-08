<template>
  <v-container fluid class="product-dashboard">
    <v-card class="product-table" elevation="2">
      <v-card-title class="d-flex align-center justify-space-between">
        <div>
          <div class="text-subtitle-1 font-weight-bold">Produtos cadastrados</div>
          <div class="text-caption text-medium-emphasis">
            Estoque atualizado {{ formattedUpdatedAt }}
          </div>
        </div>
        <div class="d-flex align-center" style="gap: 8px">
          <v-btn color="primary" prepend-icon="mdi-plus" @click="openCreateModal">
            adicionar
          </v-btn>
          <v-btn icon="mdi-refresh" variant="text" @click="loadProducts" :loading="loading" />
        </div>
      </v-card-title>

      <v-data-table
        :headers="tableHeaders"
        :items="products"
        :loading="loading"
        class="product-table__grid"
        no-data-text="Nenhum produto encontrado."
      >
        <template #item.salePrice="{ item }">
          {{ formatCurrency(item.salePrice) }}
        </template>

        <template #item.averageCost="{ item }">
          {{ formatCurrency(item.averageCost) }}
        </template>

        <template #item.stockQuantity="{ item }">
          <v-chip color="primary" variant="tonal" density="comfortable">
            {{ item.stockQuantity }} un
          </v-chip>
        </template>

        <template #item.actions="{ item }">
          <div class="product-table__actions">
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

    <product-modal
      :model-value="dialogVisible"
      :product="editingProduct"
      :submitting="saving"
      @update:model-value="dialogVisible = $event"
      @save="handleSave"
    />
  </v-container>
</template>

<script>
import ProductModal from '@/components/products/ProductModal.vue'
import { fetchProducts, createProduct, updateProduct, deleteProduct } from '@/services/productService'

export default {
  name: 'ProductDashboard',
  inject: ['$confirm'],
  components: {
    ProductModal,
  },

  data() {
    return {
      products: [],
      loading: false,
      saving: false,
      deletingId: null,
      dialogVisible: false,
      editingProduct: null,
      lastUpdated: null,
    }
  },

  computed: {
    tableHeaders() {
      return [
        { title: 'ID', key: 'id', sortable: false },
        { title: 'Produto', key: 'name', sortable: false },
        { title: 'Custo médio', key: 'averageCost', sortable: false },
        { title: 'Preço', key: 'salePrice', sortable: false },
        { title: 'Estoque', key: 'stockQuantity', sortable: false },
        { title: 'Ações', key: 'actions', sortable: false, width: 80 },
      ]
    },
    formattedUpdatedAt() {
      if (!this.lastUpdated) {
        return 'agora mesmo'
      }

      return new Intl.DateTimeFormat('pt-BR', {
        dateStyle: 'short',
        timeStyle: 'short',
      }).format(this.lastUpdated)
    },
  },

  methods: {
    formatCurrency(value) {
      return new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL',
        minimumFractionDigits: 2,
      }).format(Number(value) || 0)
    },

    async loadProducts() {
      this.loading = true
      try {
        const data = await fetchProducts()
        this.products = data
        this.lastUpdated = new Date()
      } finally {
        this.loading = false
      }
    },

    openCreateModal() {
      this.editingProduct = null
      this.dialogVisible = true
    },

    openEditModal(product) {
      this.editingProduct = { ...product }
      this.dialogVisible = true
    },

    async handleSave(payload) {
      this.saving = true
      try {
        if (this.editingProduct) {
          await updateProduct(this.editingProduct.id, payload)
        } else {
          await createProduct(payload)
        }

        this.dialogVisible = false
        this.editingProduct = null
        await this.loadProducts()
      } finally {
        this.saving = false
      }
    },

    async handleDelete(product) {
      const confirmed = await this.$confirm(`Deseja remover o produto "${product.name}"?`)
      if (!confirmed) {
        return
      }

      this.deletingId = product.id

      try {
        await deleteProduct(product.id)
        await this.loadProducts()
      } finally {
        this.deletingId = null
      }
    },
  },
  mounted() {
    this.loadProducts()
  },
}
</script>

<style scoped>
.product-dashboard {
  padding: 0;
}

.product-table {
  border-radius: 2px;
  height: 100%;
  display: flex;
  flex-direction: column;
}

.product-table__grid {
  flex: 1;
}

.product-table__actions {
  display: flex;
  gap: 4px;
}
</style>
