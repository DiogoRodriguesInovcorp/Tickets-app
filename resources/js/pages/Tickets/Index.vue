<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'
import { reactive } from 'vue'

const props = defineProps({
    tickets: Array,
    filters: Object,
    statuses: Array,
    types: Array,
    operators: Array,
    inboxes: Array,
})

const form = reactive({
    search: props.filters?.search ?? '',
    status_id: props.filters?.status_id ?? '',
    type_id: props.filters?.type_id ?? '',
    operator_id: props.filters?.operator_id ?? '',
    inbox_id: props.filters?.inbox_id ?? '',
})

function filtrar() {
    router.get('/tickets', form, {
        preserveState: true,
        preserveScroll: true,
    })
}

function limpar() {
    router.get('/tickets')
}
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">Todos os Tickets</h1>
                    <p class="text-gray-500">
                        Pesquisa global por número, assunto, email ou entidade.
                    </p>
                </div>

                <Link
                    href="/tickets/create"
                    class="bg-blue-600 text-white px-4 py-2 rounded-xl"
                >
                    + Novo Ticket
                </Link>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 grid grid-cols-1 md:grid-cols-6 gap-3">
                <input
                    v-model="form.search"
                    class="border rounded-lg px-3 py-2 md:col-span-2"
                    placeholder="Pesquisar nº, assunto, email ou entidade..."
                    @keyup.enter="filtrar"
                />

                <select v-model="form.inbox_id" class="border rounded-lg px-3 py-2">
                    <option value="">Todas as inboxes</option>
                    <option v-for="inbox in inboxes" :key="inbox.id" :value="inbox.id">
                        {{ inbox.name }}
                    </option>
                </select>

                <select v-model="form.status_id" class="border rounded-lg px-3 py-2">
                    <option value="">Todos os estados</option>
                    <option v-for="status in statuses" :key="status.id" :value="status.id">
                        {{ status.name }}
                    </option>
                </select>

                <select v-model="form.type_id" class="border rounded-lg px-3 py-2">
                    <option value="">Todos os tipos</option>
                    <option v-for="type in types" :key="type.id" :value="type.id">
                        {{ type.name }}
                    </option>
                </select>

                <select v-model="form.operator_id" class="border rounded-lg px-3 py-2">
                    <option value="">Todos os operadores</option>
                    <option v-for="operator in operators" :key="operator.id" :value="operator.id">
                        {{ operator.name }}
                    </option>
                </select>

                <div class="flex gap-2 md:col-span-6 justify-end">
                    <button
                        @click="limpar"
                        class="px-4 py-2 border rounded-lg"
                    >
                        Limpar
                    </button>

                    <button
                        @click="filtrar"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg"
                    >
                        Filtrar
                    </button>
                </div>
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
                            <th class="p-3">Entidade</th>
                            <th class="p-3">Operador</th>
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
                            <td class="p-3">{{ ticket.entidade?.nome ?? '-' }}</td>
                            <td class="p-3">{{ ticket.operator?.name ?? '-' }}</td>
                            <td class="p-3">{{ ticket.created_at }}</td>
                        </tr>
                    </tbody>
                </table>

                <div
                    v-if="tickets.length === 0"
                    class="p-6 text-center text-gray-400"
                >
                    Nenhum ticket encontrado.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
