<?php

declare(strict_types=1);

use App\Services\CraneDrawingService;

test('generates inputs and all derived specs with source, is_estimate, and confidence metadata', function (): void {
    $service = new CraneDrawingService;
    $result = $service->generate(5.0, 14.0, 6.0);

    expect($result['inputs'])->toBe([
        'capacity_tonnes' => 5.0,
        'span_meters' => 14.0,
        'lifting_height_meters' => 6.0,
    ]);

    $specs = $result['derived_specs'];

    expect(array_keys($specs))->toBe([
        'side_clearance_m',
        'roof_clearance_m',
        'hook_clearance_m',
        'wheelbase_m',
        'girder_depth_m',
        'total_column_height_m',
        'bay_width_m',
    ]);

    expect($specs['side_clearance_m'])->toMatchArray([
        'value' => 0.235,
        'unit' => 'm',
        'is_estimate' => true,
        'confidence' => 'medium',
        'source' => 'Assumed fixed from sample drawing (Min.235); real clearance varies by building',
    ]);

    expect($specs['roof_clearance_m'])->toMatchArray([
        'value' => 0.20,
        'unit' => 'm',
        'is_estimate' => true,
        'confidence' => 'medium',
        'source' => 'Assumed fixed from sample drawing (200 mm); real clearance varies by building',
    ]);

    expect($specs['hook_clearance_m'])->toMatchArray([
        'value' => 0.62,
        'unit' => 'm',
        'is_estimate' => true,
        'confidence' => 'low',
        'source' => 'Assumed fixed from sample drawing (620 mm); real headroom varies by hoist model',
    ]);

    // 14 / 7 = 2.0, 14 / 16 = 0.875 -> 0.88
    expect($specs['wheelbase_m'])->toMatchArray([
        'value' => 2.0,
        'unit' => 'm',
        'is_estimate' => true,
        'confidence' => 'high',
        'source' => 'CMAA Spec 74 sets max 8:1 span-to-wheelbase ratio for single-girder cranes; using 7:1 for margin',
    ]);

    expect($specs['girder_depth_m'])->toMatchArray([
        'value' => 0.88,
        'unit' => 'm',
        'is_estimate' => true,
        'confidence' => 'low',
        'source' => 'Schematic drawing proportion only (Span/16); NOT a structural load calculation',
    ]);

    // 6.0 + 0.62 + 0.88 + 0.20 = 7.70
    expect($specs['total_column_height_m'])->toMatchArray([
        'value' => 7.70,
        'unit' => 'm',
        'is_estimate' => true,
        'confidence' => 'medium',
        'source' => 'Geometric vertical sum: lift height + assumed hook/roof clearances + schematic girder depth',
    ]);

    // 14.0 + (2 * 0.235) = 14.47
    expect($specs['bay_width_m'])->toMatchArray([
        'value' => 14.47,
        'unit' => 'm',
        'is_estimate' => true,
        'confidence' => 'medium',
        'source' => 'Geometric horizontal sum: span + 2x assumed side clearances',
    ]);

    foreach ($specs as $spec) {
        expect($spec['label'])->toBeString()->not->toBeEmpty();
    }
});

test('clamps wheelbase and girder depth to minimums on short spans and scales on long spans', function (): void {
    $service = new CraneDrawingService;

    $minSpan = $service->generate(1.0, 6.0, 3.0);
    expect($minSpan['derived_specs']['wheelbase_m']['value'])->toBe(1.5)
        ->and($minSpan['derived_specs']['girder_depth_m']['value'])->toBe(0.45)
        ->and($minSpan['derived_specs']['total_column_height_m']['value'])->toBe(4.27)
        ->and($minSpan['derived_specs']['bay_width_m']['value'])->toBe(6.47);

    $maxSpan = $service->generate(10.0, 22.0, 12.0);
    expect($maxSpan['derived_specs']['wheelbase_m']['value'])->toBe(3.14)
        ->and($maxSpan['derived_specs']['girder_depth_m']['value'])->toBe(1.38)
        ->and($maxSpan['derived_specs']['total_column_height_m']['value'])->toBe(14.2)
        ->and($maxSpan['derived_specs']['bay_width_m']['value'])->toBe(22.47);
});

test('places trolley, hoist, and hook underneath the main girder in exact vertical order across all extremes', function (
    float $capacity,
    float $span,
    float $lift,
): void {
    $service = new CraneDrawingService;
    $result = $service->generate($capacity, $span, $lift);

    $front = $result['views']['front_elevation'];
    $girderBottomY = round($front['girder']['y'] + $front['girder']['height'], 2);

    expect($front['trolley']['y'])->toBeGreaterThanOrEqual($girderBottomY)
        ->and($front['hoist']['y'])->toBeGreaterThan($front['trolley']['y'])
        ->and($front['wire_rope']['y1'])->toBeGreaterThanOrEqual(round($front['hoist']['y'] + $front['hoist']['height'], 2))
        ->and($front['wire_rope']['y2'])->toBeGreaterThan($front['wire_rope']['y1'])
        ->and($front['hook']['top_y'])->toBe($front['wire_rope']['y2'])
        ->and($front['hook']['tip_y'])->toBeGreaterThan($front['hook']['top_y'])
        ->and($front['floor_y'])->toBeGreaterThan($front['hook']['tip_y']);

    $side = $result['views']['side_elevation'];
    $sideGirderBottomY = round($side['girder']['y'] + $side['girder']['height'], 2);

    expect($side['trolley']['y'])->toBeGreaterThanOrEqual($sideGirderBottomY)
        ->and($side['hoist']['y'])->toBeGreaterThan($side['trolley']['y'])
        ->and($side['wire_rope']['y1'])->toBeGreaterThanOrEqual(round($side['hoist']['y'] + $side['hoist']['height'], 2))
        ->and($side['wire_rope']['y2'])->toBeGreaterThan($side['wire_rope']['y1'])
        ->and($side['hook']['tip_y'])->toBeGreaterThan($side['hook']['top_y']);
})->with([
    'minimum crane' => [1.0, 6.0, 3.0],
    'long low-lift crane' => [1.0, 22.0, 3.0],
    'tall short-span crane' => [15.0, 6.0, 12.0],
    'maximum span crane' => [10.0, 22.0, 12.0],
    'maximum capacity crane' => [15.0, 18.0, 12.0],
]);

