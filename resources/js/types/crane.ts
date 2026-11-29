export type WorkspaceSection = 'dashboard' | 'designer' | 'designs';

export interface CraneInputs {
    capacity_tonnes: number;
    span_meters: number;
    lifting_height_meters: number;
}

export interface CraneFormPayload {
    title: string;
    capacity_tonnes: number | null;
    span_meters: number | null;
    lifting_height_meters: number | null;
}

export interface EditableCraneForm {
    title: string;
    capacity_tonnes: number | string;
    span_meters: number | string;
    lifting_height_meters: number | string;
}

export type ConfidenceLevel = 'high' | 'medium' | 'low';

export interface DerivedSpec {
    value: number;
    unit: string;
    label: string;
    source: string;
    is_estimate: boolean;
    confidence: ConfidenceLevel;
}

export interface SvgViewBox {
    width: number;
    height: number;
}

export interface RectBox {
    x: number;
    y: number;
    width: number;
    height: number;
}

export interface LineSegment {
    x1: number;
    y1: number;
    x2: number;
    y2: number;
}

export interface CirclePoint {
    cx: number;
    cy: number;
    r: number;
}

export interface CraneHook {
    cx: number;
    top_y: number;
    tip_y: number;
}

export interface DimensionLine {
    key: string;
    orientation: 'horizontal' | 'vertical';
    x1: number;
    y1: number;
    x2: number;
    y2: number;
    label: string;
    text_x: number;
    text_y: number;
}

export interface FrontElevationView {
    viewBox: SvgViewBox;
    scale_px_per_m: number;
    floor_y: number;
    left_column: RectBox;
    right_column: RectBox;
    left_corbel: RectBox;
    right_corbel: RectBox;
    left_rail: RectBox;
    right_rail: RectBox;
    left_rail_x: number;
    right_rail_x: number;
    girder: RectBox;
    trolley: RectBox;
    hoist: RectBox;
    wire_rope: LineSegment;
    hook: CraneHook;
    dimensions: DimensionLine[];
}

export interface SideElevationView {
    viewBox: SvgViewBox;
    scale_px_per_m: number;
    rail: LineSegment;
    end_carriage: RectBox;
    wheels: CirclePoint[];
    girder: RectBox;
    trolley: RectBox;
    hoist: RectBox;
    wire_rope: LineSegment;
    hook: CraneHook;
    dimensions: DimensionLine[];
}

export interface TopPlanView {
    viewBox: SvgViewBox;
    scale_px_per_m: number;
    left_rail: LineSegment;
    right_rail: LineSegment;
    left_carriage: RectBox;
    right_carriage: RectBox;
    girder: RectBox;
    trolley: RectBox;
    wheels: CirclePoint[];
    dimensions: DimensionLine[];
}

export interface CraneDrawing {
    inputs: CraneInputs;
    derived_specs: Record<string, DerivedSpec>;
    views: {
        front_elevation: FrontElevationView;
        side_elevation: SideElevationView;
        top_plan: TopPlanView;
    };
}

export interface CraneDesignRecord {
    id: number;
    title: string;
    capacity_tonnes: number;
    span_meters: number;
    lifting_height_meters: number;
    created_at: string;
    updated_at: string;
}

export type ValidationErrors = Record<string, string[]>;

export interface GenerateDrawingResponse {
    drawing: CraneDrawing;
}

export interface DesignsIndexResponse {
    designs: CraneDesignRecord[];
}

export interface SaveDesignResponse {
    design: CraneDesignRecord;
    drawing: CraneDrawing;
}
