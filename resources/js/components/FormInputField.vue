<script setup lang="ts">
import { computed } from 'vue';

interface Props {
    id: string;
    name: string;
    label: string;
    modelValue: string | number;
    type?: 'text' | 'number';
    hint?: string;
    rangeLabel?: string;
    placeholder?: string;
    error?: string;
    hasCrossError?: boolean;
    required?: boolean;
    maxlength?: number;
    min?: number;
    max?: number;
    step?: number;
    compact?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    type: 'text',
    hint: undefined,
    rangeLabel: undefined,
    placeholder: undefined,
    error: undefined,
    hasCrossError: false,
    required: false,
    maxlength: undefined,
    min: undefined,
    max: undefined,
    step: undefined,
    compact: false,
});

const emit = defineEmits<{
    'update:modelValue': [value: string | number];
    clearError: [];
}>();

const isInvalid = computed(() => Boolean(props.error) || props.hasCrossError);

const describedBy = computed(() => {
    if (props.error) {
        return `${props.id}-error`;
    }
    if (props.hint || props.rangeLabel) {
        return `${props.id}-hint`;
    }

    return undefined;
});

function handleInput(event: Event): void {
    const target = event.target as HTMLInputElement;
    const nextValue =
        props.type === 'number'
            ? target.value === ''
                ? ''
                : Number(target.value)
            : target.value;

    emit('update:modelValue', nextValue);
    emit('clearError');
}
</script>

<template>
    <div class="flex flex-col" :class="compact ? 'gap-1' : 'gap-1.5'">
        <div class="flex items-baseline justify-between gap-2">
            <label
                :for="id"
                class="font-medium text-slate-800"
                :class="compact ? 'text-xs leading-4' : 'text-sm'"
            >
                {{ label }}
            </label>
            <span
                v-if="rangeLabel"
                :id="`${id}-hint`"
                class="font-mono text-[11px] text-slate-500"
            >
                {{ rangeLabel }}
            </span>
        </div>

        <input
            :id="id"
            :name="name"
            :type="type"
            :value="modelValue"
            :inputmode="type === 'number' ? 'decimal' : undefined"
            :step="step"
            :min="min"
            :max="max"
            :maxlength="maxlength"
            :required="required"
            :placeholder="placeholder"
            :aria-invalid="isInvalid ? 'true' : undefined"
            :aria-describedby="describedBy"
            class="w-full rounded-lg border bg-white text-slate-900 placeholder:text-slate-400 focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-emerald-700"
            :class="[
                compact ? 'px-2.5 py-1.5 text-xs' : 'px-3.5 py-2.5 text-sm',
                type === 'number' ? 'font-mono tabular-nums' : '',
                isInvalid
                    ? 'border-red-500 ring-1 ring-red-200'
                    : 'border-slate-300',
            ]"
            @input="handleInput"
        />

        <span
            v-if="hint && !rangeLabel && !error && !compact"
            :id="`${id}-hint`"
            class="text-xs text-slate-500"
        >
            {{ hint }}
        </span>

        <p
            v-if="error"
            :id="`${id}-error`"
            class="text-[11px] leading-tight font-medium text-red-700"
        >
            {{ error }}
        </p>
    </div>
</template>
