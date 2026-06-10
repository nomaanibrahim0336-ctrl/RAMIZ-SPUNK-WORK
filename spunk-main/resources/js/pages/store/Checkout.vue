<script setup lang="ts">
import { isValidPakistanPhone, normalizePakistanPhone } from '@/lib/pakistanPhone';
import StoreLayout from '@/layouts/StoreLayout.vue';
import type { CartItem } from '@/types/store';
import { Head, useForm } from '@inertiajs/vue3';

defineOptions({ layout: StoreLayout });

defineProps<{
    items: CartItem[];
    subtotal: number;
}>();

const form = useForm({
    customer_name: '',
    house_number: '',
    street: '',
    city: '',
    province: '',
    email: '',
    phone: '',
    alt_phone: '',
    whatsapp: '',
});

function formatPrice(price: number): string {
    return `Rs. ${price.toLocaleString()}`;
}

function validatePhoneField(field: 'phone' | 'whatsapp' | 'alt_phone', label: string, required = true) {
    const value = form[field].trim();

    if (!value) {
        if (required) {
            form.setError(field, `${label} is required.`);
            return false;
        }

        return true;
    }

    if (!isValidPakistanPhone(value)) {
        form.setError(field, `${label} must be 11 digits starting with 03.`);
        return false;
    }

    form[field] = normalizePakistanPhone(value) ?? value;

    return true;
}

function validateEmailField() {
    const value = form.email.trim();

    if (!value) {
        form.email = '';
        return true;
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!emailPattern.test(value)) {
        form.setError('email', 'Please enter a valid email address.');
        return false;
    }

    form.email = value.toLowerCase();

    return true;
}

function submit() {
    form.clearErrors();

    const emailValid = validateEmailField();
    const phoneValid = validatePhoneField('phone', 'Phone number');
    const whatsappValid = validatePhoneField('whatsapp', 'WhatsApp number');
    const altPhoneValid = validatePhoneField('alt_phone', 'Alternative number', false);

    if (!emailValid || !phoneValid || !whatsappValid || !altPhoneValid) {
        return;
    }

    form.post('/checkout');
}
</script>

