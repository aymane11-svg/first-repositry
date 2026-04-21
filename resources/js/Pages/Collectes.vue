<script setup>
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import ModernLayout from '@/Layouts/ModernLayout.vue';
import { router } from '@inertiajs/vue3';

defineProps({
    collectes: {
        type: Array,
        default: () => [],
    },
    fournisseurs: {
        type: Array,
        default: () => [],
    },
});

const showModal = ref(false);
const editingCollecte = ref(null);

const formData = ref({
    fournisseur_id: '',
    quantite: '',
    qualite: 'Excellent',
    date: new Date().toISOString().split('T')[0],
    temperature: '',
    acidite: '',
    bacteries: '',
});

const openModal = (collecte = null) => {
    editingCollecte.value = collecte;
    if (collecte) {
        formData.value = { ...collecte };
    } else {
        formData.value = {
            fournisseur_id: '',
            quantite: '',
            qualite: 'Excellent',
            date: new Date().toISOString().split('T')[0],
            temperature: '',
            acidite: '',
            bacteries: '',
        };
    }
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    editingCollecte.value = null;
};

const saveCollecte = () => {
    if (editingCollecte.value) {
        router.put(`/collectes/${editingCollecte.value.id}`, formData.value, {
            onSuccess: closeModal,
        });
    } else {
        router.post('/collectes', formData.value, {
            onSuccess: closeModal,
        });
    }
};

const deleteCollecte = (id) => {
    if (confirm('Are you sure?')) {
        router.delete(`/collectes/${id}`);
    }
};

const getQualityColor = (quality) => {
    switch(quality) {
        case 'Excellent':
            return 'bg-emerald-100 text-emerald-800';
        case 'Good':
            return 'bg-blue-100 text-blue-800';
        case 'Average':
            return 'bg-amber-100 text-amber-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};
</script>

<template>
    <Head title="Collectes" />

    <ModernLayout>
        <template #header>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Gestion des collectes</h1>
                <p class="text-sm text-gray-500 mt-1">Suivez et gérez les collectes de lait</p>
            </div>
        </template>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">Collectes de lait</h2>
                        <p class="text-sm text-gray-500 mt-1">{{ collectes.length }} collecte{{ collectes.length !== 1 ? 's' : '' }} enregistrée(s)</p>
                    </div>
                    <button
                        @click="openModal()"
                        class="px-4 py-2 bg-emerald-600 text-white font-medium rounded-lg hover:bg-emerald-700 transition-colors duration-200 flex items-center gap-2"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Enregistrer collecte
                    </button>
                </div>

                <div v-if="collectes.length === 0" class="p-12 text-center">
                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m0 0h6m-6-6H6m0 0H0" />
                    </svg>
                    <p class="text-gray-500 mb-4">Aucune collecte pour le moment. Commencez à enregistrer votre première collecte de lait.</p>
                    <button
                        @click="openModal()"
                        class="px-4 py-2 bg-emerald-600 text-white font-medium rounded-lg hover:bg-emerald-700"
                    >
                        Enregistrer la première collecte
                    </button>
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200 bg-gray-50">
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Fournisseur</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Quantité</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Qualité</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Température</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Acidité</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="collecte in collectes"
                                :key="collecte.id"
                                class="border-b border-gray-100 hover:bg-gray-50 transition-colors duration-150"
                            >
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ collecte.date }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-gradient-to-br from-purple-400 to-purple-500 rounded-full flex items-center justify-center flex-shrink-0">
                                            <span class="text-white text-xs font-semibold">{{ collecte.fournisseur?.nom.charAt(0) }}</span>
                                        </div>
                                        <span class="text-sm text-gray-900">{{ collecte.fournisseur?.nom }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-semibold text-gray-900">{{ collecte.quantite }} L</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span :class="['px-3 py-1 text-xs font-semibold rounded-full', getQualityColor(collecte.qualite)]">
                                        {{ collecte.qualite }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ collecte.temperature ? `${collecte.temperature}°C` : '—' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ collecte.acidite ? `${collecte.acidite}` : '—' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        <!-- Modern Collection Modal -->
        <Teleport to="body">
            <div
                v-if="showModal"
                class="fixed inset-0 z-50 flex items-center justify-center p-4"
                @click.self="closeModal"
            >
                <div class="absolute inset-0 bg-black bg-opacity-50 transition-opacity duration-300"></div>
                <div class="relative bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                    <!-- Modal Header -->
                    <div class="sticky top-0 p-6 border-b border-gray-200 bg-white flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ editingCollecte ? 'Edit Collection' : 'Record New Collection' }}
                        </h3>
                        <button
                            @click="closeModal"
                            class="text-gray-400 hover:text-gray-600 transition-colors p-1"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Modal Content -->
                    <form @submit.prevent="saveCollecte" class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Supplier -->
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Supplier *</label>
                                <select
                                    v-model="formData.fournisseur_id"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                >
                                    <option value="">Select a supplier</option>
                                    <option v-for="supplier in fournisseurs" :key="supplier.id" :value="supplier.id">
                                        {{ supplier.nom }}
                                    </option>
                                </select>
                            </div>

                            <!-- Date -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Date *</label>
                                <input
                                    v-model="formData.date"
                                    type="date"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                />
                            </div>

                            <!-- Quantity -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Quantity (L) *</label>
                                <input
                                    v-model.number="formData.quantite"
                                    type="number"
                                    step="0.01"
                                    required
                                    placeholder="0.00"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                />
                            </div>

                            <!-- Quality -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Quality *</label>
                                <select
                                    v-model="formData.qualite"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                >
                                    <option value="Excellent">Excellent</option>
                                    <option value="Good">Good</option>
                                    <option value="Average">Average</option>
                                </select>
                            </div>

                            <!-- Temperature -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Temperature (°C)</label>
                                <input
                                    v-model.number="formData.temperature"
                                    type="number"
                                    step="0.1"
                                    placeholder="e.g., 4.5"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                />
                            </div>

                            <!-- Acidity -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Acidity</label>
                                <input
                                    v-model.number="formData.acidite"
                                    type="number"
                                    step="0.01"
                                    placeholder="e.g., 6.5"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all"
                                />
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                            <button
                                type="button"
                                @click="closeModal"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-colors"
                            >
                                {{ editingCollecte ? 'Update Collection' : 'Record Collection' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>
    </ModernLayout>
</template>
