<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { EyeOff, FileCheck, Search } from 'lucide-vue-next';

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Dashboard', href: '/dashboard' }];

// the 3 apps, with the results of the README
const apps = [
    {
        title: 'Redaction',
        url: '/redaction',
        icon: EyeOff,
        text: 'Hides personal data before the AI sees the message.',
        result: '16 of 18 values hidden in the final test',
    },
    {
        title: 'PdfCheck',
        url: '/pdf-check',
        icon: FileCheck,
        text: 'Finds if a PDF has a passenger list, without saving the file.',
        result: '8 of 8 PDFs right',
    },
    {
        title: 'HelpSearch',
        url: '/help-search',
        icon: Search,
        text: 'Finds the right help article for a question.',
        result: '24 of 30 questions right (Enhanced)',
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex flex-col gap-4 p-4">
            <h1 class="text-xl font-semibold">Three small tools for a travel agency</h1>

            <!-- one card for each app: click to open it -->
            <div class="grid gap-4 md:grid-cols-3">
                <Link v-for="app in apps" :key="app.title" :href="app.url" class="flex flex-col gap-2 rounded-lg border p-4 hover:bg-muted">
                    <component :is="app.icon" class="size-6" />
                    <h2 class="font-semibold">{{ app.title }}</h2>
                    <p class="text-sm">{{ app.text }}</p>
                    <p class="text-xs opacity-60">{{ app.result }}</p>
                </Link>
            </div>

            <!-- an example of the main app -->
            <div class="flex flex-col gap-2 rounded-lg border p-4 text-sm">
                <h2 class="text-base font-semibold">How Redaction works</h2>
                <p>1. You write: Write to ana@example.com</p>
                <p>2. The AI sees: Write to <span class="rounded bg-primary px-1">[EMAIL_1]</span></p>
                <p>3. You read: Write to ana@example.com</p>
            </div>
        </div>
    </AppLayout>
</template>
