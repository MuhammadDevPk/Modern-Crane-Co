<script setup lang="ts">
import { computed } from 'vue';
import type { DimensionLine } from '@/types/crane';

interface Props {
    dimension: DimensionLine;
    markerPrefix?: string;
}

const props = withDefaults(defineProps<Props>(), {
    markerPrefix: 'cad',
});

const isVertical = computed(() => props.dimension.orientation === 'vertical');

const effectiveTextX = computed(() =>
    isVertical.value && props.dimension.text_x > props.dimension.x1
        ? props.dimension.text_x + 10
        : props.dimension.text_x,
);

const textTransform = computed(() =>
    isVertical.value
        ? `rotate(-90, ${effectiveTextX.value}, ${props.dimension.text_y})`
        : undefined,
);

const isNarrowClearance = computed(
    () => props.dimension.key === 'side_clearance',
);

const midpointX = computed(
    () => (props.dimension.x1 + props.dimension.x2) / 2,
);

const startMarkerUrl = computed(
    () => `url(#${props.markerPrefix}-arrow-start)`,
);

const endMarkerUrl = computed(() => `url(#${props.markerPrefix}-arrow-end)`);
</script>

<template>
    <g>
        <line
            :x1="dimension.x1"
            :y1="dimension.y1"
            :x2="dimension.x2"
            :y2="dimension.y2"
            stroke="#1d4ed8"
            stroke-width="1.5"
            :marker-start="startMarkerUrl"
            :marker-end="endMarkerUrl"
        />
        <line
            v-if="isNarrowClearance"
            :x1="midpointX"
            :y1="dimension.y1"
            :x2="effectiveTextX"
            :y2="dimension.text_y + 2"
            stroke="#1d4ed8"
            stroke-width="1"
            stroke-dasharray="3 2"
        />
        <text
            :x="effectiveTextX"
            :y="dimension.text_y"
            :transform="textTransform"
            text-anchor="middle"
            fill="#1e40af"
            font-family="ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace"
            font-size="16"
            font-weight="600"
            paint-order="stroke"
            stroke="#ffffff"
            stroke-width="5"
            stroke-linejoin="round"
        >
            {{ dimension.label }}
        </text>
    </g>
</template>
