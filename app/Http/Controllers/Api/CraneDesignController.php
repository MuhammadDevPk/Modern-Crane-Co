<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\GenerateDrawingRequest;
use App\Http\Requests\SaveCraneDesignRequest;
use App\Models\CraneDesign;
use App\Services\CraneDrawingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class CraneDesignController extends Controller
{
    public function __construct(
        private readonly CraneDrawingService $drawingService,
    ) {}

    public function generate(GenerateDrawingRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $drawing = $this->drawingService->generate(
            (float) $validated['capacity_tonnes'],
            (float) $validated['span_meters'],
            (float) $validated['lifting_height_meters'],
        );

        return response()->json([
            'drawing' => $drawing,
        ]);
    }

    public function index(): JsonResponse
    {
        $designs = CraneDesign::query()
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'designs' => $designs,
        ]);
    }

    public function store(SaveCraneDesignRequest $request): JsonResponse
    {
        $design = CraneDesign::create($request->validated());

        return response()->json([
            'design' => $design,
            'drawing' => $this->drawingFor($design),
        ], SymfonyResponse::HTTP_CREATED);
    }

    public function show(CraneDesign $craneDesign): JsonResponse
    {
        return response()->json([
            'design' => $craneDesign,
            'drawing' => $this->drawingFor($craneDesign),
        ]);
    }

    public function update(SaveCraneDesignRequest $request, CraneDesign $craneDesign): JsonResponse
    {
        $craneDesign->update($request->validated());

        return response()->json([
            'design' => $craneDesign,
            'drawing' => $this->drawingFor($craneDesign),
        ]);
    }

    public function destroy(CraneDesign $craneDesign): Response
    {
        $craneDesign->delete();

        return response()->noContent();
    }

    /**
     * @return array<string, mixed>
     */
    private function drawingFor(CraneDesign $craneDesign): array
    {
        return $this->drawingService->generate(
            $craneDesign->capacity_tonnes,
            $craneDesign->span_meters,
            $craneDesign->lifting_height_meters,
        );
    }
}