<template>
    <Head title="Checkout" />

    <div class="border-b border-[#2a2a2a] bg-[#0a0a0a] py-8 sm:py-12">
        <div class="mx-auto max-w-7xl px-4 lg:px-6">
            <h1 class="text-2xl font-black tracking-tight text-white uppercase italic sm:text-4xl">
                Checkout
            </h1>
            <p class="mt-2 text-sm text-[#555555]">
                No account needed — just fill in your details to place your order.
            </p>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-6 pb-8 sm:py-8 lg:px-6">
        <form class="grid gap-8 lg:grid-cols-3 lg:gap-10" @submit.prevent="submit">
            <div class="order-2 space-y-6 lg:order-1 lg:col-span-2">
                <section class="border border-[#2a2a2a] bg-[#0a0a0a] p-4 sm:p-6">
                    <h2 class="mb-6 text-lg font-bold tracking-widest text-white uppercase">
                        Delivery Details
                    </h2>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-xs font-medium tracking-wide text-[#555555] uppercase">
                                Full Name <span class="text-[#39ff14]">*</span>
                            </label>
                            <input
                                v-model="form.customer_name"
                                type="text"
                                required
                                class="w-full border border-[#2a2a2a] bg-[#1a1a1a] px-4 py-3 text-sm text-white placeholder:text-[#555555] focus:border-[#39ff14] focus:outline-none"
                                placeholder="Your full name"
                            />
                            <p v-if="form.errors.customer_name" class="mt-1 text-xs text-red-500">
                                {{ form.errors.customer_name }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium tracking-wide text-[#555555] uppercase">
                                House Number <span class="text-[#39ff14]">*</span>
                            </label>
                            <input
                                v-model="form.house_number"
                                type="text"
                                required
                                class="w-full border border-[#2a2a2a] bg-[#1a1a1a] px-4 py-3 text-sm text-white placeholder:text-[#555555] focus:border-[#39ff14] focus:outline-none"
                                placeholder="e.g. 42-A"
                            />
                            <p v-if="form.errors.house_number" class="mt-1 text-xs text-red-500">
                                {{ form.errors.house_number }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium tracking-wide text-[#555555] uppercase">
                                Street <span class="text-[#39ff14]">*</span>
                            </label>
                            <input
                                v-model="form.street"
                                type="text"
                                required
                                class="w-full border border-[#2a2a2a] bg-[#1a1a1a] px-4 py-3 text-sm text-white placeholder:text-[#555555] focus:border-[#39ff14] focus:outline-none"
                                placeholder="Street name / number"
                            />
                            <p v-if="form.errors.street" class="mt-1 text-xs text-red-500">
                                {{ form.errors.street }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium tracking-wide text-[#555555] uppercase">
                                City <span class="text-[#39ff14]">*</span>
                            </label>
                            <input
                                v-model="form.city"
                                type="text"
                                required
                                class="w-full border border-[#2a2a2a] bg-[#1a1a1a] px-4 py-3 text-sm text-white placeholder:text-[#555555] focus:border-[#39ff14] focus:outline-none"
                                placeholder="City"
                            />
                            <p v-if="form.errors.city" class="mt-1 text-xs text-red-500">
                                {{ form.errors.city }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium tracking-wide text-[#555555] uppercase">
                                Province <span class="text-[#39ff14]">*</span>
                            </label>
                            <input
                                v-model="form.province"
                                type="text"
                                required
                                class="w-full border border-[#2a2a2a] bg-[#1a1a1a] px-4 py-3 text-sm text-white placeholder:text-[#555555] focus:border-[#39ff14] focus:outline-none"
                                placeholder="Province"
                            />
                            <p v-if="form.errors.province" class="mt-1 text-xs text-red-500">
                                {{ form.errors.province }}
                            </p>
                        </div>
                    </div>
                </section>

                <section class="border border-[#2a2a2a] bg-[#0a0a0a] p-4 sm:p-6">
                    <h2 class="mb-6 text-lg font-bold tracking-widest text-white uppercase">
                        Contact Information
                    </h2>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-xs font-medium tracking-wide text-[#555555] uppercase">
                                Email Address <span class="text-[#555555]">(optional)</span>
                            </label>
                            <input
                                v-model="form.email"
                                type="email"
                                autocomplete="email"
                                class="w-full border border-[#2a2a2a] bg-[#1a1a1a] px-4 py-3 text-sm text-white placeholder:text-[#555555] focus:border-[#39ff14] focus:outline-none"
                                placeholder="you@example.com"
                            />
                            <p v-if="form.errors.email" class="mt-1 text-xs text-red-500">
                                {{ form.errors.email }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium tracking-wide text-[#555555] uppercase">
                                Phone Number <span class="text-[#39ff14]">*</span>
                            </label>
                            <input
                                v-model="form.phone"
                                type="tel"
                                required
                                class="w-full border border-[#2a2a2a] bg-[#1a1a1a] px-4 py-3 text-sm text-white placeholder:text-[#555555] focus:border-[#39ff14] focus:outline-none"
                                placeholder="03001234567"
                                inputmode="numeric"
                                maxlength="13"
                            />
                            <p class="mt-1 text-xs text-[#555555]">
                                11 digits starting with 03. Saved as +92 format.
                            </p>
                            <p v-if="form.errors.phone" class="mt-1 text-xs text-red-500">
                                {{ form.errors.phone }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-medium tracking-wide text-[#555555] uppercase">
                                WhatsApp Number <span class="text-[#39ff14]">*</span>
                            </label>
                            <input
                                v-model="form.whatsapp"
                                type="tel"
                                required
                                class="w-full border border-[#2a2a2a] bg-[#1a1a1a] px-4 py-3 text-sm text-white placeholder:text-[#555555] focus:border-[#39ff14] focus:outline-none"
                                placeholder="03001234567"
                                inputmode="numeric"
                                maxlength="13"
                            />
                            <p class="mt-1 text-xs text-[#555555]">
                                11 digits starting with 03. Saved as +92 format.
                            </p>
                            <p v-if="form.errors.whatsapp" class="mt-1 text-xs text-red-500">
                                {{ form.errors.whatsapp }}
                            </p>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="mb-1.5 block text-xs font-medium tracking-wide text-[#555555] uppercase">
                                Alternative Number <span class="text-[#555555]">(optional)</span>
                            </label>
                            <input
                                v-model="form.alt_phone"
                                type="tel"
                                class="w-full border border-[#2a2a2a] bg-[#1a1a1a] px-4 py-3 text-sm text-white placeholder:text-[#555555] focus:border-[#39ff14] focus:outline-none"
                                placeholder="03001234567"
                                inputmode="numeric"
                                maxlength="13"
                            />
                            <p v-if="form.errors.alt_phone" class="mt-1 text-xs text-red-500">
                                {{ form.errors.alt_phone }}
                            </p>
                        </div>
                    </div>
                </section>
            </div>

            <div class="order-1 h-fit border border-[#2a2a2a] bg-[#0a0a0a] p-4 sm:p-6 lg:order-2">
                <h2 class="mb-6 text-lg font-bold tracking-widest text-white uppercase">
                    Your Order
                </h2>

                <div class="mb-4 max-h-60 space-y-3 overflow-y-auto">
                    <div
                        v-for="item in items"
                        :key="item.key"
                        class="flex gap-3 text-sm"
                    >
                        <img
                            :src="item.image"
                            :alt="item.name"
                            class="size-12 object-cover bg-[#1a1a1a]"
                        />
                        <div class="flex-1">
                            <p class="text-white">{{ item.name }}</p>
                            <p class="text-xs text-[#555555]">
                                Qty: {{ item.quantity }}
                                <span v-if="item.size"> · {{ item.size }}</span>
                            </p>
                        </div>
                        <span class="text-[#39ff14]">{{ formatPrice(item.price * item.quantity) }}</span>
                    </div>
                </div>

                <div class="my-4 border-t border-[#2a2a2a]" />
                <div class="mb-6 flex justify-between">
                    <span class="font-bold text-white">Total</span>
                    <span class="text-xl font-bold text-[#39ff14]">{{ formatPrice(subtotal) }}</span>
                </div>

                <button
                    type="submit"
                    class="w-full bg-[#39ff14] py-4 text-sm font-bold tracking-widest text-black uppercase transition-colors hover:bg-[#4ade80] disabled:opacity-50"
                    :disabled="form.processing"
                >
                    Place Order
                </button>

                <p class="mt-4 text-center text-xs text-[#555555]">
                    Cash on Delivery available. We'll contact you via WhatsApp to confirm.
                </p>
            </div>
        </form>
    </div>
</template>
