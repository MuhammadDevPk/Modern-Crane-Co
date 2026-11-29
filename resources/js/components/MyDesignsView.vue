<script setup lang="ts">
import DesignsCollection from '@/components/DesignsCollection.vue';
import type { CraneDesignRecord } from '@/types/crane';

interface Props {
    designs: CraneDesignRecord[];
    isLoading: boolean;
    editingDesignId: number | null;
    openingId: number | null;
    deletingId: number | null;
    disabled: boolean;
}

defineProps<Props>();

const emit = defineEmits<{
    newDesign: [];
    openDesign: [id: number];
    deleteDesign: [design: CraneDesignRecord];
}>();
</script>

<template>
    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    My Designs
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Open, edit, or delete saved single-girder EOT crane
                    drawings.
                </p>
            </div>

            <button
                type="button"
                class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-4 py-2 text-sm font-semibold text-emerald-800 hover:bg-emerald-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700"
                @click="emit('newDesign')"
            >
                + New Design
            </button>
        </div>

        <DesignsCollection
            :designs="designs"
            :is-loading="isLoading"
            :editing-design-id="editingDesignId"
            :opening-id="openingId"
            :deleting-id="deletingId"
            :disabled="disabled"
            show-delete
            empty-message='No saved designs yet. Click "+ New Design" to generate and save a crane drawing.'
            @open-design="emit('openDesign', $event)"
            @delete-design="emit('deleteDesign', $event)"
        />
    </div>
</template>
