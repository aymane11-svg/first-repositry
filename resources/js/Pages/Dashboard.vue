<script setup>
import { computed } from 'vue';
import ModernLayout from '@/Layouts/ModernLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    totalMilk: {
        type: [String, Number],
        default: 0,
    },
    totalCollections: {
        type: [String, Number],
        default: 0,
    },
    totalFournisseurs: {
        type: [String, Number],
        default: 0,
    },
    quantityPerProvider: {
        type: Array,
        default: () => [],
    },
});

const stats = computed(() => ({
    total_milk: props.totalMilk,
    total_collections: props.totalCollections,
    total_suppliers: props.totalFournisseurs,
}));

const loading = computed(() => false);

const getColorClasses = (color) => {
    const colors = {
        blue: 'from-blue-50 to-blue-50 border-l-4 border-blue-500',
        green: 'from-emerald-50 to-emerald-50 border-l-4 border-emerald-500',
        purple: 'from-purple-50 to-purple-50 border-l-4 border-purple-500',
        amber: 'from-amber-50 to-amber-50 border-l-4 border-amber-500',
    };
    return colors[color] || colors.blue;
};

const getIconColor = (color) => {
    const colors = {
        blue: 'text-blue-600',
        green: 'text-emerald-600',
        purple: 'text-purple-600',
        amber: 'text-amber-600',
    };
    return colors[color] || colors.blue;
};
</script>

