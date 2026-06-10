<script setup lang="ts">
import ProductCard from '@/components/store/ProductCard.vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import type { Product } from '@/types/store';
import { Head, router } from '@inertiajs/vue3';
import { Minus, Plus, ShoppingBag } from '@lucide/vue';
import { ref } from 'vue';

defineOptions({ layout: StoreLayout });

const props = defineProps<{
    product: Product;
    relatedProducts: Product[];
}>();

const selectedImage = ref(props.product.image);
const selectedSize = ref(props.product.sizes?.[0] ?? null);
const selectedColor = ref(props.product.colors?.[0] ?? null);
const quantity = ref(1);
const isAdding = ref(false);

function formatPrice(price: string | number): string {
    return `Rs. ${Number(price).toLocaleString()}`;
}

function selectImage(image: string): void {
    selectedImage.value = image;
}

function selectColor(color: string): void {
    selectedColor.value = color;
}

function selectSize(size: string): void {
    selectedSize.value = size;
}

function decreaseQuantity(): void {
    quantity.value = Math.max(1, quantity.value - 1);
}

function increaseQuantity(): void {
    quantity.value = Math.min(99, quantity.value + 1);
}

function addToCart(): void {
    isAdding.value = true;
    router.post(
        '/cart',
        {
            product_id: props.product.id,
            quantity: quantity.value,
            size: selectedSize.value,
            color: selectedColor.value,
        },
        {
            preserveScroll: true,
            onFinish: () => {
                isAdding.value = false;
            },
        },
    );
}
</script>

<template>
    <Head :title="product.name" />

    <div class="mx-auto max-w-7xl px-4 py-6 sm:py-8 lg:px-6">
        <nav class="mb-6 overflow-x-auto text-sm whitespace-nowrap text-[#555555] sm:mb-8">
            <a href="/" class="hover:text-[#39ff14]">Home</a>
            <span class="mx-2">/</span>
            <a href="/shop" class="hover:text-[#39ff14]">Shop</a>
            <span v-if="product.category" class="mx-2">/</span>
            <a
                v-if="product.category"
                :href="`/shop?category=${product.category.slug}`"
                class="hover:text-[#39ff14]"
            >
                {{ product.category.name }}
            </a>
            <span class="mx-2">/</span>
            <span class="text-white">{{ product.name }}</span>
        </nav>

        <div class="grid gap-10 lg:grid-cols-2">
            <div>
                <div class="aspect-[3/4] overflow-hidden bg-[#1a1a1a]">
                    <img
                        :src="selectedImage"
                        :alt="product.name"
                        class="size-full object-cover"
                    />
                </div>
                <div
                    v-if="product.images && product.images.length > 1"
                    class="mt-3 flex gap-2"
                >
                    <button
                        v-for="(img, i) in product.images"
                        :key="i"
                        type="button"
                        class="aspect-square w-16 shrink-0 overflow-hidden border-2 transition-colors sm:w-20"
                        :class="selectedImage === img ? 'border-[#39ff14]' : 'border-transparent'"
                        @click="selectImage(img)"
                    >
                        <img :src="img" :alt="`${product.name} ${i + 1}`" class="size-full object-cover" />
                    </button>
                </div>
            </div>

            <div>
                <p
                    v-if="product.category"
                    class="mb-2 text-xs tracking-[0.3em] text-[#39ff14] uppercase"
                >
                    {{ product.category.name }}
                </p>
                <h1 class="mb-2 text-2xl font-black tracking-tight text-white uppercase italic sm:text-3xl lg:text-4xl">
                    {{ product.name }}
                </h1>
                <p class="mb-4 font-mono text-xs tracking-widest text-[#555555] uppercase">
                    {{ product.article_code }}
                </p>
                <div class="mb-6 flex items-center gap-3">
                    <span class="text-2xl font-bold text-[#39ff14]">
                        {{ formatPrice(product.price) }}
                    </span>
                    <span
                        v-if="product.compare_price"
                        class="text-lg text-[#555555] line-through"
                    >
                        {{ formatPrice(product.compare_price) }}
                    </span>
                </div>

                <p class="mb-8 text-sm leading-relaxed text-[#aaaaaa]">
                    {{ product.description }}
                </p>

                <div v-if="product.colors?.length" class="mb-6">
                    <h4 class="mb-3 text-sm font-bold tracking-widest text-white uppercase">
                        Color
                    </h4>
                    <div class="flex flex-wrap gap-2">
                        <button
                            v-for="color in product.colors"
                            :key="color"
                            type="button"
                            class="border px-4 py-2 text-sm transition-colors"
                            :class="selectedColor === color
                                ? 'border-[#39ff14] bg-[#39ff14]/10 text-[#39ff14]'
                                : 'border-[#2a2a2a] text-[#555555] hover:border-white hover:text-white'"
                            @click="selectColor(color)"
                        >
                            {{ color }}
                        </button>
                    </div>
                </div>

                <div v-if="product.sizes?.length" class="mb-6">
                    <div class="mb-3 flex items-center justify-between">
                        <h4 class="text-sm font-bold tracking-widest text-white uppercase">
                            Size
                        </h4>
                        <a href="#" class="text-xs text-[#39ff14] underline">Size Guide</a>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button
                            v-for="size in product.sizes"
                            :key="size"
                            type="button"
                            class="flex size-11 items-center justify-center border text-sm transition-colors"
                            :class="selectedSize === size
                                ? 'border-[#39ff14] bg-[#39ff14] font-bold text-black'
                                : 'border-[#2a2a2a] text-[#555555] hover:border-white hover:text-white'"
                            @click="selectSize(size)"
                        >
                            {{ size }}
                        </button>
                    </div>
                </div>

                <div class="mb-8">
                    <h4 class="mb-3 text-sm font-bold tracking-widest text-white uppercase">
                        Quantity
                    </h4>
                    <div class="flex w-fit items-center gap-0 border border-[#2a2a2a]">
                        <button
                            type="button"
                            class="flex size-11 items-center justify-center text-[#555555] hover:text-white"
                            @click="decreaseQuantity"
                        >
                            <Minus class="size-4" />
                        </button>
                        <span class="flex size-11 items-center justify-center border-x border-[#2a2a2a] text-sm font-medium">
                            {{ quantity }}
                        </span>
                        <button
                            type="button"
                            class="flex size-11 items-center justify-center text-[#555555] hover:text-white"
                            @click="increaseQuantity"
                        >
                            <Plus class="size-4" />
                        </button>
                    </div>
                </div>

                <button
                    type="button"
                    class="flex w-full items-center justify-center gap-2 bg-[#39ff14] py-4 text-sm font-bold tracking-widest text-black uppercase transition-colors hover:bg-[#4ade80] disabled:opacity-50"
                    :disabled="isAdding"
                    @click="addToCart"
                >
                    <ShoppingBag class="size-5" />
                    {{ isAdding ? 'Adding...' : 'Add to Cart' }}
                </button>
            </div>
        </div>

        <section v-if="relatedProducts.length" class="mt-12 border-t border-[#2a2a2a] pt-10 sm:mt-20 sm:pt-16">
            <h2 class="mb-6 text-xl font-black tracking-tight text-white uppercase italic sm:mb-8 sm:text-2xl">
                You May Also Like
            </h2>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4 lg:gap-6">
                <ProductCard
                    v-for="related in relatedProducts"
                    :key="related.id"
                    :product="related"
                />
            </div>
        </section>
    </div>
</template>
