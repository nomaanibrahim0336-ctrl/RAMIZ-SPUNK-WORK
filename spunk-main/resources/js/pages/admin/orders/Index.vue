<script setup lang="ts">
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import StatusBadge from '@/components/admin/StatusBadge.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { Order } from '@/types/store';
import { Head, Link, router } from '@inertiajs/vue3';
import { Eye } from '@lucide/vue';
import { ref } from 'vue';

const props = defineProps<{
    orders: {
        data: Order[];
        current_page: number;
        last_page: number;
        links: Array<{ url: string | null; label: string; active: boolean }>;
    };
    filters: { status?: string; search?: string };
    statuses: string[];
}>();

const search = ref(props.filters.search ?? '');
const status = ref(props.filters.status ?? '');

function applyFilters() {
    router.get('/admin/orders', {
        search: search.value || undefined,
        status: status.value || undefined,
    }, { preserveState: true });
}
</script>

<template>
    <Head title="Orders" />

    <div class="flex flex-col gap-4 p-4">
        <AdminPageHeader
            title="Orders"
            description="View and manage customer orders"
        />

        <div class="flex flex-col gap-3 sm:flex-row">
            <Input
                v-model="search"
                placeholder="Search by order #, name, or phone..."
                class="w-full sm:max-w-sm"
                @keyup.enter="applyFilters"
            />
            <select
                v-model="status"
                class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs sm:w-auto"
                @change="applyFilters"
            >
                <option value="">All statuses</option>
                <option v-for="s in statuses" :key="s" :value="s" class="capitalize">
                    {{ s }}
                </option>
            </select>
            <Button variant="outline" class="w-full sm:w-auto" @click="applyFilters">Filter</Button>
        </div>

        <!-- Mobile cards -->
        <div class="space-y-3 md:hidden">
            <div
                v-for="order in orders.data"
                :key="order.id"
                class="rounded-xl border border-sidebar-border/70 p-4"
            >
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="font-medium">{{ order.order_number }}</p>
                        <p class="truncate text-sm text-muted-foreground">{{ order.customer_name }}</p>
                        <p class="text-sm text-muted-foreground">{{ order.phone }}</p>
                    </div>
                    <StatusBadge :status="order.status" />
                </div>
                <div class="mt-3 flex items-center justify-between border-t border-sidebar-border/70 pt-3">
                    <span class="font-medium">Rs. {{ order.total }}</span>
                    <Button variant="ghost" size="icon" as-child>
                        <Link :href="`/admin/orders/${order.id}`">
                            <Eye class="size-4" />
                        </Link>
                    </Button>
                </div>
            </div>
        </div>

        <div class="hidden overflow-x-auto rounded-xl border border-sidebar-border/70 md:block">
            <table class="w-full text-sm">
                <thead class="border-b border-sidebar-border/70 bg-muted/50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Order</th>
                        <th class="px-4 py-3 text-left font-medium">Customer</th>
                        <th class="px-4 py-3 text-left font-medium">Phone</th>
                        <th class="px-4 py-3 text-left font-medium">Total</th>
                        <th class="px-4 py-3 text-left font-medium">Status</th>
                        <th class="px-4 py-3 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border/70">
                    <tr v-for="order in orders.data" :key="order.id">
                        <td class="px-4 py-3 font-medium">{{ order.order_number }}</td>
                        <td class="px-4 py-3">{{ order.customer_name }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ order.phone }}</td>
                        <td class="px-4 py-3">Rs. {{ order.total }}</td>
                        <td class="px-4 py-3">
                            <StatusBadge :status="order.status" />
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end">
                                <Button variant="ghost" size="icon" as-child>
                                    <Link :href="`/admin/orders/${order.id}`">
                                        <Eye class="size-4" />
                                    </Link>
                                </Button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="orders.last_page > 1" class="flex flex-wrap justify-center gap-2">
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
</template>
