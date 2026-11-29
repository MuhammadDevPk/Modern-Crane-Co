<script setup lang="ts">
import { computed } from 'vue';
import DesignsCollection from '@/components/DesignsCollection.vue';
import type { CraneDesignRecord } from '@/types/crane';

interface Props {
    designs: CraneDesignRecord[];
    isLoading: boolean;
    editingDesignId: number | null;
    openingId: number | null;
    disabled: boolean;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    newDesign: [];
    openDesign: [id: number];
    viewAllDesigns: [];
}>();

const recentDesigns = computed(() => props.designs.slice(0, 5));
</script>

<template>
    <div class="space-y-8">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Dashboard
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Create and manage your overhead crane drawings.
            </p>
        </div>

        <section
            aria-labelledby="create-card-heading"
            class="rounded-2xl border border-slate-200 bg-slate-50/70 p-6 sm:p-7"
        >
            <div
                aria-hidden="true"
                class="flex h-8 w-8 items-center justify-center rounded-full border-2 border-emerald-600 text-emerald-600"
            >
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.2"
                    class="h-4 w-4"
                >
                    <path d="M12 6v12M6 12h12" />
                </svg>
            </div>

            <h2
                id="create-card-heading"
                class="mt-4 text-lg font-semibold text-slate-900"
            >
                Create a crane drawing
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Enter crane dimensions and generate a 2D drawing.
            </p>

            <button
                type="button"
                class="mt-5 inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-4 py-2 text-sm font-semibold text-emerald-800 hover:bg-emerald-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700"
                @click="emit('newDesign')"
            >
                New Design →
            </button>
        </section>

        <section aria-labelledby="recent-designs-heading" class="space-y-4">
            <div class="flex items-center justify-between gap-3">
                <h2
                    id="recent-designs-heading"
                    class="text-lg font-bold text-slate-900"
                >
                    Recent designs
                </h2>
                <button
                    v-if="designs.length > 5"
                    type="button"
                    class="text-xs font-semibold text-emerald-700 hover:text-emerald-800"
                    @click="emit('viewAllDesigns')"
                >
                    View all ({{ designs.length }}) →
                </button>
            </div>

            <DesignsCollection
                :designs="recentDesigns"
                :is-loading="isLoading"
                :editing-design-id="editingDesignId"
                :opening-id="openingId"
                :disabled="disabled"
                empty-message='No saved designs yet. Click "New Design →" above to configure and save your first crane drawing.'
                @open-design="emit('openDesign', $event)"
            />
        </section>
    </div>
</template>
