<script setup lang="ts">
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router, useForm } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Redaction', href: '/redaction' }];

// the data sent by RedactionController ("?" = may be missing)
const props = defineProps<{
    conversations: { id: number }[];
    conversationId?: number;
    messages?: { id: number; hidden_text: string; final_answer: string }[];
    unsure?: string[]; // the values to ask about
}>();

// the form: the message, and the answers to the questions
const form = useForm({ text: '', answered: false, keep: [] as string[] });

// button "New conversation" -> store() in the controller
function newConversation() {
    router.post(route('redaction.store'));
}

// button "Send" -> send() in the controller
function send() {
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
        <div class="flex gap-6 p-4">
            <!-- LEFT: my conversations -->
            <div class="flex w-48 flex-col gap-2">
                <Button @click="newConversation">New conversation</Button>

                <Link v-for="item in conversations" :key="item.id" :href="route('redaction.show', item.id)" class="rounded border p-2">
                    Conversation {{ item.id }}
                </Link>
            </div>

            <!-- RIGHT: the open conversation -->
            <div v-if="conversationId" class="flex flex-1 flex-col gap-4">
                <!-- one box per message -->
                <div v-for="message in messages" :key="message.id" class="rounded border p-4">
                    <p class="font-semibold">The model received:</p>
                    <p class="whitespace-pre-wrap">{{ message.hidden_text }}</p>

                    <p class="mt-4 font-semibold">Final answer:</p>
                    <p class="whitespace-pre-wrap">{{ message.final_answer }}</p>
                </div>

                <!-- write a new message -->
                <form class="flex flex-col gap-2" @submit.prevent="send">
                    <textarea v-model="form.text" rows="4" class="rounded border bg-transparent p-2" placeholder="Write your message..." />

                    <!-- the reason, if the message was not sent -->
                    <p v-if="form.errors.text" class="text-red-500">{{ form.errors.text }}</p>

                    <!-- not sure: ask the user. Not ticked = hidden -->
                    <div v-if="unsure?.length" class="rounded border border-yellow-500 p-4">
                        <p>Not sent yet. Tick what is NOT personal. The rest will be hidden.</p>

                        <label v-for="value in new Set(unsure)" :key="value" class="flex gap-2">
                            <input v-model="form.keep" type="checkbox" :value="value" />
                            Keep {{ value }}
                        </label>
                    </div>

                    <Button type="submit" :disabled="form.processing">Send</Button>
                </form>
            </div>

            <p v-else>Open a conversation, or create a new one.</p>
        </div>
    </AppLayout>
</template>