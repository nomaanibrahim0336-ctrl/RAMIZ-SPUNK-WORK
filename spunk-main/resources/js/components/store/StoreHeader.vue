<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Menu, Search, ShoppingBag, X } from '@lucide/vue';
import { computed, ref } from 'vue';

const page = usePage();
const cartCount = computed(() => (page.props.cartCount as number) ?? 0);
const mobileMenuOpen = ref(false);
const searchOpen = ref(false);
const searchQuery = ref('');

const navLinks = [
    { label: 'Home', href: '/' },
    { label: 'Shop', href: '/shop' },
    { label: 'Men', href: '/shop?category=men' },
    { label: 'Women', href: '/shop?category=women' },
    { label: 'New Arrivals', href: '/shop?category=new-arrivals' },
];

function submitSearch() {
    if (searchQuery.value.trim()) {
        window.location.href = `/shop?search=${encodeURIComponent(searchQuery.value.trim())}`;
    }
}
</script>

<template>
    <header class="sticky top-0 z-50 border-b border-[#2a2a2a] bg-black/95 backdrop-blur-md">
        <div class="mx-auto grid max-w-7xl grid-cols-3 items-center gap-2 px-4 py-3 sm:py-4 lg:flex lg:justify-between lg:gap-4 lg:px-6">
            <button
                class="justify-self-start p-1 lg:hidden"
                aria-label="Toggle menu"
                @click="mobileMenuOpen = !mobileMenuOpen"
            >
                <Menu v-if="!mobileMenuOpen" class="size-6" />
                <X v-else class="size-6" />
            </button>

            <Link href="/" class="justify-self-center shrink-0 lg:justify-self-auto">
                <img
                    src="/images/spunk-logo.png"
                    alt="SPUNK — Be Confident"
                    class="h-10 w-auto sm:h-12 lg:h-14"
                />
            </Link>

            <nav class="hidden items-center gap-8 lg:flex">
                <Link
                    v-for="link in navLinks"
                    :key="link.href"
                    :href="link.href"
                    class="text-sm font-medium tracking-wide text-white uppercase transition-colors hover:text-[#39ff14]"
                >
                    {{ link.label }}
                </Link>
            </nav>

            <div class="flex items-center justify-end gap-1 sm:gap-3">
                <button
                    class="p-2 transition-colors hover:text-[#39ff14]"
                    aria-label="Search"
                    @click="searchOpen = !searchOpen"
                >
                    <Search class="size-5" />
                </button>
                <Link
                    href="/cart"
                    class="relative p-2 transition-colors hover:text-[#39ff14]"
                    aria-label="Cart"
                >
                    <ShoppingBag class="size-5" />
                    <span
                        v-if="cartCount > 0"
                        class="absolute -top-0.5 -right-0.5 flex size-4.5 items-center justify-center rounded-full bg-[#39ff14] text-[10px] font-bold text-black"
                    >
                        {{ cartCount }}
                    </span>
                </Link>
            </div>
        </div>

        <div v-if="searchOpen" class="border-t border-[#2a2a2a] px-4 py-3">
            <form class="mx-auto flex max-w-xl flex-col gap-2 sm:flex-row" @submit.prevent="submitSearch">
                <input
                    v-model="searchQuery"
                    type="search"
                    placeholder="Search products..."
                    class="min-w-0 flex-1 border border-[#2a2a2a] bg-[#1a1a1a] px-4 py-2.5 text-sm text-white placeholder:text-[#555555] focus:border-[#39ff14] focus:outline-none"
                />
                <button
                    type="submit"
                    class="shrink-0 bg-[#39ff14] px-6 py-2.5 text-sm font-bold tracking-wide text-black uppercase hover:bg-[#4ade80]"
                >
                    Search
                </button>
            </form>
        </div>

        <nav
            v-if="mobileMenuOpen"
            class="border-t border-[#2a2a2a] px-4 py-4 lg:hidden"
        >
            <Link
                v-for="link in navLinks"
                :key="link.href"
                :href="link.href"
                class="block border-b border-[#2a2a2a] py-3 text-sm font-medium tracking-wide uppercase last:border-0"
                @click="mobileMenuOpen = false"
            >
                {{ link.label }}
            </Link>
        </nav>
    </header>
</template>
