<script setup lang="ts">
import AppBadge from '@/components/AppBadge.vue';
import type { WorkspaceSection } from '@/types/crane';

interface Props {
    activeSection: WorkspaceSection;
    savedCount: number;
    canExport: boolean;
    showExportActions: boolean;
}

defineProps<Props>();

const emit = defineEmits<{
    navigate: [section: WorkspaceSection];
    downloadSvg: [];
    print: [];
}>();
</script>

<template>
    <header class="border-b border-slate-200 bg-white">
        <div
            class="mx-auto flex max-w-[1600px] flex-wrap items-center justify-between gap-3 px-4 py-2.5 lg:px-6"
        >
            <div class="flex items-center gap-3">
                <div
                    aria-hidden="true"
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-800 text-white"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        class="h-4 w-4"
                    >
                        <path
                            d="M3 7h18M5 7v12M19 7v12M9 7v5h6V7M12 12v4a2 2 0 1 1-2 2"
                        />
                    </svg>
                </div>

                <div>
                    <p
                        class="text-base font-semibold tracking-tight text-slate-900"
                    >
                        Crane Designer
                    </p>
                    <p class="hidden text-[11px] text-slate-500 sm:block">
                        Single-Girder Top-Running EOT
                    </p>
                </div>
            </div>

            <nav
                aria-label="Workspace sections"
                class="no-print flex items-center gap-1.5"
            >
                <button
                    type="button"
                    :aria-current="
                        activeSection === 'dashboard' ? 'page' : undefined
                    "
                    class="flex items-center gap-2 rounded-lg px-3 py-1.5 text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700"
                    :class="
                        activeSection === 'dashboard'
                            ? 'bg-slate-100 font-semibold text-slate-900'
                            : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                    "
                    @click="emit('navigate', 'dashboard')"
                >
                    <svg
                        aria-hidden="true"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        class="h-4 w-4 shrink-0"
                    >
                        <rect x="3" y="3" width="7" height="7" rx="1" />
                        <rect x="14" y="3" width="7" height="7" rx="1" />
                        <rect x="3" y="14" width="7" height="7" rx="1" />
                        <rect x="14" y="14" width="7" height="7" rx="1" />
                    </svg>
                    <span>Dashboard</span>
                </button>

                <button
                    type="button"
                    :aria-current="
                        activeSection === 'designer' ? 'page' : undefined
                    "
                    class="flex items-center gap-2 rounded-lg px-3 py-1.5 text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700"
                    :class="
                        activeSection === 'designer'
                            ? 'bg-slate-100 font-semibold text-slate-900'
                            : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                    "
                    @click="emit('navigate', 'designer')"
                >
                    <svg
                        aria-hidden="true"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        class="h-4 w-4 shrink-0"
                    >
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 8v8M8 12h8" />
                    </svg>
                    <span>New Design</span>
                </button>

                <button
                    type="button"
                    :aria-current="
                        activeSection === 'designs' ? 'page' : undefined
                    "
                    class="flex items-center gap-2 rounded-lg px-3 py-1.5 text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700"
                    :class="
                        activeSection === 'designs'
                            ? 'bg-slate-100 font-semibold text-slate-900'
                            : 'font-medium text-slate-600 hover:bg-slate-50 hover:text-slate-900'
                    "
                    @click="emit('navigate', 'designs')"
                >
                    <svg
                        aria-hidden="true"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        class="h-4 w-4 shrink-0"
                    >
                        <path
                            d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7z"
                        />
                    </svg>
                    <span>My Designs</span>
                    <span
                        class="rounded-full bg-slate-200/80 px-2 py-0.5 font-mono text-xs text-slate-700 tabular-nums"
                    >
                        {{ savedCount }}
                    </span>
                </button>
            </nav>

            <div class="no-print flex flex-wrap items-center gap-2">
                <template v-if="showExportActions">
                    <button
                        type="button"
                        :disabled="!canExport"
                        class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-800 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 disabled:cursor-not-allowed disabled:opacity-50"
                        @click="emit('downloadSvg')"
                    >
                        Download SVG
                    </button>
                    <button
                        type="button"
                        :disabled="!canExport"
                        class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-900 disabled:cursor-not-allowed disabled:opacity-50"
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
