<script setup lang="ts">
import { ref } from 'vue';
import CraneDrawingSvg from '@/components/CraneDrawingSvg.vue';
import CraneParameterForm from '@/components/CraneParameterForm.vue';
import TechnicalDataTable from '@/components/TechnicalDataTable.vue';
import type {
    CraneDrawing,
    EditableCraneForm,
    ValidationErrors,
} from '@/types/crane';

interface Props {
    form: EditableCraneForm;
    drawing: CraneDrawing | null;
    sheetTitle: string;
    fieldErrors: ValidationErrors;
    editingDesignId: number | null;
    editingDesignTitle: string;
    isLoadingInitial: boolean;
    isPreviewing: boolean;
    isSaving: boolean;
    isBusy: boolean;
    requestError: string | null;
    statusMessage: string | null;
}

defineProps<Props>();

const emit = defineEmits<{
    updateField: [field: keyof EditableCraneForm, value: string | number];
    clearError: [field: keyof EditableCraneForm];
    generatePreview: [];
    saveOrUpdate: [];
    reset: [];
}>();

const drawingRef = ref<InstanceType<typeof CraneDrawingSvg> | null>(null);

function exportSvg(): void {
    drawingRef.value?.exportSvg();
}

defineExpose({ exportSvg });
</script>

<template>
    <div class="space-y-3">
        <div class="no-print">
            <CraneParameterForm
                :form="form"
                :field-errors="fieldErrors"
                :editing-design-id="editingDesignId"
                :editing-design-title="editingDesignTitle"
                :is-previewing="isPreviewing"
                :is-saving="isSaving"
                :is-busy="isBusy"
                :request-error="requestError"
                :status-message="statusMessage"
                @update-field="(field, val) => emit('updateField', field, val)"
                @clear-error="emit('clearError', $event)"
                @generate-preview="emit('generatePreview')"
                @save-or-update="emit('saveOrUpdate')"
                @reset="emit('reset')"
            />
        </div>

        <div class="print-sheet">
            <div
                v-if="isLoadingInitial && !drawing"
                class="flex h-80 items-center justify-center rounded-xl border border-slate-200 bg-slate-50/50 p-6 text-sm text-slate-500"
            >
                Generating initial crane engineering sheet…
            </div>

            <CraneDrawingSvg
                v-else-if="drawing"
                ref="drawingRef"
                :drawing="drawing"
                :design-title="sheetTitle"
            >
                <template #table>
                    <TechnicalDataTable :drawing="drawing" />
                </template>
            </CraneDrawingSvg>
        </div>
    </div>
</template>
