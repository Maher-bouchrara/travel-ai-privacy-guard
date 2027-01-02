<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';
import Demo from '../Demo.vue';
import Dots from '../Dots.vue';
import PremiumLayout from '../PremiumLayout.vue';

defineOptions({ layout: PremiumLayout });

// the 3 apps, with the results of the README
const apps = [
    { title: 'Redaction', url: '/redaction', text: 'Hides personal data before the AI sees the message.', right: 16, total: 18, result: 'values hidden in the final test' },
    { title: 'PdfCheck', url: '/pdf-check', text: 'Finds if a PDF has a passenger list, without saving the file.', right: 8, total: 8, result: 'PDFs right' },
    { title: 'HelpSearch', url: '/help-search', text: 'Finds the right help article for a question.', right: 24, total: 30, result: 'questions right (Enhanced)' },
];
</script>

<template>
    <Head title="Dashboard" />

    <div class="page">
        <h1>Three small tools for a travel agency</h1>

        <Demo />

        <div class="apps">
            <Link v-for="app in apps" :key="app.title" :href="app.url" class="app">
                <div>
                    <h2>{{ app.title }}</h2>
                    <p>{{ app.text }}</p>
                </div>
                <div class="app-result">
                    <Dots :right="app.right" :total="app.total" />
                    <p>{{ app.right }} of {{ app.total }} {{ app.result }}</p>
                </div>
                <ArrowRight />
            </Link>
        </div>
    </div>
</template>
