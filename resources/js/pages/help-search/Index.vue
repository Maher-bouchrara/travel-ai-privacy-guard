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
                <!-- reset: open the page again, with no question -->
                <Button type="button" variant="outline" @click="router.get(route('help-search'), { version })">Reset</Button>
            </form>

            <!-- the articles found: click a title to see the text (the first one is open) -->
            <p v-if="question && !articles?.length">No article found.</p>
            <details v-for="(article, index) in articles" :key="article.id" :open="index === 0" class="rounded-lg border p-3">
                <summary class="cursor-pointer font-semibold">
                    {{ article.id }}. {{ article.title }}
                    <span class="text-xs opacity-60">score: {{ article.score }}</span>
                </summary>
                <p class="mt-2 text-sm">{{ article.text }}</p>
            </details>

            <!-- test -> run() in the controller -->
            <Button variant="outline" @click="router.get(route('help-search.run'), { version })">Run the 30 questions</Button>

            <!-- the score: click to see the wrong questions -->
            <details v-if="wrong && total" class="rounded-lg border p-3">
                <summary class="cursor-pointer font-semibold">
                    {{ total - wrong.length }} of {{ total }} questions found the right article first
                </summary>
                <p v-for="item in wrong" :key="item.question" class="mt-2 text-sm">
                    {{ item.question }}
                    <span class="text-xs opacity-60">right: {{ item.article }}, found: {{ item.found ?? 'nothing' }}</span>
                </p>
            </details>
        </div>
    </AppLayout>
</template>
