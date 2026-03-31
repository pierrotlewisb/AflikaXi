import { createApp, h } from 'vue'
import { createInertiaApp, router } from '@inertiajs/vue3'
import { resolvePageComponent } from "laravel-vite-plugin/inertia-helpers";
import trade from './utils/trade'
import { createI18n } from 'vue-i18n'
import { ZiggyVue } from "../../vendor/tightenco/ziggy";
import './assets/style.css'
import AOS from 'aos'
import 'aos/dist/aos.css'

import i18n from './i18n'

createInertiaApp({
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob("./Pages/**/*.vue")
        ),
  setup({ el, App, props, plugin }) {
    const vueApp = createApp({ render: () => h(App, props) })
    vueApp.use(plugin)       // Inertia
    vueApp.use(trade)        // ton plugin perso
    vueApp.use(i18n)         // i18n
    vueApp.use(ZiggyVue)
    vueApp.mount(el)

    // ✅ Initialisation AOS (UNE SEULE FOIS)
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true,
        offset: 120
    })

    // ✅ IMPORTANT : refresh AOS après chaque navigation Inertia
    router.on('finish', () => {
        AOS.refreshHard()
    })
  },
})
