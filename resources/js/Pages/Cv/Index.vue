<script setup lang="ts">
import HeroSection from './Components/HeroSection.vue';
import ExperienceSection from './Components/ExperienceSection.vue';
import EducationSection from './Components/EducationSection.vue';
import SkillsSection from './Components/SkillsSection.vue';
import CertificationsSection from './Components/CertificationsSection.vue';
import ContactSection from './Components/ContactSection.vue';

interface PersonalInfo {
    id: number;
    name: string;
    title: string;
    bio: string | null;
    email: string;
    phone: string | null;
    location: string | null;
    photo: string | null;
    linkedin: string | null;
    github: string | null;
    website: string | null;
    experiences: Experience[];
    educations: Education[];
    skills: Skill[];
    certifications: Certification[];
}

interface Experience {
    id: number;
    company: string;
    position: string;
    description: string | null;
    start_date: string;
    end_date: string | null;
    current: boolean;
}

interface Education {
    id: number;
    institution: string;
    degree: string;
    field_of_study: string | null;
    description: string | null;
    start_date: string;
    end_date: string | null;
    current: boolean;
}

interface Skill {
    id: number;
    name: string;
    category: string;
    level: number;
}

interface Certification {
    id: number;
    name: string;
    issuer: string;
    year: string;
    description: string | null;
}

const props = defineProps<{
    personalInfo: PersonalInfo;
}>();
</script>

<template>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
        <HeroSection :personal-info="personalInfo" />

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16">
            <ExperienceSection :experiences="personalInfo.experiences" />
            <EducationSection :educations="personalInfo.educations" />
            <SkillsSection :skills="personalInfo.skills" />
            <CertificationsSection :certifications="personalInfo.certifications" />
            <ContactSection :personal-info="personalInfo" />
        </div>
    </div>
</template>