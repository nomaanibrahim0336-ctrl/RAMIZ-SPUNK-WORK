<script setup lang="ts">
const appName = import.meta.env.VITE_APP_NAME || 'SPUNK';
</script>

<template>
    <img
        src="/images/spunk-logo.png"
        :alt="appName"
        class="size-8 w-auto shrink-0 object-contain"
    />
    <div class="ml-2 grid flex-1 text-left text-sm group-data-[collapsible=icon]:hidden">
        <span class="mb-0.5 truncate leading-tight font-semibold">{{ appName }}</span>
    </div>
</template>
