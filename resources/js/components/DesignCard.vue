<script setup lang="ts">
import { computed } from 'vue';
import AppBadge from '@/components/AppBadge.vue';
import type { CraneDesignRecord } from '@/types/crane';

interface Props {
    design: CraneDesignRecord;
    isEditing?: boolean;
    isOpening?: boolean;
    isDeleting?: boolean;
    disabled?: boolean;
    showDelete?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    isEditing: false,
    isOpening: false,
    isDeleting: false,
    disabled: false,
    showDelete: false,
});

const emit = defineEmits<{
    open: [id: number];
    delete: [design: CraneDesignRecord];
}>();

const updatedLabel = computed(() => {
    const parsed = new Date(props.design.updated_at);

    if (Number.isNaN(parsed.getTime())) {
        return 'Recently';
    }

    return parsed.toLocaleDateString(undefined, {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });
});
</script>

<template>
    <article
        class="flex flex-col justify-between gap-4 rounded-xl border bg-white p-5 transition-colors sm:flex-row sm:items-center"
        :class="
            isEditing
                ? 'border-emerald-400 bg-emerald-50/30'
                : 'border-slate-200 hover:border-slate-300'
        "
    >
        <div class="min-w-0 space-y-1.5">
            <div class="flex flex-wrap items-center gap-2">
                <h3 class="truncate text-base font-semibold text-slate-900">
                    {{ design.title }}
                </h3>
                <AppBadge v-if="isEditing" tone="emerald" pill>
                    Editing
                </AppBadge>
            </div>

            <p class="font-mono text-sm text-slate-600 tabular-nums">
                {{ design.capacity_tonnes }} tonnes ·
                {{ design.span_meters }} m span ·
                {{ design.lifting_height_meters }} m lift
            </p>

            <p class="text-xs text-slate-500">
                Last updated: {{ updatedLabel }}
            </p>
        </div>

        <div class="flex shrink-0 items-center gap-2.5">
            <button
                type="button"
                :disabled="disabled"
                class="rounded-full border border-emerald-200 bg-emerald-50 px-4 py-1.5 text-xs font-semibold text-emerald-800 hover:bg-emerald-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 disabled:opacity-50"
                @click="emit('open', design.id)"
            >
                {{ isOpening ? 'Opening…' : 'Open →' }}
                <span class="sr-only">{{ design.title }}</span>
            </button>

            <button
                v-if="showDelete"
                type="button"
                :disabled="disabled"
                class="rounded-full border border-red-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700 disabled:opacity-50"
                @click="emit('delete', design)"
            >
                {{ isDeleting ? 'Deleting…' : 'Delete' }}
                <span class="sr-only">{{ design.title }}</span>
            </button>
        </div>
    </article>
</template>
