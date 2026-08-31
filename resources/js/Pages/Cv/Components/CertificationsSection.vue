<script setup lang="ts">
const props = defineProps<{
    certifications: Array<{
        id: number;
        name: string;
        issuer: string;
        year: string;
        description: string | null;
    }>;
}>();
</script>

<template>
    <section>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8 flex items-center gap-3">
            <span class="w-10 h-10 bg-amber-100 dark:bg-amber-900 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                </svg>
            </span>
            Certificados y Cursos
        </h2>

        <div v-if="certifications.length === 0" class="text-gray-500 dark:text-gray-400 italic">
            Agrega tus certificados desde el panel de administración.
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div
                v-for="cert in certifications"
                :key="cert.id"
                class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm border border-gray-100 dark:border-gray-700"
            >
                <div class="flex items-start gap-4">
                    <span class="w-12 h-12 bg-amber-100 dark:bg-amber-900 rounded-full flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                    </span>
                    <div class="flex-1">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-1">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ cert.name }}</h3>
                            <span class="text-sm text-amber-600 dark:text-amber-400 font-medium">{{ cert.year }}</span>
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 font-medium mb-2">{{ cert.issuer }}</p>
                        <p v-if="cert.description" class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed">{{ cert.description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>