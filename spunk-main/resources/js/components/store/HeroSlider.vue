<script setup lang="ts">
import type { Banner } from '@/types/store';
import { Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight } from '@lucide/vue';
import { computed, onMounted, onUnmounted, ref } from 'vue';

const props = defineProps<{
    banners?: Banner[];
}>();

const fallbackSlides = [
    {
        image: 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=1600&h=700&fit=crop',
        title: 'NEW COLLECTION',
        subtitle: 'Be Confident. Be Bold. Be SPUNK.',
        cta_text: 'Shop Now',
        link: '/shop?category=new-arrivals',
    },
];

const slides = computed(() => {
    if (props.banners?.length) {
        return props.banners.map((b) => ({
            image: b.image,
            title: b.title,
            subtitle: b.subtitle,
            cta_text: b.cta_text,
            link: b.link,
        }));
    }
    return fallbackSlides;
});

const current = ref(0);
let interval: ReturnType<typeof setInterval> | null = null;

function next() {
    current.value = (current.value + 1) % slides.value.length;
}

function prev() {
    current.value = (current.value - 1 + slides.value.length) % slides.value.length;
}

onMounted(() => {
    interval = setInterval(next, 5000);
});

onUnmounted(() => {
    if (interval) clearInterval(interval);
});
</script>

<template>
    <section class="relative h-[50vh] min-h-[320px] overflow-hidden sm:h-[60vh] sm:min-h-[400px] lg:h-[75vh]">
        <div
            v-for="(slide, index) in slides"
            :key="index"
            class="absolute inset-0 transition-opacity duration-700"
            :class="index === current ? 'opacity-100' : 'opacity-0 pointer-events-none'"
        >
            <img
                :src="slide.image"
                :alt="slide.title"
                class="size-full object-cover"
            />
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent" />
            <div class="absolute inset-0 flex items-center">
                <div class="mx-auto w-full max-w-7xl px-4 lg:px-6">
                    <p class="mb-2 text-xs tracking-[0.3em] text-[#39ff14] uppercase">
                        SPUNK
                    </p>
                    <h1 class="mb-2 max-w-lg text-2xl font-black tracking-tight text-white uppercase italic sm:mb-3 sm:text-4xl lg:text-6xl">
                        {{ slide.title }}
                    </h1>
                    <p class="mb-4 max-w-md text-sm text-[#aaaaaa] sm:mb-6 sm:text-lg">
                        {{ slide.subtitle }}
                    </p>
                    <Link
                        v-if="slide.link && slide.cta_text"
                        :href="slide.link"
                        class="inline-block bg-[#39ff14] px-6 py-2.5 text-xs font-bold tracking-widest text-black uppercase transition-colors hover:bg-[#4ade80] sm:px-8 sm:py-3 sm:text-sm"
                    >
                        {{ slide.cta_text }}
                    </Link>
                </div>
            </div>
        </div>

        <button
            class="absolute top-1/2 left-2 -translate-y-1/2 border border-white/20 bg-black/50 p-1.5 text-white backdrop-blur-sm transition-colors hover:border-[#39ff14] hover:text-[#39ff14] sm:left-4 sm:p-2"
            aria-label="Previous slide"
            @click="prev"
        >
            <ChevronLeft class="size-4 sm:size-5" />
        </button>
        <button
            class="absolute top-1/2 right-2 -translate-y-1/2 border border-white/20 bg-black/50 p-1.5 text-white backdrop-blur-sm transition-colors hover:border-[#39ff14] hover:text-[#39ff14] sm:right-4 sm:p-2"
            aria-label="Next slide"
            @click="next"
        >
            <ChevronRight class="size-4 sm:size-5" />
        </button>

        <div class="absolute bottom-6 left-1/2 flex -translate-x-1/2 gap-2">
            <button
                v-for="(_, index) in slides"
                :key="index"
                class="h-1 transition-all"
                :class="index === current ? 'w-8 bg-[#39ff14]' : 'w-4 bg-white/40'"
                :aria-label="`Go to slide ${index + 1}`"
                @click="current = index"
            />
        </div>
    </section>
</template>
