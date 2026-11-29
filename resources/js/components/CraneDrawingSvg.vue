<script setup lang="ts">
import { computed, ref } from 'vue';
import FrontElevationSvg from '@/components/svg/FrontElevationSvg.vue';
import SideElevationSvg from '@/components/svg/SideElevationSvg.vue';
import TopPlanSvg from '@/components/svg/TopPlanSvg.vue';
import { downloadCombinedSvgSheet } from '@/lib/svgExport';
import type { CraneDrawing } from '@/types/crane';

interface Props {
    drawing: CraneDrawing;
    designTitle: string;
}

const props = defineProps<Props>();

const frontViewRef = ref<InstanceType<typeof FrontElevationSvg> | null>(null);
const sideViewRef = ref<InstanceType<typeof SideElevationSvg> | null>(null);
const topViewRef = ref<InstanceType<typeof TopPlanSvg> | null>(null);

const displayTitle = computed(
    () => props.designTitle.trim() || 'Preliminary Parametric Preview',
);

function exportSvg(): void {
    const front = frontViewRef.value?.svgRef;
    const side = sideViewRef.value?.svgRef;
    const top = topViewRef.value?.svgRef;

    if (!front || !side || !top) {
        return;
    }

    downloadCombinedSvgSheet(props.drawing, displayTitle.value, {
        front,
        side,
        top,
    });
}

defineExpose({
    exportSvg,
});
</script>

<template>
    <div class="grid grid-cols-1 gap-3 lg:grid-cols-12 lg:items-start">
        <div class="space-y-3 lg:col-span-7">
            <FrontElevationSvg
                ref="frontViewRef"
                :view="drawing.views.front_elevation"
                :title="displayTitle"
            />
            <TopPlanSvg
                ref="topViewRef"
                :view="drawing.views.top_plan"
                :title="displayTitle"
            />
        </div>

        <div class="space-y-3 lg:col-span-5">
            <SideElevationSvg
                ref="sideViewRef"
                :view="drawing.views.side_elevation"
                :title="displayTitle"
            />
            <slot name="table" />
        </div>
    </div>
</template>
