<script setup lang="ts">
import HeroSlider from '@/components/store/HeroSlider.vue';
import ProductCard from '@/components/store/ProductCard.vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import type { Banner, Category, Product } from '@/types/store';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';

defineOptions({ layout: StoreLayout });

defineProps<{
    heroBanners: Banner[];
    promoBanners: Banner[];
    categories: Category[];
    featuredProducts: Product[];
    newProducts: Product[];
}>();
</script>

<template>
    <Head title="Home" />

    <HeroSlider :banners="heroBanners" />

    <section class="mx-auto max-w-7xl px-4 py-16 lg:px-6">
        <div class="mb-10 text-center">
            <p class="mb-2 text-xs tracking-[0.3em] text-[#39ff14] uppercase">
                Collections
            </p>
            <h2 class="text-2xl font-black tracking-tight text-white uppercase italic sm:text-3xl">
                Shop by Category
            </h2>
        </div>
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-4">
            <Link
                v-for="category in categories"
                :key="category.id"
                :href="`/shop?category=${category.slug}`"
                class="group relative aspect-[3/4] overflow-hidden"
            >
                <img
                    :src="category.image ?? ''"
                    :alt="category.name"
                    class="size-full object-cover transition-transform duration-500 group-hover:scale-110"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent" />
                <div class="absolute inset-x-0 bottom-0 p-4">
                    <h3 class="text-lg font-bold tracking-wide text-white uppercase">
                        {{ category.name }}
                    </h3>
                    <span class="mt-1 flex items-center gap-1 text-xs text-[#39ff14] opacity-0 transition-opacity group-hover:opacity-100">
                        Shop Now <ArrowRight class="size-3" />
                    </span>
                </div>
            </Link>
        </div>
    </section>

    <section class="bg-[#0a0a0a] py-16">
        <div class="mx-auto max-w-7xl px-4 lg:px-6">
            <div class="mb-10 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-2 text-xs tracking-[0.3em] text-[#39ff14] uppercase">
                        Trending
                    </p>
                    <h2 class="text-2xl font-black tracking-tight text-white uppercase italic sm:text-3xl">
                        Featured Products
                    </h2>
                </div>
                <Link
                    href="/shop"
                    class="flex items-center gap-1 text-sm font-medium tracking-wide text-[#39ff14] uppercase hover:underline"
                >
                    View All <ArrowRight class="size-4" />
                </Link>
            </div>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4 lg:gap-6">
                <ProductCard
                    v-for="product in featuredProducts"
                    :key="product.id"
                    :product="product"
                />
            </div>
        </div>
    </section>

    <section v-if="promoBanners.length" class="mx-auto max-w-7xl px-4 py-16 lg:px-6">
        <div class="grid gap-4 md:grid-cols-2">
            <Link
                v-for="banner in promoBanners"
                :key="banner.id"
                :href="banner.link ?? '/shop'"
                class="group relative aspect-[16/9] overflow-hidden md:aspect-[2/1]"
            >
                <img
                    :src="banner.image"
                    :alt="banner.title"
                    class="size-full object-cover transition-transform duration-500 group-hover:scale-105"
                />
                <div class="absolute inset-0 bg-black/50 transition-colors group-hover:bg-black/30" />
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <h3 class="text-2xl font-black tracking-tight text-white uppercase italic lg:text-4xl">
                        {{ banner.title }}
                    </h3>
                    <p v-if="banner.subtitle" class="mt-2 text-sm text-[#aaaaaa]">
                        {{ banner.subtitle }}
                    </p>
                    <span
                        v-if="banner.cta_text"
                        class="mt-3 border border-[#39ff14] px-6 py-2 text-xs font-bold tracking-widest text-[#39ff14] uppercase"
                    >
                        {{ banner.cta_text }}
                    </span>
                </div>
            </Link>
        </div>
    </section>

    <section v-if="newProducts.length" class="bg-[#0a0a0a] py-16">
        <div class="mx-auto max-w-7xl px-4 lg:px-6">
            <div class="mb-10 text-center">
                <p class="mb-2 text-xs tracking-[0.3em] text-[#39ff14] uppercase">
                    Just Dropped
                </p>
                <h2 class="text-2xl font-black tracking-tight text-white uppercase italic sm:text-3xl">
                    New Arrivals
                </h2>
            </div>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4 lg:gap-6">
                <ProductCard
                    v-for="product in newProducts"
                    :key="product.id"
                    :product="product"
                />
            </div>
        </div>
    </section>

    <section class="border-y border-[#2a2a2a] bg-black py-16">
        <div class="mx-auto max-w-xl px-4 text-center lg:px-6">
            <p class="mb-2 text-xs tracking-[0.3em] text-[#39ff14] uppercase">
                Stay Connected
            </p>
            <h2 class="mb-3 text-2xl font-black tracking-tight text-white uppercase italic">
                Join the SPUNK Movement
            </h2>
            <p class="mb-6 text-sm text-[#555555]">
                Get exclusive drops, style tips, and early access to new collections.
            </p>
            <form class="flex flex-col gap-2 sm:flex-row" @submit.prevent>
                <input
                    type="email"
                    placeholder="Your email address"
                    class="min-w-0 flex-1 border border-[#2a2a2a] bg-[#1a1a1a] px-4 py-3 text-sm text-white placeholder:text-[#555555] focus:border-[#39ff14] focus:outline-none"
                />
                <button
                    type="submit"
                    class="shrink-0 bg-[#39ff14] px-6 py-3 text-sm font-bold tracking-widest text-black uppercase hover:bg-[#4ade80]"
                >
                    Subscribe
                </button>
            </form>
        </div>
    </section>
</template>
