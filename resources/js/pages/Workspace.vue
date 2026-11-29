<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';
import AppHeader from '@/components/AppHeader.vue';
import DashboardView from '@/components/DashboardView.vue';
import DesignerView from '@/components/DesignerView.vue';
import MyDesignsView from '@/components/MyDesignsView.vue';
import SidebarNav from '@/components/SidebarNav.vue';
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
    <div class="min-h-screen bg-white text-slate-900">
        <Head title="Crane Designer — Parametric Overhead Crane Drawing Generator" />

        <AppHeader
            :can-export="Boolean(drawing)"
            :show-export-actions="activeSection === 'designer'"
            @download-svg="designerViewRef?.exportSvg()"
            @print="handlePrint"
        />

        <div
            class="mx-auto flex max-w-[1480px] flex-col gap-8 px-6 py-8 lg:flex-row lg:items-start lg:gap-10 lg:px-8"
        >
            <SidebarNav
                :active-section="activeSection"
                :saved-count="savedDesigns.length"
                @navigate="navigateTo"
            />

            <main class="min-w-0 flex-1">
                <DashboardView
                    v-if="activeSection === 'dashboard'"
                    :designs="savedDesigns"
                    :is-loading="isLoadingList"
                    :editing-design-id="editingDesignId"
                    :opening-id="openingId"
                    :disabled="isBusy"
                    @new-design="handleStartNewDesign"
                    @open-design="handleOpenDesign"
                    @view-all-designs="navigateTo('designs')"
                />

                <MyDesignsView
                    v-else-if="activeSection === 'designs'"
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
                    @back-to-dashboard="navigateTo('dashboard')"
                    @update-field="updateFormField"
                    @clear-error="clearFieldError"
                    @generate-preview="handleGeneratePreview"
                    @save-or-update="handleSaveOrUpdate"
                    @reset="handleReset"
                />
            </main>
        </div>
    </div>
</template>
