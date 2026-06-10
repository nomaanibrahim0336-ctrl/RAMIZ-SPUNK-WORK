<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { Banner } from '@/types/store';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    banner: Banner | null;
}>();

const isEditing = !!props.banner;

const form = useForm({
    type: props.banner?.type ?? 'hero',
    title: props.banner?.title ?? '',
    subtitle: props.banner?.subtitle ?? '',
    image: props.banner?.image ?? '',
    cta_text: props.banner?.cta_text ?? '',
    link: props.banner?.link ?? '',
    sort_order: props.banner?.sort_order ?? 0,
    is_active: props.banner?.is_active ?? true,
});

function submit() {
    if (isEditing) {
        form.put(`/admin/banners/${props.banner!.id}`);
    } else {
        form.post('/admin/banners');
    }
}
</script>

<template>
    <Head :title="isEditing ? 'Edit Banner' : 'Create Banner'" />

    <div class="flex flex-col gap-6 p-4">
        <Heading
            :title="isEditing ? 'Edit Banner' : 'Create Banner'"
            :description="isEditing ? 'Update banner content' : 'Add a new homepage banner'"
        />

        <form class="mx-auto w-full max-w-lg space-y-6" @submit.prevent="submit">
            <div class="grid gap-2">
                <Label for="type">Type</Label>
                <select
                    id="type"
                    v-model="form.type"
                    class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs"
                >
                    <option value="hero">Hero Slider</option>
                    <option value="promo">Promo Banner</option>
                </select>
                <InputError :message="form.errors.type" />
            </div>

            <div class="grid gap-2">
                <Label for="title">Title</Label>
                <Input id="title" v-model="form.title" required />
                <InputError :message="form.errors.title" />
            </div>

            <div class="grid gap-2">
                <Label for="subtitle">Subtitle</Label>
                <Input id="subtitle" v-model="form.subtitle" />
                <InputError :message="form.errors.subtitle" />
            </div>

            <div class="grid gap-2">
                <Label for="image">Image URL</Label>
                <Input id="image" v-model="form.image" required placeholder="https://..." />
                <InputError :message="form.errors.image" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="cta_text">Button Text</Label>
                    <Input id="cta_text" v-model="form.cta_text" placeholder="Shop Now" />
                    <InputError :message="form.errors.cta_text" />
                </div>
                <div class="grid gap-2">
                    <Label for="link">Link URL</Label>
                    <Input id="link" v-model="form.link" placeholder="/shop" />
                    <InputError :message="form.errors.link" />
                </div>
            </div>

            <div class="grid gap-2">
                <Label for="sort_order">Sort Order</Label>
                <Input id="sort_order" v-model="form.sort_order" type="number" min="0" required />
                <InputError :message="form.errors.sort_order" />
            </div>

            <Label class="flex items-center gap-2">
                <Checkbox v-model:checked="form.is_active" />
                Active
            </Label>

            <div class="flex flex-col gap-3 sm:flex-row">
                <Button type="submit" class="w-full sm:w-auto" :disabled="form.processing">
                    {{ isEditing ? 'Update Banner' : 'Create Banner' }}
                </Button>
                <Button variant="outline" as-child class="w-full sm:w-auto">
                    <Link href="/admin/banners">Cancel</Link>
                </Button>
            </div>
        </form>
    </div>
</template>
