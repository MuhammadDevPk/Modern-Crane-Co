<?php

declare(strict_types=1);

use App\Models\CraneDesign;

test('post /api/drawings/generate returns drawing json without saving to database', function (): void {
    $response = $this->postJson('/api/drawings/generate', [
        'capacity_tonnes' => 5,
        'span_meters' => 14,
        'lifting_height_meters' => 6,
    ]);

    $response->assertOk()
        ->assertJsonStructure([
            'drawing' => [
                'inputs' => ['capacity_tonnes', 'span_meters', 'lifting_height_meters'],
                'derived_specs' => [
                    'side_clearance_m',
                    'roof_clearance_m',
                    'hook_clearance_m',
                    'wheelbase_m',
                    'girder_depth_m',
                    'total_column_height_m',
                    'bay_width_m',
                ],
                'views' => ['front_elevation', 'side_elevation', 'top_plan'],
            ],
        ])
        ->assertJsonPath('drawing.inputs.capacity_tonnes', 5)
        ->assertJsonPath('drawing.inputs.span_meters', 14)
        ->assertJsonPath('drawing.inputs.lifting_height_meters', 6);

    $this->assertDatabaseCount('crane_designs', 0);
});

test('post /api/drawings/generate returns 422 on out-of-range and cross-field violations', function (): void {
    $this->postJson('/api/drawings/generate', [
        'capacity_tonnes' => 0.5,
        'span_meters' => 14,
        'lifting_height_meters' => 6,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['capacity_tonnes']);

    $this->postJson('/api/drawings/generate', [
        'capacity_tonnes' => 12,
        'span_meters' => 20,
        'lifting_height_meters' => 6,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['span_meters'])
        ->assertJsonPath(
            'errors.span_meters.0',
            'Loads above 10 tonnes across spans over 18 m exceed typical single-girder limits. Please reduce span/capacity.',
        );
});

test('full crud lifecycle persists and returns designs with drawings', function (): void {
    // 1. Create (POST /api/designs)
    $createResponse = $this->postJson('/api/designs', [
        'title' => 'Assembly Bay 1 Crane',
        'capacity_tonnes' => 5.0,
        'span_meters' => 14.0,
        'lifting_height_meters' => 6.0,
    ]);

    $createResponse->assertCreated()
        ->assertJsonStructure([
            'design' => ['id', 'title', 'capacity_tonnes', 'span_meters', 'lifting_height_meters', 'created_at', 'updated_at'],
            'drawing' => ['inputs', 'derived_specs', 'views'],
        ])
        ->assertJsonPath('design.title', 'Assembly Bay 1 Crane')
        ->assertJsonPath('drawing.derived_specs.wheelbase_m.value', 2);

    $designId = $createResponse->json('design.id');

    $this->assertDatabaseHas('crane_designs', [
        'id' => $designId,
        'title' => 'Assembly Bay 1 Crane',
    ]);

    // Create a second design so we can verify updated_at desc ordering
    $second = CraneDesign::create([
        'title' => 'Warehouse Bay 2 Crane',
        'capacity_tonnes' => 10.0,
        'span_meters' => 18.0,
        'lifting_height_meters' => 8.0,
    ]);

    // Bump timestamps explicitly so ordering is deterministic
    $first = CraneDesign::query()->findOrFail($designId);
    $first->forceFill(['updated_at' => now()->subMinutes(10)])->saveQuietly();
    $second->forceFill(['updated_at' => now()->subMinutes(5)])->saveQuietly();

    // 2. List (GET /api/designs) ordered by updated_at desc
    $this->getJson('/api/designs')
        ->assertOk()
        ->assertJsonCount(2, 'designs')
        ->assertJsonPath('designs.0.id', $second->id)
        ->assertJsonPath('designs.1.id', $designId);

    // 3. Show (GET /api/designs/{id})
    $this->getJson("/api/designs/{$designId}")
        ->assertOk()
        ->assertJsonPath('design.id', $designId)
        ->assertJsonPath('design.title', 'Assembly Bay 1 Crane')
        ->assertJsonPath('drawing.inputs.span_meters', 14);

    // 4. Update (PUT /api/designs/{id})
    $updateResponse = $this->putJson("/api/designs/{$designId}", [
        'title' => 'Assembly Bay 1 Crane (Upgraded)',
        'capacity_tonnes' => 8.0,
        'span_meters' => 16.0,
        'lifting_height_meters' => 7.5,
    ]);

    $updateResponse->assertOk()
        ->assertJsonPath('design.id', $designId)
        ->assertJsonPath('design.title', 'Assembly Bay 1 Crane (Upgraded)')
        ->assertJsonPath('design.capacity_tonnes', 8)
        ->assertJsonPath('drawing.inputs.span_meters', 16)
        ->assertJsonPath('drawing.derived_specs.girder_depth_m.value', 1);

    $this->assertDatabaseHas('crane_designs', [
        'id' => $designId,
        'title' => 'Assembly Bay 1 Crane (Upgraded)',
    ]);

    // After updating $designId, it should now be first in updated_at desc order
    $this->getJson('/api/designs')
        ->assertOk()
        ->assertJsonPath('designs.0.id', $designId)
        ->assertJsonPath('designs.1.id', $second->id);

    // 5. Delete (DELETE /api/designs/{id})
    $this->deleteJson("/api/designs/{$designId}")
        ->assertNoContent();

    $this->assertDatabaseMissing('crane_designs', ['id' => $designId]);
});

test('post and put /api/designs reject invalid payloads with 422', function (): void {
    $this->postJson('/api/designs', [
        'capacity_tonnes' => 5,
        'span_meters' => 12,
        'lifting_height_meters' => 6,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['title']);

    $design = CraneDesign::create([
        'title' => 'Valid Crane',
        'capacity_tonnes' => 5.0,
        'span_meters' => 12.0,
        'lifting_height_meters' => 6.0,
    ]);

    $this->putJson("/api/designs/{$design->id}", [
        'title' => 'Too Heavy For Span',
        'capacity_tonnes' => 12,
        'span_meters' => 20,
        'lifting_height_meters' => 6,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['span_meters']);

    expect($design->fresh()?->title)->toBe('Valid Crane');
});

test('returns 404 json for non-existent design ids', function (): void {
    $this->get('/api/designs/99999')
        ->assertNotFound()
        ->assertHeader('Content-Type', 'application/json');

    $this->putJson('/api/designs/99999', [
        'title' => 'Missing Crane',
        'capacity_tonnes' => 5,
        'span_meters' => 12,
        'lifting_height_meters' => 6,
    ])->assertNotFound();

    $this->deleteJson('/api/designs/99999')
        ->assertNotFound();
});
