<script setup lang="ts">
import { computed } from 'vue';

export type BadgeTone = 'emerald' | 'sky' | 'amber' | 'slate' | 'blue';

interface Props {
    tone?: BadgeTone;
    pill?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    tone: 'slate',
    pill: false,
});

const toneClasses = computed(() => {
    const map: Record<BadgeTone, string> = {
        emerald: 'border-emerald-200 bg-emerald-50 text-emerald-700',
        sky: 'border-sky-200 bg-sky-50 text-sky-800',
        amber: 'border-amber-200 bg-amber-50 text-amber-800',
        slate: 'border-slate-200 bg-slate-100 text-slate-700',
        blue: 'border-blue-200 bg-blue-50 text-blue-800',
    };

    return map[props.tone];
});
</script>

<template>
    <span
        class="inline-flex items-center border px-2 py-0.5 text-[11px] font-medium"
        :class="[toneClasses, pill ? 'rounded-full' : 'rounded-md']"
    >
        <slot />
    </span>
</template>
