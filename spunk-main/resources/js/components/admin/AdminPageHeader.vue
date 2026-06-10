<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Plus } from '@lucide/vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';

defineProps<{
    title: string;
    description?: string;
    createHref?: string;
    createLabel?: string;
}>();
</script>

<template>
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <Heading :title="title" :description="description" variant="small" />
        <Button v-if="createHref" as-child class="w-full sm:w-auto">
            <Link :href="createHref">
                <Plus class="size-4" />
                {{ createLabel ?? 'Create' }}
            </Link>
        </Button>
    </div>
</template>