test('keeps all three orthographic view geometries and dimension labels strictly within viewBox bounds without overlaps', function (
    float $capacity,
    float $span,
    float $lift,
): void {
    $service = new CraneDrawingService;
    $result = $service->generate($capacity, $span, $lift);

    foreach ($result['views'] as $view) {
        $w = (float) $view['viewBox']['width'];
        $h = (float) $view['viewBox']['height'];

        expect($w)->toBeGreaterThan(0.0)
            ->and($h)->toBeGreaterThan(0.0)
            ->and($view['scale_px_per_m'])->toBeGreaterThan(0.0);

        foreach ($view['dimensions'] as $dim) {
            expect($dim['x1'])->toBeGreaterThanOrEqual(20.0)->toBeLessThanOrEqual($w - 20.0)
                ->and($dim['x2'])->toBeGreaterThanOrEqual(20.0)->toBeLessThanOrEqual($w - 20.0)
                ->and($dim['y1'])->toBeGreaterThanOrEqual(20.0)->toBeLessThanOrEqual($h - 20.0)
                ->and($dim['y2'])->toBeGreaterThanOrEqual(20.0)->toBeLessThanOrEqual($h - 20.0)
                ->and($dim['text_x'])->toBeGreaterThanOrEqual(20.0)->toBeLessThanOrEqual($w - 20.0)
                ->and($dim['text_y'])->toBeGreaterThanOrEqual(20.0)->toBeLessThanOrEqual($h - 20.0)
                ->and($dim['label'])->toContain('mm');
        }
    }

    $front = $result['views']['front_elevation'];
    expect($front['left_column']['x'])->toBeGreaterThan(0.0)
        ->and($front['left_column']['y'])->toBeGreaterThan(0.0)
        ->and($front['right_column']['x'] + $front['right_column']['width'])->toBeLessThan((float) $front['viewBox']['width'])
        ->and($front['left_corbel']['width'])->toBeGreaterThan(0.0)
        ->and($front['right_corbel']['width'])->toBeGreaterThan(0.0)
        ->and($front['floor_y'])->toBeLessThan((float) $front['viewBox']['height']);

    $frontDims = array_column($front['dimensions'], null, 'key');
    expect($frontDims['lifting_height']['x1'])->toBeGreaterThan($frontDims['girder_depth']['x1'] + 30.0)
        ->and($frontDims['side_clearance']['text_x'])->toBeGreaterThan($front['left_rail_x']);

    $side = $result['views']['side_elevation'];
    $sideDims = array_column($side['dimensions'], null, 'key');
    expect($side['end_carriage']['x'])->toBeGreaterThan(0.0)
        ->and($side['end_carriage']['x'] + $side['end_carriage']['width'])->toBeLessThan((float) $side['viewBox']['width'])
        ->and($side['girder']['y'])->toBeGreaterThan(0.0)
        ->and($sideDims['wheelbase']['y1'])->toBeGreaterThan($side['hook']['tip_y'])
        ->and($side['wheels'])->toHaveCount(2);

    $top = $result['views']['top_plan'];
    expect($top['left_carriage']['x'])->toBeGreaterThan(0.0)
        ->and($top['right_carriage']['x'] + $top['right_carriage']['width'])->toBeLessThan((float) $top['viewBox']['width'])
        ->and($top['wheels'])->toHaveCount(4);
})->with([
    'minimum crane' => [1.0, 6.0, 3.0],
    'long low-lift crane' => [1.0, 22.0, 3.0],
    'tall short-span crane' => [15.0, 6.0, 12.0],
    'maximum span crane' => [10.0, 22.0, 12.0],
    'maximum capacity crane' => [15.0, 18.0, 12.0],
]);

test('includes required millimeter dimension labels in each view', function (): void {
    $service = new CraneDrawingService;
    $result = $service->generate(5.0, 12.0, 6.0);

    $frontKeys = array_column($result['views']['front_elevation']['dimensions'], 'key');
    expect($frontKeys)->toBe([
        'span',
        'lifting_height',
        'girder_depth',
        'side_clearance',
        'total_column_height',
    ]);

    $sideKeys = array_column($result['views']['side_elevation']['dimensions'], 'key');
    expect($sideKeys)->toBe(['wheelbase']);

    $topKeys = array_column($result['views']['top_plan']['dimensions'], 'key');
    expect($topKeys)->toBe(['span', 'wheelbase']);
});

test('scales rendered geometry proportionally when span or lifting height changes', function (): void {
    $service = new CraneDrawingService;

    $small = $service->generate(5.0, 6.0, 3.0);
    $large = $service->generate(5.0, 20.0, 10.0);

    expect($small['views']['front_elevation']['scale_px_per_m'])
        ->not->toBe($large['views']['front_elevation']['scale_px_per_m'])
        ->and($small['views']['top_plan']['girder']['width'])
        ->not->toBe($large['views']['top_plan']['girder']['width']);
});
