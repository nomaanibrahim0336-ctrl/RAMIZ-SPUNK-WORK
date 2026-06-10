<script setup lang="ts">
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import type { Banner } from '@/types/store';
import { Head, Link, router } from '@inertiajs/vue3';
import { Pencil, Trash2 } from '@lucide/vue';

defineProps<{
    banners: Banner[];
}>();

function destroy(banner: Banner) {
    if (confirm(`Delete banner "${banner.title}"?`)) {
        router.delete(`/admin/banners/${banner.id}`);
    }
}
</script>

<template>
    <Head title="Banners" />

    <div class="flex flex-col gap-4 p-4">
        <AdminPageHeader
            title="Banners"
            description="Manage homepage hero slides and promo banners"
            create-href="/admin/banners/create"
            create-label="Add Banner"
        />

        <!-- Mobile cards -->
        <div class="space-y-3 md:hidden">
            <div
                v-for="banner in banners"
                :key="banner.id"
                class="rounded-xl border border-sidebar-border/70 p-4"
            >
                <div class="flex items-start gap-3">
                    <img
                        :src="banner.image"
                        :alt="banner.title"
                        class="size-16 shrink-0 rounded object-cover"
                    />
                    <div class="min-w-0 flex-1">
                        <p class="font-medium">{{ banner.title }}</p>
                        <p v-if="banner.subtitle" class="text-xs text-muted-foreground">
                            {{ banner.subtitle }}
                        </p>
                        <div class="mt-2 flex flex-wrap items-center gap-2 text-sm">
                            <span class="capitalize text-muted-foreground">{{ banner.type }}</span>
                            <span class="text-muted-foreground">Order: {{ banner.sort_order }}</span>
                            <Badge :variant="banner.is_active ? 'default' : 'secondary'">
                                {{ banner.is_active ? 'Active' : 'Inactive' }}
                            </Badge>
                        </div>
                    </div>
                </div>
                <div class="mt-3 flex justify-end gap-1 border-t border-sidebar-border/70 pt-3">
                    <Button variant="ghost" size="icon" as-child>
                        <Link :href="`/admin/banners/${banner.id}/edit`">
                            <Pencil class="size-4" />
                        </Link>
                    </Button>
                    <Button variant="ghost" size="icon" @click="destroy(banner)">
                        <Trash2 class="size-4 text-destructive" />
                    </Button>
                </div>
            </div>
        </div>

        <div class="hidden overflow-x-auto rounded-xl border border-sidebar-border/70 md:block">
            <table class="w-full text-sm">
                <thead class="border-b border-sidebar-border/70 bg-muted/50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Banner</th>
                        <th class="px-4 py-3 text-left font-medium">Type</th>
                        <th class="px-4 py-3 text-left font-medium">Order</th>
                        <th class="px-4 py-3 text-left font-medium">Status</th>
                        <th class="px-4 py-3 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border/70">
                    <tr v-for="banner in banners" :key="banner.id">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img
                                    :src="banner.image"
                                    :alt="banner.title"
                                    class="size-12 rounded object-cover"
                                />
                                <div>
                                    <p class="font-medium">{{ banner.title }}</p>
                                    <p v-if="banner.subtitle" class="text-xs text-muted-foreground">
                                        {{ banner.subtitle }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 capitalize">{{ banner.type }}</td>
                        <td class="px-4 py-3">{{ banner.sort_order }}</td>
                        <td class="px-4 py-3">
                            <Badge :variant="banner.is_active ? 'default' : 'secondary'">
                                {{ banner.is_active ? 'Active' : 'Inactive' }}
                            </Badge>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon" as-child>
                                    <Link :href="`/admin/banners/${banner.id}/edit`">
                                        <Pencil class="size-4" />
                                    </Link>
                                </Button>
                                <Button variant="ghost" size="icon" @click="destroy(banner)">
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
