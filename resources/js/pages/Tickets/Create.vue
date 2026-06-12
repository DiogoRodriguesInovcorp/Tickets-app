<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
    inboxes: Array,
    statuses: Array,
    types: Array,
    entidades: Array,
    contactos: Array,
    selectedInboxId: [String, Number, null],
    authUser: Object,
})

const form = useForm({
    inbox_id: props.selectedInboxId ?? '',
    ticket_status_id: props.statuses?.[0]?.id ?? '',
    ticket_type_id: '',
    entidade_id: '',
    contacto_id: '',
    subject: '',
    body: '',
    cc_emails: '',
    entidade_id: props.authUser?.role === 'client'
        ? props.authUser.entidade_id
        : '',
})

function submit() {
    form.post('/tickets')
}
</script>

<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">Novo Ticket</h1>
                    <p class="text-gray-500">
                        Regista um novo pedido numa inbox.
                    </p>
                </div>

                <Link href="/inboxes" class="px-4 py-2 border rounded-xl hover:bg-gray-50">
                    Voltar
                </Link>
            </div>

            <form
                @submit.prevent="submit"
                class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5"
            >
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Inbox</label>
                        <select v-model="form.inbox_id" class="mt-1 w-full border rounded-lg px-3 py-2">
                            <option value="">Selecionar inbox</option>
                            <option v-for="inbox in inboxes" :key="inbox.id" :value="inbox.id">
                                {{ inbox.name }}
                            </option>
                        </select>
                        <p v-if="form.errors.inbox_id" class="text-red-500 text-sm mt-1">
                            {{ form.errors.inbox_id }}
                        </p>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Estado</label>
                        <select v-model="form.ticket_status_id" class="mt-1 w-full border rounded-lg px-3 py-2">
                            <option v-for="status in statuses" :key="status.id" :value="status.id">
                                {{ status.name }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Tipo</label>
                        <select v-model="form.ticket_type_id" class="mt-1 w-full border rounded-lg px-3 py-2">
                            <option value="">Sem tipo</option>
                            <option v-for="type in types" :key="type.id" :value="type.id">
                                {{ type.name }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Entidade</label>
                        <select v-model="form.entidade_id" class="mt-1 w-full border rounded-lg px-3 py-2" :disabled="authUser?.role === 'client'">
                            <option value="">Sem entidade</option>
                            <option v-for="entidade in entidades" :key="entidade.id" :value="entidade.id">
                                {{ entidade.nome }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium">Contacto criador</label>
                        <select v-model="form.contacto_id" class="mt-1 w-full border rounded-lg px-3 py-2">
                            <option value="">Sem contacto</option>
                            <option v-for="contacto in contactos" :key="contacto.id" :value="contacto.id">
                                {{ contacto.nome }} — {{ contacto.email ?? 'sem email' }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="text-sm font-medium">CC / Conhecimento</label>
                        <input
                            v-model="form.cc_emails"
                            class="mt-1 w-full border rounded-lg px-3 py-2"
                            placeholder="email1@teste.com, email2@teste.com"
                        />
                    </div>
                </div>

                <div>
                    <label class="text-sm font-medium">Assunto</label>
                    <input
                        v-model="form.subject"
                        class="mt-1 w-full border rounded-lg px-3 py-2"
                        placeholder="Ex: Problema no acesso à plataforma"
                    />
                    <p v-if="form.errors.subject" class="text-red-500 text-sm mt-1">
                        {{ form.errors.subject }}
                    </p>
                </div>

                <div>
                    <label class="text-sm font-medium">Mensagem</label>
                    <textarea
                        v-model="form.body"
                        rows="7"
                        class="mt-1 w-full border rounded-lg px-3 py-2"
                        placeholder="Descreve o pedido..."
                    ></textarea>
                    <p v-if="form.errors.body" class="text-red-500 text-sm mt-1">
                        {{ form.errors.body }}
                    </p>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <Link href="/inboxes" class="px-4 py-2 border rounded-lg">
                        Cancelar
                    </Link>

                    <button
                        class="bg-blue-600 text-white px-5 py-2 rounded-lg"
                        :disabled="form.processing"
                    >
                        Criar Ticket
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
