<?php

declare(strict_types=1);

use App\Models\CraneDesign;
use Illuminate\Support\Facades\Schema;

test('crane_designs table has expected columns', function (): void {
    expect(Schema::hasTable('crane_designs'))->toBeTrue()
        ->and(Schema::hasColumns('crane_designs', [
            'id',
            'title',
            'capacity_tonnes',
            'span_meters',
            'lifting_height_meters',
            'created_at',
            'updated_at',
        ]))->toBeTrue();
});

test('crane design persists and casts numeric dimensions to float', function (): void {
    $design = CraneDesign::create([
        'title' => 'Bay A 5t Overhead Crane',
        'capacity_tonnes' => '5.50',
        'span_meters' => '14.25',
        'lifting_height_meters' => '8.00',
    ]);

    $fresh = CraneDesign::query()->findOrFail($design->id);

    expect($fresh->title)->toBe('Bay A 5t Overhead Crane')
        ->and($fresh->capacity_tonnes)->toBeFloat()->toBe(5.5)
        ->and($fresh->span_meters)->toBeFloat()->toBe(14.25)
        ->and($fresh->lifting_height_meters)->toBeFloat()->toBe(8.0)
        ->and($fresh->created_at)->not->toBeNull()
        ->and($fresh->updated_at)->not->toBeNull();
});
