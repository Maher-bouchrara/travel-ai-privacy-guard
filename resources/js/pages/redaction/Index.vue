<script setup lang="ts">
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { Bot,Lock, PanelLeft, X } from 'lucide-vue-next'; // icons
import { ref } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Redaction', href: '/redaction' }];

// the data sent by RedactionController ("?" = may be missing)
const props = defineProps<{
    conversations: { id: number }[];
    conversationId?: number;
    messages?: { id: number; text: string; hidden_text: string; final_answer: string }[];
    unsure?: string[]; // the values to ask about
}>();

// show or hide the list of conversations
const showHistory = ref(true);

// the form: the message, and the answers to the questions
const form = useForm({ text: '', answered: false, keep: [] as string[] });

// button "New conversation" -> store() in the controller
function newConversation() {
    router.post(route('redaction.store'));
}

// button "✕" -> destroy() in the controller
function deleteConversation(id: number) {
    if (confirm('Delete this conversation?')) {
        router.delete(route('redaction.destroy', id));
    }
}

// button "Send" -> send() in the controller
function send() {
    // empty, or already sending: do nothing
    if (!form.text || form.processing) return;

    // questions on the screen? then this click is the answer
    form.answered = !!props.unsure?.length;

    form.post(route('redaction.send', props.conversationId), {
        // message sent: empty the form. Questions to answer: keep the text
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

    <AppLayout :breadcrumbs="breadcrumbs">
        <!-- the frame -->
        <div class="m-4 flex h-[calc(100svh-7rem)] overflow-hidden rounded-2xl border">
            <!-- LEFT: my conversations -->
            <div v-if="showHistory" class="flex w-56 flex-col gap-1 overflow-y-auto border-r p-3">
                <Button class="mb-2" @click="newConversation">New conversation</Button>

                <!-- the open one is grey -->
                <div
                    v-for="item in conversations"
                    :key="item.id"
                    class="flex items-center rounded-lg px-3 py-2 hover:bg-muted"
                    :class="{ 'bg-muted': item.id === conversationId }"
                >
                    <Link :href="route('redaction.show', item.id)" class="flex-1">Conversation {{ item.id }}</Link>
                    <button title="Delete" @click="deleteConversation(item.id)"><X class="size-4" /></button>
                </div>
            </div>

            <!-- RIGHT: the chat -->
            <div class="flex flex-1 flex-col">
                <!-- top: hide or show the list, and the title -->
                <div class="flex items-center gap-3 border-b p-3">
                    <button title="Show or hide the list" @click="showHistory = !showHistory"><PanelLeft class="size-5" /></button>
                    {{ conversationId ? 'Conversation ' + conversationId : 'Open a conversation, or create a new one' }}
                </div>

                <template v-if="conversationId">
                    <!-- middle: the messages ("reverse" = start at the bottom, on the last one) -->
                    <div class="flex flex-1 flex-col-reverse overflow-y-auto p-4">
                        <div class="mb-auto flex flex-col gap-4 whitespace-pre-wrap">
                            <template v-for="message in messages" :key="message.id">
                                <!-- me: on the right, in a grey bubble -->
                                <div class="max-w-[80%] self-end rounded-2xl bg-muted p-3">
                                    <p>{{ message.text }}</p>
                                    <p class="text-xs opacity-60"><Lock class="inline size-3" /> The AI received: {{ message.hidden_text }}</p>
                                </div>

                                <!-- the AI: on the left, with its avatar -->
                                <div class="flex max-w-[80%] gap-3">
                                    <Bot class="size-9 shrink-0 rounded-full border p-2" />
                                    <p class="pt-1.5">{{ message.final_answer }}</p>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- bottom: write a message (Enter = send, Shift + Enter = new line) -->
                    <form class="flex flex-col gap-3 border-t p-3" @submit.prevent="send">
                        <!-- not sure: ask the user. Not ticked = hidden -->
                        <div v-if="unsure?.length" class="rounded-lg border border-yellow-500 p-3">
                            <p>Not sent yet. Tick what is NOT personal. The rest will be hidden.</p>
                            <label v-for="value in new Set(unsure)" :key="value" class="flex gap-2">
                                <input v-model="form.keep" type="checkbox" :value="value" /> Keep {{ value }}
                            </label>
                        </div>

                        <!-- the reason, if the message was not sent -->
                        <p v-if="form.errors.text" class="text-red-500">{{ form.errors.text }}</p>

                        <div class="flex items-center gap-3">
                            <textarea
                                v-model="form.text"
                                class="flex-1 resize-none rounded-lg border bg-transparent p-3"
                                placeholder="Write your message..."
                                @keydown.enter.exact.prevent="send"
                            />
                            <Button type="submit" :disabled="form.processing">Send</Button>
                        </div>
                    </form>
                </template>
            </div>
        </div>
    </AppLayout>
</template>
