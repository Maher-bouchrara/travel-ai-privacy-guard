<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { CircleCheck, CircleHelp, TriangleAlert, Upload, UserRound } from 'lucide-vue-next';
import { AnimatePresence, motion } from 'motion-v';
import { ref } from 'vue';
import sample from '../../../../../tests/data/pdf-check/list-two-pages.pdf?url';
import PremiumLayout from '../../PremiumLayout.vue';

defineOptions({ layout: PremiumLayout });

// the same data as the normal page: only numbers
defineProps<{
    result?: { people: number; pages: Record<number, number>; unreadable: number[] };
}>();

const form = useForm({ pdf: null as File | null });
const over = ref(false); // a file is above the zone
const scanning = ref(false);
const name = ref('');

function check(file?: File) {
    over.value = false;
    if (!file || scanning.value) return;
    form.pdf = file;
    name.value = file.name;
    scanning.value = true;
    form.clearErrors();
    // the check is very fast: keep the scan on the screen a little
    const start = Date.now();
    form.post(route('pdf-check.check'), {
        onFinish: () => window.setTimeout(() => (scanning.value = false), Math.max(0, 1400 - (Date.now() - start))),
    });
}
function choose(event: Event) {
    const input = event.target as HTMLInputElement;
    check(input.files?.[0]);
    input.value = ''; // the same file can be chosen again
}
// a ready example (from the tests): the names in it are invented
async function trySample() {
    const file = await (await fetch(sample)).blob();
    check(new File([file], 'sample-trip.pdf', { type: 'application/pdf' }));
}
</script>

<template>
    <Head title="PdfCheck" />

    <div class="page">
        <h1>Does this PDF contain a passenger list?</h1>

        <label
            class="drop"
            :class="{ over, scanning }"
            @dragover.prevent="over = true"
            @dragleave="over = false"
            @drop.prevent="check($event.dataTransfer?.files[0])"
        >
            <input type="file" accept=".pdf" :disabled="scanning" @change="choose" />
            <span class="paper"><i v-for="n in 6" :key="n" /><b /></span>
            <span class="drop-text">
                <strong>{{ scanning ? 'Reading ' + name : over ? 'Drop it here' : 'Drop a PDF here, or click to choose' }}</strong>
                <small>2 MB maximum. The file is not saved.</small>
            </span>
            <Upload v-if="!scanning" />
        </label>

        <button type="button" class="quiet" :disabled="scanning" @click="trySample">No PDF? Try a sample trip</button>

        <div aria-live="polite">
            <AnimatePresence mode="wait">
                <motion.p v-if="!scanning && form.errors.pdf" key="error" class="error" :initial="{ opacity: 0, y: 12 }" :animate="{ opacity: 1, y: 0 }">
                    {{ form.errors.pdf }}
                </motion.p>

                <motion.section v-else-if="!scanning && result" :key="name" class="verdict" :initial="{ opacity: 0, y: 24 }" :animate="{ opacity: 1, y: 0 }" :exit="{ opacity: 0 }">
                    <h2 v-if="result.people > 1"><TriangleAlert /> Passenger list found: {{ result.people }} people.</h2>
                    <h2 v-else-if="result.people === 1"><UserRound /> No list, but the details of 1 person. Please check.</h2>
                    <h2 v-else-if="!result.unreadable.length"><CircleCheck /> No passenger list found.</h2>

                    <!-- one sheet per page, one gold line per person -->
                    <div class="sheets">
                        <figure v-for="(count, number) in result.pages" :key="number">
                            <div class="sheet"><i v-for="n in Math.min(count, 14)" :key="n" :style="{ animationDelay: 200 + n * 50 + 'ms', width: 55 + ((n * 17) % 41) + '%' }" /></div>
                            <figcaption>Page {{ number }}: {{ count }} person(s)</figcaption>
                        </figure>
                    </div>

                    <!-- scans: never say "safe" -->
                    <p v-if="result.unreadable.length" class="unread"><CircleHelp /> Could not check page {{ result.unreadable.join(', ') }}: no text to read (scan).</p>
                </motion.section>
            </AnimatePresence>
        </div>
    </div>
</template>
