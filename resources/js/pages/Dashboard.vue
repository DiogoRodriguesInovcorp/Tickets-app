<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'
import { Inbox, Ticket, Clock, CheckCircle } from 'lucide-vue-next'

defineProps({
    stats: Object,
    inboxes: Array,
    statuses: Array,
    latestTickets: Array,
})
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto space-y-6">
            <div>
                <h1 class="text-3xl font-bold">Dashboard</h1>
                <p class="text-gray-500">
                    Visão geral do sistema de tickets.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <Ticket class="w-6 h-6 text-blue-600 mb-3" />
                    <p class="text-sm text-gray-500">Total Tickets</p>
                    <h2 class="text-3xl font-bold">{{ stats.total }}</h2>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <Inbox class="w-6 h-6 text-blue-600 mb-3" />
                    <p class="text-sm text-gray-500">Abertos</p>
                    <h2 class="text-3xl font-bold">{{ stats.open }}</h2>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <Clock class="w-6 h-6 text-yellow-600 mb-3" />
                    <p class="text-sm text-gray-500">Em Tratamento</p>
                    <h2 class="text-3xl font-bold">{{ stats.in_progress }}</h2>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <CheckCircle class="w-6 h-6 text-green-600 mb-3" />
                    <p class="text-sm text-gray-500">Fechados</p>
                    <h2 class="text-3xl font-bold">{{ stats.closed }}</h2>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-xl font-bold mb-4">Tickets por Inbox</h2>

                    <div class="space-y-4">
                        <div v-for="inbox in inboxes" :key="inbox.id">
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-medium">{{ inbox.name }}</span>
                                <span>{{ inbox.tickets_count }} tickets</span>
                            </div>

                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div
                                    class="bg-blue-600 h-2 rounded-full"
                                    :style="{ width: Math.min(inbox.tickets_count * 20, 100) + '%' }"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h2 class="text-xl font-bold mb-4">Tickets por Estado</h2>

                    <div class="space-y-4">
                        <div v-for="status in statuses" :key="status.id">
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-medium">{{ status.name }}</span>
                                <span>{{ status.tickets_count }} tickets</span>
                            </div>

                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div
                                    class="h-2 rounded-full"
                                    :style="{
                                        width: Math.min(status.tickets_count * 20, 100) + '%',
                                        backgroundColor: status.color ?? '#2563eb'
                                    }"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b">
                    <h2 class="text-xl font-bold">Últimos Tickets</h2>
                </div>

                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nº</th>
                            <th class="p-3">Assunto</th>
                            <th class="p-3">Inbox</th>
                            <th class="p-3">Estado</th>
                            <th class="p-3">Operador</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="ticket in latestTickets"
                            :key="ticket.id"
                            class="border-t hover:bg-gray-50"
                        >
                            <td class="p-3 font-medium">{{ ticket.number }}</td>

                            <td class="p-3">
                                <Link
                                    :href="`/tickets/${ticket.id}`"
                                    class="text-blue-600 hover:underline font-medium"
                                >
                                    {{ ticket.subject }}
                                </Link>
                            </td>

                            <td class="p-3">{{ ticket.inbox?.name ?? '-' }}</td>

                            <td class="p-3">
                                {{ ticket.status?.name ?? '-' }}
                            </td>

                            <td class="p-3">{{ ticket.operator?.name ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>

                <div
                    v-if="latestTickets.length === 0"
                    class="p-6 text-center text-gray-400"
                >
                    Ainda não existem tickets.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
