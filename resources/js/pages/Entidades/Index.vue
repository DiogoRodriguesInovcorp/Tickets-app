<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
    entidades: Array,
})
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">Entidades</h1>
                    <p class="text-gray-500">Empresas e organizações associadas aos tickets.</p>
                </div>

                <Link href="/entidades/create" class="bg-blue-600 text-white px-4 py-2 rounded-xl">
                    + Nova Entidade
                </Link>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nome</th>
                            <th class="p-3">NIF</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Telefone</th>
                            <th class="p-3">Tickets</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="entidade in entidades" :key="entidade.id" class="border-t hover:bg-gray-50">
                            <td class="p-3">
                                <Link :href="`/entidades/${entidade.id}`" class="text-blue-600 hover:underline font-medium">
                                    {{ entidade.nome }}
                                </Link>
                            </td>

                            <td class="p-3">{{ entidade.nif ?? '-' }}</td>
                            <td class="p-3">{{ entidade.email ?? '-' }}</td>
                            <td class="p-3">{{ entidade.telefone ?? entidade.telemovel ?? '-' }}</td>
                            <td class="p-3">{{ entidade.tickets_count }}</td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="entidades.length === 0" class="p-6 text-center text-gray-400">
                    Ainda não existem entidades.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
