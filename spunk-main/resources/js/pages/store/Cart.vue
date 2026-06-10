<script setup lang="ts">
import StoreLayout from '@/layouts/StoreLayout.vue';
import type { CartItem } from '@/types/store';
import { Head, Link, router } from '@inertiajs/vue3';
import { Minus, Plus, Trash2 } from '@lucide/vue';

defineOptions({ layout: StoreLayout });

defineProps<{
    items: CartItem[];
    subtotal: number;
}>();

function formatPrice(price: number): string {
    return `Rs. ${price.toLocaleString()}`;
}

function updateQuantity(key: string, quantity: number) {
    router.patch(`/cart/${encodeURIComponent(key)}`, { quantity }, { preserveScroll: true });
}

function removeItem(key: string) {
    router.delete(`/cart/${encodeURIComponent(key)}`, { preserveScroll: true });
}
</script>

<template>
    <Head title="Cart" />

    <div class="border-b border-[#2a2a2a] bg-[#0a0a0a] py-8 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 lg:px-6">
            <h1 class="text-2xl font-black tracking-tight text-white uppercase italic sm:text-4xl">
                Your Cart
            </h1>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-6 pb-28 sm:py-8 lg:px-6 lg:pb-8">
        <div v-if="items.length" class="grid gap-8 lg:grid-cols-3 lg:gap-10">
            <div class="lg:col-span-2">
                <div class="divide-y divide-[#2a2a2a] border border-[#2a2a2a]">
                    <div
                        v-for="item in items"
                        :key="item.key"
                        class="flex gap-4 p-4 sm:gap-6 sm:p-6"
                    >
                        <Link
                            :href="`/product/${item.slug}`"
                            class="aspect-[3/4] w-24 shrink-0 overflow-hidden bg-[#1a1a1a] sm:w-32"
                        >
                            <img :src="item.image" :alt="item.name" class="size-full object-cover" />
                        </Link>
                        <div class="flex flex-1 flex-col justify-between">
                            <div>
                                <Link
                                    :href="`/product/${item.slug}`"
                                    class="text-sm font-medium text-white hover:text-[#39ff14] sm:text-base"
                                >
                                    {{ item.name }}
                                </Link>
                                <p v-if="item.size || item.color" class="mt-1 text-xs text-[#555555]">
                                    <span v-if="item.color">{{ item.color }}</span>
                                    <span v-if="item.color && item.size"> / </span>
                                    <span v-if="item.size">Size: {{ item.size }}</span>
                                </p>
                                <p class="mt-2 text-sm font-bold text-[#39ff14]">
                                    {{ formatPrice(item.price) }}
                                </p>
                            </div>
                            <div class="mt-3 flex items-center justify-between">
                                <div class="flex items-center gap-0 border border-[#2a2a2a]">
                                    <button
                                        class="flex size-8 items-center justify-center text-[#555555] hover:text-white"
                                        @click="updateQuantity(item.key, item.quantity - 1)"
                                    >
                                        <Minus class="size-3" />
                                    </button>
                                    <span class="flex size-8 items-center justify-center border-x border-[#2a2a2a] text-xs">
                                        {{ item.quantity }}
                                    </span>
                                    <button
                                        class="flex size-8 items-center justify-center text-[#555555] hover:text-white"
                                        @click="updateQuantity(item.key, item.quantity + 1)"
                                    >
                                        <Plus class="size-3" />
                                    </button>
                                </div>
                                <button
                                    class="text-[#555555] transition-colors hover:text-red-500"
                                    aria-label="Remove item"
                                    @click="removeItem(item.key)"
                                >
                                    <Trash2 class="size-4" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hidden h-fit border border-[#2a2a2a] bg-[#0a0a0a] p-6 lg:block">
                <h2 class="mb-6 text-lg font-bold tracking-widest text-white uppercase">
                    Order Summary
                </h2>
                <div class="mb-2 flex justify-between text-sm">
                    <span class="text-[#555555]">Subtotal</span>
                    <span class="font-medium text-white">{{ formatPrice(subtotal) }}</span>
                </div>
                <div class="mb-2 flex justify-between text-sm">
                    <span class="text-[#555555]">Shipping</span>
                    <span class="text-[#39ff14]">Calculated at checkout</span>
                </div>
                <div class="my-4 border-t border-[#2a2a2a]" />
                <div class="mb-6 flex justify-between">
                    <span class="font-bold text-white">Total</span>
                    <span class="text-xl font-bold text-[#39ff14]">{{ formatPrice(subtotal) }}</span>
                </div>
                <Link
                    href="/checkout"
                    class="block w-full bg-[#39ff14] py-4 text-center text-sm font-bold tracking-widest text-black uppercase transition-colors hover:bg-[#4ade80]"
                >
                    Proceed to Checkout
                </Link>
                <Link
                    href="/shop"
                    class="mt-4 block text-center text-sm text-[#555555] hover:text-[#39ff14]"
                >
                    Continue Shopping
                </Link>
            </div>
        </div>

        <div
            v-if="items.length"
            class="fixed inset-x-0 bottom-0 z-40 border-t border-[#2a2a2a] bg-black/95 p-4 pb-[max(1rem,env(safe-area-inset-bottom))] backdrop-blur-md lg:hidden"
        >
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4">
                <div>
                    <p class="text-xs text-[#555555]">Total</p>
                    <p class="text-lg font-bold text-[#39ff14]">{{ formatPrice(subtotal) }}</p>
                </div>
                <Link
                    href="/checkout"
                    class="shrink-0 bg-[#39ff14] px-6 py-3 text-sm font-bold tracking-widest text-black uppercase transition-colors hover:bg-[#4ade80]"
                >
                    Checkout
                </Link>
            </div>
        </div>

        <div v-else class="py-20 text-center">
            <p class="mb-4 text-lg text-[#555555]">Your cart is empty</p>
            <Link
                href="/shop"
                class="inline-block bg-[#39ff14] px-8 py-3 text-sm font-bold tracking-widest text-black uppercase"
            >
                Start Shopping
            </Link>
        </div>
    </div>
</template>
