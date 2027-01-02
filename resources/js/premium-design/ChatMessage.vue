<script setup lang="ts">
import { usePreferredReducedMotion } from '@vueuse/core';
import { Check, Copy } from 'lucide-vue-next';
import { motion } from 'motion-v';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import Secret from './Secret.vue';
import { cutAnswer, findSecrets } from './secrets';

const props = defineProps<{
    message: { text: string; hidden_text: string; final_answer: string };
    live: boolean; // just sent: play the animation
    aiView: boolean; // show what the AI sees
}>();

const secrets = computed(() => findSecrets(props.message.text, props.message.hidden_text));
const answer = computed(() => cutAnswer(props.message.final_answer, secrets.value));
const play = props.live && usePreferredReducedMotion().value !== 'reduce';

// the steps of a new message: my text -> tags -> thinking -> answer word by word -> real values
const masked = ref(false);
const thinking = ref(false);
const shown = ref(play ? 0 : Infinity); // how many pieces of the answer are on the screen
const restored = ref(!play);
const timers: number[] = [];
const wait = (ms: number) => new Promise((done) => timers.push(window.setTimeout(done, ms)));

// copy the answer as it is on the screen: real values, or tags in the AI's view
const copied = ref(false);
async function copy() {
    await navigator.clipboard.writeText(answer.value.map((piece) => (props.aiView && piece.tag) || piece.text).join(''));
    copied.value = true;
    timers.push(window.setTimeout(() => (copied.value = false), 1500));
}

onMounted(async () => {
    if (!play) return;
    await wait(450);
    masked.value = true;
    thinking.value = true;
    await wait(1500);
    thinking.value = false;
    for (let i = 1; i <= answer.value.length; i++) {
        shown.value = i;
        await wait(answer.value[i - 1].tag ? 160 : 45);
    }
    shown.value = Infinity;
    await wait(450);
    restored.value = true;
    masked.value = false;
});
onUnmounted(() => timers.forEach(clearTimeout));
</script>

<template>
    <div class="turn">
        <motion.div class="mine" :initial="play ? { opacity: 0, y: 40, scale: 0.96 } : false" :animate="{ opacity: 1, y: 0, scale: 1 }">
            <template v-for="(piece, i) in secrets" :key="i">
                <Secret v-if="piece.tag" :value="piece.text" :tag="piece.tag" :hidden="aiView || masked" />
                <template v-else>{{ piece.text }}</template>
            </template>
        </motion.div>

        <div class="answer" :aria-busy="!restored">
            <img src="/logo.png" alt="AI" />
            <!-- thinking: a route that draws itself -->
            <p v-if="thinking" class="thinking">
                <svg viewBox="0 0 96 20"><path pathLength="1" d="M3 10 Q14 -4 26 10 T49 10 T72 10 T93 10" /></svg>
                The AI is reading the hidden version
            </p>
            <div v-else>
                <p>
                    <template v-for="(piece, i) in answer.slice(0, shown)" :key="i">
                        <Secret v-if="piece.tag" :value="piece.text" :tag="piece.tag" :hidden="aiView || !restored" />
                        <span v-else :class="{ word: play }">{{ piece.text }}</span>
                    </template>
                </p>
                <button v-if="restored" type="button" class="copy" @click="copy"><Check v-if="copied" /><Copy v-else /> {{ copied ? 'Copied' : 'Copy' }}</button>
            </div>
        </div>
    </div>
</template>
