<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
    entidade: Object,
})
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">{{ entidade.nome }}</h1>
                    <p class="text-gray-500">{{ entidade.email ?? 'Sem email' }}</p>
                </div>

                <Link href="/entidades" class="px-4 py-2 border rounded-xl">
                    Voltar
                </Link>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="font-bold mb-4">Informação</h2>

                    <div class="space-y-3 text-sm">
                        <div><span class="text-gray-400">NIF:</span> {{ entidade.nif ?? '-' }}</div>
                        <div><span class="text-gray-400">Telefone:</span> {{ entidade.telefone ?? '-' }}</div>
                        <div><span class="text-gray-400">Telemóvel:</span> {{ entidade.telemovel ?? '-' }}</div>
                        <div><span class="text-gray-400">Website:</span> {{ entidade.website ?? '-' }}</div>
                        <div><span class="text-gray-400">Notas:</span> {{ entidade.notas_internas ?? '-' }}</div>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="font-bold mb-4">Contactos</h2>

                        <div v-if="entidade.contactos.length === 0" class="text-gray-400 text-sm">
                            Sem contactos associados.
                        </div>

                        <div v-for="contacto in entidade.contactos" :key="contacto.id" class="border-b last:border-b-0 py-3">
                            <p class="font-medium">{{ contacto.nome }}</p>
                            <p class="text-sm text-gray-500">{{ contacto.email ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="font-bold mb-4">Tickets</h2>

                        <div v-if="entidade.tickets.length === 0" class="text-gray-400 text-sm">
                            Sem tickets associados.
                        </div>

                        <div v-for="ticket in entidade.tickets" :key="ticket.id" class="border-b last:border-b-0 py-3">
                            <Link :href="`/tickets/${ticket.id}`" class="font-medium text-blue-600 hover:underline">
                                {{ ticket.number }} — {{ ticket.subject }}
                            </Link>

                            <p class="text-sm text-gray-500">
                                {{ ticket.inbox?.name }} · {{ ticket.status?.name }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
