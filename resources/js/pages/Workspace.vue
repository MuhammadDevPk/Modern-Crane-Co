<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppHeader from '@/components/AppHeader.vue';
import DashboardView from '@/components/DashboardView.vue';
import DesignerView from '@/components/DesignerView.vue';
import MyDesignsView from '@/components/MyDesignsView.vue';
import { useCraneWorkspace } from '@/composables/useCraneWorkspace';

const {
    activeSection,
    form,
    drawing,
    savedDesigns,
    editingDesignId,
    editingDesignTitle,
    fieldErrors,
    requestError,
    statusMessage,
    isLoadingInitial,
    isLoadingList,
    isPreviewing,
    isSaving,
    deletingId,
    openingId,
    isBusy,
    effectiveTitleForSheet,
    navigateTo,
    updateFormField,
    clearFieldError,
    handleGeneratePreview,
    handleSaveOrUpdate,
    handleOpenDesign,
    handleDeleteDesign,
    handleReset,
    handleStartNewDesign,
} = useCraneWorkspace();

const designerViewRef = ref<InstanceType<typeof DesignerView> | null>(null);

function handlePrint(): void {
    window.print();
}
</script>

<template>
    <div class="min-h-screen bg-slate-50/60 text-slate-900">
        <Head
            title="Crane Designer — Parametric Overhead Crane Drawing Generator"
        />

        <AppHeader
            :active-section="activeSection"
            :saved-count="savedDesigns.length"
            :can-export="Boolean(drawing)"
            :show-export-actions="activeSection === 'designer'"
            @navigate="navigateTo"
            @download-svg="designerViewRef?.exportSvg()"
            @print="handlePrint"
        />

        <main class="mx-auto max-w-[1600px] px-4 py-3 lg:px-6">
            <div v-if="activeSection === 'dashboard'" class="mx-auto max-w-4xl py-4">
                <DashboardView
                    :designs="savedDesigns"
                    :is-loading="isLoadingList"
                    :editing-design-id="editingDesignId"
                    :opening-id="openingId"
                    :disabled="isBusy"
                    @new-design="handleStartNewDesign"
                    @open-design="handleOpenDesign"
                    @view-all-designs="navigateTo('designs')"
                />
            </div>

            <div
                v-else-if="activeSection === 'designs'"
                class="mx-auto max-w-4xl py-4"
            >
                <MyDesignsView
                    :designs="savedDesigns"
                    :is-loading="isLoadingList"
                    :editing-design-id="editingDesignId"
                    :opening-id="openingId"
                    :deleting-id="deletingId"
                    :disabled="isBusy"
                    @new-design="handleStartNewDesign"
                    @open-design="handleOpenDesign"
                    @delete-design="handleDeleteDesign"
                />
            </div>

            <DesignerView
                v-else
                ref="designerViewRef"
                :form="form"
                :drawing="drawing"
                :sheet-title="effectiveTitleForSheet"
                :field-errors="fieldErrors"
                :editing-design-id="editingDesignId"
                :editing-design-title="editingDesignTitle"
                :is-loading-initial="isLoadingInitial"
                :is-previewing="isPreviewing"
                :is-saving="isSaving"
                :is-busy="isBusy"
                :request-error="requestError"
                :status-message="statusMessage"
                @update-field="updateFormField"
                @clear-error="clearFieldError"
                @generate-preview="handleGeneratePreview"
                @save-or-update="handleSaveOrUpdate"
                @reset="handleReset"
            />
        </main>
    </div>
</template>
