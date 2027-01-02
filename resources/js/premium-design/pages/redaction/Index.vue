<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowUp, Eye, EyeOff, Plus, TriangleAlert } from 'lucide-vue-next';
import { AnimatePresence, motion } from 'motion-v';
import { computed, ref, watch } from 'vue';
import ChatMessage from '../../ChatMessage.vue';
import History from '../../History.vue';
import PremiumLayout from '../../PremiumLayout.vue';

defineOptions({ layout: PremiumLayout });

// the same data as the normal page
const props = defineProps<{
    conversations: { id: number }[];
    conversationId?: number;
    messages?: { id: number; text: string; hidden_text: string; final_answer: string }[];
    unsure?: string[];
}>();

const examples = [
    'Please write to carmen.ruiz@example.com and call her on +34 612 345 678.',
    'Email: ana@example.com\nPassport: XDA123456\nCan you book the Lisbon tour?',
];

const aiView = ref(false);
const input = ref<HTMLTextAreaElement>();
const form = useForm({ text: '', answered: false, keep: [] as string[] });

// messages already here when the page opens: no animation
const old = ref(new Set(props.messages?.map((message) => message.id)));
watch(
    () => props.conversationId,
    () => {
        old.value = new Set(props.messages?.map((message) => message.id));
        form.reset();
        form.clearErrors();
    },
);

const empty = computed(() => !props.messages?.length);
const questions = computed(() => [...new Set(props.unsure ?? [])]);

function useExample(text: string) {
    form.text = text;
    input.value?.focus();
}

// same rules as the normal page
function send() {
    if (!form.text.trim() || form.processing) return;
    form.answered = !!props.unsure?.length;
    form.post(route('redaction.send', props.conversationId), {
        onSuccess: (page) => {
            if ((page.props.unsure as string[]).length === 0) {
                form.text = '';
                form.keep = [];
            }
        },
    });
}
</script>

<template>
    <Head title="Redaction" />

    <!-- no conversation open -->
    <div v-if="!conversationId" class="welcome">
        <h1>Talk to the AI, keep the details private.</h1>
        <p>Emails, phones, passports and more become tags before the AI reads them.</p>
        <button type="button" class="gold" @click="router.post(route('redaction.store'))"><Plus /> New conversation</button>
        <!-- on a phone the menu has no space for the list -->
        <History class="phone-only" />
    </div>

    <div v-else class="chat" :class="{ empty }">
        <header class="chat-top">
            <span>Conversation {{ conversationId }}</span>
            <!-- my view / the AI's view: every private value changes at the same time -->
            <div v-if="!empty" class="switch" role="group" aria-label="View">
                <button v-for="view in [false, true]" :key="String(view)" type="button" :aria-pressed="aiView === view" @click="aiView = view">
                    <motion.span v-if="aiView === view" layout-id="view" class="switch-shape" />
                    <component :is="view ? EyeOff : Eye" /><span>{{ view ? 'What the AI sees' : 'What you see' }}</span>
                </button>
            </div>
        </header>

        <div v-if="!empty" class="scroll">
            <div class="column">
                <ChatMessage v-for="message in messages" :key="message.id" :message="message" :live="!old.has(message.id)" :ai-view="aiView" />
            </div>
        </div>

        <motion.div layout="position" class="bottom">
            <h1 v-if="empty">What do you want to write?</h1>

            <!-- not sure: ask the user -->
            <AnimatePresence>
                <motion.div v-if="questions.length" class="ask" :initial="{ opacity: 0, y: 16 }" :animate="{ opacity: 1, y: 0 }" :exit="{ opacity: 0, y: 16 }">
                    <p><TriangleAlert /> Not sent yet. Tick what is <b>not</b> personal. The rest will be hidden.</p>
                    <label v-for="value in questions" :key="value" :class="{ kept: form.keep.includes(value) }">
                        <input v-model="form.keep" type="checkbox" :value="value" /> Keep {{ value }}
                    </label>
                </motion.div>
            </AnimatePresence>

            <p v-if="form.errors.text" class="error" role="alert">{{ form.errors.text }}</p>

            <form class="composer" :class="{ ready: form.text.trim(), sending: form.processing }" @submit.prevent="send">
                <!-- the hidden copy makes the box grow with the text -->
                <div class="grow" :data-text="form.text + ' '">
                    <textarea ref="input" v-model="form.text" rows="1" aria-label="Your message" placeholder="Write your message..." @keydown.enter.exact.prevent="send" />
                </div>
                <motion.button type="submit" class="send" title="Send" :disabled="!form.text.trim() || form.processing" :while-press="{ scale: 0.88 }"><ArrowUp /></motion.button>
            </form>

            <div v-if="empty" class="examples">
                <button v-for="example in examples" :key="example" type="button" @click="useExample(example)">{{ example }}</button>
            </div>
        </motion.div>
    </div>
</template>
