<script setup lang="ts">
import { computed } from 'vue';
import AppBadge, { type BadgeTone } from '@/components/AppBadge.vue';
import type { ConfidenceLevel, CraneDrawing } from '@/types/crane';

interface Props {
    drawing: CraneDrawing;
}

const props = defineProps<Props>();

interface TableRow {
    key: string;
    label: string;
    valueText: string;
    isEstimate: boolean;
    confidence: ConfidenceLevel | null;
    source: string;
}

const rows = computed<TableRow[]>(() => {
    const inputRows: TableRow[] = [
        {
            key: 'input_capacity',
            label: 'Rated Capacity',
            valueText: `${props.drawing.inputs.capacity_tonnes} t`,
            isEstimate: false,
            confidence: null,
            source: 'User input parameter',
        },
        {
            key: 'input_span',
            label: 'Crane Span',
            valueText: `${props.drawing.inputs.span_meters} m (${Math.round(props.drawing.inputs.span_meters * 1000)} mm)`,
            isEstimate: false,
            confidence: null,
            source: 'User input parameter',
        },
        {
            key: 'input_lifting_height',
            label: 'Lifting Height',
            valueText: `${props.drawing.inputs.lifting_height_meters} m (${Math.round(props.drawing.inputs.lifting_height_meters * 1000)} mm)`,
            isEstimate: false,
            confidence: null,
            source: 'User input parameter',
        },
    ];

    const derivedRows: TableRow[] = Object.entries(
        props.drawing.derived_specs,
    ).map(([key, spec]) => ({
        key,
        label: spec.label,
        valueText: `${spec.value} ${spec.unit} (${Math.round(spec.value * 1000)} mm)`,
        isEstimate: spec.is_estimate,
        confidence: spec.confidence,
        source: spec.source,
    }));

    return [...inputRows, ...derivedRows];
});

function confidenceTone(level: ConfidenceLevel): BadgeTone {
    const map: Record<ConfidenceLevel, BadgeTone> = {
        high: 'emerald',
        medium: 'sky',
        low: 'amber',
    };

    return map[level];
}
</script>

<template>
    <section
        aria-labelledby="tech-table-heading"
        class="overflow-hidden rounded-xl border border-slate-200 bg-white"
    >
        <div class="border-b border-slate-200 bg-slate-50/70 px-4 py-3.5 sm:px-5">
            <h3
                id="tech-table-heading"
                class="text-xs font-semibold tracking-wide text-slate-900 uppercase"
            >
                Technical Data &amp; Geometric Assumptions
            </h3>
        </div>

        <div
            tabindex="0"
            role="region"
            aria-labelledby="tech-table-heading"
            class="overflow-x-auto"
        >
            <table class="w-full border-collapse text-left text-xs">
                <caption class="sr-only">
                    Crane input specifications, derived geometric parameters,
                    estimate indicators, confidence levels, and engineering
                    sources.
                </caption>
                <thead
                    class="bg-slate-50 text-[11px] tracking-wide text-slate-600 uppercase"
                >
                    <tr class="border-b border-slate-200">
                        <th scope="col" class="w-40 px-3 py-2.5 font-semibold sm:px-4">
                            Parameter
                        </th>
                        <th scope="col" class="w-36 px-3 py-2.5 font-semibold">
                            Value
                        </th>
                        <th scope="col" class="w-20 px-3 py-2.5 font-semibold">
                            Basis
                        </th>
                        <th scope="col" class="w-24 px-3 py-2.5 font-semibold">
                            Confidence
                        </th>
                        <th
                            scope="col"
                            class="min-w-[220px] px-3 py-2.5 font-semibold sm:px-4"
                        >
                            Source &amp; Notes
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <tr
                        v-for="row in rows"
                        :key="row.key"
                        class="hover:bg-slate-50/70"
                    >
                        <th
                            scope="row"
                            class="px-3 py-2.5 font-medium text-slate-900 sm:px-4"
                        >
                            {{ row.label }}
                        </th>
                        <td
                            class="px-3 py-2.5 font-mono whitespace-nowrap text-slate-900 tabular-nums"
                        >
                            {{ row.valueText }}
                        </td>
                        <td class="px-3 py-2.5 whitespace-nowrap">
                            <AppBadge
                                :tone="row.isEstimate ? 'amber' : 'slate'"
                            >
                                {{ row.isEstimate ? 'Estimate' : 'Input' }}
                            </AppBadge>
                        </td>
                        <td class="px-3 py-2.5 whitespace-nowrap">
                            <AppBadge
                                v-if="row.confidence"
                                :tone="confidenceTone(row.confidence)"
                                class="capitalize"
                            >
                                {{ row.confidence }}
                            </AppBadge>
                            <span v-else class="text-slate-400">—</span>
                        </td>
                        <td class="px-3 py-2.5 leading-relaxed text-slate-600 sm:px-4">
                            {{ row.source }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</template>
