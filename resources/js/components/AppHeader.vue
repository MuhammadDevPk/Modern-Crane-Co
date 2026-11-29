<script setup lang="ts">
import AppBadge from '@/components/AppBadge.vue';

interface Props {
    canExport: boolean;
    showExportActions: boolean;
}

defineProps<Props>();

const emit = defineEmits<{
    downloadSvg: [];
    print: [];
}>();
</script>

<template>
    <header class="border-b border-slate-200 bg-white">
        <div
            class="mx-auto flex max-w-[1480px] flex-wrap items-center justify-between gap-4 px-6 py-4 lg:px-8"
        >
            <div class="flex items-center gap-3.5">
                <div
                    aria-hidden="true"
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-slate-800 text-white"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        class="h-5 w-5"
                    >
                        <path d="M3 7h18M5 7v12M19 7v12M9 7v5h6V7M12 12v4a2 2 0 1 1-2 2" />
                    </svg>
                </div>

                <div>
                    <p class="text-lg font-semibold tracking-tight text-slate-900">
                        Crane Designer
                    </p>
                    <p class="text-xs text-slate-500">
                        Parametric Single-Girder Top-Running EOT Generator
                    </p>
                </div>
            </div>

            <div class="no-print flex flex-wrap items-center gap-3">
                <template v-if="showExportActions">
                    <button
                        type="button"
                        :disabled="!canExport"
                        class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-800 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 disabled:cursor-not-allowed disabled:opacity-50"
                        @click="emit('downloadSvg')"
                    >
                        Download SVG
                    </button>
                    <button
                        type="button"
                        :disabled="!canExport"
                        class="rounded-lg bg-slate-900 px-3.5 py-2 text-xs font-semibold text-white hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-900 disabled:cursor-not-allowed disabled:opacity-50"
                        @click="emit('print')"
                    >
                        Print / Save PDF
                    </button>
                </template>

                <AppBadge tone="emerald" pill>Single-Girder EOT</AppBadge>
            </div>
        </div>
    </header>
</template>
