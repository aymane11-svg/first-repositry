<script setup>
import { ref, onMounted } from 'vue'
import ModernLayout from '@/Layouts/ModernLayout.vue'
import { Head } from '@inertiajs/vue3'
import axios from 'axios'

const qualityStats = ref({})
const alerts = ref([])
const thresholds = ref([])
const showThresholdModal = ref(false)
const editingThreshold = ref(null)
const loading = ref(true)
const saving = ref(false)
const errors = ref({})
const loadError = ref('')
const successMessage = ref('')

const requestWithTimeout = (promise, timeout = 10000) => {
    return Promise.race([
        promise,
        new Promise((_, reject) => setTimeout(() => reject(new Error('Request timed out')), timeout))
    ])
}

const thresholdForm = ref({
    name: '',
    description: '',
    temperature_min: 2.0,
    temperature_max: 6.0,
    acidite_min: 6.4,
    acidite_max: 7.2,
    bacteries_max: 100000,
    matiere_grasse_min: 3.5,
    proteines_min: 3.0,
    lactose_min: 4.5
})

const loadQualityData = async () => {
    try {
        errors.value = {}
        loadError.value = ''

        const [statsResponse, alertsResponse, thresholdsResponse] = await Promise.all([
            requestWithTimeout(axios.get('/api/quality/stats')),
            requestWithTimeout(axios.get('/api/quality/alerts')),
            requestWithTimeout(axios.get('/api/quality/thresholds'))
        ])

        qualityStats.value = statsResponse.data.data || {}
        alerts.value = alertsResponse.data.data || []
        thresholds.value = thresholdsResponse.data.data || []
    } catch (error) {
        console.error('Error loading quality data:', error)
        loadError.value = error.response?.data?.message || error.message || 'Impossible de charger les données de qualité.'
    } finally {
        loading.value = false
    }
}

const editThreshold = (threshold) => {
    editingThreshold.value = threshold
    thresholdForm.value = { ...threshold }
    showThresholdModal.value = true
}

const closeThresholdModal = () => {
    showThresholdModal.value = false
    editingThreshold.value = null
    errors.value = {}
    successMessage.value = ''
    thresholdForm.value = {
        name: '',
        description: '',
        temperature_min: 2.0,
        temperature_max: 6.0,
        acidite_min: 6.4,
        acidite_max: 7.2,
        bacteries_max: 100000,
        matiere_grasse_min: 3.5,
        proteines_min: 3.0,
        lactose_min: 4.5
    }
}

const saveThreshold = async () => {
    try {
        errors.value = {}
        successMessage.value = ''
        saving.value = true

        console.log('Saving threshold:', {
            isEditing: !!editingThreshold.value,
            id: editingThreshold.value?.id,
            data: thresholdForm.value
        })

        if (editingThreshold.value) {
            if (!editingThreshold.value.id) {
                throw new Error('Missing threshold id for update')
            }
            const response = await axios.put(`/api/quality/thresholds/${editingThreshold.value.id}`, thresholdForm.value)
            console.log('Update response:', response.data)
            successMessage.value = 'Threshold updated successfully!'
        } else {
            const response = await axios.post('/api/quality/thresholds', thresholdForm.value)
            console.log('Create response:', response.data)
            successMessage.value = 'Threshold created successfully!'
        }

        // Show success for 2 seconds then close
        setTimeout(() => {
            closeThresholdModal()
            loadQualityData()
        }, 1000)
    } catch (error) {
        console.error('Error saving threshold:', {
            status: error.response?.status,
            data: error.response?.data,
            message: error.message
        })

        if (error.response?.status === 422 && error.response.data.errors) {
            errors.value = error.response.data.errors
        } else if (error.response?.data?.message) {
            errors.value = { form: [error.response.data.message] }
        } else if (error.response?.data?.errors) {
            errors.value = error.response.data.errors
        } else {
            errors.value = { form: [error.message || 'An error occurred while saving the threshold'] }
        }
    } finally {
        saving.value = false
    }
}

