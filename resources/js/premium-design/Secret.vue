<script setup lang="ts">
// one private value: the real text, or its gold tag
defineProps<{ value: string; tag: string; hidden: boolean }>();
</script>

<template>
    <!-- the key changes: the gold bar passes over the text again -->
    <span :key="String(hidden)" class="secret" :class="{ hidden, short: value.length < 26 }">{{ hidden ? tag.slice(1, -1).replace('_', ' ') : value }}</span>
</template>
