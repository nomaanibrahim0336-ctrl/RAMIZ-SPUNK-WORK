<script setup lang="ts">
import StoreLayout from '@/layouts/StoreLayout.vue';
import type { Order } from '@/types/store';
import { Head, Link } from '@inertiajs/vue3';
import { CheckCircle, MessageCircle } from '@lucide/vue';

defineOptions({ layout: StoreLayout });

defineProps<{
    order: Order;
}>();

function formatPrice(price: string | number): string {
    return `Rs. ${Number(price).toLocaleString()}`;
}
</script>

<template>
    <Head title="Order Confirmed" />

    <div class="mx-auto max-w-2xl px-4 py-10 text-center sm:py-16 lg:px-6">
        <CheckCircle class="mx-auto mb-6 size-12 text-[#39ff14] sm:size-16" />
        <h1 class="mb-2 text-2xl font-black tracking-tight text-white uppercase italic sm:text-3xl">
            Order Confirmed!
        </h1>
        <p class="mb-8 text-[#555555]">
            Thank you, {{ order.customer_name }}. Your order has been placed successfully.
        </p>

        <div class="mb-8 border border-[#2a2a2a] bg-[#0a0a0a] p-4 text-left sm:p-6">
            <div class="mb-4 flex items-center justify-between">
                <span class="text-sm text-[#555555]">Order Number</span>
                <span class="font-mono font-bold text-[#39ff14]">{{ order.order_number }}</span>
            </div>

            <div class="mb-4 border-t border-[#2a2a2a] pt-4">
                <h3 class="mb-3 text-sm font-bold tracking-widest text-white uppercase">
                    Delivery Address
                </h3>
                <p class="text-sm text-[#aaaaaa]">
                    {{ order.customer_name }}<br />
                    {{ order.house_number }}, {{ order.street }}<br />
                    {{ order.city }}, {{ order.province }}
                </p>
            </div>

            <div class="mb-4 border-t border-[#2a2a2a] pt-4">
                <h3 class="mb-3 text-sm font-bold tracking-widest text-white uppercase">
                    Contact
                </h3>
                <p class="text-sm text-[#aaaaaa]">
                    <span v-if="order.email">Email: {{ order.email }}<br /></span>
                    Phone: {{ order.phone }}<br />
                    WhatsApp: {{ order.whatsapp }}
                    <span v-if="order.alt_phone"><br />Alt: {{ order.alt_phone }}</span>
                </p>
            </div>

            <div class="border-t border-[#2a2a2a] pt-4">
                <h3 class="mb-3 text-sm font-bold tracking-widest text-white uppercase">
                    Items
                </h3>
                <div
                    v-for="item in order.items"
                    :key="item.id"
                    class="flex flex-col gap-1 py-2 text-sm sm:flex-row sm:justify-between sm:py-1"
                >
                    <span class="text-[#aaaaaa]">
                        {{ item.product_name }} × {{ item.quantity }}
                        <span v-if="item.article_code" class="text-[#555555]"> · {{ item.article_code }}</span>
                        <span v-if="item.size" class="text-[#555555]"> ({{ item.size }})</span>
                    </span>
                    <span class="font-medium text-white sm:font-normal">{{ formatPrice(Number(item.price) * item.quantity) }}</span>
                </div>
                <div class="mt-3 flex justify-between border-t border-[#2a2a2a] pt-3 font-bold">
                    <span class="text-white">Total</span>
                    <span class="text-[#39ff14]">{{ formatPrice(order.total) }}</span>
                </div>
            </div>
        </div>

        <div class="mb-8 flex items-center justify-center gap-2 text-sm text-[#555555]">
            <MessageCircle class="size-4 text-[#39ff14]" />
            We'll reach out on WhatsApp to confirm your order.
        </div>

        <Link
            href="/shop"
            class="inline-block bg-[#39ff14] px-8 py-3 text-sm font-bold tracking-widest text-black uppercase hover:bg-[#4ade80]"
        >
            Continue Shopping
        </Link>
    </div>
</template>
