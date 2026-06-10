<script setup lang="ts">
import { Badge } from '@/components/ui/badge';
import { computed } from 'vue';

const props = defineProps<{
    status: string;
}>();

const variant = computed(() => {
    switch (props.status) {
        case 'delivered':
            return 'default';
        case 'shipped':
        case 'processing':
            return 'secondary';
        case 'cancelled':
            return 'destructive';
        default:
            return 'outline';
    }
});
</script>

<template>
    <Badge :variant="variant" class="capitalize">
        {{ status }}
    </Badge>
</template>
