<script setup lang="ts">
interface Props {
    headingId: string;
    title: string;
    subtitle: string;
}

defineProps<Props>();
</script>

<template>
    <section
        :aria-labelledby="headingId"
        class="overflow-hidden rounded-xl border border-slate-200 bg-white"
    >
        <div
            class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 bg-slate-50/70 px-4 py-2"
        >
            <h3
                :id="headingId"
                class="text-[11px] font-semibold tracking-wide text-slate-900 uppercase"
            >
                {{ title }}
            </h3>
            <span class="font-mono text-[11px] text-slate-500">
                {{ subtitle }}
            </span>
        </div>

        <div class="p-2.5 sm:p-3">
            <slot />
        </div>
    </section>
</template>
