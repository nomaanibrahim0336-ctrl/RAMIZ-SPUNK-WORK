<script setup lang="ts">
import AdminPageHeader from '@/components/admin/AdminPageHeader.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import type { User } from '@/types/auth';
import { Head, Link, router } from '@inertiajs/vue3';
import { Pencil, Trash2 } from '@lucide/vue';

defineProps<{
    users: {
        data: User[];
        current_page: number;
        last_page: number;
        links: Array<{ url: string | null; label: string; active: boolean }>;
    };
}>();

function destroy(user: User) {
    if (confirm(`Delete user "${user.name}"?`)) {
        router.delete(`/admin/users/${user.id}`);
    }
}
</script>

<template>
    <Head title="Users" />

    <div class="flex flex-col gap-4 p-4">
        <AdminPageHeader
            title="Users"
            description="Manage admin and staff accounts"
            create-href="/admin/users/create"
            create-label="Add User"
        />

        <!-- Mobile cards -->
        <div class="space-y-3 md:hidden">
            <div
                v-for="user in users.data"
                :key="user.id"
                class="rounded-xl border border-sidebar-border/70 p-4"
            >
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="font-medium">{{ user.name }}</p>
                        <p class="truncate text-sm text-muted-foreground">{{ user.email }}</p>
                    </div>
                    <Badge :variant="user.is_admin ? 'default' : 'secondary'">
                        {{ user.is_admin ? 'Admin' : 'User' }}
                    </Badge>
                </div>
                <div class="mt-3 flex justify-end gap-1 border-t border-sidebar-border/70 pt-3">
                    <Button variant="ghost" size="icon" as-child>
                        <Link :href="`/admin/users/${user.id}/edit`">
                            <Pencil class="size-4" />
                        </Link>
                    </Button>
                    <Button variant="ghost" size="icon" @click="destroy(user)">
                        <Trash2 class="size-4 text-destructive" />
                    </Button>
                </div>
            </div>
        </div>

        <div class="hidden overflow-x-auto rounded-xl border border-sidebar-border/70 md:block">
            <table class="w-full text-sm">
                <thead class="border-b border-sidebar-border/70 bg-muted/50">
                    <tr>
                        <th class="px-4 py-3 text-left font-medium">Name</th>
                        <th class="px-4 py-3 text-left font-medium">Email</th>
                        <th class="px-4 py-3 text-left font-medium">Role</th>
                        <th class="px-4 py-3 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sidebar-border/70">
                    <tr v-for="user in users.data" :key="user.id">
                        <td class="px-4 py-3 font-medium">{{ user.name }}</td>
                        <td class="px-4 py-3 text-muted-foreground">{{ user.email }}</td>
                        <td class="px-4 py-3">
                            <Badge :variant="user.is_admin ? 'default' : 'secondary'">
                                {{ user.is_admin ? 'Admin' : 'User' }}
                            </Badge>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon" as-child>
                                    <Link :href="`/admin/users/${user.id}/edit`">
                                        <Pencil class="size-4" />
                                    </Link>
                                </Button>
                                <Button variant="ghost" size="icon" @click="destroy(user)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div v-if="users.last_page > 1" class="flex flex-wrap justify-center gap-2">
            <Button
                v-for="link in users.links"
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
