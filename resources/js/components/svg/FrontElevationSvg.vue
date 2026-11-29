<script setup lang="ts">
import { ref } from 'vue';
import SvgDimensionLine from '@/components/SvgDimensionLine.vue';
import HoistAssemblySvg from '@/components/svg/HoistAssemblySvg.vue';
import SvgMarkersDefs from '@/components/svg/SvgMarkersDefs.vue';
import SvgViewCard from '@/components/svg/SvgViewCard.vue';
import type { FrontElevationView } from '@/types/crane';

interface Props {
    view: FrontElevationView;
    title: string;
}

defineProps<Props>();

const svgRef = ref<SVGSVGElement | null>(null);

defineExpose({ svgRef });
</script>

<template>
    <SvgViewCard
        heading-id="front-view-heading"
        title="1. Front / Span Elevation"
        :subtitle="`${title} · Units: mm`"
    >
        <svg
            ref="svgRef"
            xmlns="http://www.w3.org/2000/svg"
            :viewBox="`0 0 ${view.viewBox.width} ${view.viewBox.height}`"
            role="img"
            :aria-label="`Front elevation drawing for ${title}`"
            class="mx-auto block h-auto max-h-[300px] w-full bg-white select-none"
        >
            <SvgMarkersDefs prefix="front" />

            <line
                x1="28"
                :y1="view.floor_y"
                :x2="view.viewBox.width - 28"
                :y2="view.floor_y"
                stroke="#0f172a"
                stroke-width="2"
            />
            <text
                x="36"
                :y="view.floor_y + 22"
                fill="#334155"
                font-family="ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace"
                font-size="15"
                font-weight="600"
            >
                Floor ±0
            </text>

            <rect
                :x="view.left_column.x"
                :y="view.left_column.y"
                :width="view.left_column.width"
                :height="view.left_column.height"
                fill="#e2e8f0"
                stroke="#0f172a"
                stroke-width="1.8"
            />
            <rect
                :x="view.right_column.x"
                :y="view.right_column.y"
                :width="view.right_column.width"
                :height="view.right_column.height"
                fill="#e2e8f0"
                stroke="#0f172a"
                stroke-width="1.8"
            />
            <rect
                :x="view.left_corbel.x"
                :y="view.left_corbel.y"
                :width="view.left_corbel.width"
                :height="view.left_corbel.height"
                fill="#cbd5e1"
                stroke="#0f172a"
                stroke-width="1.4"
            />
            <rect
                :x="view.right_corbel.x"
                :y="view.right_corbel.y"
                :width="view.right_corbel.width"
                :height="view.right_corbel.height"
                fill="#cbd5e1"
                stroke="#0f172a"
                stroke-width="1.4"
            />
            <rect
                :x="view.left_rail.x"
                :y="view.left_rail.y"
                :width="view.left_rail.width"
                :height="view.left_rail.height"
                fill="#334155"
                stroke="#0f172a"
                stroke-width="1.2"
            />
            <rect
                :x="view.right_rail.x"
                :y="view.right_rail.y"
                :width="view.right_rail.width"
                :height="view.right_rail.height"
                fill="#334155"
                stroke="#0f172a"
                stroke-width="1.2"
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
                :key="`front-${dim.key}`"
                :dimension="dim"
                marker-prefix="front"
            />
        </svg>
    </SvgViewCard>
</template>
