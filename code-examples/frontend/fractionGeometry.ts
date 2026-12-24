export type BarSegment = { role: 'left' | 'right' | 'result'; parts: number };
export type BarPiece = { role: BarSegment['role'] | 'removed'; start: number; width: number };

/**
 * Lays segments end to end over equal wholes. Positions are shares of one whole (0 to 1), so a whole
 * is equally long whatever its partition. The last `removed` parts are marked as taken away.
 */
export function barPieces(segments: BarSegment[], partsPerWhole: number, wholes: number, removed = 0): BarPiece[][] {
    const end = segments.reduce((sum, segment) => sum + segment.parts, 0);
    const runs: { role: BarPiece['role']; from: number; to: number }[] = [];
    let position = 0;
    for (const segment of segments) {
        const to = position + segment.parts;
        const kept = Math.max(position, Math.min(to, end - removed));
        if (kept > position) runs.push({ role: segment.role, from: position, to: kept });
        if (to > kept) runs.push({ role: 'removed', from: kept, to });
        position = to;
    }
    return Array.from({ length: wholes }, (_, whole) => runs.flatMap(run => {
        const from = Math.max(run.from, whole * partsPerWhole);
        const to = Math.min(run.to, (whole + 1) * partsPerWhole);
        return to > from ? [{ role: run.role, start: from / partsPerWhole - whole, width: (to - from) / partsPerWhole }] : [];
    }));
}

/** Inner edges of `count` equal parts, as shares of the whole. */
export const barCuts = (count: number): number[] => Array.from({ length: Math.max(0, count - 1) }, (_, index) => (index + 1) / count);

/** Inner edges of `parts` equal parts, and whether a cut into `trial` parts passes through each. */
export const trialEdges = (parts: number, trial: number): { position: number; hit: boolean }[] =>
    barCuts(parts).map((position, index) => ({ position, hit: (index + 1) * trial % parts === 0 }));
