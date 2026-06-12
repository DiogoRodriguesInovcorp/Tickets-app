<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
    contactos: Array,
})
</script>

<template>
    <AppLayout>
        <div class="max-w-7xl mx-auto space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">Contactos</h1>
                    <p class="text-gray-500">Contactos associados às entidades.</p>
                </div>

                <Link href="/contactos/create" class="bg-blue-600 text-white px-4 py-2 rounded-xl">
                    + Novo Contacto
                </Link>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                        <tr>
                            <th class="p-3">Nome</th>
                            <th class="p-3">Função</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Telemóvel</th>
                            <th class="p-3">Entidades</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="contacto in contactos" :key="contacto.id" class="border-t hover:bg-gray-50">
                            <td class="p-3">
                                <Link :href="`/contactos/${contacto.id}`" class="text-blue-600 hover:underline font-medium">
                                    {{ contacto.nome }}
                                </Link>
                            </td>

                            <td class="p-3">{{ contacto.funcao ?? '-' }}</td>
                            <td class="p-3">{{ contacto.email ?? '-' }}</td>
                            <td class="p-3">{{ contacto.telemovel ?? contacto.telefone ?? '-' }}</td>

                            <td class="p-3">
                                <span v-if="contacto.entidades?.length">
                                    {{ contacto.entidades.map(e => e.nome).join(', ') }}
                                </span>
                                <span v-else>-</span>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div v-if="contactos.length === 0" class="p-6 text-center text-gray-400">
                    Ainda não existem contactos.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
