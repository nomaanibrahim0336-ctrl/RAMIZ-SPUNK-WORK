<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { AtSign, Mail, MapPin, Phone } from '@lucide/vue';
</script>

<template>
    <footer class="mt-12 border-t border-[#2a2a2a] bg-[#0a0a0a] sm:mt-16">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:grid-cols-2 sm:gap-10 sm:py-12 lg:grid-cols-4 lg:px-6">
            <div>
                <img
                    src="/images/spunk-logo.png"
                    alt="SPUNK"
                    class="mb-4 h-12 w-auto"
                />
                <p class="text-sm leading-relaxed text-[#555555]">
                    Bold streetwear for the confident. Premium quality, fearless style.
                </p>
            </div>

            <div>
                <h4 class="mb-4 text-sm font-bold tracking-widest text-white uppercase">
                    Shop
                </h4>
                <ul class="space-y-2 text-sm text-[#555555]">
                    <li><Link href="/shop" class="hover:text-[#39ff14]">All Products</Link></li>
                    <li><Link href="/shop?category=men" class="hover:text-[#39ff14]">Men</Link></li>
                    <li><Link href="/shop?category=women" class="hover:text-[#39ff14]">Women</Link></li>
                    <li><Link href="/shop?category=new-arrivals" class="hover:text-[#39ff14]">New Arrivals</Link></li>
                </ul>
            </div>

            <div>
                <h4 class="mb-4 text-sm font-bold tracking-widest text-white uppercase">
                    Help
                </h4>
                <ul class="space-y-2 text-sm text-[#555555]">
                    <li><a href="#" class="hover:text-[#39ff14]">Size Guide</a></li>
                    <li><a href="#" class="hover:text-[#39ff14]">Shipping Info</a></li>
                    <li><a href="#" class="hover:text-[#39ff14]">Returns</a></li>
                    <li><a href="#" class="hover:text-[#39ff14]">Contact Us</a></li>
                </ul>
            </div>

            <div>
                <h4 class="mb-4 text-sm font-bold tracking-widest text-white uppercase">
                    Contact
                </h4>
                <ul class="space-y-3 text-sm text-[#555555]">
                    <li class="flex items-center gap-2">
                        <Phone class="size-4 text-[#39ff14]" />
                        +92 300 1234567
                    </li>
                    <li class="flex items-center gap-2">
                        <Mail class="size-4 text-[#39ff14]" />
                        hello@spunk.pk
                    </li>
                    <li class="flex items-center gap-2">
                        <MapPin class="size-4 text-[#39ff14]" />
                        Karachi, Pakistan
                    </li>
                    <li class="flex items-center gap-2">
                        <AtSign class="size-4 text-[#39ff14]" />
                        @spunk.official
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-[#2a2a2a] py-4 text-center text-xs text-[#555555]">
            &copy; {{ new Date().getFullYear() }} SPUNK. All rights reserved. BE CONFIDENT.
        </div>
    </footer>
</template>
