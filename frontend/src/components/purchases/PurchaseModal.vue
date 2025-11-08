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
            v-model="form.supplierId"
            :items="supplierOptions"
            item-value="id"
            item-title="name"
            label="Fornecedor"
            variant="outlined"
            density="compact"
            :rules="[rules.required]"
            clearable
          />

          <div class="text-caption text-medium-emphasis mb-2">
            Itens da compra
          </div>

          <v-slide-group class="purchase-modal__items" show-arrows>
            <v-slide-group-item
              v-for="(item, index) in form.items"
              :key="item.uid"
            >
              <v-card class="purchase-modal__item-card" elevation="1">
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
                  v-model="item.unitCost"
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
            </v-slide-group-item>
          </v-slide-group>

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
  name: 'PurchaseModal',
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
    purchase: {
      type: Object,
      default: null,
    },
    suppliers: {
      type: Array,
      default: () => [],
    },
  },
  data() {
    return {
      form: {
        supplierId: null,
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
    supplierOptions() {
      return this.suppliers
    },
    modalTitle() {
      return this.purchase ? 'Editar compra' : 'Registrar compra'
    },
    submitLabel() {
      return this.purchase ? 'Salvar alterações' : 'Salvar compra'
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
    purchase: {
      immediate: false,
      handler() {
        if (this.modelValue) {
          this.populateForm()
        }
      },
      deep: true,
    },
    suppliers: {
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
      const uid = this.generateItemUid()

      return {
        uid,
        productId: null,
        quantity: '',
        unitCost: '',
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
        supplierId: Number(this.form.supplierId) || null,
        items: this.form.items.map((item) => ({
          productId: Number(item.productId),
          quantity: Number(item.quantity),
          unitCost: Number(item.unitCost),
        })),
      }

      this.$emit('save', payload)
    },
    resetForm() {
      this.form.supplierId = null
      this.form.items = [this.createEmptyItem()]
      this.$refs.formRef?.resetValidation()
    },
    populateForm() {
      if (!this.purchase) {
        this.resetForm()
        return
      }

      const supplierId = this.purchase.supplierId ?? this.findSupplierIdByName(this.purchase.supplier)
      this.form.supplierId = supplierId

      const mappedItems = (this.purchase.items || []).map((item) => ({
        uid: this.generateItemUid(),
        productId: item.productId ?? null,
        quantity: item.quantity?.toString() ?? '',
        unitCost: item.unitCost?.toString() ?? '',
      }))

      this.form.items = mappedItems.length ? mappedItems : [this.createEmptyItem()]
      this.$refs.formRef?.resetValidation()
    },
    findSupplierIdByName(name) {
      if (!name) {
        return null
      }

      const supplier = this.supplierOptions.find(
        (item) => item.name?.toLowerCase() === name.toLowerCase()
      )

      return supplier?.id ?? null
    },
  },
}
</script>

<style scoped>
.purchase-modal {
  border-radius: 2px;
}

.purchase-modal__items {
  width: 100%;
}

.purchase-modal__item-card {
  width: 260px;
  margin-right: 12px;
  padding: 12px;
  border-radius: 12px;
}

@media (max-width: 600px) {
  .purchase-modal__item-card {
    width: 220px;
  }
}
</style>
