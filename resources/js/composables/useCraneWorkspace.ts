import { computed, onMounted, reactive, ref } from 'vue';
import type { WorkspaceSection } from '@/components/SidebarNav.vue';
import {
    ApiValidationError,
    createCraneDesign,
    deleteCraneDesign,
    fetchCraneDesign,
    fetchCraneDesigns,
    generateCraneDrawing,
    updateCraneDesign,
} from '@/lib/api';
import type {
    CraneDesignRecord,
    CraneDrawing,
    CraneFormPayload,
    EditableCraneForm,
    ValidationErrors,
} from '@/types/crane';

const DEFAULT_INPUTS: EditableCraneForm = {
    title: '',
    capacity_tonnes: 10,
    span_meters: 12,
    lifting_height_meters: 8,
};

function toNullableNumber(value: number | string): number | null {
    if (value === '') {
        return null;
    }

    const parsed = Number(value);

    return Number.isFinite(parsed) ? parsed : null;
}

export function useCraneWorkspace() {
    const activeSection = ref<WorkspaceSection>('dashboard');
    const form = reactive<EditableCraneForm>({ ...DEFAULT_INPUTS });
    const drawing = ref<CraneDrawing | null>(null);
    const savedDesigns = ref<CraneDesignRecord[]>([]);
    const editingDesignId = ref<number | null>(null);
    const editingDesignTitle = ref<string>('');

    const fieldErrors = ref<ValidationErrors>({});
    const requestError = ref<string | null>(null);
    const statusMessage = ref<string | null>(null);

    const isLoadingInitial = ref<boolean>(true);
    const isLoadingList = ref<boolean>(true);
    const isPreviewing = ref<boolean>(false);
    const isSaving = ref<boolean>(false);
    const deletingId = ref<number | null>(null);
    const openingId = ref<number | null>(null);

    const isBusy = computed(
        () =>
            isPreviewing.value ||
            isSaving.value ||
            openingId.value !== null ||
            deletingId.value !== null,
    );

    const effectiveTitleForSheet = computed(
        () =>
            form.title.trim() ||
            editingDesignTitle.value ||
            'Preliminary Parametric Preview',
    );

    function buildPayload(): CraneFormPayload {
        return {
            title: form.title,
            capacity_tonnes: toNullableNumber(form.capacity_tonnes),
            span_meters: toNullableNumber(form.span_meters),
            lifting_height_meters: toNullableNumber(form.lifting_height_meters),
        };
    }

    function navigateTo(section: WorkspaceSection): void {
        activeSection.value = section;
        requestError.value = null;
        statusMessage.value = null;
    }

    function updateFormField(
        field: keyof EditableCraneForm,
        value: string | number,
    ): void {
        if (field === 'title') {
            form.title = String(value);

            return;
        }

        form[field] = value;
    }

    function clearFieldError(field: keyof EditableCraneForm): void {
        requestError.value = null;
        statusMessage.value = null;

        const nextErrors = { ...fieldErrors.value };
        delete nextErrors[field];

        if (
            (field === 'capacity_tonnes' || field === 'span_meters') &&
            nextErrors.span_meters?.some((m) =>
                m.includes('single-girder limits'),
            )
        ) {
            delete nextErrors.span_meters;
        }

        fieldErrors.value = nextErrors;
    }

    function handleRequestFailure(error: unknown): void {
        if (error instanceof ApiValidationError) {
            fieldErrors.value = error.errors;
            requestError.value = null;

            return;
        }

        requestError.value =
            error instanceof Error
                ? error.message
                : 'An unexpected error occurred.';
    }

    function applySavedDesign(
        design: CraneDesignRecord,
        nextDrawing: CraneDrawing,
    ): void {
        drawing.value = nextDrawing;
        editingDesignId.value = design.id;
        editingDesignTitle.value = design.title;
        form.title = design.title;
        form.capacity_tonnes = design.capacity_tonnes;
        form.span_meters = design.span_meters;
        form.lifting_height_meters = design.lifting_height_meters;
    }

    async function refreshSavedDesigns(): Promise<void> {
        isLoadingList.value = true;

        try {
            savedDesigns.value = await fetchCraneDesigns();
        } catch (error) {
            requestError.value =
                error instanceof Error
                    ? error.message
                    : 'Unable to load saved designs.';
        } finally {
            isLoadingList.value = false;
        }
    }

    async function handleGeneratePreview(): Promise<void> {
        fieldErrors.value = {};
        requestError.value = null;
        statusMessage.value = null;
        isPreviewing.value = true;

        try {
            const response = await generateCraneDrawing(buildPayload());
            drawing.value = response.drawing;
            statusMessage.value = 'Preview updated.';
        } catch (error) {
            handleRequestFailure(error);
        } finally {
            isPreviewing.value = false;
        }
    }

    async function handleSaveOrUpdate(): Promise<void> {
        fieldErrors.value = {};
        requestError.value = null;
        statusMessage.value = null;
        isSaving.value = true;

        try {
            const payload = buildPayload();
            const currentId = editingDesignId.value;
            const response =
                currentId !== null
                    ? await updateCraneDesign(currentId, payload)
                    : await createCraneDesign(payload);

            applySavedDesign(response.design, response.drawing);
            await refreshSavedDesigns();
            statusMessage.value =
                currentId !== null
                    ? `Updated "${response.design.title}".`
                    : `Saved "${response.design.title}".`;
        } catch (error) {
            handleRequestFailure(error);
        } finally {
            isSaving.value = false;
        }
    }

    async function handleOpenDesign(id: number): Promise<void> {
        fieldErrors.value = {};
        requestError.value = null;
        statusMessage.value = null;
        openingId.value = id;

        try {
            const response = await fetchCraneDesign(id);
            applySavedDesign(response.design, response.drawing);
            activeSection.value = 'designer';
        } catch (error) {
            handleRequestFailure(error);
        } finally {
            openingId.value = null;
        }
    }

    async function handleDeleteDesign(design: CraneDesignRecord): Promise<void> {
        requestError.value = null;
        statusMessage.value = null;
        deletingId.value = design.id;

        try {
            await deleteCraneDesign(design.id);

            if (editingDesignId.value === design.id) {
                editingDesignId.value = null;
                editingDesignTitle.value = '';
            }

            await refreshSavedDesigns();
            statusMessage.value = `Deleted "${design.title}".`;
        } catch (error) {
            handleRequestFailure(error);
        } finally {
            deletingId.value = null;
        }
    }

    async function handleReset(): Promise<void> {
        fieldErrors.value = {};
        requestError.value = null;
        statusMessage.value = null;
        editingDesignId.value = null;
        editingDesignTitle.value = '';
        Object.assign(form, DEFAULT_INPUTS);

        await handleGeneratePreview();
        statusMessage.value = 'Reset to default crane parameters.';
    }

    async function handleStartNewDesign(): Promise<void> {
        navigateTo('designer');

        if (editingDesignId.value !== null) {
            await handleReset();
        }
    }

    onMounted(async () => {
        await Promise.all([
            generateCraneDrawing(buildPayload())
                .then((response) => {
                    drawing.value = response.drawing;
                })
                .catch((error: unknown) => {
                    handleRequestFailure(error);
                })
                .finally(() => {
                    isLoadingInitial.value = false;
                }),
            refreshSavedDesigns(),
        ]);
    });

    return {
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
    };
}
