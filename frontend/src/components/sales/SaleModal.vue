<template>
  <AppDialog
    :model-value="modelValue"
    :title="modalTitle"
    max-width="900"
    @update:model-value="$emit('update:model-value', $event)"
  >
    <v-card-text>
      <v-form ref="formRef" @submit.prevent="submitForm">
          <v-autocomplete
            v-model="form.customerId"
            :items="customerOptions"
            item-value="id"
            item-title="name"
            label="Cliente"
            variant="outlined"
            density="compact"
            :rules="[rules.required]"
            clearable
          />

          <div class="text-caption text-medium-emphasis mb-2">
            Produtos vendidos
          </div>

          <div class="sale-modal__items">
            <v-card
              v-for="(item, index) in form.items"
              :key="item.uid"
              class="sale-modal__item-card"
              elevation="1"
            >
              <div class="d-flex justify-space-between align-center mb-2">
                <div class="text-caption font-weight-medium">
                  Item {{ index + 1 }}
                </div>
                <v-btn
                  icon="mdi-close"
                  variant="text"
                  density="comfortable"
                  :disabled="form.items.length === 1"
                  @click="removeItem(index)"
                />
              </div>

              <v-select
                v-model="item.productId"
                :items="productOptions"
                item-value="id"
                item-title="name"
                label="Produto"
                variant="outlined"
                density="compact"
                :rules="[rules.required]"
              />
              <div class="text-caption text-medium-emphasis mb-2">
                Estoque disponível: {{ formatStock(item.id) }}
              </div>

              <v-text-field
                v-model="item.quantity"
                type="number"
                label="Quantidade"
                min="1"
                step="1"
                variant="outlined"
                density="compact"
                :rules="[rules.required, rules.minInteger]"
              />

              <v-text-field
                v-model="item.unitPrice"
                type="number"
                min="0"
                step="0.01"
                prefix="R$"
                label="Preço unitário"
                variant="outlined"
                density="compact"
                :rules="[rules.required, rules.price]"
              />
            </v-card>
          </div>

          <v-btn
            class="mt-2"
            size="small"
            variant="tonal"
            color="primary"
            prepend-icon="mdi-plus"
            @click="addItem"
          >
            adicionar item
          </v-btn>

          <v-divider class="my-4" />

          <v-btn
            block
            color="primary"
            type="submit"
            :loading="submitting"
          >
            {{ submitLabel }}
          </v-btn>
        </v-form>
      </v-card-text>
  </AppDialog>
</template>

<script>
import AppDialog from '@/components/common/AppDialog.vue'

export default {
  name: 'SaleModal',
  components: {
    AppDialog
  },
  props: {
    modelValue: {
      type: Boolean,
      default: false,
    },
    submitting: {
      type: Boolean,
      default: false,
    },
    products: {
      type: Array,
      default: () => [],
    },
    customers: {
      type: Array,
      default: () => [],
    },
    sale: {
      type: Object,
      default: null,
    },
  },
  data() {
    return {
      form: {
        customerId: null,
        items: [this.createEmptyItem()],
      },
      rules: {
        required: (value) => !!value || 'Campo obrigatório.',
        minInteger: (value) => Number(value) >= 1 || 'Informe um valor maior que zero.',
        price: (value) => Number(value) > 0 || 'O preço deve ser maior que zero.',
      },
    }
  },
  computed: {
    productOptions() {
      return this.products
    },
    customerOptions() {
      return this.customers
    },
    modalTitle() {
      return this.sale ? 'Editar venda' : 'Registrar venda'
    },
    submitLabel() {
      return this.sale ? 'Salvar alterações' : 'Salvar venda'
    },
    selectedCustomerId() {
      return Number(this.form.customerId) || null
    },
  },
  watch: {
    modelValue(value) {
      if (value) {
        this.populateForm()
      } else {
        this.resetForm()
      }
    },
    sale: {
      immediate: false,
      handler() {
        if (this.modelValue) {
          this.populateForm()
        }
      },
      deep: true,
    },
    customers: {
      handler() {
        if (this.modelValue) {
          this.populateForm()
        }
      },
      deep: true,
    },
  },
  methods: {
    closeDialog() {
      this.$emit('update:model-value', false)
    },
    generateItemUid() {
      return typeof crypto !== 'undefined' && crypto.randomUUID
        ? crypto.randomUUID()
        : `${Date.now()}-${Math.random()}`.replace(/\D+/g, '')
    },
    createEmptyItem() {
      return {
        uid: this.generateItemUid(),
        productId: null,
        quantity: '',
        unitPrice: '',
      }
    },
    addItem() {
      this.form.items.push(this.createEmptyItem())
    },
    removeItem(index) {
      if (this.form.items.length === 1) {
        return
      }

      this.form.items.splice(index, 1)
    },
    async submitForm() {
      const { valid } = await this.$refs.formRef.validate()

      if (!valid) {
        return
      }

      const payload = {
        customerId: this.selectedCustomerId,
        items: this.form.items.map((item) => ({
          productId: Number(item.productId),
          quantity: Number(item.quantity),
          unitPrice: Number(item.unitPrice),
        })),
      }

      this.$emit('save', payload)
    },
    resetForm() {
      this.form.customerId = null
      this.form.items = [this.createEmptyItem()]
      this.$refs.formRef?.resetValidation()
    },
    populateForm() {
      if (!this.sale) {
        this.resetForm()
        return
      }

      this.form.customerId =
        this.sale.customerId ??
        this.findCustomerIdByName(this.sale.customer)

      const mappedItems = (this.sale.items || []).map((item) => ({
        uid: this.generateItemUid(),
        productId: item.productId ?? null,
        quantity: item.quantity?.toString() ?? '',
        unitPrice: item.unitPrice?.toString() ?? '',
      }))

      this.form.items = mappedItems.length ? mappedItems : [this.createEmptyItem()]
      this.$refs.formRef?.resetValidation()
    },
    findCustomerIdByName(name) {
      if (!name) {
        return null
      }

      const customer = this.customerOptions.find(
        (item) => item.name?.toLowerCase() === name.toLowerCase()
      )

      return customer?.id ?? null
    },
    getProductStock(productId) {
      if (!productId) {
        return null
      }

      const product = this.productOptions.find((item) => item.id === productId)
      return typeof product?.stockQuantity === 'number' ? product.stockQuantity : null
    },
    formatStock(productId) {
      const stock = this.getProductStock(productId)
      if (stock === null) {
        return '—'
      }

      return `${stock} un`
    },
  },
}
</script>

<style scoped>
.sale-modal {
  border-radius: 2px;
}

.sale-modal__items {
  display: flex;
  gap: 12px;
  overflow-x: auto;
  padding-bottom: 8px;
}

.sale-modal__item-card {
  width: 260px;
  padding: 12px;
  border-radius: 12px;
}

@media (max-width: 600px) {
  .sale-modal__item-card {
    width: 220px;
  }
}
</style>
