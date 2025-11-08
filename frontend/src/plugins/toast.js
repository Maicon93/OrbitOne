import Toast, { POSITION } from 'vue-toastification'
import 'vue-toastification/dist/index.css'

export default {
  install(app) {
    app.use(Toast, {
      position: POSITION.TOP_RIGHT,
      timeout: 4000,
      hideProgressBar: true,
      closeOnClick: true,
      pauseOnHover: true,
    })
  },
}
