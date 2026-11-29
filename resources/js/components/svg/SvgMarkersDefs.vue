<script setup lang="ts">
interface Props {
    prefix: string;
}

defineProps<Props>();
</script>

<template>
    <defs>
        <marker
            :id="`${prefix}-arrow-start`"
            viewBox="0 0 10 10"
            refX="1"
            refY="5"
            markerWidth="7"
            markerHeight="7"
            orient="auto"
        >
            <path d="M 10 1 L 0 5 L 10 9 z" fill="#1d4ed8" />
        </marker>
        <marker
            :id="`${prefix}-arrow-end`"
            viewBox="0 0 10 10"
            refX="9"
            refY="5"
            markerWidth="7"
            markerHeight="7"
            orient="auto"
        >
            <path d="M 0 1 L 10 5 L 0 9 z" fill="#1d4ed8" />
        </marker>
    </defs>
</template>
