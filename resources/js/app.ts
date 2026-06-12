import '../css/app.css'

import { createInertiaApp } from '@inertiajs/vue3'
import { createApp, h } from 'vue'

const pages = import.meta.glob('./pages/**/*.vue', { eager: true })

let page = {}

if (typeof document !== 'undefined') {
    const el = document.getElementById('app')

    if (el) {
        page = JSON.parse(el.dataset.page || '{}')
    }
}

createInertiaApp({
    page,

    resolve: (name) => {
        const component = pages[`./pages/${name}.vue`] as any

        if (!component) {
            throw new Error(`Page not found: ${name}`)
        }

        return component.default
    },

    setup({ el, App, props, plugin }) {
        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el)
    },
})
