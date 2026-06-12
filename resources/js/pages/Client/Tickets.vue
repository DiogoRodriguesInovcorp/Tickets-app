<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
    tickets: Array,
})
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">Os meus Tickets</h1>
                    <p class="text-gray-500">
                        Tickets associados à tua entidade.
                    </p>
                </div>

                <Link
                    href="/tickets/create"
                    class="bg-blue-600 text-white px-4 py-2 rounded-xl"
                >
                    + Novo Ticket
                </Link>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nº</th>
                            <th class="p-3">Assunto</th>
                            <th class="p-3">Inbox</th>
                            <th class="p-3">Estado</th>
                            <th class="p-3">Tipo</th>
                            <th class="p-3">Data</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="ticket in tickets"
                            :key="ticket.id"
                            class="border-t hover:bg-gray-50"
                        >
                            <td class="p-3 font-medium">
                                {{ ticket.number }}
                            </td>

                            <td class="p-3">
                                <Link
                                    :href="`/tickets/${ticket.id}`"
                                    class="text-blue-600 hover:underline font-medium"
                                >
                                    {{ ticket.subject }}
                                </Link>
                            </td>

                            <td class="p-3">{{ ticket.inbox?.name ?? '-' }}</td>
                            <td class="p-3">{{ ticket.status?.name ?? '-' }}</td>
                            <td class="p-3">{{ ticket.type?.name ?? '-' }}</td>
                            <td class="p-3">{{ ticket.created_at }}</td>
                        </tr>
                    </tbody>
                </table>

                <div
                    v-if="tickets.length === 0"
                    class="p-6 text-center text-gray-400"
                >
                    Ainda não existem tickets.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
