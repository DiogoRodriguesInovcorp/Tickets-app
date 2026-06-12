<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { router, useForm } from '@inertiajs/vue3'

defineProps({
    types: Array,
})

const form = useForm({
    name: '',
})

function submit() {
    form.post('/ticket-types', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    })
}

function apagar(id) {
    if (confirm('Apagar tipo?')) {
        router.delete(`/ticket-types/${id}`, {
            preserveScroll: true,
        })
    }
}
</script>

<template>
    <AppLayout>
        <div class="max-w-5xl mx-auto space-y-6">
            <div>
                <h1 class="text-3xl font-bold">Tipos de Ticket</h1>
                <p class="text-gray-500">Configura os tipos disponíveis.</p>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex gap-3">
                <input v-model="form.name" class="flex-1 border rounded-lg px-3 py-2" placeholder="Ex: Pedido de Garantia" />

                <button class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                    Adicionar
                </button>
            </form>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Tipo</th>
                            <th class="p-3">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="type in types" :key="type.id" class="border-t">
                            <td class="p-3 font-medium">{{ type.name }}</td>
                            <td class="p-3">
                                <button @click="apagar(type.id)" class="text-red-600 hover:underline">
                                    Apagar
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
