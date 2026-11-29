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
    backToDashboard: [];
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
    <div class="space-y-6">
        <div
            class="no-print flex flex-wrap items-center justify-between gap-3"
        >
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    {{
                        editingDesignId !== null
                            ? editingDesignTitle
                            : 'New Crane Drawing'
                    }}
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Configure dimensions, preview the 3-view CAD sheet, and save
                    to SQLite.
                </p>
            </div>

            <button
                type="button"
                class="text-sm font-medium text-slate-600 hover:text-slate-900"
                @click="emit('backToDashboard')"
            >
                ← Back to Dashboard
            </button>
        </div>

        <div class="flex flex-col gap-8 xl:flex-row xl:items-start">
            <div class="no-print w-full shrink-0 xl:w-92">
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
                    @update-field="
                        (field, val) => emit('updateField', field, val)
                    "
                    @clear-error="emit('clearError', $event)"
                    @generate-preview="emit('generatePreview')"
                    @save-or-update="emit('saveOrUpdate')"
                    @reset="emit('reset')"
                />
            </div>

            <div class="print-sheet min-w-0 flex-1 space-y-6">
                <div
                    v-if="isLoadingInitial && !drawing"
                    class="flex h-80 items-center justify-center rounded-xl border border-slate-200 bg-slate-50/50 p-6 text-sm text-slate-500"
                >
                    Generating initial crane engineering sheet…
                </div>

                <template v-else-if="drawing">
                    <CraneDrawingSvg
                        ref="drawingRef"
                        :drawing="drawing"
                        :design-title="sheetTitle"
                    />
                    <TechnicalDataTable :drawing="drawing" />
                </template>
            </div>
        </div>
    </div>
</template>
