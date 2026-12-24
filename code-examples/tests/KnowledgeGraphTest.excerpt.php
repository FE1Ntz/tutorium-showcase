<?php

namespace Tests\Feature;

use App\Services\Knowledge\KnowledgeGraph;
use Tests\TestCase;

class KnowledgeGraphTest extends TestCase
{
    private static function assertBefore(string $first, string $second, array $path): void
    {
        self::assertContains($first, $path);
        self::assertLessThan(array_search($second, $path, true), array_search($first, $path, true), "$first comes before $second.");
    }

    public function test_prerequisites_are_resolved_directly_and_through_others(): void
    {
        $graph = new KnowledgeGraph;
        $this->assertSame(['divisibility.common-divisor'], $graph->prerequisites('divisibility.gcd'));
        $this->assertSame(['arithmetic.division', 'arithmetic.remainder', 'divisibility.meaning', 'divisibility.divisor', 'divisibility.common-divisor'], $graph->allPrerequisites('divisibility.gcd'));
        $this->assertSame([], $graph->prerequisites('quantity.whole'));
        $this->assertContains('fractions.simplification', $graph->dependents('divisibility.common-divisor'));
    }

    public function test_a_path_is_ordered_without_repeats_and_leaves_optional_ideas_out(): void
    {
        $graph = new KnowledgeGraph;
        $path = $graph->pathTo('fractions.addition-different-denominators');
        $this->assertSame($path, array_values(array_unique($path)));
        $this->assertSame('fractions.addition-different-denominators', end($path));
        foreach ($path as $id) {
            foreach ($graph->prerequisites($id) as $needed) {
                self::assertBefore($needed, $id, $path);
            }
        }
        self::assertBefore('fractions.equivalence', 'divisibility.common-multiple', $path);
        self::assertBefore('divisibility.common-multiple', 'fractions.common-denominator', $path);
        // Useful, but another route works without them.
        foreach (['divisibility.lcm', 'fractions.simplification', 'divisibility.prime-factorization', 'divisibility.euclid'] as $optional) {
            $this->assertNotContains($optional, $path);
        }
        $this->assertContains('fractions.simplification', $graph->recommended('fractions.addition-different-denominators'));
        // Methods rest on the meaning, never the other way round.
        foreach (['divisibility.gcd' => 'divisibility.gcd-by-primes', 'divisibility.lcm' => 'divisibility.lcm-by-primes'] as $meaning => $method) {
            $this->assertNotContains($method, $graph->allPrerequisites($meaning));
            $this->assertContains($method, $graph->methods($meaning));
            $this->assertContains($meaning, $graph->allPrerequisites($method));
        }
    }
}
