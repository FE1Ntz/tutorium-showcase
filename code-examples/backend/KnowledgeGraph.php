<?php

namespace App\Services\Knowledge;

use OutOfBoundsException;

/**
 * Resolves concepts and typed edges. The order of the registry is the authored teaching order; every
 * list comes back in it, so results never depend on how the graph was walked.
 */
final class KnowledgeGraph
{
    /** @var array<string, Concept> */
    private array $concepts = [];

    /** @var array<string, int> */
    private array $order = [];

    /** @param  list<Concept>|null  $definitions  for tests; the registry by default */
    public function __construct(private ?array $definitions = null, private ?array $aliases = null)
    {
        $this->definitions ??= Registry::concepts();
        $this->aliases ??= Registry::ALIASES;
        foreach ($this->definitions as $concept) {
            $this->concepts[$concept->id] ??= $concept;
            $this->order[$concept->id] ??= count($this->order);
        }
    }

    /** @return list<Concept> as written, duplicates included: for validation */
    public function definitions(): array
    {
        return $this->definitions;
    }

    /** @return array<string, string> */
    public function aliases(): array
    {
        return $this->aliases;
    }

    /** @return list<string> */
    public function ids(): array
    {
        return array_keys($this->concepts);
    }

    /** The current id for an id or one of its former ids; null when there is no such concept. */
    public function resolve(string $id): ?string
    {
        for ($steps = 0; isset($this->aliases[$id]) && $steps <= count($this->aliases); $steps++) {
            $id = $this->aliases[$id];
        }

        return isset($this->concepts[$id]) ? $id : null;
    }

    public function concept(string $id): Concept
    {
        return $this->concepts[$this->resolve($id) ?? throw new OutOfBoundsException("Unknown concept: $id")];
    }

    /** @return list<string> */
    public function prerequisites(string $id): array
    {
        return $this->sorted($this->concept($id)->needs);
    }

    /** @return list<string> direct and indirect, each once, in teaching order */
    public function allPrerequisites(string $id): array
    {
        $found = [];
        $queue = $this->concept($id)->needs;
        while ($queue) {
            $next = array_shift($queue);
            if (! isset($found[$next]) && isset($this->concepts[$next])) {
                $found[$next] = true;
                $queue = [...$queue, ...$this->concepts[$next]->needs];
            }
        }

        return $this->sorted(array_keys($found));
    }

    /** @return list<string> useful first, but not required */
    public function recommended(string $id): array
    {
        return $this->sorted($this->concept($id)->helps);
    }

    /** @return list<string> concepts that directly require this one */
    public function dependents(string $id): array
    {
        return $this->sources($id, fn (Concept $concept) => $concept->needs);
    }

    /** @return list<string> whichever side the edge was written at */
    public function related(string $id): array
    {
        return $this->sorted([...$this->concept($id)->related, ...$this->sources($id, fn (Concept $concept) => $concept->related)]);
    }

    /** @return list<string> */
    public function applications(string $id): array
    {
        return $this->sorted($this->concept($id)->usedIn);
    }

    /** @return list<string> other ways to find this */
    public function methods(string $id): array
    {
        return $this->sources($id, fn (Concept $concept) => $concept->methodFor);
    }

    /** @return list<string> concept ids that hold this explanation, its home first */
    public function conceptsOf(string $fragment): array
    {
        return array_values(array_filter($this->ids(), fn (string $id) => in_array($fragment, $this->concepts[$id]->fragments, true)));
    }

    /**
     * Everything needed for a concept and the concept itself: a topological order in which, among
     * concepts that are ready, the one that comes first in the teaching order goes first.
     *
     * @return list<string>
     */
    public function pathTo(string $id): array
    {
        $target = $this->resolve($id) ?? throw new OutOfBoundsException("Unknown concept: $id");
        $waiting = [...$this->allPrerequisites($target), $target];
        $path = [];
        while ($waiting) {
            $ready = array_find($waiting, fn (string $item) => array_diff($this->concepts[$item]->needs, $path) === [])
                ?? throw new OutOfBoundsException("No order satisfies the prerequisites of $target.");
            $path[] = $ready;
            $waiting = array_values(array_diff($waiting, [$ready]));
        }

        return $path;
    }

    /** @return list<array{type: Relation, from: string, to: string}> */
    public function relations(): array
    {
        $edges = [];
        foreach ($this->definitions as $concept) {
            foreach ([[Relation::Prerequisite, $concept->needs], [Relation::RecommendedBefore, $concept->helps], [Relation::Related, $concept->related],
                [Relation::Application, $concept->usedIn], [Relation::AlternativeMethod, $concept->methodFor]] as [$type, $targets]) {
                foreach ($targets as $target) {
                    $edges[] = ['type' => $type, 'from' => $concept->id, 'to' => $target];
                }
            }
        }

        return $edges;
    }

    /** @return list<string>|null the concepts of a circular prerequisite, the first one repeated at the end */
    public function cycle(): ?array
    {
        $done = [];
        $visit = function (string $id, array $trail) use (&$visit, &$done): ?array {
            $position = array_search($id, $trail, true);
            if ($position !== false) {
                return [...array_slice($trail, $position), $id];
            }
            if (isset($done[$id]) || ! isset($this->concepts[$id])) {
                return null;
            }
            foreach ($this->concepts[$id]->needs as $next) {
                if ($cycle = $visit($next, [...$trail, $id])) {
                    return $cycle;
                }
            }
            $done[$id] = true;

            return null;
        };
        foreach ($this->ids() as $id) {
            if ($cycle = $visit($id, [])) {
                return $cycle;
            }
        }

        return null;
    }

    /** @return list<string> known concepts once, in teaching order */
    public function sorted(array $ids): array
    {
        $ids = array_values(array_unique(array_filter($ids, fn (string $id) => isset($this->order[$id]))));
        usort($ids, fn (string $a, string $b) => $this->order[$a] <=> $this->order[$b]);

        return $ids;
    }

    private function sources(string $id, callable $targets): array
    {
        $id = $this->concept($id)->id;

        return array_values(array_filter($this->ids(), fn (string $source) => in_array($id, $targets($this->concepts[$source]), true)));
    }
}
