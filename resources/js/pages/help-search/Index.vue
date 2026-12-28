<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [{ title: 'HelpSearch', href: '/help-search' }];

// the data sent by HelpSearchController ("?" = may be missing)
const props = defineProps<{
    version: string; // 'simple' or 'enhanced'
    question?: string;
    articles?: { id: number; title: string; text: string; score: number }[];
    total?: number; // 30
    wrong?: { question: string; article: number; found: number | null }[];
}>();

const form = useForm({ version: props.version, question: props.question ?? '' });

// change the version, and search again with it
function choose(version: string) {
    form.version = version;
    form.get(route('help-search'));
}
</script>

<template>
    <Head title="HelpSearch" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex max-w-2xl flex-col gap-4 p-4">
            <!-- the 2 versions: the chosen one is white -->
            <div class="flex items-center gap-3">
                <Button :variant="version === 'simple' ? 'default' : 'outline'" @click="choose('simple')">Simple</Button>
                <Button :variant="version === 'enhanced' ? 'default' : 'outline'" @click="choose('enhanced')">Enhanced</Button>
                <span class="text-xs opacity-60">Enhanced needs ffi.enable=true in php.ini (see the README)</span>
            </div>

            <!-- search -> index() in the controller -->
            <form class="flex gap-3" @submit.prevent="form.get(route('help-search'))">
                <Input v-model="form.question" placeholder="How do I cancel my trip?" />
                <Button type="submit">Search</Button>
            </form>

            <!-- the articles found, the best one first -->
            <p v-if="question && !articles?.length">No article found.</p>
            <div v-for="article in articles" :key="article.id" class="rounded-lg border p-4">
                <h2 class="font-semibold">{{ article.id }}. {{ article.title }}</h2>
                <p>{{ article.text }}</p>
                <p class="text-xs opacity-60">Score: {{ article.score }}</p>
            </div>

            <!-- test -> run() in the controller -->
            <Button variant="outline" @click="router.get(route('help-search.run'), { version })">Run the 30 questions</Button>

            <div v-if="wrong && total" class="flex flex-col gap-2 rounded-lg border p-4">
                <h2 class="font-semibold">{{ total - wrong.length }} of {{ total }} questions found the right article first</h2>
                <p v-for="item in wrong" :key="item.question">
                    {{ item.question }}
                    <span class="text-xs opacity-60">right: {{ item.article }}, found: {{ item.found ?? 'nothing' }}</span>
                </p>
            </div>
        </div>
    </AppLayout>
</template>