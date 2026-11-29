<script setup lang="ts">
import { ref } from 'vue';
import SvgDimensionLine from '@/components/SvgDimensionLine.vue';
import SvgMarkersDefs from '@/components/svg/SvgMarkersDefs.vue';
import SvgViewCard from '@/components/svg/SvgViewCard.vue';
import type { TopPlanView } from '@/types/crane';

interface Props {
    view: TopPlanView;
    title: string;
}

defineProps<Props>();

const svgRef = ref<SVGSVGElement | null>(null);

defineExpose({ svgRef });
</script>

<template>
    <SvgViewCard
        heading-id="top-view-heading"
        title="3. Top / Plan View"
        subtitle="Bridge Span & 4-Wheel Carriage Layout"
    >
        <svg
            ref="svgRef"
            xmlns="http://www.w3.org/2000/svg"
            :viewBox="`0 0 ${view.viewBox.width} ${view.viewBox.height}`"
            role="img"
            :aria-label="`Top plan drawing for ${title}`"
            class="mx-auto block h-auto max-h-[205px] w-full bg-white select-none"
        >
            <SvgMarkersDefs prefix="top" />

            <line
                :x1="view.left_rail.x1"
                :y1="view.left_rail.y1"
                :x2="view.left_rail.x2"
                :y2="view.left_rail.y2"
                stroke="#64748b"
                stroke-width="2"
            />
            <line
                :x1="view.right_rail.x1"
                :y1="view.right_rail.y1"
                :x2="view.right_rail.x2"
                :y2="view.right_rail.y2"
                stroke="#64748b"
                stroke-width="2"
            />

            <rect
                :x="view.left_carriage.x"
                :y="view.left_carriage.y"
                :width="view.left_carriage.width"
                :height="view.left_carriage.height"
                fill="#e2e8f0"
                stroke="#0f172a"
                stroke-width="1.8"
            />
            <rect
                :x="view.right_carriage.x"
                :y="view.right_carriage.y"
                :width="view.right_carriage.width"
                :height="view.right_carriage.height"
                fill="#e2e8f0"
                stroke="#0f172a"
                stroke-width="1.8"
            />

            <circle
                v-for="(wheel, idx) in view.wheels"
                :key="`top-wheel-${idx}`"
                :cx="wheel.cx"
                :cy="wheel.cy"
                :r="wheel.r"
                fill="#0f172a"
            />

            <rect
                :x="view.girder.x"
                :y="view.girder.y"
                :width="view.girder.width"
                :height="view.girder.height"
                fill="#fef3c7"
                stroke="#0f172a"
                stroke-width="2"
            />
            <rect
                :x="view.trolley.x"
                :y="view.trolley.y"
                :width="view.trolley.width"
                :height="view.trolley.height"
                fill="#94a3b8"
                stroke="#0f172a"
                stroke-width="1.6"
            />

            <SvgDimensionLine
                v-for="dim in view.dimensions"
                :key="`top-${dim.key}`"
                :dimension="dim"
                marker-prefix="top"
            />
        </svg>
    </SvgViewCard>
</template>
