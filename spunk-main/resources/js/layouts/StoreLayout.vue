<script setup lang="ts">
import StoreFooter from '@/components/store/StoreFooter.vue';
import StoreHeader from '@/components/store/StoreHeader.vue';
import StoreTopBar from '@/components/store/StoreTopBar.vue';
import { Toaster } from '@/components/ui/sonner';
</script>

<template>
    <div class="min-h-screen bg-black text-white">
        <StoreTopBar />
        <StoreHeader />
        <main>
            <slot />
        </main>
        <StoreFooter />
        <Toaster />
    </div>
</template>
