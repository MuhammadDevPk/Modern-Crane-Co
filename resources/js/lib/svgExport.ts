import type { CraneDrawing, CraneHook } from '@/types/crane';

export function buildHookPath(hook: CraneHook): string {
    const height = Math.max(4, hook.tip_y - hook.top_y);
    const radius = Math.max(3, Math.min(8, height * 0.35));
    const shankEndY = hook.top_y + height * 0.45;
    const curveMidY = hook.top_y + height * 0.72;
    const throatY = hook.top_y + height * 0.85;
    const tipCurlY = hook.tip_y - height * 0.25;

    return [
        `M ${hook.cx} ${hook.top_y}`,
        `L ${hook.cx} ${shankEndY}`,
        `C ${hook.cx} ${curveMidY}, ${hook.cx + radius} ${curveMidY}, ${hook.cx + radius} ${throatY}`,
        `C ${hook.cx + radius} ${hook.tip_y}, ${hook.cx - radius} ${hook.tip_y}, ${hook.cx - radius} ${tipCurlY}`,
    ].join(' ');
}

function slugifyFilename(value: string): string {
    const slug = value
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');

    return slug || 'single-girder-eot-crane';
}

function createSvgNode(
    tag: string,
    attributes: Record<string, string | number>,
    textContent?: string,
): SVGElement {
    const node = document.createElementNS('http://www.w3.org/2000/svg', tag);

    for (const [key, value] of Object.entries(attributes)) {
        node.setAttribute(key, String(value));
    }

    if (textContent !== undefined) {
        node.textContent = textContent;
    }

    return node;
}

function cloneViewIntoSheet(
    sourceSvg: SVGSVGElement,
    attrs: Record<string, string | number>,
): SVGSVGElement {
    const cloned = sourceSvg.cloneNode(true) as SVGSVGElement;
    cloned.removeAttribute('class');
    cloned.removeAttribute('role');
    cloned.removeAttribute('aria-label');

    for (const [key, value] of Object.entries(attrs)) {
        cloned.setAttribute(key, String(value));
    }

    return cloned;
}

export function downloadCombinedSvgSheet(
    drawing: CraneDrawing,
    designTitle: string,
    views: {
        front: SVGSVGElement;
        side: SVGSVGElement;
        top: SVGSVGElement;
    },
): void {
    const sheet = createSvgNode('svg', {
        xmlns: 'http://www.w3.org/2000/svg',
        viewBox: '0 0 1660 1060',
    }) as SVGSVGElement;

    sheet.appendChild(
        createSvgNode('rect', {
            x: 10,
            y: 10,
            width: 1640,
            height: 1040,
            fill: '#ffffff',
            stroke: '#0f172a',
            'stroke-width': 2,
        }),
    );

    const panels = [
        { x: 20, y: 20, w: 1100, h: 604, title: '1. FRONT / SPAN ELEVATION' },
        {
            x: 1136,
            y: 20,
            w: 504,
            h: 604,
            title: '2. SIDE / LONGITUDINAL ELEVATION',
        },
        { x: 20, y: 638, w: 1100, h: 400, title: '3. TOP / PLAN VIEW' },
    ];

    for (const panel of panels) {
        sheet.appendChild(
            createSvgNode('rect', {
                x: panel.x,
                y: panel.y,
                width: panel.w,
                height: panel.h,
                fill: '#ffffff',
                stroke: '#cbd5e1',
                'stroke-width': 1.2,
            }),
        );
        sheet.appendChild(
            createSvgNode(
                'text',
                {
                    x: panel.x + 14,
                    y: panel.y + 24,
                    fill: '#0f172a',
                    'font-family': 'ui-sans-serif, system-ui, sans-serif',
                    'font-size': 15,
                    'font-weight': 700,
                },
                panel.title,
            ),
        );
    }

    sheet.appendChild(
        cloneViewIntoSheet(views.front, {
            x: 20,
            y: 54,
            width: 1100,
            height: 560,
        }),
    );
    sheet.appendChild(
        cloneViewIntoSheet(views.side, {
            x: 1136,
            y: 94,
            width: 504,
            height: 446,
        }),
    );
    sheet.appendChild(
        cloneViewIntoSheet(views.top, {
            x: 50,
            y: 672,
            width: 1040,
            height: 358,
        }),
    );

    sheet.appendChild(
        createSvgNode('rect', {
            x: 1136,
            y: 638,
            width: 504,
            height: 400,
            fill: '#f8fafc',
            stroke: '#0f172a',
            'stroke-width': 1.6,
        }),
    );

    const titleText = designTitle.trim() || 'Preliminary Parametric Preview';
    const clampedTitle =
        titleText.length > 34 ? `${titleText.slice(0, 34)}…` : titleText;
    const specsLine = `Capacity: ${drawing.inputs.capacity_tonnes} t · Span: ${drawing.inputs.span_meters} m · Lift: ${drawing.inputs.lifting_height_meters} m`;

    const titleEntries = [
        {
            y: 684,
            size: 17,
            weight: 700,
            fill: '#0f172a',
            font: 'ui-sans-serif, system-ui, sans-serif',
            text: 'Single-Girder Top-Running EOT Crane',
        },
        {
            y: 736,
            size: 16,
            weight: 600,
            fill: '#0f172a',
            font: 'ui-sans-serif, system-ui, sans-serif',
            text: clampedTitle,
        },
        {
            y: 778,
            size: 14,
            weight: 500,
            fill: '#334155',
            font: 'ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace',
            text: specsLine,
        },
        {
            y: 830,
            size: 13,
            weight: 400,
            fill: '#475569',
            font: 'ui-sans-serif, system-ui, sans-serif',
            text: 'Dimensions in Millimeters (mm) · Schematic Geometry Only',
        },
    ];

    for (const entry of titleEntries) {
        sheet.appendChild(
            createSvgNode(
                'text',
                {
                    x: 1160,
                    y: entry.y,
                    fill: entry.fill,
                    'font-family': entry.font,
                    'font-size': entry.size,
                    'font-weight': entry.weight,
                },
                entry.text,
            ),
        );
    }

    const serializer = new XMLSerializer();
    const xml = `<?xml version="1.0" encoding="UTF-8"?>\n${serializer.serializeToString(sheet)}`;
    const blob = new Blob([xml], { type: 'image/svg+xml;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `${slugifyFilename(titleText)}.svg`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    setTimeout(() => URL.revokeObjectURL(url), 1000);
}
