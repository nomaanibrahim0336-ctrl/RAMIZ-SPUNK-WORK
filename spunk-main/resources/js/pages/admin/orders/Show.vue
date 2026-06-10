<script setup lang="ts">
import StatusBadge from '@/components/admin/StatusBadge.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import type { Order } from '@/types/store';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    order: Order;
    statuses: string[];
}>();

const form = useForm({
    status: props.order.status,
});

function updateStatus() {
    form.patch(`/admin/orders/${props.order.id}/status`);
}
</script>

<template>
    <Head :title="`Order ${order.order_number}`" />

    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <Heading
                :title="order.order_number"
                :description="`Order placed by ${order.customer_name}`"
            />
            <Button variant="outline" as-child class="w-full shrink-0 sm:w-auto">
                <Link href="/admin/orders">Back to Orders</Link>
            </Button>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div class="space-y-6">
                <div class="rounded-xl border border-sidebar-border/70 p-4">
                    <h3 class="mb-4 font-semibold">Order Items</h3>
                    <div class="divide-y divide-sidebar-border/70">
                        <div
                            v-for="item in order.items"
                            :key="item.id"
                            class="flex flex-col gap-1 py-3 first:pt-0 last:pb-0 sm:flex-row sm:justify-between"
                        >
                            <div class="min-w-0">
                                <p class="font-medium">{{ item.product_name }}</p>
                                <p v-if="item.article_code" class="font-mono text-xs text-muted-foreground">
                                    {{ item.article_code }}
                                </p>
                                <p class="text-sm text-muted-foreground">
                                    <span v-if="item.size">Size: {{ item.size }}</span>
                                    <span v-if="item.color"> · Color: {{ item.color }}</span>
                                    · Qty: {{ item.quantity }}
                                </p>
                            </div>
                            <p class="shrink-0 font-medium">Rs. {{ item.price }}</p>
                        </div>
                    </div>
                    <div class="mt-4 flex justify-between border-t border-sidebar-border/70 pt-4 font-semibold">
                        <span>Total</span>
                        <span>Rs. {{ order.total }}</span>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-xl border border-sidebar-border/70 p-4">
                    <h3 class="mb-4 font-semibold">Status</h3>
                    <div class="mb-4">
                        <StatusBadge :status="order.status" />
                    </div>
                    <form class="flex flex-col gap-2 sm:flex-row" @submit.prevent="updateStatus">
                        <select
                            v-model="form.status"
                            class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs capitalize sm:flex-1"
                        >
                            <option v-for="s in statuses" :key="s" :value="s">
                                {{ s }}
                            </option>
                        </select>
                        <Button type="submit" class="w-full sm:w-auto" :disabled="form.processing">Update</Button>
                    </form>
                </div>

                <div class="rounded-xl border border-sidebar-border/70 p-4">
                    <h3 class="mb-4 font-semibold">Customer Details</h3>
                    <dl class="space-y-2 text-sm">
                        <div class="flex flex-col gap-0.5 sm:flex-row sm:justify-between">
                            <dt class="text-muted-foreground">Name</dt>
                            <dd class="sm:text-right">{{ order.customer_name }}</dd>
                        </div>
                        <div v-if="order.email" class="flex flex-col gap-0.5 sm:flex-row sm:justify-between">
                            <dt class="text-muted-foreground">Email</dt>
                            <dd class="break-all sm:text-right">{{ order.email }}</dd>
                        </div>
                        <div class="flex flex-col gap-0.5 sm:flex-row sm:justify-between">
                            <dt class="text-muted-foreground">Phone</dt>
                            <dd class="sm:text-right">{{ order.phone }}</dd>
                        </div>
                        <div v-if="order.alt_phone" class="flex flex-col gap-0.5 sm:flex-row sm:justify-between">
                            <dt class="text-muted-foreground">Alt Phone</dt>
                            <dd class="sm:text-right">{{ order.alt_phone }}</dd>
                        </div>
                        <div class="flex flex-col gap-0.5 sm:flex-row sm:justify-between">
                            <dt class="text-muted-foreground">WhatsApp</dt>
                            <dd class="sm:text-right">{{ order.whatsapp }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-xl border border-sidebar-border/70 p-4">
                    <h3 class="mb-4 font-semibold">Delivery Address</h3>
                    <p class="text-sm">
                        {{ order.house_number }}, {{ order.street }}<br />
                        {{ order.city }}, {{ order.province }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