const toggleThreshold = async (threshold) => {
    try {
        await axios.patch(`/api/quality/thresholds/${threshold.id}/toggle`)
        await loadQualityData()
    } catch (error) {
        console.error('Error toggling threshold:', error)
    }
}

const deleteThreshold = async (threshold) => {
    if (!confirm(`Supprimer le seuil "${threshold.name}" ? Cette action est définitive.`)) {
        return
    }

    try {
        await axios.delete(`/api/quality/thresholds/${threshold.id}`)
        await loadQualityData()
    } catch (error) {
        console.error('Error deleting threshold:', error)
        errors.value = { form: [error.response?.data?.message || 'Impossible de supprimer le seuil.'] }
    }
}

onMounted(() => {
    loadQualityData()
})
</script>

<template>
    <Head title="Quality Management" />

    <ModernLayout>
        <template #header>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Quality Management</h1>
                <p class="text-sm text-gray-500 mt-1">Monitor and manage milk quality standards</p>
            </div>
        </template>

        <div v-if="loading" class="flex items-center justify-center h-96">
            <div class="animate-spin">
                <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <div v-else class="space-y-8">
            <div v-if="loadError" class="rounded-xl border border-red-200 bg-red-50 p-6 text-red-700">
                <p class="font-semibold">Erreur de chargement des données de qualité</p>
                <p class="text-sm mt-2">{{ loadError }}</p>
            </div>
            <!-- Quality Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="rounded-xl p-6 border border-emerald-200 bg-gradient-to-br from-emerald-50 to-emerald-50">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-2">Premium Quality</p>
                            <p class="text-3xl font-bold text-gray-900">{{ qualityStats.premium_count || 0 }}</p>
                            <p class="text-xs text-gray-500 mt-2">Collections meeting premium standards</p>
                        </div>
                        <div class="p-3 rounded-lg bg-emerald-100 text-emerald-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl p-6 border border-amber-200 bg-gradient-to-br from-amber-50 to-amber-50">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-2">Standard Quality</p>
                            <p class="text-3xl font-bold text-gray-900">{{ qualityStats.standard_count || 0 }}</p>
                            <p class="text-xs text-gray-500 mt-2">Collections meeting standard thresholds</p>
                        </div>
                        <div class="p-3 rounded-lg bg-amber-100 text-amber-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl p-6 border border-red-200 bg-gradient-to-br from-red-50 to-red-50">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-2">Rejected</p>
                            <p class="text-3xl font-bold text-gray-900">{{ qualityStats.rejected_count || 0 }}</p>
                            <p class="text-xs text-gray-500 mt-2">Collections below minimum standards</p>
                        </div>
                        <div class="p-3 rounded-lg bg-red-100 text-red-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 5v1M12 3a9 9 0 100 18 9 9 0 000-18z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl p-6 border border-blue-200 bg-gradient-to-br from-blue-50 to-blue-50">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600 mb-2">Average Score</p>
                            <p class="text-3xl font-bold text-gray-900">{{ qualityStats.average_score ? qualityStats.average_score.toFixed(1) : '0.0' }}%</p>
                            <p class="text-xs text-gray-500 mt-2">Overall quality performance</p>
                        </div>
                        <div class="p-3 rounded-lg bg-blue-100 text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quality Alerts -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Quality Alerts</h2>
                    <p class="text-sm text-gray-500 mt-1">Real-time notifications for quality issues</p>
                </div>

                <div class="p-6">
                    <div v-if="alerts.length === 0" class="text-center py-8">
                        <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-gray-500 text-sm">No quality alerts. All collections are within standards.</p>
                    </div>
                    <div v-else class="space-y-3">
                        <div
                            v-for="alert in alerts"
                            :key="alert.id"
                            class="flex items-start gap-3 p-4 rounded-lg border border-red-200 bg-red-50"
                        >
                            <svg class="w-5 h-5 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-red-900">{{ alert.collecte_reference }}</p>
                                <p class="text-sm text-red-700 mt-1">{{ alert.message }}</p>
                                <p class="text-xs text-red-600 mt-2">{{ alert.created_at }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quality Thresholds Management -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">Quality Thresholds</h2>
                        <p class="text-sm text-gray-500 mt-1">Configure quality standards for different milk types</p>
                    </div>
                    <button
                        @click="showThresholdModal = true"
                        class="px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-200 flex items-center gap-2"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Add Threshold
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200 bg-gray-50">
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name & Description</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Temperature (°C)</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Acidity</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Bacteria Max</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Fat Min (%)</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="threshold in thresholds"
                                :key="threshold.id"
                                class="border-b border-gray-100 hover:bg-gray-50 transition-colors duration-150"
                            >
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-900">{{ threshold.name }}</div>
                                    <div class="text-xs text-gray-500 mt-1">{{ threshold.description }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ threshold.temperature_min }}°C - {{ threshold.temperature_max }}°C
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ threshold.acidite_min }} - {{ threshold.acidite_max }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    ≤ {{ threshold.bacteries_max?.toLocaleString() || '0' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                    ≥ {{ threshold.matiere_grasse_min }}%
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        :class="[
                                            'px-3 py-1 inline-flex items-center gap-1 text-xs font-semibold rounded-full',
                                            threshold.is_active
                                                ? 'bg-emerald-100 text-emerald-800'
                                                : 'bg-gray-100 text-gray-800'
                                        ]"
                                    >
                                        <svg v-if="threshold.is_active" class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                        {{ threshold.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button
                                        @click="editThreshold(threshold)"
                                        class="text-blue-600 hover:text-blue-900 mr-4 transition-colors px-3 py-1 rounded hover:bg-blue-50"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        @click="toggleThreshold(threshold)"
                                        :class="[
                                            'px-4 py-2 rounded-lg font-semibold transition-all duration-200 cursor-pointer mr-4',
                                            threshold.is_active
                                                ? 'bg-red-100 text-red-700 hover:bg-red-200 active:scale-95'
                                                : 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200 active:scale-95'
                                        ]"
                                    >
                                        {{ threshold.is_active ? 'Disable' : 'Enable' }}
                                    </button>
                                    <button
                                        @click="deleteThreshold(threshold)"
                                        class="px-3 py-1 rounded-lg text-red-600 border border-red-200 hover:bg-red-50 transition-colors"
                                    >
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    <p class="text-sm text-gray-600">{{ thresholds.length }} quality threshold{{ thresholds.length !== 1 ? 's' : '' }} configured</p>
                </div>
            </div>
        </div>

        <!-- Modern Threshold Modal -->
        <Teleport to="body">
            <div
                v-if="showThresholdModal"
                class="fixed inset-0 z-50 flex items-center justify-center p-4"
                @click.self="closeThresholdModal"
            >
                <div class="absolute inset-0 bg-black bg-opacity-50 transition-opacity duration-300"></div>
                <div class="relative bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
                    <!-- Modal Header -->
                    <div class="sticky top-0 p-6 border-b border-gray-200 bg-white flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-900">
                            {{ editingThreshold ? 'Edit Quality Threshold' : 'Create New Threshold' }}
                        </h3>
                        <button
                            @click="closeThresholdModal"
                            class="text-gray-400 hover:text-gray-600 transition-colors p-1"
                        >
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Modal Content -->
                    <form @submit.prevent="saveThreshold" class="p-6 space-y-6">
                        <!-- Error Messages -->
                        <div v-if="errors.form" class="p-4 bg-red-50 border border-red-200 rounded-lg">
                            <p class="text-sm font-semibold text-red-800">Error:</p>
                            <p v-for="error in errors.form" :key="error" class="text-sm text-red-700">{{ error }}</p>
                        </div>

                        <!-- Success Message -->
                        <div v-if="successMessage" class="p-4 bg-green-50 border border-green-200 rounded-lg">
                            <p class="text-sm font-semibold text-green-800">✓ Success</p>
                            <p class="text-sm text-green-700">{{ successMessage }}</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Name -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Name *</label>
                                <input
                                    v-model="thresholdForm.name"
                                    type="text"
                                    required
                                    placeholder="e.g., Premium Quality"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                />
                                <span v-if="errors.name" class="text-red-500 text-sm">{{ errors.name[0] }}</span>
                            </div>

                            <!-- Description -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Description</label>
                                <input
                                    v-model="thresholdForm.description"
                                    type="text"
                                    placeholder="Brief description"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                />
                                <span v-if="errors.description" class="text-red-500 text-sm">{{ errors.description[0] }}</span>
                            </div>

                            <!-- Temperature Min -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Temperature Min (°C) *</label>
                                <input
                                    v-model.number="thresholdForm.temperature_min"
                                    type="number"
                                    step="0.1"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                />
                                <span v-if="errors.temperature_min" class="text-red-500 text-sm">{{ errors.temperature_min[0] }}</span>
                            </div>

                            <!-- Temperature Max -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Temperature Max (°C) *</label>
                                <input
                                    v-model.number="thresholdForm.temperature_max"
                                    type="number"
                                    step="0.1"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                />
                                <span v-if="errors.temperature_max" class="text-red-500 text-sm">{{ errors.temperature_max[0] }}</span>
                            </div>

                            <!-- Acidity Min -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Acidity Min *</label>
                                <input
                                    v-model.number="thresholdForm.acidite_min"
                                    type="number"
                                    step="0.1"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                />
                                <span v-if="errors.acidite_min" class="text-red-500 text-sm">{{ errors.acidite_min[0] }}</span>
                            </div>

                            <!-- Acidity Max -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Acidity Max *</label>
                                <input
                                    v-model.number="thresholdForm.acidite_max"
                                    type="number"
                                    step="0.1"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                />
                                <span v-if="errors.acidite_max" class="text-red-500 text-sm">{{ errors.acidite_max[0] }}</span>
                            </div>

                            <!-- Max Bacteria Count -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Max Bacteria Count *</label>
                                <input
                                    v-model.number="thresholdForm.bacteries_max"
                                    type="number"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                />
                                <span v-if="errors.bacteries_max" class="text-red-500 text-sm">{{ errors.bacteries_max[0] }}</span>
                            </div>

                            <!-- Min Fat Content -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Min Fat Content (%) *</label>
                                <input
                                    v-model.number="thresholdForm.matiere_grasse_min"
                                    type="number"
                                    step="0.1"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                />
                                <span v-if="errors.matiere_grasse_min" class="text-red-500 text-sm">{{ errors.matiere_grasse_min[0] }}</span>
                            </div>

                            <!-- Min Protein Content -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Min Protein Content (%) *</label>
                                <input
                                    v-model.number="thresholdForm.proteines_min"
                                    type="number"
                                    step="0.1"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                />
                                <span v-if="errors.proteines_min" class="text-red-500 text-sm">{{ errors.proteines_min[0] }}</span>
                            </div>

                            <!-- Min Lactose Content -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-900 mb-2">Min Lactose Content (%) *</label>
                                <input
                                    v-model.number="thresholdForm.lactose_min"
                                    type="number"
                                    step="0.1"
                                    required
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                />
                                <span v-if="errors.lactose_min" class="text-red-500 text-sm">{{ errors.lactose_min[0] }}</span>
                            </div>
                        </div>

                        <!-- Modal Footer -->
                        <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                            <button
                                type="button"
                                @click="closeThresholdModal"
                                :disabled="saving"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                :disabled="saving"
                                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <svg v-if="saving" class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                {{ saving ? 'Saving...' : editingThreshold ? 'Update Threshold' : 'Create Threshold' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </Teleport>
    </ModernLayout>
</template>
