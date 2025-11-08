import '@mdi/font/css/materialdesignicons.css'
import './assets/main.css'

import { createApp } from 'vue'
import App from './App.vue'
import { vuetify } from './plugins/vuetify'
import axiosPlugin from './plugins/axios'
import toastPlugin from './plugins/toast'
import router from './router'

createApp(App)
  .use(vuetify)
  .use(axiosPlugin)
  .use(toastPlugin)
  .use(router)
  .mount('#app')
