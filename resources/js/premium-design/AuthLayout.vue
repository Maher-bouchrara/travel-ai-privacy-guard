<script setup lang="ts">
// the frame of the login and sign up pages: the demo on the gold, the form on the right
import { Head } from '@inertiajs/vue3';
import { Moon, Sun } from 'lucide-vue-next';
import { MotionConfig, motion } from 'motion-v';
import Demo from './Demo.vue';
import { theme } from './design';
import picture from './travel.webp';
import './premium.css';

defineProps<{ title: string }>();
</script>

<template>
    <Head :title="title" />

    <MotionConfig reduced-motion="user" :transition="{ type: 'spring', stiffness: 380, damping: 36 }">
        <div class="premium auth" :class="theme">
            <section class="auth-side">
                <p class="brand"><img src="/logo.png" alt="" /><span>Travel Guide</span></p>
                <img :src="picture" alt="" class="auth-picture" />
                <p class="auth-title">Talk to the AI, keep the details private.</p>
                <Demo />
            </section>
            <main>
                <button type="button" class="icon auth-theme" :title="theme === 'dark' ? 'Light theme' : 'Dark theme'" @click="theme = theme === 'dark' ? 'light' : 'dark'">
                    <Sun v-if="theme === 'dark'" /><Moon v-else />
                </button>
                <motion.div class="auth-form" :initial="{ opacity: 0, y: 18 }" :animate="{ opacity: 1, y: 0 }">
                    <h1>{{ title }}</h1>
                    <slot />
                </motion.div>
            </main>
        </div>
    </MotionConfig>
</template>
