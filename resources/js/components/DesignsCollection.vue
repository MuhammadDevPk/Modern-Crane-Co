<script setup lang="ts">
import DesignCard from '@/components/DesignCard.vue';
import type { CraneDesignRecord } from '@/types/crane';

interface Props {
    designs: CraneDesignRecord[];
    isLoading: boolean;
    editingDesignId: number | null;
    openingId: number | null;
    deletingId?: number | null;
    disabled: boolean;
    emptyMessage: string;
    showDelete?: boolean;
}

withDefaults(defineProps<Props>(), {
    deletingId: null,
    showDelete: false,
});

const emit = defineEmits<{
    openDesign: [id: number];
    deleteDesign: [design: CraneDesignRecord];
}>();
</script>

<template>
    <div>
        <div
            v-if="isLoading && designs.length === 0"
            class="rounded-xl border border-slate-200 bg-white p-6 text-sm text-slate-500"
        >
            Loading saved designs…
        </div>

        <div
            v-else-if="designs.length === 0"
            class="rounded-xl border border-dashed border-slate-300 bg-slate-50/50 p-6 text-sm text-slate-500"
        >
            {{ emptyMessage }}
        </div>

        <div v-else class="space-y-3">
            <DesignCard
                v-for="design in designs"
                :key="design.id"
                :design="design"
                :is-editing="design.id === editingDesignId"
                :is-opening="openingId === design.id"
                :is-deleting="deletingId === design.id"
                :disabled="disabled"
                :show-delete="showDelete"
                @open="emit('openDesign', $event)"
                @delete="emit('deleteDesign', $event)"
            />
        </div>
    </div>
</template>
