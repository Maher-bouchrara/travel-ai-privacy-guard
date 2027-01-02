<script setup lang="ts">
// the frame of every premium page: a small menu (it opens with the mouse), then the page
import { Link, router, usePage } from '@inertiajs/vue3';
import { EyeOff, FileCheck, LayoutGrid, LogOut, Moon, Search, Sun } from 'lucide-vue-next';
import { MotionConfig, motion } from 'motion-v';
import { computed } from 'vue';
import { theme } from './design';
import History from './History.vue';
import './premium.css';

const page = usePage();
const links = [
    { title: 'Dashboard', url: '/dashboard', icon: LayoutGrid },
    { title: 'Redaction', url: '/redaction', icon: EyeOff },
    { title: 'PdfCheck', url: '/pdf-check', icon: FileCheck },
    { title: 'HelpSearch', url: '/help-search', icon: Search },
];
const user = computed(() => (page.props.auth as { user?: { name: string } })?.user);
</script>

<template>
    <MotionConfig reduced-motion="user" :transition="{ type: 'spring', stiffness: 380, damping: 36 }">
        <div class="premium" :class="theme">
            <aside class="side">
                <Link href="/dashboard" class="brand"><img src="/logo.png" alt="" /><span>Travel Guide</span></Link>

                <nav>
                    <Link v-for="link in links" :key="link.url" :href="link.url" class="nav" :class="{ active: page.url.startsWith(link.url) }">
                        <!-- one shared shape: it slides from link to link -->
                        <motion.span v-if="page.url.startsWith(link.url)" layout-id="nav" class="nav-shape" />
                        <component :is="link.icon" /><span>{{ link.title }}</span>
                    </Link>
                </nav>

                <footer>
                    <p class="user"><b>{{ user?.name[0] }}</b><span>{{ user?.name }}</span></p>
                    <button type="button" class="nav" @click="theme = theme === 'dark' ? 'light' : 'dark'">
                        <Sun v-if="theme === 'dark'" /><Moon v-else /><span>{{ theme === 'dark' ? 'Light theme' : 'Dark theme' }}</span>
                    </button>
                    <button type="button" class="nav" @click="router.post(route('logout'))"><LogOut /><span>Log out</span></button>
                </footer>
            </aside>

            <main :class="{ split: page.props.conversations }">
                <History v-if="page.props.conversations" />
                <!-- a new page: it arrives softly -->
                <motion.div :key="page.component" class="view" :initial="{ opacity: 0, y: 18 }" :animate="{ opacity: 1, y: 0 }"><slot /></motion.div>
            </main>
        </div>
    </MotionConfig>
</template>
