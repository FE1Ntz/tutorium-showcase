export type Point = readonly [number, number];
const POINTS = 20;
const mix = (a: number, b: number, t: number) => a + (b - a) * t;
const blend = (a: Point[], b: Point[], t: number): Point[] => a.map((point, index) => [mix(point[0], b[index][0], t), mix(point[1], b[index][1], t)]);

function sector(cx: number, cy: number, radius: number, centerAngle: number, halfAngle: number): Point[] {
    return [[cx, cy], ...Array.from({ length: POINTS - 1 }, (_, index): Point => {
        const angle = centerAngle - halfAngle + 2 * halfAngle * index / (POINTS - 2);
        return [cx + radius * Math.cos(angle), cy + radius * Math.sin(angle)];
    })];
}

function rectangle(x: number, y: number, width: number, height: number): Point[] {
    const perimeter = 2 * (width + height);
    return Array.from({ length: POINTS }, (_, index): Point => {
        const distance = index / POINTS * perimeter;
        if (distance <= width) return [x + distance, y];
        if (distance <= width + height) return [x + width, y + distance - width];
        if (distance <= 2 * width + height) return [x + 2 * width + height - distance, y + height];
        return [x, y + perimeter - distance];
    });
}

// Geometry only: the server supplies the segment count and every segment's fill.
export function fractionShape(denominator: number, index: number, phase: number): Point[] {
    const half = Math.PI / denominator;
    const angle = -Math.PI / 2 + half + index * half * 2;
    const circle = sector(220, 120, 82, angle, half);
    const separated = sector(220 + Math.cos(angle) * 16, 120 + Math.sin(angle) * 16, 82, angle, half);
    const width = 384 / denominator;
    const tooth = sector(28 + width * (index + 0.5), index % 2 ? 172 : 68, Math.min(95, width / (2 * Math.sin(half))), index % 2 ? -Math.PI / 2 : Math.PI / 2, half);
    const bar = rectangle(28 + width * index, 84, width, 72);
    const clamped = Math.max(0, Math.min(3, phase));
    if (clamped <= 1) return blend(circle, separated, clamped);
    if (clamped <= 2) return blend(separated, tooth, clamped - 1);
    return blend(tooth, bar, clamped - 2);
}

export const fractionPath = (points: Point[]): string => points.map((point, index) => `${index ? 'L' : 'M'}${point[0].toFixed(3)},${point[1].toFixed(3)}`).join(' ') + ' Z';
