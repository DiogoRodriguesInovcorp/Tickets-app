<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, router, useForm } from '@inertiajs/vue3'

const props = defineProps({
    inbox: Object,
    users: Array,
})

const form = useForm({
    user_id: '',
    role: 'operator',
})

function submit() {
    form.post(`/inboxes/${props.inbox.id}/operators`, {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    })
}

function remover(userId) {
    if (confirm('Remover operador desta inbox?')) {
        router.delete(`/inboxes/${props.inbox.id}/operators/${userId}`, {
            preserveScroll: true,
        })
    }
}
</script>

<template>
    <AppLayout>
        <div class="max-w-5xl mx-auto space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">
                        Operadores — {{ inbox.name }}
                    </h1>
                    <p class="text-gray-500">
                        Gere os utilizadores com acesso a esta inbox.
                    </p>
                </div>

                <Link href="/inboxes" class="px-4 py-2 border rounded-xl">
                    Voltar
                </Link>
            </div>

            <form
                @submit.prevent="submit"
                class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 grid grid-cols-1 md:grid-cols-3 gap-3"
            >
                <select v-model="form.user_id" class="border rounded-lg px-3 py-2 md:col-span-2">
                    <option value="">Selecionar utilizador</option>
                    <option
                        v-for="user in users"
                        :key="user.id"
                        :value="user.id"
                    >
                        {{ user.name }} — {{ user.email }}
                    </option>
                </select>

                <select v-model="form.role" class="border rounded-lg px-3 py-2">
                    <option value="operator">Operador</option>
                    <option value="manager">Gestor</option>
                </select>

                <div class="md:col-span-3 flex justify-end">
                    <button class="bg-blue-600 text-white px-5 py-2 rounded-lg">
                        Adicionar operador
                    </button>
                </div>
            </form>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nome</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Função</th>
                            <th class="p-3">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="user in inbox.users"
                            :key="user.id"
                            class="border-t"
                        >
                            <td class="p-3 font-medium">
                                {{ user.name }}
                            </td>

                            <td class="p-3">
                                {{ user.email }}
                            </td>

                            <td class="p-3">
                                {{ user.pivot?.role }}
                            </td>

                            <td class="p-3">
                                <button
                                    @click="remover(user.id)"
                                    class="text-red-600 hover:underline"
                                >
                                    Remover
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="inbox.users.length === 0" class="p-6 text-center text-gray-400">
                    Esta inbox ainda não tem operadores.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
