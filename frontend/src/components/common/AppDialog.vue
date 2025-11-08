<template>
  <v-dialog
    :model-value="modelValue"
    :max-width="maxWidth"
    transition="app-dialog-fade-scale-transition"
    @update:model-value="$emit('update:model-value', $event)"
  >
    <v-card
      :elevation="elevation"
      class="app-dialog"
      :style="cardStyle"
    >
      <v-card-title
        class="app-dialog__header"
        :style="headerStyle"
      >
        <span class="app-dialog__title">{{ title }}</span>
        <v-btn
          variant="text"
          icon="mdi-close"
          color="grey-darken-1"
          class="app-dialog__close-btn"
          @click="$emit('update:model-value', false)"
        />
      </v-card-title>

      <v-divider class="app-dialog__divider" />

      <v-card-text class="app-dialog__body">
        <slot />
      </v-card-text>
    </v-card>
  </v-dialog>
</template>

<script setup>
import { computed } from 'vue'
import { useTheme } from 'vuetify'

defineProps({
  modelValue: {
    type: Boolean,
    required: true
  },
  title: {
    type: String,
    required: true
  },
  maxWidth: {
    type: [String, Number],
    default: '600'
  },
  elevation: {
    type: [String, Number],
    default: 2
  }
})

defineEmits(['update:model-value'])

const theme = useTheme()

const cardStyle = computed(() => ({
  borderRadius: '10px',
  backgroundColor: theme.current.value.dark
    ? theme.current.value.colors?.surface ?? '#1E1E1E'
    : '#FFFFFF',
  boxShadow: '0 18px 45px rgba(15, 23, 42, 0.18)'
}))

const headerStyle = computed(() => ({
  backgroundColor: theme.current.value.dark
    ? 'rgba(255, 255, 255, 0.05)'
    : 'rgba(15, 23, 42, 0.04)'
}))
</script>

<style scoped>
.app-dialog {
  overflow: hidden;
}

.app-dialog__header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 24px;
  font-weight: 600;
}

.app-dialog__title {
  font-size: 1.1rem;
  font-weight: 600;
  color: rgb(var(--v-theme-on-surface));
}

.app-dialog__close-btn {
  transition: color 0.2s ease;
}

.app-dialog__close-btn:hover {
  color: rgb(var(--v-theme-grey-darken-2));
}

.app-dialog__divider {
  opacity: 0.3;
}

.app-dialog__body {
  padding: 8px;
  max-height: calc(80vh - 120px);
  overflow-y: auto;
}

.app-dialog-fade-scale-transition-enter-active,
.app-dialog-fade-scale-transition-leave-active {
  transition: opacity 0.2s ease, transform 0.2s ease;
}

.app-dialog-fade-scale-transition-enter-from,
.app-dialog-fade-scale-transition-leave-to {
  opacity: 0;
  transform: scale(0.97);
}
</style>
