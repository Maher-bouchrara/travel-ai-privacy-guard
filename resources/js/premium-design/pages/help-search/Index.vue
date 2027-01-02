<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { usePreferredReducedMotion } from '@vueuse/core';
import { ChevronDown, Search, X } from 'lucide-vue-next';
import { motion } from 'motion-v';
import { onMounted, onUnmounted, ref, watch } from 'vue';
import Dots from '../../Dots.vue';
import PremiumLayout from '../../PremiumLayout.vue';

defineOptions({ layout: PremiumLayout });

// the same data as the normal page
const props = defineProps<{
    version: string;
    question?: string;
    articles?: { id: number; title: string; text: string; score: number }[];
    total?: number;
    wrong?: { question: string; article: number; found: number | null }[];
}>();

const form = useForm({ version: props.version, question: props.question ?? '' });
const busy = ref(''); // what we are waiting for: '', 'search' or 'run'
const open = ref(0); // the open article
watch(
    () => props.articles,
    () => (open.value = 0),
);

const options = (what: string) => ({ preserveState: true, onStart: () => (busy.value = what), onFinish: () => (busy.value = '') });
const search = () => form.get(route('help-search'), options('search'));
const run = () => router.get(route('help-search.run'), { version: form.version }, options('run'));

// change the version, and search again with it
function choose(version: string) {
    form.version = version;
    search();
}
function ask(question: string) {
    form.question = question;
    search();
}
function reset() {
    form.question = '';
    search();
}

// the examples write themselves in the empty box
const examples = ['How do I cancel my trip?', 'Where is my invoice?', 'I forgot my password'];
const hint = ref(examples[0]);
let timer = 0;
onMounted(() => {
    if (usePreferredReducedMotion().value === 'reduce') return;
    let example = 0;
    let letters = examples[0].length;
    let step = -1;
    const tick = () => {
        letters += step;
        hint.value = examples[example].slice(0, letters);
        if (letters === 0) {
            example = (example + 1) % examples.length;
            step = 1;
        }
        const full = step === 1 && letters === examples[example].length;
        if (full) step = -1;
        timer = window.setTimeout(tick, full ? 2600 : step === 1 ? 55 : 22);
    };
    timer = window.setTimeout(tick, 2600);
});
onUnmounted(() => clearTimeout(timer));
</script>

<template>
    <Head title="HelpSearch" />

    <div class="page">
        <h1>What does the traveller ask?</h1>

        <form class="composer search" :class="{ ready: form.question.trim() }" role="search" @submit.prevent="search">
            <input v-model="form.question" type="text" aria-label="Question" :placeholder="hint" />
            <button v-if="form.question" type="button" class="icon" title="Reset" @click="reset"><X /></button>
            <motion.button type="submit" class="send" title="Search" :disabled="!!busy || !form.question.trim()" :while-press="{ scale: 0.88 }"><Search /></motion.button>
        </form>

        <div class="tools">
            <div class="switch" role="group" aria-label="Version">
                <button v-for="item in ['simple', 'enhanced']" :key="item" type="button" :disabled="!!busy" :aria-pressed="form.version === item" @click="choose(item)">
                    <motion.span v-if="form.version === item" layout-id="version" class="switch-shape" /><span>{{ item === 'simple' ? 'Simple' : 'Enhanced' }}</span>
                </button>
            </div>
            <button type="button" class="quiet" :disabled="!!busy" @click="run">Run the 30 questions</button>
        </div>
        <p v-if="form.version === 'enhanced'" class="note">Enhanced needs ffi.enable=true in php.ini (see the README)</p>

        <div aria-live="polite">
            <p v-if="busy" class="thinking">
                <svg viewBox="0 0 96 20"><path pathLength="1" d="M3 10 Q14 -4 26 10 T49 10 T72 10 T93 10" /></svg>
                {{ busy === 'run' ? 'Asking the 30 questions' : 'Looking in the help articles' }}
            </p>

            <!-- the score of the 30 questions -->
            <section v-else-if="wrong && total" class="verdict">
                <h2>{{ total - wrong.length }} of {{ total }} questions found the right article first</h2>
                <Dots :right="total - wrong.length" :total="total" />
                <ul class="wrong">
                    <li v-for="item in wrong" :key="item.question">
                        <span>{{ item.question }}</span><small>right: {{ item.article }}, found: {{ item.found ?? 'nothing' }}</small>
                    </li>
                </ul>
            </section>

            <p v-else-if="question && !articles?.length" class="note">No article found. Try other words, or the other version.</p>

            <!-- nothing asked yet: 3 questions to click -->
            <div v-else-if="!question" class="examples">
                <button v-for="example in examples" :key="example" type="button" @click="ask(example)">{{ example }}</button>
            </div>

            <!-- the articles: the best one is open, its text arrives word by word -->
            <div v-else class="articles">
                <motion.article
                    v-for="(article, i) in articles"
                    :key="question + version + article.id"
                    :class="{ open: open === i }"
                    :initial="{ opacity: 0, y: 28 }"
                    :animate="{ opacity: 1, y: 0 }"
                    :transition="{ type: 'spring', stiffness: 260, damping: 30, delay: i * 0.08 }"
                >
                    <button type="button" :aria-expanded="open === i" @click="open = open === i ? -1 : i">
                        <h2>{{ article.title }}</h2>
                        <small>score: {{ article.score }}</small>
                        <ChevronDown />
                    </button>
                    <div class="fold">
                        <p v-if="open === i">
                            <span v-for="(word, n) in article.text.split(' ')" :key="n" class="word" :style="{ animationDelay: 150 + n * 16 + 'ms' }">{{ word + ' ' }}</span>
                        </p>
                    </div>
                </motion.article>
            </div>
        </div>
    </div>
</template>
