<template>
  <v-app-bar app flat class="app-toolbar" color="sidebar-bg">
    <v-app-bar-nav-icon
      color="sidebar-text"
      @click="$emit('toggle-drawer')"
    />
    <v-app-bar-title class="text-h6 font-weight-bold toolbar-title">
      OrbitOne • Business Control
    </v-app-bar-title>

    <v-spacer />

    <v-btn
      icon
      @click="toggleTheme"
      color="sidebar-text"
    >
      <v-icon>{{ themeIcon }}</v-icon>
    </v-btn>
  </v-app-bar>
</template>

<script>
import { useTheme } from 'vuetify'
import { computed } from 'vue'

export default {
  name: 'AppToolbar',
  setup() {
    const theme = useTheme()

    const toggleTheme = () => {
      theme.global.name.value = theme.global.current.value.dark ? 'light' : 'dark'
    }

    const themeIcon = computed(() => {
      return theme.global.current.value.dark ? 'mdi-weather-sunny' : 'mdi-weather-night'
    })

    return {
      toggleTheme,
      themeIcon,
    }
  },
}
</script>

<style scoped>
.app-toolbar {
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.toolbar-title {
  color: rgb(var(--v-theme-sidebar-text)) !important;
}
</style>
