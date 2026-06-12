<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router } from '@inertiajs/vue3'
import { reactive } from 'vue'

const props = defineProps({
    inbox: Object,
    tickets: Array,
    filters: Object,
    statuses: Array,
    types: Array,
    operators: Array,
    entidades: Array,
})

const form = reactive({
    search: props.filters?.search ?? '',
    status_id: props.filters?.status_id ?? '',
    type_id: props.filters?.type_id ?? '',
    operator_id: props.filters?.operator_id ?? '',
    entidade_id: props.filters?.entidade_id ?? '',
})

function filtrar() {
    router.get(`/inboxes/${props.inbox.id}/tickets`, form, {
        preserveState: true,
        preserveScroll: true,
    })
}

function limpar() {
    router.get(`/inboxes/${props.inbox.id}/tickets`)
}
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">
                        {{ inbox.name }}
                    </h1>

                    <p class="text-gray-500">
                        Tickets desta inbox.
                    </p>
                </div>

                <div class="flex gap-3">
                    <Link
                        href="/inboxes"
                        class="px-4 py-2 border rounded-xl hover:bg-gray-50"
                    >
                        Voltar
                    </Link>

                    <Link
                        :href="`/tickets/create?inbox_id=${inbox.id}`"
                        class="bg-blue-600 text-white px-4 py-2 rounded-xl"
                    >
                        + Novo Ticket
                    </Link>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 grid grid-cols-1 md:grid-cols-6 gap-3">
                        <input
                            v-model="form.search"
                            class="border rounded-lg px-3 py-2 md:col-span-2"
                            placeholder="Pesquisar nº, assunto, email ou entidade..."
                            @keyup.enter="filtrar"
                        />

                        <select v-model="form.status_id" class="border rounded-lg px-3 py-2">
                            <option value="">Todos os estados</option>
                            <option
                                v-for="status in statuses"
                                :key="status.id"
                                :value="status.id"
                            >
                                {{ status.name }}
                            </option>
                        </select>

                        <select v-model="form.type_id" class="border rounded-lg px-3 py-2">
                            <option value="">Todos os tipos</option>
                            <option
                                v-for="type in types"
                                :key="type.id"
                                :value="type.id"
                            >
                                {{ type.name }}
                            </option>
                        </select>

                        <select v-model="form.operator_id" class="border rounded-lg px-3 py-2">
                            <option value="">Todos os operadores</option>
                            <option
                                v-for="operator in operators"
                                :key="operator.id"
                                :value="operator.id"
                            >
                                {{ operator.name }}
                            </option>
                        </select>

                        <select v-model="form.entidade_id" class="border rounded-lg px-3 py-2">
                            <option value="">Todas as entidades</option>
                            <option
                                v-for="entidade in entidades"
                                :key="entidade.id"
                                :value="entidade.id"
                            >
                                {{ entidade.nome }}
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
                </div>
                
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nº</th>
                            <th class="p-3">Assunto</th>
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

                            <td class="p-3">
                                <span
                                    class="px-2 py-1 rounded text-xs"
                                    :style="{ backgroundColor: ticket.status?.color + '22', color: ticket.status?.color }"
                                >
                                    {{ ticket.status?.name }}
                                </span>
                            </td>

                            <td class="p-3">
                                {{ ticket.type?.name ?? '-' }}
                            </td>

                            <td class="p-3">
                                {{ ticket.entidade?.nome ?? '-' }}
                            </td>

                            <td class="p-3">
                                {{ ticket.operator?.name ?? '-' }}
                            </td>

                            <td class="p-3">
                                {{ ticket.created_at }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div
                    v-if="tickets.length === 0"
                    class="p-6 text-center text-gray-400"
                >
                    Ainda não existem tickets nesta inbox.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
