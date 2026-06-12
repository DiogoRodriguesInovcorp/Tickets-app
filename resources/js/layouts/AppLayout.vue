<script setup>
import { Link, router, usePage } from '@inertiajs/vue3'
import {
    LayoutDashboard,
    Inbox,
    Building2,
    Contact,
    Ticket,
    LogOut,
    User,
    Settings,
    Tags,
    ListChecks,
} from 'lucide-vue-next'

const page = usePage()

function logout() {
    router.post('/logout')
}
</script>

<template>
    <div class="flex h-screen bg-slate-50">
        <!-- SIDEBAR -->
        <aside class="w-64 bg-white border-r border-gray-100 p-4 flex flex-col">
            <div class="mb-8">
                <h1 class="text-xl font-bold text-gray-900">
                    Tickets App
                </h1>
                <p class="text-xs text-gray-500">
                    Sistema de suporte
                </p>
            </div>

            <nav class="space-y-1 text-sm flex-1">
                <div class="text-xs font-semibold text-gray-400 uppercase mb-2">
                    Geral
                </div>

                <Link
                    v-if="page.props.auth?.user?.role !== 'client'"
                    href="/dashboard"
                    class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-slate-100 text-gray-700"
                >
                    <LayoutDashboard class="w-4 h-4" />
                    Dashboard
                </Link>

                <Link
                    v-if="page.props.auth?.user?.role === 'client'"
                    href="/client/tickets"
                    class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-slate-100 text-gray-700"
                >
                    <Ticket class="w-4 h-4" />
                    Os meus Tickets
                </Link>

                <div class="text-xs font-semibold text-gray-400 uppercase mt-6 mb-2">
                    Tickets
                </div>

                <Link
                    v-if="page.props.auth?.user?.role !== 'client'"
                    href="/tickets"
                    class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-slate-100 text-gray-700"
                >
                    <Ticket class="w-4 h-4" />
                    Todos os Tickets
                </Link>

                <Link
                    v-if="page.props.auth?.user?.role !== 'client'"
                    href="/inboxes"
                    class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-slate-100 text-gray-700"
                >
                    <Inbox class="w-4 h-4" />
                    Inboxes
                </Link>

                <Link
                    href="/tickets/create"
                    class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-slate-100 text-gray-700"
                >
                    <Ticket class="w-4 h-4" />
                    Novo Ticket
                </Link>

                <template v-if="page.props.auth?.user?.role !== 'client'">
                    <div class="text-xs font-semibold text-gray-400 uppercase mt-6 mb-2">
                        Clientes
                    </div>

                    <Link
                        href="/entidades"
                        class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-slate-100 text-gray-700"
                    >
                        <Building2 class="w-4 h-4" />
                        Entidades
                    </Link>

                    <Link
                        href="/contactos"
                        class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-slate-100 text-gray-700"
                    >
                        <Contact class="w-4 h-4" />
                        Contactos
                    </Link>

                    <div class="text-xs font-semibold text-gray-400 uppercase mt-6 mb-2">
                        Configurações
                    </div>

                    <Link
                        href="/ticket-statuses"
                        class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-slate-100 text-gray-700"
                    >
                        <ListChecks class="w-4 h-4" />
                        Estados
                    </Link>

                    <Link
                        href="/ticket-types"
                        class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-slate-100 text-gray-700"
                    >
                        <Tags class="w-4 h-4" />
                        Tipos de Ticket
                    </Link>
                </template>
            </nav>

            <div class="border-t border-gray-100 pt-4">
                <div class="flex items-center gap-2 mb-3 text-sm text-gray-600">
                    <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center">
                        <User class="w-4 h-4" />
                    </div>

                    <div class="truncate">
                        {{ page.props.auth?.user?.name ?? 'Utilizador' }}
                    </div>
                </div>

                <button
                    @click="logout"
                    class="w-full flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-red-50 text-red-600 text-sm"
                >
                    <LogOut class="w-4 h-4" />
                    Sair
                </button>
            </div>
        </aside>

        <!-- CONTENT -->
        <main class="flex-1 p-8 overflow-y-auto">
            <slot />
        </main>
    </div>
</template>
