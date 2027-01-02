<script setup lang="ts">
import { usePreferredReducedMotion } from '@vueuse/core';
import { RotateCcw } from 'lucide-vue-next';
import { onMounted, onUnmounted, ref } from 'vue';
import Secret from './Secret.vue';

// the example: it types itself, hides the values, then shows them again
const pieces = [{ text: 'Write to ' }, { text: 'ana@example.com', tag: '[EMAIL_1]' }, { text: ' or call ' }, { text: '+34 612 345 678', tag: '[PHONE_1]' }];
const length = pieces.reduce((sum, piece) => sum + piece.text.length, 0);
const steps = ['You write', 'The AI sees', 'You read'];
const calm = usePreferredReducedMotion().value === 'reduce';

const typed = ref(length); // how many letters are on the screen
const step = ref(0);
let timer = 0;
const wait = (ms: number) => new Promise((done) => (timer = window.setTimeout(done, ms)));

// the letters of one piece that are already typed
function visible(index: number) {
    const before = pieces.slice(0, index).reduce((sum, piece) => sum + piece.text.length, 0);
    return pieces[index].text.slice(0, Math.max(0, typed.value - before));
}

async function play() {
    clearTimeout(timer);
    step.value = 0;
    for (typed.value = calm ? length : 0; typed.value < length; typed.value++) await wait(38);
    await wait(900);
    step.value = 1;
    await wait(2200);
    step.value = 2;
}
function show(index: number) {
    clearTimeout(timer);
    typed.value = length;
    step.value = index;
}
onMounted(play);
onUnmounted(() => clearTimeout(timer));
</script>

<template>
    <section class="demo">
        <p class="demo-text" :class="{ typing: typed < length }">
            <template v-for="(piece, i) in pieces" :key="i">
                <Secret v-if="piece.tag && typed === length" :value="piece.text" :tag="piece.tag" :hidden="step === 1" />
                <template v-else>{{ visible(i) }}</template>
            </template>
        </p>
        <div class="demo-steps">
            <button v-for="(name, i) in steps" :key="name" type="button" :aria-pressed="step === i" @click="show(i)">{{ name }}</button>
            <button type="button" class="icon" title="Play again" @click="play"><RotateCcw /></button>
        </div>
    </section>
</template>
