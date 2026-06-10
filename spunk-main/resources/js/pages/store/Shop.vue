<script setup lang="ts">
import ProductCard from '@/components/store/ProductCard.vue';
import StoreLayout from '@/layouts/StoreLayout.vue';
import type { Category, PaginatedProducts } from '@/types/store';
import { Head, Link, router } from '@inertiajs/vue3';
import { ChevronDown } from '@lucide/vue';
import { ref, watch } from 'vue';

defineOptions({ layout: StoreLayout });

const props = defineProps<{
    products: PaginatedProducts;
    categories: Category[];
    filters: {
        category: string | null;
        search: string | null;
        sort: string;
    };
}>();

const sort = ref(props.filters.sort);
const search = ref(props.filters.search ?? '');
const filtersOpen = ref(false);

watch(sort, (value) => {
    router.get('/shop', { ...props.filters, sort: value }, { preserveState: true, replace: true });
});

function applySearch() {
    router.get('/shop', { ...props.filters, search: search.value || undefined }, { preserveState: true });
}
</script>

<template>
    <Head title="Shop" />

    <div class="border-b border-[#2a2a2a] bg-[#0a0a0a] py-8 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 lg:px-6">
            <p class="mb-2 text-xs tracking-[0.3em] text-[#39ff14] uppercase">
                SPUNK Store
            </p>
            <h1 class="text-2xl font-black tracking-tight text-white uppercase italic sm:text-4xl">
                Shop All
            </h1>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-6 sm:py-8 lg:px-6">
        <div class="flex flex-col gap-6 lg:flex-row lg:gap-8">
            <aside class="w-full shrink-0 lg:w-56">
                <button
                    type="button"
                    class="flex w-full items-center justify-between border border-[#2a2a2a] bg-[#0a0a0a] px-4 py-3 text-sm font-bold tracking-widest text-white uppercase lg:hidden"
                    @click="filtersOpen = !filtersOpen"
                >
                    Categories
                    <ChevronDown
                        class="size-4 transition-transform"
                        :class="filtersOpen ? 'rotate-180' : ''"
                    />
                </button>
                <div :class="filtersOpen ? 'mt-3' : 'hidden lg:block'">
                <h3 class="mb-4 hidden text-sm font-bold tracking-widest text-white uppercase lg:block">
                    Categories
                </h3>
                <ul class="space-y-1 border border-[#2a2a2a] p-3 lg:border-0 lg:p-0">
                    <li>
                        <Link
                            href="/shop"
                            class="block py-1.5 text-sm transition-colors"
                            :class="!filters.category ? 'text-[#39ff14]' : 'text-[#555555] hover:text-white'"
                        >
                            All Products
                        </Link>
                    </li>
                    <li v-for="cat in categories" :key="cat.id">
                        <Link
                            :href="`/shop?category=${cat.slug}`"
                            class="block py-1.5 text-sm transition-colors"
                            :class="filters.category === cat.slug ? 'text-[#39ff14]' : 'text-[#555555] hover:text-white'"
                        >
                            {{ cat.name }}
                        </Link>
                    </li>
                </ul>
                </div>
            </aside>

            <div class="min-w-0 flex-1">
                <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <form class="flex min-w-0 gap-2" @submit.prevent="applySearch">
                        <input
                            v-model="search"
                            type="search"
                            placeholder="Search products..."
                            class="min-w-0 flex-1 border border-[#2a2a2a] bg-[#1a1a1a] px-4 py-2.5 text-sm text-white placeholder:text-[#555555] focus:border-[#39ff14] focus:outline-none sm:w-64 sm:flex-none"
                        />
                        <button
                            type="submit"
                            class="shrink-0 bg-[#39ff14] px-4 py-2.5 text-sm font-bold text-black uppercase"
                        >
                            Go
                        </button>
                    </form>
                    <select
                        v-model="sort"
                        class="w-full border border-[#2a2a2a] bg-[#1a1a1a] px-4 py-2.5 text-sm text-white focus:border-[#39ff14] focus:outline-none sm:w-auto"
                    >
                        <option value="newest">Newest</option>
                        <option value="price_asc">Price: Low to High</option>
                        <option value="price_desc">Price: High to Low</option>
                        <option value="name">Name A-Z</option>
                    </select>
                </div>

                <p class="mb-6 text-sm text-[#555555]">
                    Showing {{ products.data.length }} of {{ products.total }} products
                </p>

                <div
                    v-if="products.data.length"
                    class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:gap-6"
                >
                    <ProductCard
                        v-for="product in products.data"
                        :key="product.id"
                        :product="product"
                    />
                </div>
                <div v-else class="py-20 text-center text-[#555555]">
                    No products found. Try a different search or category.
                </div>

                <div
                    v-if="products.last_page > 1"
                    class="mt-10 flex flex-wrap justify-center gap-2"
                >
                    <Link
                        v-for="link in products.links"
                        :key="link.label"
                        :href="link.url ?? '#'"
                        class="px-3 py-1.5 text-sm"
                        :class="link.active
                            ? 'bg-[#39ff14] font-bold text-black'
                            : link.url
                                ? 'border border-[#2a2a2a] text-[#555555] hover:border-[#39ff14] hover:text-white'
                                : 'text-[#333333] cursor-not-allowed'"
                        v-html="link.label"
                    />
                </div>
            </div>
        </div>
    </div>
</template>
