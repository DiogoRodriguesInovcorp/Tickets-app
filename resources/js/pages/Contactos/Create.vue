<script setup>
import AppLayout from '@/layouts/AppLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'

defineProps({
    entidades: Array,
})

const form = useForm({
    nome: '',
    funcao: '',
    email: '',
    telefone: '',
    telemovel: '',
    notas_internas: '',
    entidades: [],
})

function submit() {
    form.post('/contactos')
}
</script>

<template>
    <AppLayout>
        <div class="max-w-4xl mx-auto space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">Novo Contacto</h1>
                    <p class="text-gray-500">Regista uma pessoa de contacto.</p>
                </div>

                <Link href="/contactos" class="px-4 py-2 border rounded-xl">
                    Voltar
                </Link>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Nome</label>
                        <input v-model="form.nome" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Função</label>
                        <input v-model="form.funcao" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Email</label>
                        <input v-model="form.email" type="email" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Telefone</label>
                        <input v-model="form.telefone" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Telemóvel</label>
                        <input v-model="form.telemovel" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    </div>

                    <div>
                        <label class="text-sm font-medium">Entidades</label>
                        <select v-model="form.entidades" multiple class="mt-1 w-full border rounded-lg px-3 py-2 min-h-28">
                            <option v-for="entidade in entidades" :key="entidade.id" :value="entidade.id">
                                {{ entidade.nome }}
                            </option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="text-sm font-medium">Notas internas</label>
                    <textarea v-model="form.notas_internas" rows="4" class="mt-1 w-full border rounded-lg px-3 py-2"></textarea>
                </div>

                <div class="flex justify-end">
                    <button class="bg-blue-600 text-white px-5 py-2 rounded-lg" :disabled="form.processing">
                        Guardar
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
