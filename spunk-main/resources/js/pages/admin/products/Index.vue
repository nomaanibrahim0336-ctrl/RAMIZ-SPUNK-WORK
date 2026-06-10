<script setup lang="ts">
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import type { PaginatedProducts, Product } from '@/types/store';
import { Head, Link, router } from '@inertiajs/vue3';
import { Pencil, Trash2 } from '@lucide/vue';

defineProps<{
    products: PaginatedProducts;
}>();

function destroy(product: Product) {
    if (confirm(`Delete "${product.name}"?`)) {
        router.delete(`/admin/products/${product.id}`);
    }
}
</script>

<template>
    <Head title="Products" />

    <div class="flex flex-col gap-4 p-4">
        <AdminPageHeader
            title="Products"
            description="Manage your product catalog"
            create-href="/admin/products/create"
            create-label="Add Product"
        />

        <!-- Mobile cards -->
        <div class="space-y-3 md:hidden">
            <div
                v-for="product in products.data"
                :key="product.id"
                class="rounded-xl border border-sidebar-border/70 p-4"
            >
                <div class="flex items-start gap-3">
                    <img
                        :src="product.image"
                        :alt="product.name"
                        class="size-14 shrink-0 rounded object-cover"
                    />
                    <div class="min-w-0 flex-1">
                        <p class="font-medium">{{ product.name }}</p>
                        <p class="font-mono text-xs text-muted-foreground">{{ product.article_code }}</p>
                        <p class="text-sm text-muted-foreground">{{ product.category?.name }}</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <span class="text-sm font-medium">Rs. {{ product.price }}</span>
                            <span class="text-xs text-muted-foreground">Stock: {{ product.stock }}</span>
                            <Badge v-if="product.is_featured" variant="secondary">Featured</Badge>
                            <Badge v-if="product.is_new" variant="outline">New</Badge>
                        </div>
                    </div>
                </div>
                <div class="mt-3 flex justify-end gap-1 border-t border-sidebar-border/70 pt-3">
                    <Button variant="ghost" size="icon" as-child>
                        <Link :href="`/admin/products/${product.id}/edit`">
                            <Pencil class="size-4" />
                        </Link>
                    </Button>
                    <Button variant="ghost" size="icon" @click="destroy(product)">
                        <Trash2 class="size-4 text-destructive" />
                    </Button>
                </div>
            </div>
        </div>

        <div class="hidden overflow-x-auto rounded-xl border border-sidebar-border/70 md:block">
            <table class="w-full text-sm">
                <thead class="border-b border-sidebar-border/70 bg-muted/50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Product</th>
                        <th class="px-4 py-3 text-left font-medium">Article Code</th>
                        <th class="px-4 py-3 text-left font-medium">Category</th>
                        <th class="px-4 py-3 text-left font-medium">Price</th>
                        <th class="px-4 py-3 text-left font-medium">Stock</th>
                        <th class="px-4 py-3 text-left font-medium">Flags</th>
                        <th class="px-4 py-3 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border/70">
                    <tr v-for="product in products.data" :key="product.id">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img
                                    :src="product.image"
                                    :alt="product.name"
                                    class="size-10 rounded object-cover"
                                />
                                <span class="font-medium">{{ product.name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-muted-foreground">
                            {{ product.article_code }}
                        </td>
                        <td class="px-4 py-3 text-muted-foreground">
                            {{ product.category?.name }}
                        </td>
                        <td class="px-4 py-3">Rs. {{ product.price }}</td>
                        <td class="px-4 py-3">{{ product.stock }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-1">
                                <Badge v-if="product.is_featured" variant="secondary">Featured</Badge>
                                <Badge v-if="product.is_new" variant="outline">New</Badge>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon" as-child>
                                    <Link :href="`/admin/products/${product.id}/edit`">
                                        <Pencil class="size-4" />
                                    </Link>
                                </Button>
                                <Button variant="ghost" size="icon" @click="destroy(product)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="products.last_page > 1" class="flex flex-wrap justify-center gap-2">
            <Button
                v-for="link in products.links"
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
