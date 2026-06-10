<script setup lang="ts">
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import { Button } from '@/components/ui/button';
import type { Category } from '@/types/store';
import { Head, Link, router } from '@inertiajs/vue3';
import { Pencil, Trash2 } from '@lucide/vue';

defineProps<{
    categories: (Category & { products_count: number })[];
}>();

function destroy(category: Category & { products_count: number }) {
    if (category.products_count > 0) {
        alert('Cannot delete a category that has products.');
        return;
    }
    if (confirm(`Delete "${category.name}"?`)) {
        router.delete(`/admin/categories/${category.id}`);
    }
}
</script>

<template>
    <Head title="Categories" />

    <div class="flex flex-col gap-4 p-4">
        <AdminPageHeader
            title="Categories"
            description="Organize products into collections"
            create-href="/admin/categories/create"
            create-label="Add Category"
        />

        <!-- Mobile cards -->
        <div class="space-y-3 md:hidden">
            <div
                v-for="category in categories"
                :key="category.id"
                class="rounded-xl border border-sidebar-border/70 p-4"
            >
                <div class="flex items-center gap-3">
                    <img
                        v-if="category.image"
                        :src="category.image"
                        :alt="category.name"
                        class="size-12 shrink-0 rounded object-cover"
                    />
                    <div class="min-w-0 flex-1">
                        <p class="font-medium">{{ category.name }}</p>
                        <p class="text-sm text-muted-foreground">{{ category.slug }}</p>
                        <p class="text-xs text-muted-foreground">{{ category.products_count }} products</p>
                    </div>
                </div>
                <div class="mt-3 flex justify-end gap-1 border-t border-sidebar-border/70 pt-3">
                    <Button variant="ghost" size="icon" as-child>
                        <Link :href="`/admin/categories/${category.id}/edit`">
                            <Pencil class="size-4" />
                        </Link>
                    </Button>
                    <Button variant="ghost" size="icon" @click="destroy(category)">
                        <Trash2 class="size-4 text-destructive" />
                    </Button>
                </div>
            </div>
        </div>

        <div class="hidden overflow-x-auto rounded-xl border border-sidebar-border/70 md:block">
            <table class="w-full text-sm">
                <thead class="border-b border-sidebar-border/70 bg-muted/50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Category</th>
                        <th class="px-4 py-3 text-left font-medium">Slug</th>
                        <th class="px-4 py-3 text-left font-medium">Products</th>
                        <th class="px-4 py-3 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border/70">
                    <tr v-for="category in categories" :key="category.id">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img
                                    v-if="category.image"
                                    :src="category.image"
                                    :alt="category.name"
                                    class="size-10 rounded object-cover"
                                />
                                <span class="font-medium">{{ category.name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-muted-foreground">{{ category.slug }}</td>
                        <td class="px-4 py-3">{{ category.products_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon" as-child>
                                    <Link :href="`/admin/categories/${category.id}/edit`">
                                        <Pencil class="size-4" />
                                    </Link>
                                </Button>
                                <Button variant="ghost" size="icon" @click="destroy(category)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
