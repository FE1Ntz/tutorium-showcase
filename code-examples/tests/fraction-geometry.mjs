import { test } from 'node:test';
import assert from 'node:assert/strict';
import { fractionPath, fractionShape } from '../frontend/fractionGeometry.ts';

test('sector morph uses stable vertex counts, finite geometry and distinct intermediate shapes', () => {
    for (const count of [2, 3, 4, 6, 12, 120, 240]) {
        for (let index = 0; index < count; index++) {
            const shapes = [0, 0.5, 1, 1.5, 2, 2.5, 3].map(phase => fractionShape(count, index, phase));
            assert.ok(shapes.every(points => points.length === 20 && points.every(point => point.every(Number.isFinite))));
            assert.notDeepEqual(shapes[0], shapes[6]);
            assert.notDeepEqual(shapes[2], shapes[4]);
            assert.match(fractionPath(shapes[3]), /^M.* Z$/);
        }
    }
});

test('completed bars use equal-width cells within the fixed visual scene', () => {
    for (const count of [2, 3, 12, 240]) {
        for (let index = 0; index < count; index++) {
            const points = fractionShape(count, index, 3);
            const xs = points.map(point => point[0]);
            assert.ok(Math.min(...xs) >= 27.999);
            assert.ok(Math.max(...xs) <= 412.001);
        }
    }
});
