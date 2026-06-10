<script setup lang="ts">
import type { Product } from '@/types/store';
import { Link } from '@inertiajs/vue3';
import { ShoppingBag } from '@lucide/vue';

interface Props {
    product: Product;
}

defineProps<Props>();

function formatPrice(price: string | number): string {
    return `Rs. ${Number(price).toLocaleString()}`;
}
</script>

<template>
    <div class="group relative">
        <Link :href="`/product/${product.slug}`" class="block">
            <div class="relative aspect-[3/4] overflow-hidden bg-[#1a1a1a]">
                <img
                    :src="product.image"
                    :alt="product.name"
                    class="size-full object-cover transition-transform duration-500 group-hover:scale-105"
                />
                <div
                    v-if="product.is_new"
                    class="absolute top-3 left-3 bg-[#39ff14] px-2 py-0.5 text-[10px] font-bold tracking-widest text-black uppercase"
                >
                    New
                </div>
                <div
                    v-if="product.compare_price"
                    class="absolute top-3 right-3 bg-red-600 px-2 py-0.5 text-[10px] font-bold tracking-widest text-white uppercase"
                >
                    Sale
                </div>
            </div>
            <div class="mt-3 space-y-1">
                <p
                    v-if="product.category"
                    class="text-[10px] tracking-widest text-[#555555] uppercase"
                >
                    {{ product.category.name }}
                </p>
                <h3 class="text-sm font-medium text-white transition-colors group-hover:text-[#39ff14]">
                    {{ product.name }}
                </h3>
                <div class="flex items-center gap-2">
                    <span class="text-sm font-bold text-[#39ff14]">
                        {{ formatPrice(product.price) }}
                    </span>
                    <span
                        v-if="product.compare_price"
                        class="text-xs text-[#555555] line-through"
                    >
                        {{ formatPrice(product.compare_price) }}
                    </span>
                </div>
            </div>
        </Link>
        <Link
            :href="`/product/${product.slug}`"
            class="absolute right-2 bottom-14 flex size-9 translate-y-0 items-center justify-center bg-[#39ff14] text-black opacity-100 transition-all sm:right-3 sm:bottom-16 sm:size-10 sm:translate-y-2 sm:opacity-0 sm:group-hover:translate-y-0 sm:group-hover:opacity-100"
            aria-label="View product"
        >
            <ShoppingBag class="size-4" />
        </Link>
    </div>
</template>
