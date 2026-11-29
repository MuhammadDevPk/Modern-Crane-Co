<script setup lang="ts">
import { ref } from 'vue';
import SvgDimensionLine from '@/components/SvgDimensionLine.vue';
import HoistAssemblySvg from '@/components/svg/HoistAssemblySvg.vue';
import SvgMarkersDefs from '@/components/svg/SvgMarkersDefs.vue';
import SvgViewCard from '@/components/svg/SvgViewCard.vue';
import type { SideElevationView } from '@/types/crane';

interface Props {
    view: SideElevationView;
    title: string;
}

defineProps<Props>();

const svgRef = ref<SVGSVGElement | null>(null);

defineExpose({ svgRef });
</script>

<template>
    <SvgViewCard
        heading-id="side-view-heading"
        title="2. Side / Longitudinal Elevation"
        subtitle="End Carriage & Wheelbase Profile"
    >
        <svg
            ref="svgRef"
            xmlns="http://www.w3.org/2000/svg"
            :viewBox="`0 0 ${view.viewBox.width} ${view.viewBox.height}`"
            role="img"
            :aria-label="`Side elevation drawing for ${title}`"
            class="mx-auto block h-auto max-h-[195px] w-full bg-white select-none"
        >
            <SvgMarkersDefs prefix="side" />

            <line
                :x1="view.rail.x1"
                :y1="view.rail.y1"
                :x2="view.rail.x2"
                :y2="view.rail.y2"
                stroke="#0f172a"
                stroke-width="2.5"
            />

            <g v-for="(wheel, idx) in view.wheels" :key="`side-wheel-${idx}`">
                <circle
                    :cx="wheel.cx"
                    :cy="wheel.cy"
                    :r="wheel.r"
                    fill="#ffffff"
                    stroke="#0f172a"
                    stroke-width="2"
                />
                <circle :cx="wheel.cx" :cy="wheel.cy" r="2.5" fill="#0f172a" />
            </g>

            <rect
                :x="view.end_carriage.x"
                :y="view.end_carriage.y"
                :width="view.end_carriage.width"
                :height="view.end_carriage.height"
                fill="#e2e8f0"
                stroke="#0f172a"
                stroke-width="1.8"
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

            <HoistAssemblySvg
                :trolley="view.trolley"
                :hoist="view.hoist"
                :wire-rope="view.wire_rope"
                :hook="view.hook"
            />

            <SvgDimensionLine
                v-for="dim in view.dimensions"
                :key="`side-${dim.key}`"
                :dimension="dim"
                marker-prefix="side"
            />
        </svg>
    </SvgViewCard>
</template>
