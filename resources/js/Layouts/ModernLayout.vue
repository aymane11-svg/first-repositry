<script setup>
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import axios from 'axios';

const page = usePage();
const sidebarOpen = ref(true);

const allNavigation = [
    { name: 'Tableau de bord', route: 'dashboard', icon: 'dashboard', admin: false },
    { name: 'Fournisseurs', route: 'fournisseurs.index', icon: 'fournisseurs', admin: true },
    { name: 'Collectes', route: 'collectes.index', icon: 'collectes', admin: true },
    { name: 'Qualité', route: 'quality.index', icon: 'quality', admin: false },
];

const navigation = computed(() => {
    const user = page.props.auth?.user;
    if (user && user.role?.toLowerCase() === 'admin') {
        return allNavigation;
    }
    return allNavigation.filter(item => !item.admin);
});
const isCurrentRoute = (routeName) => {
    return route().current(routeName);
};

const logout = async () => {
    try {
        await axios.post(route('logout'));
    } catch (error) {
        console.error('Logout error:', error);
    }
    // Redirection immédiate
    window.location.href = route('login');
};
</script>

<template>
    <div class="flex h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-emerald-50">
        <!-- Sidebar -->
        <div :class="[
            'fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-white via-blue-50 to-white shadow-2xl transform transition-all duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0',
            sidebarOpen ? 'translate-x-0' : '-translate-x-full',
        ]">
            <div class="flex flex-col h-full">
                <!-- Sidebar Header -->
                <div class="flex items-center justify-between h-24 px-6 border-b-2 border-gradient-to-r from-blue-200 via-emerald-200 to-transparent bg-gradient-to-r from-blue-50 to-emerald-50">
                    <Link :href="route('dashboard')" class="flex items-center space-x-4 hover:opacity-90 transition-all hover:scale-105 duration-300">
                        <div class="relative group">
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-emerald-500 rounded-2xl blur-lg opacity-50 group-hover:opacity-75 transition-opacity duration-300"></div>
                            <img src="/images/Colaimo.webp" alt="Colaimo" class="h-16 w-16 object-cover rounded-2xl shadow-xl border-2 border-white relative" />
                        </div>
                        <div class="flex flex-col">
                            <span class="text-2xl font-black bg-gradient-to-r from-blue-600 to-emerald-600 bg-clip-text text-transparent">Colaimo</span>
                            <span class="text-xs text-gray-500 font-semibold">Gestion Qualité</span>
                        </div>
                    </Link>
                    <button
                        @click="sidebarOpen = false"
                        class="lg:hidden p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-all duration-200"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Navigation Links -->
                <nav class="flex-1 px-3 py-6 space-y-2 overflow-y-auto">
                    <Link
                        v-for="item in navigation"
                        :key="item.route"
                        :href="route(item.route)"
                        :class="[
                            'flex items-center px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-300 group relative overflow-hidden',
                            isCurrentRoute(item.route)
                                ? 'bg-gradient-to-r from-blue-500 to-emerald-500 text-white shadow-lg shadow-blue-500/50 scale-105'
                                : 'text-gray-700 hover:bg-gradient-to-r hover:from-blue-50 hover:to-emerald-50 hover:text-blue-700 hover:shadow-md'
                        ]"
                    >
                        <div class="absolute inset-0 bg-gradient-to-r from-blue-400 to-emerald-400 opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                        <svg class="w-5 h-5 mr-3 relative z-10 transition-transform group-hover:scale-110 duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path v-if="item.icon === 'dashboard'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-3m0 0l7-4 7 4M5 9v10a1 1 0 001 1h12a1 1 0 001-1V9m-9 5h4" />
                            <path v-else-if="item.icon === 'fournisseurs'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 8.646 4 4 0 010-8.646M3 20h18a2 2 0 002-2V9a2 2 0 00-2-2h-5.5a1 1 0 00-.82.384l-2.09-2.556A1 1 0 008.5 4H5a2 2 0 00-2 2v9a2 2 0 002 2z" />
                            <path v-else-if="item.icon === 'collectes'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            <path v-else-if="item.icon === 'quality'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span class="relative z-10">{{ item.name }}</span>
                    </Link>
                </nav>

                <!-- Sidebar Footer -->
                <div class="p-4 border-t-2 border-blue-200 bg-gradient-to-r from-blue-50 to-emerald-50">
                    <div class="flex items-center justify-between p-3 hover:bg-white rounded-xl transition-all duration-300 cursor-pointer group border-2 border-blue-100 hover:border-blue-300 shadow-sm hover:shadow-md">
                        <div class="flex items-center min-w-0 flex-1">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-emerald-500 rounded-full flex items-center justify-center flex-shrink-0 shadow-lg group-hover:scale-110 transition-transform duration-300">
                                <span class="text-white text-sm font-bold">{{ $page.props.auth.user.name.charAt(0) }}</span>
                            </div>
                            <div class="mx-3 min-w-0 flex-1">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ $page.props.auth.user.name }}</p>
                                <p class="text-xs text-gray-500 truncate capitalize">{{ $page.props.auth.user.role }}</p>
                            </div>
                        </div>
                        <button
                            @click="logout"
                            class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 transition-all duration-300 rounded-lg opacity-0 group-hover:opacity-100"
                            title="Déconnexion"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Top Navigation Bar -->
            <div class="h-16 bg-white border-b border-gray-100 flex items-center px-6 gap-4">
                <button
                    @click="sidebarOpen = !sidebarOpen"
                    class="lg:hidden p-2 text-gray-400 hover:text-gray-600 transition-colors"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div class="flex-1 flex items-center justify-between">
                    <slot name="header" />
                    <div class="flex items-center gap-2">
                        <button class="p-2 text-gray-400 hover:text-gray-600 transition-colors rounded-lg hover:bg-gray-50">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <main class="flex-1 overflow-auto">
                <div class="p-8">
                    <slot />
                </div>
            </main>
        </div>

        <!-- Overlay for mobile -->
        <div
            v-if="sidebarOpen"
            @click="sidebarOpen = false"
            class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
        ></div>
    </div>
</template>

<style scoped>
::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

::-webkit-scrollbar-track {
    background: transparent;
}

::-webkit-scrollbar-thumb {
    background: #d1d5db;
    border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
    background: #9ca3af;
}
</style>
