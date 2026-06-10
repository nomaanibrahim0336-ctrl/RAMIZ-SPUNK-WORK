<script setup lang="ts">
import { Truck, Zap } from '@lucide/vue';
</script>

<template>
    <div class="border-b border-[#2a2a2a] bg-black py-2.5 text-center text-xs tracking-widest text-[#555555] uppercase">
        <div class="mx-auto flex max-w-7xl items-center justify-center gap-6 px-4">
            <span class="hidden items-center gap-1.5 sm:flex">
                <Zap class="size-3 text-[#39ff14]" />
                Free shipping on orders over Rs. 5,000
            </span>
            <span class="flex items-center gap-1.5">
                <Truck class="size-3 text-[#39ff14]" />
                BE CONFIDENT — Shop the new collection
            </span>
        </div>
    </div>
</template>
