<?php

namespace App\Services\Knowledge;

/**
 * One mathematical idea. The id never changes: not with a new title, lesson, order or language.
 * Title and short definition live in lang/{locale}/materials/concepts.php under the same id.
 */
final readonly class Concept
{
    /**
     * @param  list<string>  $needs  hard prerequisites: this idea cannot be understood without them
     * @param  list<string>  $helps  useful to know first, but another route works
     * @param  list<string>  $related  worth comparing; read in both directions
     * @param  list<string>  $usedIn  ideas where this one is applied
     * @param  list<string>  $methodFor  ideas this one gives another way to solve
     * @param  list<string>  $fragments  explanations, the one to open first in front
     * @param  bool  $foundation  everyday arithmetic a learning path may take for granted; still explained on request
     */
    public function __construct(
        public string $id, public array $needs = [], public array $helps = [], public array $related = [],
        public array $usedIn = [], public array $methodFor = [], public array $fragments = [], public bool $foundation = false,
    ) {}
}
