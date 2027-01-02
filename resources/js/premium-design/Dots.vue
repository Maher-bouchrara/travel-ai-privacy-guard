<script setup lang="ts">
// a result, one dot for each test: 16 of 18 = 16 full dots and 2 empty
defineProps<{ right: number; total: number }>();
</script>

<template>
    <span class="dots" role="img" :aria-label="`${right} of ${total}`">
        <i v-for="n in total" :key="n" :class="{ right: n <= right }" :style="{ animationDelay: n * 28 + 'ms' }" />
    </span>
</template>