<template>
    <Head title="Tableau de bord" />

    <ModernLayout>
        <template #header>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Tableau de bord</h1>
                <p class="text-sm text-gray-500 mt-1">Bienvenue! Voici votre aperçu commercial laitier.</p>
            </div>
        </template>

        <div v-if="loading" class="flex items-center justify-center h-96">
            <div class="animate-spin">
                <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div v-else class="space-y-8 animate-fade-in">
            <!-- Key Metrics Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Milk -->
                <div class="group">
                    <div :class="['rounded-2xl p-6 border-2 bg-gradient-to-br hover:shadow-2xl hover:scale-105 transition-all duration-500', 'from-blue-50 to-blue-100 border-blue-300 hover:border-blue-500 shadow-lg']">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-bold text-blue-700 mb-2 uppercase tracking-wide">Lait collecté total</p>
                                <p class="text-4xl font-black bg-gradient-to-r from-blue-600 to-blue-800 bg-clip-text text-transparent">{{ stats.total_milk || '0' }}<span class="text-lg text-blue-600 font-semibold ml-1">L</span></p>
                                <p class="text-xs text-blue-600 mt-3 font-semibold flex items-center gap-1"><svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path d="M12 7a1 1 0 110-2h.01a1 1 0 110 2H12zm-4 4a1 1 0 100-2H7.99a1 1 0 100 2H8z"/></svg>+12.5% vs semaine dernière</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-gradient-to-br from-blue-400 to-blue-600 text-white shadow-lg group-hover:scale-110 group-hover:rotate-12 transition-transform duration-500">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Collections -->
                <Link :href="route('collectes.index')" class="group block">
                    <div class="rounded-2xl p-6 border-2 bg-gradient-to-br from-emerald-50 to-emerald-100 border-emerald-300 hover:border-emerald-500 shadow-lg hover:shadow-2xl hover:scale-105 transition-all duration-500">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-bold text-emerald-700 mb-2 uppercase tracking-wide">Collectes aujourd'hui</p>
                                <p class="text-4xl font-black bg-gradient-to-r from-emerald-600 to-emerald-800 bg-clip-text text-transparent">{{ stats.total_collections || '0' }}</p>
                                <p class="text-xs text-emerald-600 mt-3 font-semibold flex items-center gap-1"><svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path d="M12 7a1 1 0 110-2h.01a1 1 0 110 2H12zm-4 4a1 1 0 100-2H7.99a1 1 0 100 2H8z"/></svg>+4.3% vs hier</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 text-white shadow-lg group-hover:scale-110 group-hover:rotate-12 transition-transform duration-500">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </Link>

                <!-- Active Suppliers -->
                <Link :href="route('fournisseurs.index')" class="group block">
                    <div class="rounded-2xl p-6 border-2 bg-gradient-to-br from-purple-50 to-purple-100 border-purple-300 hover:border-purple-500 shadow-lg hover:shadow-2xl hover:scale-105 transition-all duration-500">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-bold text-purple-700 mb-2 uppercase tracking-wide">Fournisseurs actifs</p>
                                <p class="text-4xl font-black bg-gradient-to-r from-purple-600 to-purple-800 bg-clip-text text-transparent">{{ stats.total_suppliers || '0' }}</p>
                                <p class="text-xs text-purple-600 mt-3 font-semibold flex items-center gap-1"><svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M12 7a1 1 0 110-2h.01a1 1 0 110 2H12zm-4 4a1 1 0 100-2H7.99a1 1 0 100 2H8z"/></svg>+2 ce mois</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-gradient-to-br from-purple-400 to-purple-600 text-white shadow-lg group-hover:scale-110 group-hover:rotate-12 transition-transform duration-500">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 8.646 4 4 0 010-8.646M3 20h18a2 2 0 002-2V9a2 2 0 00-2-2h-5.5a1 1 0 00-.82.384l-2.09-2.556A1 1 0 008.5 4H5a2 2 0 00-2 2v9a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </Link>

                <!-- Average Quality -->
                <Link :href="route('quality.index')" class="group block">
                    <div class="rounded-2xl p-6 border-2 bg-gradient-to-br from-amber-50 to-amber-100 border-amber-300 hover:border-amber-500 shadow-lg hover:shadow-2xl hover:scale-105 transition-all duration-500">
                        <div class="flex items-start justify-between">
                            <div>
                                <p class="text-sm font-bold text-amber-700 mb-2 uppercase tracking-wide">Score qualité moyen</p>
                                <p class="text-4xl font-black bg-gradient-to-r from-amber-600 to-amber-800 bg-clip-text text-transparent">85%</p>
                                <p class="text-xs text-amber-600 mt-3 font-semibold flex items-center gap-1"><svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path d="M12 7a1 1 0 110-2h.01a1 1 0 110 2H12zm-4 4a1 1 0 100-2H7.99a1 1 0 100 2H8z"/></svg>Normes excellentes</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-gradient-to-br from-amber-400 to-amber-600 text-white shadow-lg group-hover:scale-110 group-hover:rotate-12 transition-transform duration-500">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m7 8a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </Link>
            </div>

            <!-- Recent Collections Table -->
            <div class="bg-white rounded-2xl border-2 border-gray-200 shadow-xl hover:shadow-2xl transition-shadow duration-500 overflow-hidden">
                <div class="p-6 border-b-2 border-gradient-to-r from-blue-200 to-emerald-200 bg-gradient-to-r from-blue-50 to-emerald-50">
                    <h2 class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-emerald-600 bg-clip-text text-transparent">Collectes récentes</h2>
                    <p class="text-sm text-gray-600 mt-1">Vos derniers enregistrements de collecte de lait</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200 bg-gray-50">
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Supplier</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Quantity</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Quality</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="collection in stats.recent_collections"
                                :key="collection.id"
                                class="border-b border-gray-100 hover:bg-gray-50 transition-colors duration-150"
                            >
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">{{ collection.date }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-blue-500 rounded-full flex items-center justify-center">
                                            <span class="text-white text-xs font-semibold">{{ collection.fournisseur?.nom.charAt(0) }}</span>
                                        </div>
                                        <span class="text-sm text-gray-900">{{ collection.fournisseur?.nom }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-semibold text-gray-900">{{ collection.quantite }} L</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        :class="[
                                            'px-3 py-1 inline-flex items-center gap-1 text-xs font-semibold rounded-full',
                                            collection.qualite === 'Excellent'
                                                ? 'bg-emerald-100 text-emerald-800'
                                                : 'bg-amber-100 text-amber-800'
                                        ]"
                                    >
                                        <svg v-if="collection.qualite === 'Excellent'" class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                        {{ collection.qualite }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        Active
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-between bg-gray-50">
                    <p class="text-sm text-gray-600">Showing {{ stats.recent_collections?.length || 0 }} recent collections</p>
                    <Link :href="route('collectes.index')" class="text-sm font-semibold text-blue-600 hover:text-blue-700">View all →</Link>
                </div>
            </div>
        </div>
    </ModernLayout>
</template>
