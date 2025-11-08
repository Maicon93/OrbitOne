<template>
  <AppDialog
    :model-value="modelValue"
    :title="modalTitle"
    max-width="520"
    @update:model-value="$emit('update:model-value', $event)"
  >
    <v-card-text>
      <v-form ref="formRef" @submit.prevent="submitForm">
        <v-text-field
          v-model="form.name"
          label="Nome"
          placeholder="Ex.: Consumidor Final"
          variant="outlined"
          density="compact"
          :rules="[rules.required, rules.minName]"
          spellcheck="false"
        />
        <v-text-field
          v-model="form.document"
          label="Documento (CPF)"
          placeholder="000.000.000-00"
          variant="outlined"
          density="compact"
          :rules="[rules.required, rules.cpf]"
          spellcheck="false"
          maxlength="14"
          @input="applyCpfMask"
        />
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
  name: 'CustomerModal',
  components: {
    AppDialog
  },
  props: {
    modelValue: {
      type: Boolean,
      default: false,
    },
    customer: {
      type: Object,
      default: null,
    },
    submitting: {
      type: Boolean,
      default: false,
    },
  },
  data() {
    return {
      form: {
        name: '',
        document: '',
      },
      rules: {
        required: (value) => !!value || 'Campo obrigatório.',
        minName: (value) =>
          !value || value.trim().length >= 3 || 'Informe pelo menos 3 caracteres.',
        cpf: (value) => {
          if (!value) return true
          const numbers = value.replace(/\D/g, '')
          return numbers.length === 11 || 'CPF deve ter 11 dígitos.'
        },
      },
    }
  },
  computed: {
    modalTitle() {
      return this.customer ? 'Editar cliente' : 'Novo cliente'
    },
    submitLabel() {
      return this.customer ? 'Salvar alterações' : 'Salvar cliente'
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
    customer: {
      deep: true,
      handler() {
        if (this.modelValue) {
          this.populateForm()
        }
      },
    },
  },
  methods: {
    applyCpfMask(event) {
      let value = event.target.value.replace(/\D/g, '')

      if (value.length <= 11) {
        value = value.replace(/(\d{3})(\d)/, '$1.$2')
        value = value.replace(/(\d{3})(\d)/, '$1.$2')
        value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2')
      }

      this.form.document = value
    },
    closeDialog() {
      this.$emit('update:model-value', false)
    },
    async submitForm() {
      const { valid } = await this.$refs.formRef.validate()
      if (!valid) {
        return
      }

      this.$emit('save', {
        name: this.form.name.trim(),
        document: this.form.document.trim(),
      })
    },
    resetForm() {
      this.form.name = ''
      this.form.document = ''
      this.$refs.formRef?.resetValidation()
    },
    populateForm() {
      if (!this.customer) {
        this.resetForm()
        return
      }

      this.form.name = this.customer.name || ''

      // Apply CPF mask to existing document
      const doc = this.customer.document || ''
      const numbers = doc.replace(/\D/g, '')
      if (numbers.length === 11) {
        this.form.document = numbers.replace(/(\d{3})(\d{3})(\d{3})(\d{2})/, '$1.$2.$3-$4')
      } else {
        this.form.document = doc
      }

      this.$refs.formRef?.resetValidation()
    },
  },
}
</script>

<style scoped>
.customer-modal {
  border-radius: 2px;
}
</style>
