<script setup>
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import ModernLayout from '@/Layouts/ModernLayout.vue';
import { router } from '@inertiajs/vue3';

defineProps({
    fournisseurs: {
        type: Array,
        default: () => [],
    },
});

const showModal = ref(false);
const editingFournisseur = ref(null);

const formData = ref({
    nom: '',
    telephone: '',
    adresse: '',
});

const openModal = (fournisseur = null) => {
    editingFournisseur.value = fournisseur;
    if (fournisseur) {
        formData.value = { ...fournisseur };
    } else {
        formData.value = { nom: '', telephone: '', adresse: '' };
    }
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    editingFournisseur.value = null;
    formData.value = { nom: '', telephone: '', adresse: '' };
};

const saveFournisseur = () => {
    if (editingFournisseur.value) {
        router.put(`/fournisseurs/${editingFournisseur.value.id}`, formData.value, {
            onSuccess: closeModal,
        });
    } else {
        router.post('/fournisseurs', formData.value, {
            onSuccess: closeModal,
        });
    }
};

const deleteFournisseur = (id) => {
    if (confirm('Are you sure?')) {
        router.delete(`/fournisseurs/${id}`);
    }
};
</script>

<template>
    <Head title="Fournisseurs" />

    <ModernLayout>
        <template #header>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Gestion des fournisseurs</h1>
                <p class="text-sm text-gray-500 mt-1">Gérez tous vos fournisseurs de lait</p>
            </div>
        </template>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">Tous les fournisseurs</h2>
                        <p class="text-sm text-gray-500 mt-1">{{ fournisseurs.length }} fournisseur{{ fournisseurs.length !== 1 ? 's' : '' }} dans le système</p>
                    </div>
                    <button
                        @click="openModal()"
                        class="px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center gap-2"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Ajouter fournisseur
                    </button>
                </div>

                <div v-if="fournisseurs.length === 0" class="p-12 text-center">
                    <svg class="w-12 h-12 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <p class="text-gray-500 mb-4">Aucun fournisseur pour le moment. Créez votre premier fournisseur pour commencer.</p>
                    <button
                        @click="openModal()"
                        class="px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700"
                    >
                        Ajouter le premier fournisseur
                    </button>
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200 bg-gray-50">
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nom</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Téléphone</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Adresse</th>
                                <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="fournisseur in fournisseurs"
                                :key="fournisseur.id"
                                class="border-b border-gray-100 hover:bg-gray-50 transition-colors duration-150"
                            >
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                            <span class="text-white text-sm font-semibold">{{ fournisseur.nom.charAt(0) }}</span>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">{{ fournisseur.nom }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ fournisseur.telephone }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ fournisseur.adresse }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                                    <button
                                        @click="openModal(fournisseur)"
                                        class="text-blue-600 hover:text-blue-900 transition-colors"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        @click="deleteFournisseur(fournisseur.id)"
                                        class="text-red-600 hover:text-red-900 transition-colors"
                                    >
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        <!-- Modern Supplier Modal -->
        <Teleport to="body">
            <div
                v-if="showModal"
                class="fixed inset-0 z-50 flex items-center justify-center p-4"
                @click.self="closeModal"
            >
                <div class="absolute inset-0 bg-black bg-opacity-50 transition-opacity duration-300"></div>
                <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full">
                    <!-- Modal Header -->
                    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ editingFournisseur ? 'Edit Supplier' : 'Add New Supplier' }}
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
                    <form @submit.prevent="saveFournisseur" class="p-6 space-y-4">
                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Supplier Name *</label>
                            <input
                                v-model="formData.nom"
                                type="text"
                                required
                                placeholder="Enter supplier name"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                            />
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Phone Number *</label>
                            <input
                                v-model="formData.telephone"
                                type="tel"
                                required
                                placeholder="Enter phone number"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                            />
                        </div>

                        <!-- Address -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-900 mb-2">Address *</label>
                            <input
                                v-model="formData.adresse"
                                type="text"
                                required
                                placeholder="Enter address"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                            />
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
                                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors"
                            >
                                {{ editingFournisseur ? 'Update Supplier' : 'Add Supplier' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>
    </ModernLayout>
</template>
