<script setup lang="ts">
import { computed } from 'vue';
import AppBadge from '@/components/AppBadge.vue';
import FormInputField from '@/components/FormInputField.vue';
import type { EditableCraneForm, ValidationErrors } from '@/types/crane';

interface Props {
    form: EditableCraneForm;
    fieldErrors: ValidationErrors;
    editingDesignId: number | null;
    editingDesignTitle: string;
    isPreviewing: boolean;
    isSaving: boolean;
    isBusy: boolean;
    requestError: string | null;
    statusMessage: string | null;
}

const props = defineProps<Props>();

const emit = defineEmits<{
    updateField: [
        field: keyof EditableCraneForm,
        value: string | number,
    ];
    clearError: [field: keyof EditableCraneForm];
    generatePreview: [];
    saveOrUpdate: [];
    reset: [];
}>();

const crossFieldError = computed(
    () =>
        props.fieldErrors.span_meters?.find((message) =>
            message.includes('single-girder limits'),
        ) ?? null,
);

const spanFieldError = computed(
    () =>
        props.fieldErrors.span_meters?.find(
            (message) => !message.includes('single-girder limits'),
        ),
);
</script>

<template>
    <section
        aria-labelledby="config-heading"
        class="rounded-xl border border-slate-200 bg-white p-6"
    >
        <div
            class="mb-5 flex items-center justify-between gap-3 border-b border-slate-200 pb-3.5"
        >
            <h2
                id="config-heading"
                class="text-sm font-semibold tracking-wide text-slate-900 uppercase"
            >
                Crane Parameters
            </h2>
            <AppBadge
                v-if="editingDesignId !== null"
                tone="emerald"
                pill
                class="max-w-44"
                :title="`Editing: ${editingDesignTitle}`"
            >
                <span class="truncate">Editing: {{ editingDesignTitle }}</span>
            </AppBadge>
        </div>

        <div
            v-if="crossFieldError"
            role="alert"
            class="mb-5 rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-sm font-medium text-red-900"
        >
            {{ crossFieldError }}
        </div>

        <div
            v-if="requestError"
            role="alert"
            class="mb-5 rounded-lg border border-red-200 bg-red-50 px-3.5 py-2.5 text-sm font-medium text-red-900"
        >
            {{ requestError }}
        </div>

        <div
            v-if="statusMessage"
            role="status"
            aria-live="polite"
            class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-sm font-medium text-emerald-900"
        >
            {{ statusMessage }}
        </div>

        <form
            novalidate
            aria-labelledby="config-heading"
            class="space-y-4"
            @submit.prevent="emit('saveOrUpdate')"
        >
            <FormInputField
                id="crane-title"
                name="title"
                label="Design Title"
                type="text"
                :model-value="form.title"
                :maxlength="255"
                placeholder="e.g., Assembly Bay 1 Crane"
                hint="Required when saving (max 255 characters)."
                :error="fieldErrors.title?.[0]"
                @update:model-value="emit('updateField', 'title', $event)"
                @clear-error="emit('clearError', 'title')"
            />

            <FormInputField
                id="crane-capacity"
                name="capacity_tonnes"
                label="Capacity (tonnes)"
                type="number"
                :model-value="form.capacity_tonnes"
                range-label="1–15 t"
                :step="0.1"
                :min="1"
                :max="15"
                required
                :error="fieldErrors.capacity_tonnes?.[0]"
                :has-cross-error="Boolean(crossFieldError)"
                @update:model-value="
                    emit('updateField', 'capacity_tonnes', $event)
                "
                @clear-error="emit('clearError', 'capacity_tonnes')"
            />

            <FormInputField
                id="crane-span"
                name="span_meters"
                label="Span (meters)"
                type="number"
                :model-value="form.span_meters"
                range-label="6–22 m"
                :step="0.1"
                :min="6"
                :max="22"
                required
                :error="spanFieldError"
                :has-cross-error="Boolean(crossFieldError)"
                @update:model-value="emit('updateField', 'span_meters', $event)"
                @clear-error="emit('clearError', 'span_meters')"
            />

            <FormInputField
                id="crane-lift"
                name="lifting_height_meters"
                label="Lifting Height (meters)"
                type="number"
                :model-value="form.lifting_height_meters"
                range-label="3–12 m"
                :step="0.1"
                :min="3"
                :max="12"
                required
                :error="fieldErrors.lifting_height_meters?.[0]"
                @update:model-value="
                    emit('updateField', 'lifting_height_meters', $event)
                "
                @clear-error="emit('clearError', 'lifting_height_meters')"
            />

            <div class="space-y-3 pt-2">
                <div class="grid grid-cols-2 gap-3">
                    <button
                        type="button"
                        :disabled="isBusy"
                        class="rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-800 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 disabled:cursor-not-allowed disabled:opacity-50"
                        @click="emit('generatePreview')"
                    >
                        {{ isPreviewing ? 'Generating…' : 'Generate Preview' }}
                    </button>

                    <button
                        type="submit"
                        :disabled="isBusy"
                        class="rounded-lg bg-emerald-700 px-3.5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        {{
                            isSaving
                                ? 'Saving…'
                                : editingDesignId !== null
                                  ? 'Update Design'
                                  : 'Save Design'
                        }}
                    </button>
                </div>

                <button
                    type="button"
                    :disabled="isBusy"
                    class="w-full rounded-lg border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 disabled:cursor-not-allowed disabled:opacity-50"
                    @click="emit('reset')"
                >
                    New / Reset
                </button>
            </div>
        </form>
    </section>
</template>
