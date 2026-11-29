<script setup lang="ts">
import { buildHookPath } from '@/lib/svgExport';
import type { CraneHook, LineSegment, RectBox } from '@/types/crane';

interface Props {
    trolley: RectBox;
    hoist: RectBox;
    wireRope: LineSegment;
    hook: CraneHook;
}

defineProps<Props>();
</script>

<template>
    <g>
        <rect
            :x="trolley.x"
            :y="trolley.y"
            :width="trolley.width"
            :height="trolley.height"
            fill="#94a3b8"
            stroke="#0f172a"
            stroke-width="1.5"
        />
        <rect
            :x="hoist.x"
            :y="hoist.y"
            :width="hoist.width"
            :height="hoist.height"
            fill="#cbd5e1"
            stroke="#0f172a"
            stroke-width="1.5"
        />
        <line
            :x1="wireRope.x1"
            :y1="wireRope.y1"
            :x2="wireRope.x2"
            :y2="wireRope.y2"
            stroke="#0f172a"
            stroke-width="1.8"
        />
        <path
            :d="buildHookPath(hook)"
            fill="none"
            stroke="#0f172a"
            stroke-width="2.2"
            stroke-linecap="round"
            stroke-linejoin="round"
        />
    </g>
</template>
