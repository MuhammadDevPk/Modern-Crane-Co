<?php

declare(strict_types=1);

use App\Http\Requests\GenerateDrawingRequest;
use App\Http\Requests\SaveCraneDesignRequest;
use Illuminate\Support\Facades\Route;

beforeEach(function (): void {
    Route::post('/_test/generate-drawing', fn (GenerateDrawingRequest $request) => response()->json($request->validated()));
    Route::post('/_test/save-crane-design', fn (SaveCraneDesignRequest $request) => response()->json($request->validated()));
});

test('generate drawing request allows valid dimensions without title', function (): void {
    $this->postJson('/_test/generate-drawing', [
        'capacity_tonnes' => 5,
        'span_meters' => 14,
        'lifting_height_meters' => 6,
    ])->assertOk()
        ->assertJson([
            'capacity_tonnes' => 5,
            'span_meters' => 14,
            'lifting_height_meters' => 6,
        ]);
});

test('generate drawing request allows nullable and string title', function (): void {
    $this->postJson('/_test/generate-drawing', [
        'title' => null,
        'capacity_tonnes' => 1,
        'span_meters' => 6,
        'lifting_height_meters' => 3,
    ])->assertOk();

    $this->postJson('/_test/generate-drawing', [
        'title' => 'Preview Crane',
        'capacity_tonnes' => 15,
        'span_meters' => 18,
        'lifting_height_meters' => 12,
    ])->assertOk();
});

test('save crane design request requires title', function (): void {
    $this->postJson('/_test/save-crane-design', [
        'capacity_tonnes' => 10,
        'span_meters' => 22,
        'lifting_height_meters' => 12,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['title']);

    $this->postJson('/_test/save-crane-design', [
        'title' => 'Saved 10t Crane',
        'capacity_tonnes' => 10,
        'span_meters' => 22,
        'lifting_height_meters' => 12,
    ])->assertOk();
});

test('title must not exceed 255 characters on both requests', function (): void {
    $tooLongTitle = str_repeat('a', 256);

    $this->postJson('/_test/generate-drawing', [
        'title' => $tooLongTitle,
        'capacity_tonnes' => 5,
        'span_meters' => 12,
        'lifting_height_meters' => 6,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['title']);

    $this->postJson('/_test/save-crane-design', [
        'title' => $tooLongTitle,
        'capacity_tonnes' => 5,
        'span_meters' => 12,
        'lifting_height_meters' => 6,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['title']);
});

test('dimension range limits are enforced', function (array $payload, string $invalidField): void {
    $this->postJson('/_test/generate-drawing', $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors([$invalidField]);

    $this->postJson('/_test/save-crane-design', ['title' => 'Test Crane', ...$payload])
        ->assertUnprocessable()
        ->assertJsonValidationErrors([$invalidField]);
})->with([
    'capacity below min' => [['capacity_tonnes' => 0.99, 'span_meters' => 12, 'lifting_height_meters' => 6], 'capacity_tonnes'],
    'capacity above max' => [['capacity_tonnes' => 15.01, 'span_meters' => 12, 'lifting_height_meters' => 6], 'capacity_tonnes'],
    'capacity non-numeric' => [['capacity_tonnes' => 'heavy', 'span_meters' => 12, 'lifting_height_meters' => 6], 'capacity_tonnes'],
    'span below min' => [['capacity_tonnes' => 5, 'span_meters' => 5.99, 'lifting_height_meters' => 6], 'span_meters'],
    'span above max' => [['capacity_tonnes' => 5, 'span_meters' => 22.01, 'lifting_height_meters' => 6], 'span_meters'],
    'span non-numeric' => [['capacity_tonnes' => 5, 'span_meters' => 'wide', 'lifting_height_meters' => 6], 'span_meters'],
    'lifting height below min' => [['capacity_tonnes' => 5, 'span_meters' => 12, 'lifting_height_meters' => 2.99], 'lifting_height_meters'],
    'lifting height above max' => [['capacity_tonnes' => 5, 'span_meters' => 12, 'lifting_height_meters' => 12.01], 'lifting_height_meters'],
    'lifting height non-numeric' => [['capacity_tonnes' => 5, 'span_meters' => 12, 'lifting_height_meters' => 'tall'], 'lifting_height_meters'],
]);

test('cross-field validation rejects capacity over 10t with span over 18m', function (): void {
    $expectedMessage = 'Loads above 10 tonnes across spans over 18 m exceed typical single-girder limits. Please reduce span/capacity.';

    $this->postJson('/_test/generate-drawing', [
        'capacity_tonnes' => 10.01,
        'span_meters' => 18.01,
        'lifting_height_meters' => 6,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['span_meters'])
        ->assertJsonPath('errors.span_meters.0', $expectedMessage);

    $this->postJson('/_test/save-crane-design', [
        'title' => 'Oversized Crane',
        'capacity_tonnes' => 12,
        'span_meters' => 20,
        'lifting_height_meters' => 8,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['span_meters'])
        ->assertJsonPath('errors.span_meters.0', $expectedMessage);
});

test('cross-field validation allows boundary combinations at 10t or 18m', function (float $capacity, float $span): void {
    $this->postJson('/_test/generate-drawing', [
        'capacity_tonnes' => $capacity,
        'span_meters' => $span,
        'lifting_height_meters' => 6,
    ])->assertOk();
})->with([
    '10t at 18m' => [10.0, 18.0],
    '10t at 22m' => [10.0, 22.0],
    '15t at 18m' => [15.0, 18.0],
]);

test('cross-field validation does not duplicate errors when fields already fail range rules', function (): void {
    $response = $this->postJson('/_test/generate-drawing', [
        'capacity_tonnes' => 20,
        'span_meters' => 25,
        'lifting_height_meters' => 6,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['capacity_tonnes', 'span_meters']);

    $spanErrors = $response->json('errors.span_meters');
    expect($spanErrors)->toHaveCount(1)
        ->and($spanErrors[0])->not->toContain('exceed typical single-girder limits');
});

test('non-scalar array inputs are rejected safely without server errors', function (): void {
    $this->postJson('/_test/save-crane-design', [
        'title' => '   ',
        'capacity_tonnes' => ['invalid'],
        'span_meters' => ['invalid'],
        'lifting_height_meters' => ['invalid'],
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['title', 'capacity_tonnes', 'span_meters', 'lifting_height_meters']);
});
