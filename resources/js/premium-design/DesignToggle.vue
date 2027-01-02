<script setup lang="ts">
// the switch at the top right: normal design <-> premium design
import { router, usePage } from '@inertiajs/vue3';
import { computed, nextTick } from 'vue';
import { findPremium, premium, theme } from './design';

const page = usePage();
const available = computed(() => !!page.component && !!findPremium(page.component));

// load the same page again: app.ts then picks the other design
const change = () =>
    new Promise<void>((done) => {
        premium.value = !premium.value;
        router.reload({ onFinish: () => nextTick(done) });
    });

function toggle() {
    const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    // the new design opens like a circle, from the button
    if (document.startViewTransition && !calm) document.startViewTransition(change);
    else change();
}
</script>

<template>
    <button v-if="available" type="button" role="switch" :aria-checked="premium" class="design-toggle" :class="[{ on: premium }, premium && theme]" @click="toggle">
        <span class="track"><span class="knob" /></span>
        Premium
    </button>
</template>

<style>
.design-toggle {
    position: fixed;
    top: 1.1rem;
    right: 1.5rem;
    z-index: 50;
    display: flex;
    align-items: center;
    gap: 0.55rem;
    padding: 0.4rem 0.9rem 0.4rem 0.45rem;
    border-radius: 99px;
    border: 1px solid #cdd4dc;
    background: #fff;
    color: #0e1b2a;
    font-size: 0.8125rem;
    font-weight: 500;
}
.design-toggle.dark {
    background: #16283b;
    border-color: #2b4058;
    color: #f4f2ea;
}
.design-toggle:focus-visible {
    outline: 2px solid #c8921b;
    outline-offset: 2px;
}
.design-toggle .track {
    width: 2.1rem;
    height: 1.25rem;
    padding: 0.15rem;
    border-radius: 99px;
    background: #8793a1;
    transition: background 0.25s;
}
.design-toggle .knob {
    display: block;
    width: 0.95rem;
    height: 0.95rem;
    border-radius: 99px;
    background: #fff;
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}
.design-toggle.on .track {
    background: #e8b848;
}
.design-toggle.on .knob {
    transform: translateX(0.85rem);
    background: #0e1b2a;
}
::view-transition-old(root) {
    animation: none;
}
::view-transition-new(root) {
    animation: open-design 0.8s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes open-design {
    from {
        clip-path: circle(0 at calc(100% - 4rem) 1.75rem);
    }
    to {
        clip-path: circle(150% at calc(100% - 4rem) 1.75rem);
    }
}
</style>
