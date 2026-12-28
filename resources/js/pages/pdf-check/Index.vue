<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, useForm } from '@inertiajs/vue3';
import { CircleCheck, CircleHelp, TriangleAlert, UserRound } from 'lucide-vue-next'; // icons

const breadcrumbs: BreadcrumbItem[] = [{ title: 'PdfCheck', href: '/pdf-check' }];

// the data sent by PdfCheckController: only numbers ("?" = missing before the first check)
defineProps<{
    result?: { people: number; pages: Record<number, number>; unreadable: number[] };
}>();

// the form: one PDF file
const form = useForm({ pdf: null as File | null });

// a file was chosen: send it to check() in the controller
function check(event: Event) {
    form.pdf = (event.target as HTMLInputElement).files?.[0] ?? null;
    if (form.pdf) form.post(route('pdf-check.check'));
}
</script>

<template>
    <Head title="PdfCheck" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex max-w-2xl flex-col gap-4 p-4">
            <h1 class="text-xl font-semibold">Does this PDF contain a passenger list?</h1>

            <input type="file" accept=".pdf" class="rounded-lg border p-3" :disabled="form.processing" @change="check" />
            <p class="text-sm opacity-60">2 MB maximum. The file is not saved.</p>

            <p v-if="form.processing">Checking...</p>

            <!-- not a PDF, too big, broken or locked -->
            <p v-else-if="form.errors.pdf" class="text-red-500">{{ form.errors.pdf }}</p>

            <!-- the result -->
            <div v-else-if="result" class="flex flex-col gap-2 rounded-lg border p-4">
                <p v-if="result.people > 1" class="flex gap-2"><TriangleAlert /> Passenger list found: {{ result.people }} people.</p>
                <p v-else-if="result.people === 1" class="flex gap-2"><UserRound /> No list, but the details of 1 person. Please check.</p>
                <p v-else-if="!result.unreadable.length" class="flex gap-2"><CircleCheck /> No passenger list found.</p>

                <!-- one line per page: { 3: 13 } -> "Page 3: 13 person(s)" -->
                <p v-for="(count, page) in result.pages" :key="page">Page {{ page }}: {{ count }} person(s)</p>

                <!-- scans: never say "safe" -->
                <p v-if="result.unreadable.length" class="flex gap-2">
                    <CircleHelp /> Could not check page {{ result.unreadable.join(', ') }}: no text to read (scan).
                </p>
            </div>
        </div>
    </AppLayout>
</template>