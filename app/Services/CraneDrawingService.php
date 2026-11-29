<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Pure parametric engineering & 3-view SVG geometry service for single-girder EOT cranes.
 *
 * @phpstan-type DerivedSpec array{
 *     value: float,
 *     unit: string,
 *     label: string,
 *     source: string,
 *     is_estimate: bool,
 *     confidence: string
 * }
 * @phpstan-type RectBox array{x: float, y: float, width: float, height: float}
 * @phpstan-type LineSegment array{x1: float, y1: float, x2: float, y2: float}
 * @phpstan-type CirclePoint array{cx: float, cy: float, r: float}
 * @phpstan-type DimensionLine array{
 *     key: string,
 *     orientation: 'horizontal'|'vertical',
 *     x1: float,
 *     y1: float,
 *     x2: float,
 *     y2: float,
 *     label: string,
 *     text_x: float,
 *     text_y: float
 * }
 */
class CraneDrawingService
{
    public const float SIDE_CLEARANCE_M = 0.235;

    public const float ROOF_CLEARANCE_M = 0.20;

    public const float HOOK_CLEARANCE_M = 0.62;

    public const float WHEELBASE_SPAN_RATIO = 7.0;

    public const float MIN_WHEELBASE_M = 1.5;

    public const float GIRDER_SPAN_RATIO = 16.0;

    public const float MIN_GIRDER_DEPTH_M = 0.45;

    private const float CARRIAGE_OVERHANG_M = 0.30;

    private const float WHEEL_RADIUS_M = 0.14;

    private const int FRONT_VIEW_WIDTH = 1100;

    private const int FRONT_VIEW_HEIGHT = 560;

    private const float FRONT_FLOOR_Y = 490.0;

    private const float FRONT_MARGIN_X = 210.0;

    private const float FRONT_MARGIN_TOP = 95.0;

    private const float COLUMN_WIDTH_PX = 18.0;

    private const int SIDE_VIEW_WIDTH = 520;

    private const int SIDE_VIEW_HEIGHT = 460;

    private const float SIDE_RAIL_Y = 210.0;

    private const int TOP_VIEW_WIDTH = 1040;

    private const int TOP_VIEW_HEIGHT = 380;

    private const float TOP_MARGIN_X = 150.0;

    private const float TOP_MARGIN_Y = 70.0;

    /**
     * Generate derived geometric specs and 3-view SVG coordinates for a single-girder EOT crane.
     *
     * @return array{
     *     inputs: array{capacity_tonnes: float, span_meters: float, lifting_height_meters: float},
     *     derived_specs: array<string, DerivedSpec>,
     *     views: array{
     *         front_elevation: array<string, mixed>,
     *         side_elevation: array<string, mixed>,
     *         top_plan: array<string, mixed>
     *     }
     * }
     */
    public function generate(float $capacityTonnes, float $spanMeters, float $liftingHeightMeters): array
    {
        $derivedSpecs = $this->buildDerivedSpecs($spanMeters, $liftingHeightMeters);

        $wheelbaseM = $derivedSpecs['wheelbase_m']['value'];
        $girderDepthM = $derivedSpecs['girder_depth_m']['value'];
        $totalColumnHeightM = $derivedSpecs['total_column_height_m']['value'];
        $bayWidthM = $derivedSpecs['bay_width_m']['value'];

        return [
            'inputs' => [
                'capacity_tonnes' => $capacityTonnes,
                'span_meters' => $spanMeters,
                'lifting_height_meters' => $liftingHeightMeters,
            ],
            'derived_specs' => $derivedSpecs,
            'views' => [
                'front_elevation' => $this->buildFrontElevation(
                    $spanMeters,
                    $liftingHeightMeters,
                    $girderDepthM,
                    $totalColumnHeightM,
                    $bayWidthM,
                ),
                'side_elevation' => $this->buildSideElevation(
                    $wheelbaseM,
                    $girderDepthM,
                ),
                'top_plan' => $this->buildTopPlan(
                    $spanMeters,
                    $wheelbaseM,
                ),
            ],
        ];
    }

