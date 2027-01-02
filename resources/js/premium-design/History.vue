<script setup lang="ts">
// my conversations: open, create, delete
import { Link, router, usePage } from '@inertiajs/vue3';
import { Plus, X } from 'lucide-vue-next';
import { AnimatePresence, motion } from 'motion-v';
import { computed, ref } from 'vue';

const page = usePage();

// the newest first
const conversations = computed(() => [...((page.props.conversations as { id: number; created_at: string }[]) ?? [])].reverse());

// today: the time (14:05), before: the day (28 Dec)
function when(text: string) {
    const date = new Date(text);
    return date.toDateString() === new Date().toDateString()
        ? date.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit' })
        : date.toLocaleDateString('en-GB', { day: 'numeric', month: 'short' });
}

// the conversation we want to delete: its line asks "Delete?"
const asking = ref<number>();

function remove(id: number) {
    router.delete(route('redaction.destroy', id), { onFinish: () => (asking.value = undefined) });
}
</script>

<template>
    <section class="history">
        <header>
            <h2>Conversations</h2>
            <button type="button" class="icon" title="New conversation" @click="router.post(route('redaction.store'))"><Plus /></button>
        </header>
        <div class="list">
            <AnimatePresence :initial="false">
                <motion.div
                    v-for="item in conversations"
                    :key="item.id"
                    layout
                    class="item"
                    :class="{ active: item.id === page.props.conversationId }"
                    :initial="{ opacity: 0, x: -16 }"
                    :animate="{ opacity: 1, x: 0 }"
                    :exit="{ opacity: 0, x: -16 }"
                >
                    <div v-if="asking === item.id" class="confirm" @keydown.esc="asking = undefined">
                        <span>Delete {{ item.id }}?</span>
                        <button type="button" @click="remove(item.id)">Yes</button>
                        <button type="button" @click="asking = undefined">No</button>
                    </div>
                    <template v-else>
                        <Link :href="route('redaction.show', item.id)">
                            <span>Conversation {{ item.id }}</span><time>{{ when(item.created_at) }}</time>
                        </Link>
                        <button type="button" class="icon" :title="'Delete conversation ' + item.id" @click="asking = item.id"><X /></button>
                    </template>
                </motion.div>
            </AnimatePresence>
        </div>
    </section>
</template>
