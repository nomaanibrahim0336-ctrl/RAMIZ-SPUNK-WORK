<script setup lang="ts">
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { Category, Product } from '@/types/store';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps<{
    product: Product | null;
    categories: Category[];
}>();

const isEditing = !!props.product;

const form = useForm({
    category_id: props.product?.category_id ?? props.categories[0]?.id ?? '',
    name: props.product?.name ?? '',
    article_code: props.product?.article_code ?? '',
    description: props.product?.description ?? '',
    price: props.product?.price ?? '',
    compare_price: props.product?.compare_price ?? '',
    image: props.product?.image ?? '',
    images: (props.product?.images ?? []).join('\n'),
    colors: (props.product?.colors ?? []).join(', '),
    sizes: (props.product?.sizes ?? []).join(', '),
    is_featured: props.product?.is_featured ?? false,
    is_new: props.product?.is_new ?? false,
    stock: props.product?.stock ?? 100,
});

function submit() {
    const articleCode = form.article_code.trim().toUpperCase();

    if (!articleCode) {
        form.setError('article_code', 'Article code is required.');
        return;
    }

    const data = {
        ...form.data(),
        article_code: articleCode,
        images: form.images
            ? form.images.split('\n').map((s) => s.trim()).filter(Boolean)
            : [],
        colors: form.colors
            ? form.colors.split(',').map((s) => s.trim()).filter(Boolean)
            : [],
        sizes: form.sizes
            ? form.sizes.split(',').map((s) => s.trim()).filter(Boolean)
            : [],
        compare_price: form.compare_price || null,
    };

    if (isEditing) {
        form.transform(() => data).put(`/admin/products/${props.product!.id}`);
    } else {
        form.transform(() => data).post('/admin/products');
    }
}
</script>

<template>
    <Head :title="isEditing ? 'Edit Product' : 'Create Product'" />

    <div class="flex flex-col gap-6 p-4">
        <Heading
            :title="isEditing ? 'Edit Product' : 'Create Product'"
            :description="isEditing ? 'Update product details' : 'Add a new product to the catalog'"
        />

        <form class="mx-auto w-full max-w-2xl space-y-6" @submit.prevent="submit">
            <div class="grid gap-2">
                <Label for="name">Name</Label>
                <Input id="name" v-model="form.name" required />
                <InputError :message="form.errors.name" />
            </div>

            <div class="grid gap-2">
                <Label for="article_code">
                    Article Code
                    <span class="text-destructive">*</span>
                </Label>
                <Input
                    id="article_code"
                    v-model="form.article_code"
                    required
                    aria-required="true"
                    placeholder="e.g. SPK-00001"
                    class="uppercase"
                    :aria-invalid="!!form.errors.article_code"
                />
                <InputError :message="form.errors.article_code" />
            </div>

            <div class="grid gap-2">
                <Label for="category_id">Category</Label>
                <select
                    id="category_id"
                    v-model="form.category_id"
                    class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-xs"
                    required
                >
                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                        {{ cat.name }}
                    </option>
                </select>
                <InputError :message="form.errors.category_id" />
            </div>

            <div class="grid gap-2">
                <Label for="description">Description</Label>
                <textarea
                    id="description"
                    v-model="form.description"
                    rows="4"
                    class="flex w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs"
                />
                <InputError :message="form.errors.description" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="price">Price (Rs.)</Label>
                    <Input id="price" v-model="form.price" type="number" step="0.01" min="0" required />
                    <InputError :message="form.errors.price" />
                </div>
                <div class="grid gap-2">
                    <Label for="compare_price">Compare Price (optional)</Label>
                    <Input id="compare_price" v-model="form.compare_price" type="number" step="0.01" min="0" />
                    <InputError :message="form.errors.compare_price" />
                </div>
            </div>

            <div class="grid gap-2">
                <Label for="image">Main Image URL</Label>
                <Input id="image" v-model="form.image" required placeholder="https://..." />
                <InputError :message="form.errors.image" />
            </div>

            <div class="grid gap-2">
                <Label for="images">Additional Images (one URL per line)</Label>
                <textarea
                    id="images"
                    v-model="form.images"
                    rows="3"
                    class="flex w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs"
                    placeholder="https://..."
                />
                <InputError :message="form.errors.images" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="colors">Colors (comma-separated)</Label>
                    <Input id="colors" v-model="form.colors" placeholder="Black, White, Neon Green" />
                    <InputError :message="form.errors.colors" />
                </div>
                <div class="grid gap-2">
                    <Label for="sizes">Sizes (comma-separated)</Label>
                    <Input id="sizes" v-model="form.sizes" placeholder="S, M, L, XL" />
                    <InputError :message="form.errors.sizes" />
                </div>
            </div>

            <div class="grid gap-2">
                <Label for="stock">Stock</Label>
                <Input id="stock" v-model="form.stock" type="number" min="0" required />
                <InputError :message="form.errors.stock" />
            </div>

            <div class="flex gap-6">
                <Label class="flex items-center gap-2">
                    <Checkbox v-model:checked="form.is_featured" />
                    Featured
                </Label>
                <Label class="flex items-center gap-2">
                    <Checkbox v-model:checked="form.is_new" />
                    New Arrival
                </Label>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <Button type="submit" class="w-full sm:w-auto" :disabled="form.processing">
                    {{ isEditing ? 'Update Product' : 'Create Product' }}
                </Button>
                <Button variant="outline" as-child class="w-full sm:w-auto">
                    <Link href="/admin/products">Cancel</Link>
                </Button>
            </div>
        </form>
    </div>
</template>
