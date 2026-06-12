<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { router, useForm } from '@inertiajs/vue3'

defineProps({
    statuses: Array,
})

const form = useForm({
    name: '',
    color: '#2563eb',
})

function submit() {
    form.post('/ticket-statuses', {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    })
}

function apagar(id) {
    if (confirm('Apagar estado?')) {
        router.delete(`/ticket-statuses/${id}`, {
            preserveScroll: true,
        })
    }
}
</script>

<template>
    <AppLayout>
        <div class="max-w-5xl mx-auto space-y-6">
            <div>
                <h1 class="text-3xl font-bold">Estados de Ticket</h1>
                <p class="text-gray-500">Configura os estados disponíveis.</p>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex gap-3">
                <input v-model="form.name" class="flex-1 border rounded-lg px-3 py-2" placeholder="Ex: Em Espera" />
                <input v-model="form.color" type="color" class="w-16 border rounded-lg px-2 py-1" />

                <button class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                    Adicionar
                </button>
            </form>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Estado</th>
                            <th class="p-3">Cor</th>
                            <th class="p-3">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="status in statuses" :key="status.id" class="border-t">
                            <td class="p-3 font-medium">{{ status.name }}</td>
                            <td class="p-3">
                                <span class="inline-block w-6 h-6 rounded" :style="{ backgroundColor: status.color }"></span>
                            </td>
                            <td class="p-3">
                                <button @click="apagar(status.id)" class="text-red-600 hover:underline">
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
