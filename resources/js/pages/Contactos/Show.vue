<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
    contacto: Object,
})
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">{{ contacto.nome }}</h1>
                    <p class="text-gray-500">{{ contacto.email ?? 'Sem email' }}</p>
                </div>

                <Link href="/contactos" class="px-4 py-2 border rounded-xl">
                    Voltar
                </Link>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="font-bold mb-4">Informação</h2>

                    <div class="space-y-3 text-sm">
                        <div><span class="text-gray-400">Função:</span> {{ contacto.funcao ?? '-' }}</div>
                        <div><span class="text-gray-400">Email:</span> {{ contacto.email ?? '-' }}</div>
                        <div><span class="text-gray-400">Telefone:</span> {{ contacto.telefone ?? '-' }}</div>
                        <div><span class="text-gray-400">Telemóvel:</span> {{ contacto.telemovel ?? '-' }}</div>
                        <div><span class="text-gray-400">Notas:</span> {{ contacto.notas_internas ?? '-' }}</div>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="font-bold mb-4">Entidades Relacionadas</h2>

                        <div v-if="contacto.entidades.length === 0" class="text-gray-400 text-sm">
                            Sem entidades associadas.
                        </div>

                        <div v-for="entidade in contacto.entidades" :key="entidade.id" class="border-b last:border-b-0 py-3">
                            <Link :href="`/entidades/${entidade.id}`" class="font-medium text-blue-600 hover:underline">
                                {{ entidade.nome }}
                            </Link>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="font-bold mb-4">Tickets</h2>

                        <div v-if="contacto.tickets.length === 0" class="text-gray-400 text-sm">
                            Sem tickets associados.
                        </div>

                        <div v-for="ticket in contacto.tickets" :key="ticket.id" class="border-b last:border-b-0 py-3">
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
