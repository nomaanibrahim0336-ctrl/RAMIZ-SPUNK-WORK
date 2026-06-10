<script setup lang="ts">
import StatusBadge from '@/components/admin/StatusBadge.vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import type { Order } from '@/types/store';
import { Head, Link } from '@inertiajs/vue3';
import {
    Contact,
    Image,
    LayoutGrid,
    Package,
    ShoppingCart,
    Tags,
    Users,
} from '@lucide/vue';

defineProps<{
    stats: {
        products: number;
        categories: number;
        orders: number;
        customers: number;
        pendingOrders: number;
        users: number;
        banners: number;
    };
    recentOrders: Order[];
}>();

const statCards = [
    { key: 'products', label: 'Products', icon: Package, href: '/admin/products' },
    { key: 'categories', label: 'Categories', icon: Tags, href: '/admin/categories' },
    { key: 'orders', label: 'Orders', icon: ShoppingCart, href: '/admin/orders' },
    { key: 'customers', label: 'Customers', icon: Contact, href: '/admin/customers' },
    { key: 'users', label: 'Users', icon: Users, href: '/admin/users' },
    { key: 'banners', label: 'Banners', icon: Image, href: '/admin/banners' },
] as const;
</script>

<template>
    <Head title="Admin Dashboard" />

    <div class="flex flex-col gap-6 p-4">
        <Heading
            title="Dashboard"
            description="Overview of your SPUNK store"
        />

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
            <Link
                v-for="card in statCards"
                :key="card.key"
                :href="card.href"
                class="rounded-xl border border-sidebar-border/70 p-4 transition-colors hover:bg-muted/50"
            >
                <div class="flex items-center justify-between">
                    <component :is="card.icon" class="size-5 text-muted-foreground" />
                    <span class="text-2xl font-bold">{{ stats[card.key] }}</span>
                </div>
                <p class="mt-2 text-sm text-muted-foreground">{{ card.label }}</p>
            </Link>
        </div>

        <div
            v-if="stats.pendingOrders > 0"
            class="flex flex-col gap-2 rounded-xl border border-yellow-500/30 bg-yellow-500/10 p-4 sm:flex-row sm:items-center sm:gap-3"
        >
            <LayoutGrid class="size-5 text-yellow-600" />
            <p class="text-sm">
                <span class="font-semibold">{{ stats.pendingOrders }}</span>
                pending order{{ stats.pendingOrders === 1 ? '' : 's' }} need attention.
                <Link href="/admin/orders?status=pending" class="ml-1 underline">
                    View pending
                </Link>
            </p>
        </div>

        <div class="rounded-xl border border-sidebar-border/70">
            <div class="flex items-center justify-between border-b border-sidebar-border/70 px-4 py-3">
                <h3 class="font-semibold">Recent Orders</h3>
                <Link href="/admin/orders" class="text-sm text-muted-foreground hover:underline">
                    View all
                </Link>
            </div>
            <div class="divide-y divide-sidebar-border/70">
                <Link
                    v-for="order in recentOrders"
                    :key="order.id"
                    :href="`/admin/orders/${order.id}`"
                    class="flex flex-col gap-2 px-4 py-3 transition-colors hover:bg-muted/50 sm:flex-row sm:items-center sm:justify-between"
                >
                    <div class="min-w-0">
                        <p class="font-medium">{{ order.order_number }}</p>
                        <p class="truncate text-sm text-muted-foreground">{{ order.customer_name }}</p>
                    </div>
                    <div class="flex shrink-0 items-center gap-3">
                        <StatusBadge :status="order.status" />
                        <span class="text-sm font-medium">Rs. {{ order.total }}</span>
                    </div>
                </Link>
                <p
                    v-if="!recentOrders.length"
                    class="px-4 py-8 text-center text-sm text-muted-foreground"
                >
                    No orders yet.
                </p>
            </div>
        </div>
    </div>
</template>
