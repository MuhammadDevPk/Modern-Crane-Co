<script setup lang="ts">
export type WorkspaceSection = 'dashboard' | 'designer' | 'designs';

interface Props {
    activeSection: WorkspaceSection;
    savedCount: number;
}

defineProps<Props>();

const emit = defineEmits<{
    navigate: [section: WorkspaceSection];
}>();
</script>

<template>
    <aside class="no-print w-full shrink-0 lg:w-56">
        <h2 class="mb-4 text-base font-bold text-slate-900">Menu</h2>

        <nav aria-label="Workspace sections" class="space-y-1.5">
            <button
                type="button"
                :aria-current="
                    activeSection === 'dashboard' ? 'page' : undefined
                "
                class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700"
                :class="
                    activeSection === 'dashboard'
                        ? 'bg-slate-100 font-semibold text-slate-900'
                        : 'font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900'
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
                class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700"
                :class="
                    activeSection === 'designer'
                        ? 'bg-slate-100 font-semibold text-slate-900'
                        : 'font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900'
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
                :aria-current="activeSection === 'designs' ? 'page' : undefined"
                class="flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2.5 text-left text-sm transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700"
                :class="
                    activeSection === 'designs'
                        ? 'bg-slate-100 font-semibold text-slate-900'
                        : 'font-medium text-slate-700 hover:bg-slate-50 hover:text-slate-900'
                "
                @click="emit('navigate', 'designs')"
            >
                <span class="flex items-center gap-3">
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
                </span>
                <span
                    class="rounded-full bg-slate-200/80 px-2 py-0.5 font-mono text-xs text-slate-700 tabular-nums"
                >
                    {{ savedCount }}
                </span>
            </button>
        </nav>
    </aside>
</template>
