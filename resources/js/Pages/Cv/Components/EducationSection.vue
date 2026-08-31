<script setup lang="ts">
const props = defineProps<{
    educations: Array<{
        id: number;
        institution: string;
        degree: string;
        field_of_study: string | null;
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
            <span class="w-10 h-10 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                </svg>
            </span>
            Educación
        </h2>

        <div v-if="educations.length === 0" class="text-gray-500 dark:text-gray-400 italic">
            Agrega tu educación desde el panel de administración.
        </div>

        <div class="space-y-6">
            <div
                v-for="edu in educations"
                :key="edu.id"
                class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm border border-gray-100 dark:border-gray-700"
            >
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-2">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                        {{ edu.degree }}
                        <span v-if="edu.field_of_study" class="text-gray-600 dark:text-gray-300 font-normal">en {{ edu.field_of_study }}</span>
                    </h3>
                    <span class="text-sm text-green-600 dark:text-green-400 font-medium">
                        {{ formatDate(edu.start_date) }} - {{ edu.current ? 'Actual' : formatDate(edu.end_date) }}
                    </span>
                </div>
                <p class="text-gray-600 dark:text-gray-300 font-medium mb-2">{{ edu.institution }}</p>
                <p v-if="edu.description" class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">{{ edu.description }}</p>
            </div>
        </div>
    </section>
</template>
