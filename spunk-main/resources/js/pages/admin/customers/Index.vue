<script setup lang="ts">
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { Customer } from '@/types/store';
import { Head, Link, router } from '@inertiajs/vue3';
import { Eye } from '@lucide/vue';
import { ref } from 'vue';

const props = defineProps<{
    customers: {
        data: Customer[];
        current_page: number;
        last_page: number;
        links: Array<{ url: string | null; label: string; active: boolean }>;
    };
    filters: { search?: string };
}>();

const search = ref(props.filters.search ?? '');

function applyFilters() {
    router.get('/admin/customers', {
        search: search.value || undefined,
    }, { preserveState: true });
}
</script>

<template>
    <Head title="Customers" />

    <div class="flex flex-col gap-4 p-4">
        <AdminPageHeader
            title="Customers"
            description="Storefront customers from guest checkout orders"
        />

        <div class="flex flex-col gap-3 sm:flex-row">
            <Input
                v-model="search"
                placeholder="Search by name, email, phone, or WhatsApp..."
                class="w-full sm:max-w-sm"
                @keyup.enter="applyFilters"
            />
            <Button variant="outline" class="w-full sm:w-auto" @click="applyFilters">Search</Button>
        </div>

        <!-- Mobile cards -->
        <div class="space-y-3 md:hidden">
            <Link
                v-for="customer in customers.data"
                :key="customer.id"
                :href="`/admin/customers/${customer.id}`"
                class="block rounded-xl border border-sidebar-border/70 p-4 transition-colors hover:bg-muted/50"
            >
                <p class="font-medium">{{ customer.name }}</p>
                <p class="text-sm text-muted-foreground">{{ customer.phone }}</p>
                <p class="text-sm text-muted-foreground">{{ customer.city }}</p>
                <div class="mt-2 flex items-center justify-between text-sm">
                    <span class="text-muted-foreground">{{ customer.orders_count ?? 0 }} orders</span>
                    <span class="font-medium">Rs. {{ customer.total_spent ?? '0.00' }}</span>
                </div>
            </Link>
            <p
                v-if="!customers.data.length"
                class="rounded-xl border border-sidebar-border/70 px-4 py-8 text-center text-sm text-muted-foreground"
            >
                No customers yet. Customers are created when orders are placed.
            </p>
        </div>

        <div class="hidden overflow-x-auto rounded-xl border border-sidebar-border/70 md:block">
            <table class="w-full text-sm">
                <thead class="border-b border-sidebar-border/70 bg-muted/50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Customer</th>
                        <th class="px-4 py-3 text-left font-medium">Phone</th>
                        <th class="px-4 py-3 text-left font-medium">City</th>
                        <th class="px-4 py-3 text-left font-medium">Orders</th>
                        <th class="px-4 py-3 text-left font-medium">Total Spent</th>
                        <th class="px-4 py-3 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border/70">
                    <tr v-for="customer in customers.data" :key="customer.id">
                        <td class="px-4 py-3 font-medium">{{ customer.name }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ customer.phone }}</td>
                        <td class="px-4 py-3">{{ customer.city }}</td>
                        <td class="px-4 py-3">{{ customer.orders_count ?? 0 }}</td>
                        <td class="px-4 py-3">Rs. {{ customer.total_spent ?? '0.00' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end">
                                <Button variant="ghost" size="icon" as-child>
                                    <Link :href="`/admin/customers/${customer.id}`">
                                        <Eye class="size-4" />
                                    </Link>
                                </Button>
                            </div>
                        </td>
                    </tr>
                    <tr v-if="!customers.data.length">
                        <td colspan="6" class="px-4 py-8 text-center text-muted-foreground">
                            No customers yet. Customers are created when orders are placed.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="customers.last_page > 1" class="flex flex-wrap justify-center gap-2">
            <Button
                v-for="link in customers.links"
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
