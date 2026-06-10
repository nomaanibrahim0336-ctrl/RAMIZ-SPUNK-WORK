<script setup lang="ts">
import StatusBadge from '@/components/admin/StatusBadge.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import type { Customer, Order } from '@/types/store';
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    customer: Customer;
    orders: {
        data: Order[];
        current_page: number;
        last_page: number;
        links: Array<{ url: string | null; label: string; active: boolean }>;
    };
}>();
</script>

<template>
    <Head :title="customer.name" />

    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <Heading
                :title="customer.name"
                description="Customer profile and order history"
            />
            <Button variant="outline" as-child class="w-full shrink-0 sm:w-auto">
                <Link href="/admin/customers">Back to Customers</Link>
            </Button>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="space-y-6 lg:col-span-1">
                <div class="rounded-xl border border-sidebar-border/70 p-4">
                    <h3 class="mb-4 font-semibold">Contact</h3>
                    <dl class="space-y-2 text-sm">
                        <div v-if="customer.email" class="flex justify-between">
                            <dt class="text-muted-foreground">Email</dt>
                            <dd>{{ customer.email }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-muted-foreground">Phone</dt>
                            <dd>{{ customer.phone }}</dd>
                        </div>
                        <div v-if="customer.alt_phone" class="flex justify-between">
                            <dt class="text-muted-foreground">Alt Phone</dt>
                            <dd>{{ customer.alt_phone }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-muted-foreground">WhatsApp</dt>
                            <dd>{{ customer.whatsapp }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-xl border border-sidebar-border/70 p-4">
                    <h3 class="mb-4 font-semibold">Address</h3>
                    <p class="text-sm">
                        {{ customer.house_number }}, {{ customer.street }}<br />
                        {{ customer.city }}, {{ customer.province }}
                    </p>
                </div>

                <div class="rounded-xl border border-sidebar-border/70 p-4">
                    <h3 class="mb-4 font-semibold">Summary</h3>
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-muted-foreground">Total Orders</dt>
                            <dd class="font-medium">{{ customer.orders_count ?? 0 }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-muted-foreground">Total Spent</dt>
                            <dd class="font-medium">Rs. {{ customer.total_spent ?? '0.00' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="rounded-xl border border-sidebar-border/70">
                    <div class="border-b border-sidebar-border/70 px-4 py-3">
                        <h3 class="font-semibold">Order History</h3>
                    </div>
                    <div class="divide-y divide-sidebar-border/70">
                        <Link
                            v-for="order in orders.data"
                            :key="order.id"
                            :href="`/admin/orders/${order.id}`"
                            class="flex flex-col gap-2 px-4 py-3 transition-colors hover:bg-muted/50 sm:flex-row sm:items-center sm:justify-between"
                        >
                            <div class="min-w-0">
                                <p class="font-medium">{{ order.order_number }}</p>
                                <p class="text-sm text-muted-foreground">
                                    {{ order.items?.length ?? 0 }} item(s)
                                </p>
                            </div>
                            <div class="flex shrink-0 items-center gap-3">
                                <StatusBadge :status="order.status" />
                                <span class="text-sm font-medium">Rs. {{ order.total }}</span>
                            </div>
                        </Link>
                        <p
                            v-if="!orders.data.length"
                            class="px-4 py-8 text-center text-sm text-muted-foreground"
                        >
                            No orders for this customer.
                        </p>
                    </div>
                </div>

                <div v-if="orders.last_page > 1" class="mt-4 flex flex-wrap justify-center gap-2">
                    <Button
                        v-for="link in orders.links"
                        :key="link.label"
                        variant="outline"
                        size="sm"
                        :disabled="!link.url || link.active"
                        as-child
                    >
                        <Link v-if="link.url" :href="link.url" v-html="link.label" />
                        <span v-else v-html="link.label" />
                    </Button>
                </div>
            </div>
        </div>
    </div>
</template>
