<script setup>
import { Link, useForm } from '@inertiajs/vue3'

const form = useForm({
    email: '',
    password: '',
    remember: false,
})

function submit() {
    form.post('/login')
}
</script>

<template>
    <div class="min-h-screen bg-slate-100 flex items-center justify-center p-6">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-sm border border-gray-100 p-8">
            <h1 class="text-3xl font-bold mb-2">Entrar</h1>
            <p class="text-gray-500 mb-6">Acede ao sistema de tickets.</p>

            <form @submit.prevent="submit" class="space-y-4">
                <div>
                    <label class="text-sm font-medium">Email</label>
                    <input v-model="form.email" type="email" class="mt-1 w-full border rounded-lg px-3 py-2" />
                    <p v-if="form.errors.email" class="text-red-500 text-sm mt-1">{{ form.errors.email }}</p>
                </div>

                <div>
                    <label class="text-sm font-medium">Password</label>
                    <input v-model="form.password" type="password" class="mt-1 w-full border rounded-lg px-3 py-2" />
                </div>

                <label class="flex items-center gap-2 text-sm">
                    <input v-model="form.remember" type="checkbox" />
                    Lembrar-me
                </label>

                <button class="w-full bg-blue-600 text-white py-2 rounded-lg" :disabled="form.processing">
                    Entrar
                </button>
            </form>

            <p class="text-sm text-gray-500 mt-6">
                Ainda não tens conta?
                <Link href="/register" class="text-blue-600 hover:underline">
                    Criar conta
                </Link>
            </p>
        </div>
    </div>
</template>
