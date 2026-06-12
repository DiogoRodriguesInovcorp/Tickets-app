<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'
import { Inbox } from 'lucide-vue-next'

defineProps({
    inboxes: Array,
})
</script>

<template>
    <AppLayout>
        <div class="max-w-6xl mx-auto space-y-6">
            <div>
                <h1 class="text-3xl font-bold">Inboxes</h1>
                <p class="text-gray-500">
                    Gestão centralizada de tickets por departamento.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div
                    v-for="inbox in inboxes"
                    :key="inbox.id"
                    class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hover:shadow-md hover:-translate-y-1 transition"
                >
                    <Link :href="`/inboxes/${inbox.id}/tickets`">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4">
                            <Inbox class="w-6 h-6" />
                        </div>

                        <h2 class="text-xl font-bold">
                            {{ inbox.name }}
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ inbox.description }}
                        </p>

                        <div class="mt-5 text-sm font-medium text-blue-600">
                            {{ inbox.tickets_count }} tickets
                        </div>
                    </Link>

                    <Link
                        :href="`/inboxes/${inbox.id}/operators`"
                        class="mt-3 inline-block text-sm text-gray-600 hover:underline"
                    >
                        Gerir operadores
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
