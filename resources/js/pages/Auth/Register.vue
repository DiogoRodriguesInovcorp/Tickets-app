<script setup>
import { Link, useForm } from '@inertiajs/vue3'

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'operator',
    entidade_id: '',
})

function submit() {
    form.post('/register')
}
</script>

<template>
    <div class="min-h-screen bg-slate-100 flex items-center justify-center p-6">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-sm border border-gray-100 p-8">
            <h1 class="text-3xl font-bold mb-2">Criar conta</h1>
            <p class="text-gray-500 mb-6">Regista-te para entrar no sistema.</p>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="text-sm font-medium">Nome</label>
                    <input v-model="form.name" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    <p v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium">Email</label>
                    <input v-model="form.email" type="email" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    <p v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</p>
                </div>
                <div>
                    <label class="text-sm font-medium">Tipo de conta</label>
                    <select v-model="form.role" class="mt-1 w-full border rounded-lg px-3 py-2">
                        <option value="operator">Operador</option>
                        <option value="client">Cliente</option>
                    </select>
                </div>

                <div v-if="form.role === 'client'">
                    <label class="text-sm font-medium">ID da Entidade</label>
                    <input
                        v-model="form.entidade_id"
                        class="mt-1 w-full border rounded-lg px-3 py-2"
                        placeholder="Ex: 1"
                    />
                </div>

                <div>
                    <label class="text-sm font-medium">Password</label>
                    <input v-model="form.password" type="password" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    <p v-if="form.errors.password" class="text-red-500 text-sm mt-1">{{ form.errors.password }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium">Confirmar password</label>
                    <input v-model="form.password_confirmation" type="password" class="mt-1 w-full border rounded-lg px-3 py-2" />
                </div>

                <button class="w-full bg-blue-600 text-white py-2 rounded-lg" :disabled="form.processing">
                    Criar conta
                </button>
            </form>

            <p class="text-sm text-gray-500 mt-6">
                Já tens conta?
                <Link href="/login" class="text-blue-600 hover:underline">
                    Entrar
                </Link>
            </p>
        </div>
    </div>
</template>
