<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'
import { MessageSquare, Paperclip, History } from 'lucide-vue-next'

const props = defineProps({
    ticket: Object,
    statuses: Array,
    operators: Array,
    inboxes: Array,
})

const detailsForm = useForm({
    ticket_status_id: props.ticket.ticket_status_id,
    operator_id: props.ticket.operator_id ?? '',
    inbox_id: props.ticket.inbox_id,
})

function atualizarDetalhes() {
    detailsForm.put(`/tickets/${props.ticket.id}`, {
        preserveScroll: true,
    })
}

const form = useForm({
    body: '',
    attachmetns: [],
})

function submit(ticketId) {
    form.post(`/tickets/${ticketId}/reply`, {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => form.reset(),
    })
}
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex justify-between items-start">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-3xl font-bold">
                            {{ ticket.number }}
                        </h1>

                        <span
                            class="px-3 py-1 rounded-full text-sm"
                            :style="{ backgroundColor: ticket.status?.color + '22', color: ticket.status?.color }"
                        >
                            {{ ticket.status?.name }}
                        </span>
                    </div>

                    <p class="text-gray-500 mt-1">
                        {{ ticket.subject }}
                    </p>
                </div>

                <Link
                    :href="`/inboxes/${ticket.inbox_id}/tickets`"
                    class="px-4 py-2 border rounded-xl hover:bg-gray-50"
                >
                    Voltar
                </Link>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <div class="flex items-center gap-2 mb-4">
                            <MessageSquare class="w-5 h-5 text-blue-600" />
                            <h2 class="text-xl font-bold">Mensagens</h2>
                        </div>

                        <div class="space-y-4">
                            <div
                                v-for="message in ticket.messages"
                                :key="message.id"
                                class="border rounded-2xl p-4"
                                :class="message.sender_type === 'operator'
                                    ? 'bg-blue-50 border-blue-100'
                                    : 'bg-gray-50 border-gray-100'"
                            >
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <p class="font-medium">
                                            {{ message.user?.name ?? message.contacto?.nome ?? 'Sistema' }}
                                        </p>

                                        <p class="text-xs text-gray-500">
                                            {{ message.sender_type }} · {{ message.created_at }}
                                        </p>
                                    </div>
                                </div>

                                <div class="text-sm whitespace-pre-line">
                                    {{ message.body }}
                                </div>

                                <div
                                    v-if="message.attachments?.length"
                                    class="mt-3 space-y-1"
                                >
                                    <div
                                        v-for="attachment in message.attachments"
                                        :key="attachment.id"
                                        class="text-sm flex items-center gap-2"
                                    >
                                        <Paperclip class="w-4 h-4" />
                                        <a
                                            :href="`/ticket-attachments/${attachment.id}/download`"
                                            class="text-blue-600 hover:underline"
                                        >
                                            {{ attachment.original_name }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="text-xl font-bold mb-4">
                            Responder
                        </h2>

                        <form @submit.prevent="submit(ticket.id)" class="space-y-4">
                            <textarea
                                v-model="form.body"
                                rows="6"
                                class="w-full border rounded-xl px-4 py-3"
                                placeholder="Escreve a tua resposta..."
                            ></textarea>

                            <p
                                v-if="form.errors.body"
                                class="text-red-500 text-sm"
                            >
                                {{ form.errors.body }}
                            </p>

                            <div>
                                <label class="text-sm font-medium">Anexos</label>

                                <input
                                    type="file"
                                    multiple
                                    @change="form.attachments = Array.from($event.target.files)"
                                    class="mt-1 w-full border rounded-xl px-4 py-3"
                                />
                            </div>

                            <div class="flex justify-end">
                                <button
                                    class="bg-blue-600 text-white px-5 py-2 rounded-xl"
                                    :disabled="form.processing"
                                >
                                    Enviar resposta
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h2 class="font-bold mb-4">Detalhes</h2>

                        <div class="space-y-3 text-sm">
                            <div>
                                <p class="text-gray-400">Inbox</p>
                                <p class="font-medium">{{ ticket.inbox?.name }}</p>
                            </div>

                            <div>
                                <p class="text-gray-400">Tipo</p>
                                <p class="font-medium">{{ ticket.type?.name ?? '-' }}</p>
                            </div>

                            <div>
                                <p class="text-gray-400">Entidade</p>
                                <p class="font-medium">{{ ticket.entidade?.nome ?? '-' }}</p>
                            </div>

                            <div>
                                <p class="text-gray-400">Contacto</p>
                                <p class="font-medium">{{ ticket.contacto?.nome ?? '-' }}</p>
                            </div>

                            <div>
                                <p class="text-gray-400">Operador</p>
                                <p class="font-medium">{{ ticket.operator?.name ?? '-' }}</p>
                            </div>

                            <div>
                                <p class="text-gray-400">CC</p>
                                <p class="font-medium">
                                    {{ ticket.cc_emails?.length ? ticket.cc_emails.join(', ') : '-' }}
                                </p>
                            </div>
                        </div>

                        <form
                            v-if="$page.props.auth?.user?.role !== 'client'"
                            @submit.prevent="atualizarDetalhes"
                            class="mt-6 space-y-4 border-t pt-4"
                        >
                            <div>
                                <label class="text-sm font-medium">Estado</label>
                                <select
                                    v-model="detailsForm.ticket_status_id"
                                    class="mt-1 w-full border rounded-lg px-3 py-2"
                                >
                                    <option
                                        v-for="status in statuses"
                                        :key="status.id"
                                        :value="status.id"
                                    >
                                        {{ status.name }}
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="text-sm font-medium">Operador</label>
                                <select
                                    v-model="detailsForm.operator_id"
                                    class="mt-1 w-full border rounded-lg px-3 py-2"
                                >
                                    <option value="">Sem operador</option>
                                    <option
                                        v-for="operator in operators"
                                        :key="operator.id"
                                        :value="operator.id"
                                    >
                                        {{ operator.name }}
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="text-sm font-medium">Inbox</label>
                                <select
                                    v-model="detailsForm.inbox_id"
                                    class="mt-1 w-full border rounded-lg px-3 py-2"
                                >
                                    <option
                                        v-for="inbox in inboxes"
                                        :key="inbox.id"
                                        :value="inbox.id"
                                    >
                                        {{ inbox.name }}
                                    </option>
                                </select>
                            </div>

                            <button
                                class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg"
                                :disabled="detailsForm.processing"
                            >
                                Guardar alterações
                            </button>
                        </form>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <div class="flex items-center gap-2 mb-4">
                            <History class="w-5 h-5 text-blue-600" />
                            <h2 class="font-bold">Histórico</h2>
                        </div>

                        <div class="space-y-3 text-sm">
                            <div
                                v-for="log in ticket.logs"
                                :key="log.id"
                                class="border-l-2 border-blue-200 pl-3"
                            >
                                <p class="font-medium">
                                    {{ log.description }}
                                </p>

                                <p class="text-xs text-gray-500">
                                    {{ log.user?.name ?? 'Sistema' }} · {{ log.created_at }}
                                </p>
                            </div>

                            <div
                                v-if="ticket.logs.length === 0"
                                class="text-gray-400"
                            >
                                Sem histórico.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
