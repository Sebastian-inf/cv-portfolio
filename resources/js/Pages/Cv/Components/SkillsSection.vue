<script setup lang="ts">
const props = defineProps<{
    skills: Array<{
        id: number;
        name: string;
        category: string;
        level: number;
    }>;
}>();

const categories: Record<string, { label: string; color: string }> = {
    technical: { label: 'Técnicas', color: 'bg-blue-500' },
    soft: { label: 'Blandas', color: 'bg-purple-500' },
    language: { label: 'Idiomas', color: 'bg-green-500' },
    tool: { label: 'Herramientas', color: 'bg-orange-500' },
};

function getSkillsByCategory(category: string) {
    return props.skills.filter(s => s.category === category);
}

function getLevelLabel(level: number): string {
    if (level >= 90) return 'Experto';
    if (level >= 70) return 'Avanzado';
    if (level >= 50) return 'Intermedio';
    if (level >= 30) return 'Básico';
    return 'Principiante';
}
</script>

<template>
    <section>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-8 flex items-center gap-3">
            <span class="w-10 h-10 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
            </span>
            Habilidades
        </h2>

        <div v-if="skills.length === 0" class="text-gray-500 dark:text-gray-400 italic">
            Agrega tus habilidades desde el panel de administración.
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div
                v-for="(config, category) in categories"
                :key="category"
            >
                <div v-if="getSkillsByCategory(category as string).length > 0" class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ config.label }}</h3>
                    <div class="space-y-4">
                        <div v-for="skill in getSkillsByCategory(category as string)" :key="skill.id">
                            <div class="flex justify-between mb-1">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ skill.name }}</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ getLevelLabel(skill.level) }}</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div
                                    :class="[config.color, 'h-2 rounded-full transition-all duration-500']"
                                    :style="{ width: skill.level + '%' }"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
