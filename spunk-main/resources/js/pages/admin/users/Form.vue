<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { User } from '@/types/auth';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    user: User | null;
}>();

const isEditing = !!props.user;

const form = useForm({
    name: props.user?.name ?? '',
    email: props.user?.email ?? '',
    password: '',
});

function submit() {
    if (isEditing) {
        form.put(`/admin/users/${props.user!.id}`);
    } else {
        form.post('/admin/users');
    }
}
</script>

<template>
    <Head :title="isEditing ? 'Edit User' : 'Create User'" />

    <div class="flex flex-col gap-6 p-4">
        <Heading
            :title="isEditing ? 'Edit User' : 'Create User'"
            :description="isEditing ? 'Update user account details' : 'Add a new user account'"
        />

        <form class="mx-auto w-full max-w-lg space-y-6" @submit.prevent="submit">
            <div class="grid gap-2">
                <Label for="name">Name</Label>
                <Input id="name" v-model="form.name" required />
                <InputError :message="form.errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="email">Email</Label>
                <Input id="email" v-model="form.email" type="email" required />
                <InputError :message="form.errors.email" />
            </div>

            <div class="grid gap-2">
                <Label for="password">
                    {{ isEditing ? 'New Password (leave blank to keep current)' : 'Password' }}
                </Label>
                <Input id="password" v-model="form.password" type="password" :required="!isEditing" />
                <InputError :message="form.errors.password" />
            </div>

            <p v-if="!isEditing" class="text-sm text-muted-foreground">
                New users are created as regular accounts. Use
                <code class="text-xs">php artisan make:admin</code>
                to create admin accounts.
            </p>

            <div class="flex flex-col gap-3 sm:flex-row">
                <Button type="submit" class="w-full sm:w-auto" :disabled="form.processing">
                    {{ isEditing ? 'Update User' : 'Create User' }}
                </Button>
                <Button variant="outline" as-child class="w-full sm:w-auto">
                    <Link href="/admin/users">Cancel</Link>
                </Button>
            </div>
        </form>
    </div>
</template>
