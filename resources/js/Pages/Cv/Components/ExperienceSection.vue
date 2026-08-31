<script setup lang="ts">
const props = defineProps<{
    experiences: Array<{
        id: number;
        company: string;
        position: string;
        description: string | null;
        start_date: string;
        end_date: string | null;
        current: boolean;
    }>;
}>();

function formatDate(date: string | null): string {
    if (!date) return '';
    return new Date(date).toLocaleDateString('es-ES', { year: 'numeric', month: 'long' });
}
</script>

<template>
    <section>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8 flex items-center gap-3">
            <span class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </span>
            Experiencia Laboral
        </h2>

        <div v-if="experiences.length === 0" class="text-gray-500 dark:text-gray-400 italic">
            Agrega tu experiencia laboral desde el panel de administración.
        </div>

        <div class="space-y-8">
            <div
                v-for="exp in experiences"
                :key="exp.id"
                class="relative pl-8 border-l-2 border-blue-200 dark:border-blue-800"
            >
                <div class="absolute -left-2.5 top-1 w-4 h-4 bg-blue-500 rounded-full border-2 border-white dark:border-gray-900" />

                <div class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-2">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ exp.position }}</h3>
                        <span class="text-sm text-blue-600 dark:text-blue-400 font-medium">
                            {{ formatDate(exp.start_date) }} - {{ exp.current ? 'Actual' : formatDate(exp.end_date) }}
                        </span>
                    </div>
                    <p class="text-gray-600 dark:text-gray-300 font-medium mb-2">{{ exp.company }}</p>
                    <p v-if="exp.description" class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">{{ exp.description }}</p>
                </div>
            </div>
        </div>
    </section>
</template>
