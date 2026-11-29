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

const hasTopBanner = computed(
    () =>
        props.editingDesignId !== null ||
        Boolean(crossFieldError.value) ||
        Boolean(props.requestError) ||
        Boolean(props.statusMessage),
);
</script>

<template>
    <section
        aria-labelledby="config-heading"
        class="rounded-xl border border-slate-200 bg-white px-4 py-3"
    >
        <h2 id="config-heading" class="sr-only">Crane Parameters</h2>

        <div
            v-if="hasTopBanner"
            class="mb-2.5 flex flex-wrap items-center gap-2 border-b border-slate-100 pb-2"
        >
            <AppBadge
                v-if="editingDesignId !== null"
                tone="emerald"
                pill
                class="max-w-64"
                :title="`Editing: ${editingDesignTitle}`"
            >
                <span class="truncate">Editing: {{ editingDesignTitle }}</span>
            </AppBadge>

            <div
                v-if="crossFieldError"
                role="alert"
                class="rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-900"
            >
                {{ crossFieldError }}
            </div>

            <div
                v-if="requestError"
                role="alert"
                class="rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-900"
            >
                {{ requestError }}
            </div>

            <div
                v-if="statusMessage"
                role="status"
                aria-live="polite"
                class="rounded-md border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-900"
            >
                {{ statusMessage }}
            </div>
        </div>

        <form
            novalidate
            aria-labelledby="config-heading"
            class="grid grid-cols-1 items-start gap-3 sm:grid-cols-2 lg:grid-cols-12"
            @submit.prevent="emit('saveOrUpdate')"
        >
            <div class="sm:col-span-2 lg:col-span-3">
                <FormInputField
                    id="crane-title"
                    name="title"
                    label="Design Title"
                    type="text"
                    compact
                    :model-value="form.title"
                    :maxlength="255"
                    placeholder="e.g., Assembly Bay 1 Crane"
                    :error="fieldErrors.title?.[0]"
                    @update:model-value="emit('updateField', 'title', $event)"
                    @clear-error="emit('clearError', 'title')"
                />
            </div>

            <div class="lg:col-span-2">
                <FormInputField
                    id="crane-capacity"
                    name="capacity_tonnes"
                    label="Capacity (t)"
                    type="number"
                    compact
                    :model-value="form.capacity_tonnes"
                    range-label="1–15"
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
            </div>

            <div class="lg:col-span-2">
                <FormInputField
                    id="crane-span"
                    name="span_meters"
                    label="Span (m)"
                    type="number"
                    compact
                    :model-value="form.span_meters"
                    range-label="6–22"
                    :step="0.1"
                    :min="6"
                    :max="22"
                    required
                    :error="spanFieldError"
                    :has-cross-error="Boolean(crossFieldError)"
                    @update:model-value="
                        emit('updateField', 'span_meters', $event)
                    "
                    @clear-error="emit('clearError', 'span_meters')"
                />
            </div>

            <div class="lg:col-span-2">
                <FormInputField
                    id="crane-lift"
                    name="lifting_height_meters"
                    label="Lift Height (m)"
                    type="number"
                    compact
                    :model-value="form.lifting_height_meters"
                    range-label="3–12"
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
            </div>

            <div
                class="flex flex-wrap items-center gap-2 sm:col-span-2 lg:col-span-3 lg:justify-end lg:pt-5"
            >
                <button
                    type="button"
                    :disabled="isBusy"
                    class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold whitespace-nowrap text-slate-800 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 disabled:cursor-not-allowed disabled:opacity-50"
                    @click="emit('generatePreview')"
                >
                    {{ isPreviewing ? 'Generating…' : 'Generate Preview' }}
                </button>

                <button
                    type="submit"
                    :disabled="isBusy"
                    class="rounded-lg bg-emerald-700 px-3 py-1.5 text-xs font-semibold whitespace-nowrap text-white hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    {{
                        isSaving
                            ? 'Saving…'
                            : editingDesignId !== null
                              ? 'Update Design'
                              : 'Save Design'
                    }}
                </button>

                <button
                    type="button"
                    :disabled="isBusy"
                    class="rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs font-medium whitespace-nowrap text-slate-700 hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-700 disabled:cursor-not-allowed disabled:opacity-50"
                    @click="emit('reset')"
                >
                    Reset
                </button>
            </div>
        </form>
    </section>
</template>
