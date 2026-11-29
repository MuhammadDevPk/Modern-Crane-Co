import {
    destroy,
    generate,
    index,
    show,
    store,
    update,
} from '@/actions/App/Http/Controllers/Api/CraneDesignController';
import type {
    CraneDesignRecord,
    CraneFormPayload,
    DesignsIndexResponse,
    GenerateDrawingResponse,
    SaveDesignResponse,
    ValidationErrors,
} from '@/types/crane';

export class ApiValidationError extends Error {
    public readonly errors: ValidationErrors;

    public constructor(message: string, errors: ValidationErrors) {
        super(message);
        this.name = 'ApiValidationError';
        this.errors = errors;
    }
}

interface ValidationErrorBody {
    message?: string;
    errors?: ValidationErrors;
}

async function requestJson<T>(
    url: string,
    options: RequestInit = {},
): Promise<T> {
    const headers = new Headers(options.headers);
    headers.set('Accept', 'application/json');
    headers.set('Content-Type', 'application/json');
    headers.set('X-Requested-With', 'XMLHttpRequest');

    const response = await fetch(url, {
        ...options,
        headers,
    });

    if (response.status === 204) {
        return undefined as T;
    }

    const data = (await response.json().catch(() => ({}))) as T &
        ValidationErrorBody;

    if (response.status === 422) {
        throw new ApiValidationError(
            data.message ?? 'The given data was invalid.',
            data.errors ?? {},
        );
    }

    if (!response.ok) {
        throw new Error(
            data.message ?? `Request failed with status ${response.status}`,
        );
    }

    return data;
}

export function generateCraneDrawing(
    payload: CraneFormPayload,
): Promise<GenerateDrawingResponse> {
    return requestJson<GenerateDrawingResponse>(generate.url(), {
        method: 'POST',
        body: JSON.stringify(payload),
    });
}

export async function fetchCraneDesigns(): Promise<CraneDesignRecord[]> {
    const response = await requestJson<DesignsIndexResponse>(index.url(), {
        method: 'GET',
    });

    return response.designs;
}

export function createCraneDesign(
    payload: CraneFormPayload,
): Promise<SaveDesignResponse> {
    return requestJson<SaveDesignResponse>(store.url(), {
        method: 'POST',
        body: JSON.stringify(payload),
    });
}

export function fetchCraneDesign(id: number): Promise<SaveDesignResponse> {
    return requestJson<SaveDesignResponse>(show.url(id), {
        method: 'GET',
    });
}

export function updateCraneDesign(
    id: number,
    payload: CraneFormPayload,
): Promise<SaveDesignResponse> {
    return requestJson<SaveDesignResponse>(update.url(id), {
        method: 'PUT',
        body: JSON.stringify(payload),
    });
}

export function deleteCraneDesign(id: number): Promise<void> {
    return requestJson<void>(destroy.url(id), {
        method: 'DELETE',
    });
}