    /**
     * @return array<string, DerivedSpec>
     */
    private function buildDerivedSpecs(float $spanMeters, float $liftingHeightMeters): array
    {
        $wheelbaseM = max(self::MIN_WHEELBASE_M, round($spanMeters / self::WHEELBASE_SPAN_RATIO, 2));
        $girderDepthM = max(self::MIN_GIRDER_DEPTH_M, round($spanMeters / self::GIRDER_SPAN_RATIO, 2));
        $totalColumnHeightM = round(
            $liftingHeightMeters + self::HOOK_CLEARANCE_M + $girderDepthM + self::ROOF_CLEARANCE_M,
            2,
        );
        $bayWidthM = round($spanMeters + (2 * self::SIDE_CLEARANCE_M), 3);

        return [
            'side_clearance_m' => [
                'value' => self::SIDE_CLEARANCE_M,
                'unit' => 'm',
                'label' => 'Side Clearance',
                'source' => 'Assumed fixed from sample drawing (Min.235); real clearance varies by building',
                'is_estimate' => true,
                'confidence' => 'medium',
            ],
            'roof_clearance_m' => [
                'value' => self::ROOF_CLEARANCE_M,
                'unit' => 'm',
                'label' => 'Roof Clearance',
                'source' => 'Assumed fixed from sample drawing (200 mm); real clearance varies by building',
                'is_estimate' => true,
                'confidence' => 'medium',
            ],
            'hook_clearance_m' => [
                'value' => self::HOOK_CLEARANCE_M,
                'unit' => 'm',
                'label' => 'Hook Clearance',
                'source' => 'Assumed fixed from sample drawing (620 mm); real headroom varies by hoist model',
                'is_estimate' => true,
                'confidence' => 'low',
            ],
            'wheelbase_m' => [
                'value' => $wheelbaseM,
                'unit' => 'm',
                'label' => 'End Carriage Wheelbase',
                'source' => 'CMAA Spec 74 sets max 8:1 span-to-wheelbase ratio for single-girder cranes; using 7:1 for margin',
                'is_estimate' => true,
                'confidence' => 'high',
            ],
            'girder_depth_m' => [
                'value' => $girderDepthM,
                'unit' => 'm',
                'label' => 'Main Girder Depth',
                'source' => 'Schematic drawing proportion only (Span/16); NOT a structural load calculation',
                'is_estimate' => true,
                'confidence' => 'low',
            ],
            'total_column_height_m' => [
                'value' => $totalColumnHeightM,
                'unit' => 'm',
                'label' => 'Total Column Height',
                'source' => 'Geometric vertical sum: lift height + assumed hook/roof clearances + schematic girder depth',
                'is_estimate' => true,
                'confidence' => 'medium',
            ],
            'bay_width_m' => [
                'value' => $bayWidthM,
                'unit' => 'm',
                'label' => 'Minimum Bay Width',
                'source' => 'Geometric horizontal sum: span + 2x assumed side clearances',
                'is_estimate' => true,
                'confidence' => 'medium',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildFrontElevation(
        float $spanMeters,
        float $liftingHeightMeters,
        float $girderDepthM,
        float $totalColumnHeightM,
        float $bayWidthM,
    ): array {
        $innerWidth = self::FRONT_VIEW_WIDTH - (2 * self::FRONT_MARGIN_X);
        $innerHeight = self::FRONT_FLOOR_Y - self::FRONT_MARGIN_TOP;
        $scale = min($innerWidth / $bayWidthM, $innerHeight / $totalColumnHeightM);

        $centerX = self::FRONT_VIEW_WIDTH / 2;
        $spanPx = $spanMeters * $scale;
        $leftRailX = $centerX - ($spanPx / 2);
        $rightRailX = $centerX + ($spanPx / 2);
        $sideClearancePx = self::SIDE_CLEARANCE_M * $scale;

        $leftColInnerX = $leftRailX - $sideClearancePx;
        $rightColInnerX = $rightRailX + $sideClearancePx;

        $columnTopY = $this->roundPx(self::FRONT_FLOOR_Y - ($totalColumnHeightM * $scale));
        $girderTopY = $this->roundPx($columnTopY + (self::ROOF_CLEARANCE_M * $scale));
        $girderDepthPx = $this->roundPx($girderDepthM * $scale);
        $girderBottomY = $this->roundPx($girderTopY + $girderDepthPx);
        $hookTipY = $this->roundPx(self::FRONT_FLOOR_Y - ($liftingHeightMeters * $scale));

        $hookClearancePx = $hookTipY - $girderBottomY;
        $trolleyHeightPx = $this->roundPx($hookClearancePx * 0.20);
        $hoistHeightPx = $this->roundPx($hookClearancePx * 0.35);
        $ropeLengthPx = $this->roundPx($hookClearancePx * 0.20);
        $trolleyWidthPx = max(24.0, min(52.0, 0.85 * $scale));
        $hoistWidthPx = max(18.0, min(38.0, 0.62 * $scale));

        $trolleyY = $girderBottomY;
        $hoistY = $this->roundPx($trolleyY + $trolleyHeightPx);
        $hoistBottomY = $this->roundPx($hoistY + $hoistHeightPx);
        $ropeEndY = $this->roundPx($hoistBottomY + $ropeLengthPx);

        $leftColOuterX = $leftColInnerX - self::COLUMN_WIDTH_PX;
        $rightColOuterX = $rightColInnerX + self::COLUMN_WIDTH_PX;

        $railWidthPx = max(6.0, min(10.0, 0.18 * $scale));
        $railHeightPx = max(6.0, min(10.0, 0.16 * $scale));
        $railTopY = $girderBottomY;
        $corbelHeightPx = max(10.0, min(18.0, 0.30 * $scale));
        $corbelY = $railTopY + $railHeightPx;

        return [
            'viewBox' => ['width' => self::FRONT_VIEW_WIDTH, 'height' => self::FRONT_VIEW_HEIGHT],
            'scale_px_per_m' => $this->roundPx($scale),
            'floor_y' => self::FRONT_FLOOR_Y,
            'left_column' => $this->rect($leftColOuterX, $columnTopY, self::COLUMN_WIDTH_PX, self::FRONT_FLOOR_Y - $columnTopY),
            'right_column' => $this->rect($rightColInnerX, $columnTopY, self::COLUMN_WIDTH_PX, self::FRONT_FLOOR_Y - $columnTopY),
            'left_corbel' => $this->rect($leftColInnerX, $corbelY, ($leftRailX + ($railWidthPx / 2)) - $leftColInnerX, $corbelHeightPx),
            'right_corbel' => $this->rect($rightRailX - ($railWidthPx / 2), $corbelY, $rightColInnerX - ($rightRailX - ($railWidthPx / 2)), $corbelHeightPx),
            'left_rail' => $this->rect($leftRailX - ($railWidthPx / 2), $railTopY, $railWidthPx, $railHeightPx),
            'right_rail' => $this->rect($rightRailX - ($railWidthPx / 2), $railTopY, $railWidthPx, $railHeightPx),
            'left_rail_x' => $this->roundPx($leftRailX),
            'right_rail_x' => $this->roundPx($rightRailX),
            'girder' => $this->rect($leftRailX, $girderTopY, $spanPx, $girderDepthPx),
            'trolley' => $this->rect($centerX - ($trolleyWidthPx / 2), $trolleyY, $trolleyWidthPx, $trolleyHeightPx),
            'hoist' => $this->rect($centerX - ($hoistWidthPx / 2), $hoistY, $hoistWidthPx, $hoistHeightPx),
            'wire_rope' => $this->line($centerX, $hoistBottomY, $centerX, $ropeEndY),
            'hook' => [
                'cx' => $this->roundPx($centerX),
                'top_y' => $this->roundPx($ropeEndY),
                'tip_y' => $this->roundPx($hookTipY),
            ],
            'dimensions' => [
                $this->dimension(
                    'span',
                    'horizontal',
                    $leftRailX,
                    $columnTopY - 40.0,
                    $rightRailX,
                    $columnTopY - 40.0,
                    $this->mmLabel($spanMeters).' (Span)',
                    $centerX,
                    $columnTopY - 48.0,
                ),
                $this->dimension(
                    'lifting_height',
                    'vertical',
                    $rightColOuterX + 86.0,
                    $hookTipY,
                    $rightColOuterX + 86.0,
                    self::FRONT_FLOOR_Y,
                    $this->mmLabel($liftingHeightMeters).' (Lift)',
                    $rightColOuterX + 94.0,
                    ($hookTipY + self::FRONT_FLOOR_Y) / 2,
                ),
                $this->dimension(
                    'girder_depth',
                    'vertical',
                    $rightColOuterX + 26.0,
                    $girderTopY,
                    $rightColOuterX + 26.0,
                    $girderBottomY,
                    $this->mmLabel($girderDepthM),
                    $rightColOuterX + 34.0,
                    ($girderTopY + $girderBottomY) / 2,
                ),
                $this->dimension(
                    'side_clearance',
                    'horizontal',
                    $leftColInnerX,
                    $columnTopY - 14.0,
                    $leftRailX,
                    $columnTopY - 14.0,
                    $this->mmLabel(self::SIDE_CLEARANCE_M),
                    $leftRailX + 32.0,
                    $columnTopY - 18.0,
                ),
                $this->dimension(
                    'total_column_height',
                    'vertical',
                    $leftColOuterX - 46.0,
                    $columnTopY,
                    $leftColOuterX - 46.0,
                    self::FRONT_FLOOR_Y,
                    $this->mmLabel($totalColumnHeightM),
                    $leftColOuterX - 54.0,
                    ($columnTopY + self::FRONT_FLOOR_Y) / 2,
                ),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildSideElevation(float $wheelbaseM, float $girderDepthM): array
    {
        $carriageLengthM = $wheelbaseM + (2 * self::CARRIAGE_OVERHANG_M);
        $scale = min(
            360.0 / $carriageLengthM,
            130.0 / max(1.2, $girderDepthM + 0.65),
        );

        $centerX = self::SIDE_VIEW_WIDTH / 2;
        $wheelbasePx = $wheelbaseM * $scale;
        $carriageLengthPx = $carriageLengthM * $scale;
        $wheelRadiusPx = max(10.0, self::WHEEL_RADIUS_M * $scale);

        $wheelLeftX = $centerX - ($wheelbasePx / 2);
        $wheelRightX = $centerX + ($wheelbasePx / 2);
        $wheelCenterY = self::SIDE_RAIL_Y - $wheelRadiusPx;

        $carriageHeightPx = max(16.0, 0.28 * $scale);
        $carriageY = $wheelCenterY - ($carriageHeightPx * 0.65);

        $girderDepthPx = $this->roundPx($girderDepthM * $scale);
        $girderWidthPx = max(28.0, $girderDepthPx * 0.55);
        $girderBottomY = $this->roundPx($carriageY + ($carriageHeightPx * 0.45));
        $girderTopY = $this->roundPx($girderBottomY - $girderDepthPx);
        $girderBottomY = $this->roundPx($girderTopY + $girderDepthPx);

        $trolleyWidthPx = $girderWidthPx + 12.0;
        $trolleyHeightPx = 8.0;
        $trolleyY = $girderBottomY;

        $hoistWidthPx = 28.0;
        $hoistHeightPx = 24.0;
        $hoistY = $this->roundPx($trolleyY + $trolleyHeightPx);
        $hoistBottomY = $this->roundPx($hoistY + $hoistHeightPx);
        $ropeEndY = $this->roundPx($hoistBottomY + 28.0);
        $hookTipY = $this->roundPx($ropeEndY + 12.0);

        $wheelbaseDimY = max(self::SIDE_RAIL_Y + 46.0, $hookTipY + 26.0);

        return [
            'viewBox' => ['width' => self::SIDE_VIEW_WIDTH, 'height' => self::SIDE_VIEW_HEIGHT],
            'scale_px_per_m' => $this->roundPx($scale),
            'rail' => $this->line(40.0, self::SIDE_RAIL_Y, self::SIDE_VIEW_WIDTH - 40.0, self::SIDE_RAIL_Y),
            'end_carriage' => $this->rect($centerX - ($carriageLengthPx / 2), $carriageY, $carriageLengthPx, $carriageHeightPx),
            'wheels' => [
                $this->circle($wheelLeftX, $wheelCenterY, $wheelRadiusPx),
                $this->circle($wheelRightX, $wheelCenterY, $wheelRadiusPx),
            ],
            'girder' => $this->rect($centerX - ($girderWidthPx / 2), $girderTopY, $girderWidthPx, $girderDepthPx),
            'trolley' => $this->rect($centerX - ($trolleyWidthPx / 2), $trolleyY, $trolleyWidthPx, $trolleyHeightPx),
            'hoist' => $this->rect($centerX - ($hoistWidthPx / 2), $hoistY, $hoistWidthPx, $hoistHeightPx),
            'wire_rope' => $this->line($centerX, $hoistBottomY, $centerX, $ropeEndY),
            'hook' => [
                'cx' => $this->roundPx($centerX),
                'top_y' => $this->roundPx($ropeEndY),
                'tip_y' => $this->roundPx($hookTipY),
            ],
            'dimensions' => [
                $this->dimension(
                    'wheelbase',
                    'horizontal',
                    $wheelLeftX,
                    $wheelbaseDimY,
                    $wheelRightX,
                    $wheelbaseDimY,
                    $this->mmLabel($wheelbaseM).' (Wheelbase)',
                    $centerX,
                    $wheelbaseDimY + 18.0,
                ),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildTopPlan(float $spanMeters, float $wheelbaseM): array
    {
        $carriageLengthM = $wheelbaseM + (2 * self::CARRIAGE_OVERHANG_M);
        $innerWidth = self::TOP_VIEW_WIDTH - (2 * self::TOP_MARGIN_X);
        $innerHeight = self::TOP_VIEW_HEIGHT - (2 * self::TOP_MARGIN_Y);
        $scale = min($innerWidth / $spanMeters, $innerHeight / $carriageLengthM);

        $centerX = self::TOP_VIEW_WIDTH / 2;
        $centerY = self::TOP_VIEW_HEIGHT / 2;
        $spanPx = $spanMeters * $scale;
        $wheelbasePx = $wheelbaseM * $scale;
        $carriageLengthPx = $carriageLengthM * $scale;
        $carriageWidthPx = 18.0;
        $girderWidthPx = 22.0;

        $leftRailX = $centerX - ($spanPx / 2);
        $rightRailX = $centerX + ($spanPx / 2);
        $carriageTopY = $centerY - ($carriageLengthPx / 2);
        $topWheelY = $centerY - ($wheelbasePx / 2);
        $bottomWheelY = $centerY + ($wheelbasePx / 2);

        $trolleyWidthPx = 38.0;
        $trolleyHeightPx = 30.0;

        return [
            'viewBox' => ['width' => self::TOP_VIEW_WIDTH, 'height' => self::TOP_VIEW_HEIGHT],
            'scale_px_per_m' => $this->roundPx($scale),
            'left_rail' => $this->line($leftRailX, 30.0, $leftRailX, self::TOP_VIEW_HEIGHT - 30.0),
            'right_rail' => $this->line($rightRailX, 30.0, $rightRailX, self::TOP_VIEW_HEIGHT - 30.0),
            'left_carriage' => $this->rect($leftRailX - ($carriageWidthPx / 2), $carriageTopY, $carriageWidthPx, $carriageLengthPx),
            'right_carriage' => $this->rect($rightRailX - ($carriageWidthPx / 2), $carriageTopY, $carriageWidthPx, $carriageLengthPx),
            'girder' => $this->rect($leftRailX, $centerY - ($girderWidthPx / 2), $spanPx, $girderWidthPx),
            'trolley' => $this->rect($centerX - ($trolleyWidthPx / 2), $centerY - ($trolleyHeightPx / 2), $trolleyWidthPx, $trolleyHeightPx),
            'wheels' => [
                $this->circle($leftRailX, $topWheelY, 5.0),
                $this->circle($leftRailX, $bottomWheelY, 5.0),
                $this->circle($rightRailX, $topWheelY, 5.0),
                $this->circle($rightRailX, $bottomWheelY, 5.0),
            ],
            'dimensions' => [
                $this->dimension(
                    'span',
                    'horizontal',
                    $leftRailX,
                    $carriageTopY - 26.0,
                    $rightRailX,
                    $carriageTopY - 26.0,
                    $this->mmLabel($spanMeters).' (Span)',
                    $centerX,
                    $carriageTopY - 34.0,
                ),
                $this->dimension(
                    'wheelbase',
                    'vertical',
                    $rightRailX + ($carriageWidthPx / 2) + 32.0,
                    $topWheelY,
                    $rightRailX + ($carriageWidthPx / 2) + 32.0,
                    $bottomWheelY,
                    $this->mmLabel($wheelbaseM),
                    $rightRailX + ($carriageWidthPx / 2) + 40.0,
                    $centerY,
                ),
            ],
        ];
    }

    /**
     * @return RectBox
     */
    private function rect(float $x, float $y, float $width, float $height): array
    {
        return [
            'x' => $this->roundPx($x),
            'y' => $this->roundPx($y),
            'width' => $this->roundPx($width),
            'height' => $this->roundPx($height),
        ];
    }

    /**
     * @return LineSegment
     */
    private function line(float $x1, float $y1, float $x2, float $y2): array
    {
        return [
            'x1' => $this->roundPx($x1),
            'y1' => $this->roundPx($y1),
            'x2' => $this->roundPx($x2),
            'y2' => $this->roundPx($y2),
        ];
    }

    /**
     * @return CirclePoint
     */
    private function circle(float $cx, float $cy, float $r): array
    {
        return [
            'cx' => $this->roundPx($cx),
            'cy' => $this->roundPx($cy),
            'r' => $this->roundPx($r),
        ];
    }

    /**
     * @param  'horizontal'|'vertical'  $orientation
     * @return DimensionLine
     */
    private function dimension(
        string $key,
        string $orientation,
        float $x1,
        float $y1,
        float $x2,
        float $y2,
        string $label,
        float $textX,
        float $textY,
    ): array {
        return [
            'key' => $key,
            'orientation' => $orientation,
            'x1' => $this->roundPx($x1),
            'y1' => $this->roundPx($y1),
            'x2' => $this->roundPx($x2),
            'y2' => $this->roundPx($y2),
            'label' => $label,
            'text_x' => $this->roundPx($textX),
            'text_y' => $this->roundPx($textY),
        ];
    }

    private function mmLabel(float $meters): string
    {
        return (int) round($meters * 1000).' mm';
    }

    private function roundPx(float $value): float
    {
        return round($value, 2);
    }
}
