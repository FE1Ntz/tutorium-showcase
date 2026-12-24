import { test } from 'node:test';
import assert from 'node:assert/strict';
import { barCuts, barPieces, trialEdges } from '../frontend/fractionGeometry.ts';

const shaded = (wholes, role) => wholes.flat().filter(piece => !role || piece.role === role).reduce((sum, piece) => sum + piece.width, 0);
const close = (actual, expected) => assert.ok(Math.abs(actual - expected) < 1e-9, `${actual} is not ${expected}`);

test('a bar shades the share its fraction stands for, across several wholes', () => {
    for (const [numerator, denominator, wholes] of [[3, 4, 1], [1, 6, 1], [12, 12, 1], [0, 8, 1], [11, 8, 2], [59, 24, 3], [239, 240, 1]]) {
        const pieces = barPieces([{ role: 'left', parts: numerator }], denominator, wholes);
        assert.equal(pieces.length, wholes);
        close(shaded(pieces), numerator / denominator);
        assert.ok(pieces.flat().every(piece => piece.start >= 0 && piece.start + piece.width <= 1 + 1e-9));
    }
});

test('joined parts touch and keep their own roles', () => {
    const [whole] = barPieces([{ role: 'left', parts: 9 }, { role: 'right', parts: 2 }], 12, 1);
    assert.deepEqual(whole.map(piece => piece.role), ['left', 'right']);
    close(whole[0].start + whole[0].width, whole[1].start);
    close(whole[1].width, 2 / 12);
    const over = barPieces([{ role: 'left', parts: 9 }, { role: 'right', parts: 10 }], 12, 2);
    assert.deepEqual(over.map(pieces => pieces.map(piece => piece.role)), [['left', 'right'], ['right']]);
    close(shaded(over, 'right'), 10 / 12);
});

test('taking away splits the original amount into what is left and what is removed', () => {
    const pieces = barPieces([{ role: 'left', parts: 9 }], 12, 1, 2);
    close(shaded(pieces, 'left'), 7 / 12);
    close(shaded(pieces, 'removed'), 2 / 12);
    const nothing = barPieces([{ role: 'left', parts: 4 }], 8, 1, 4);
    assert.deepEqual(nothing[0].map(piece => piece.role), ['removed']);
});

test('a finer partition keeps every original edge', () => {
    for (const [from, to] of [[4, 12], [6, 12], [8, 240]]) {
        const fine = barCuts(to);
        assert.equal(fine.length, to - 1);
        assert.ok(barCuts(from).every(edge => fine.some(position => Math.abs(position - edge) < 1e-9)));
    }
    assert.ok(!barCuts(4).every(edge => barCuts(6).some(position => Math.abs(position - edge) < 1e-9)));
    assert.deepEqual(barCuts(1), []);
});

test('a tried partition meets only the edges it passes through', () => {
    const hits = (parts, trial) => trialEdges(parts, trial).map(edge => edge.hit);
    assert.deepEqual(hits(4, 10), [false, true, false]);
    assert.deepEqual(hits(8, 10), [false, false, false, true, false, false, false]);
    assert.deepEqual(hits(4, 8), [true, true, true]);
    assert.deepEqual(hits(3, 2), [false, false]);
});
