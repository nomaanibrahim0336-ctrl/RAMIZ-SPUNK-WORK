<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { Category } from '@/types/store';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    category: Category | null;
}>();

const isEditing = !!props.category;

const form = useForm({
    name: props.category?.name ?? '',
    image: props.category?.image ?? '',
    description: props.category?.description ?? '',
});

function submit() {
    if (isEditing) {
        form.put(`/admin/categories/${props.category!.id}`);
    } else {
        form.post('/admin/categories');
    }
}
</script>

<template>
    <Head :title="isEditing ? 'Edit Category' : 'Create Category'" />

    <div class="flex flex-col gap-6 p-4">
        <Heading
            :title="isEditing ? 'Edit Category' : 'Create Category'"
            :description="isEditing ? 'Update category details' : 'Add a new product category'"
        />

        <form class="mx-auto w-full max-w-lg space-y-6" @submit.prevent="submit">
            <div class="grid gap-2">
                <Label for="name">Name</Label>
                <Input id="name" v-model="form.name" required />
                <InputError :message="form.errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="image">Image URL</Label>
                <Input id="image" v-model="form.image" placeholder="https://..." />
                <InputError :message="form.errors.image" />
            </div>

            <div class="grid gap-2">
                <Label for="description">Description</Label>
                <textarea
                    id="description"
                    v-model="form.description"
                    rows="3"
                    class="flex w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs"
                />
                <InputError :message="form.errors.description" />
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <Button type="submit" class="w-full sm:w-auto" :disabled="form.processing">
                    {{ isEditing ? 'Update Category' : 'Create Category' }}
                </Button>
                <Button variant="outline" as-child class="w-full sm:w-auto">
                    <Link href="/admin/categories">Cancel</Link>
                </Button>
            </div>
        </form>
    </div>
</template>
