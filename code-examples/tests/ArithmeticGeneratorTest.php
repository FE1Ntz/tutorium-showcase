<?php

namespace Tests\Unit;

use App\Services\Practice\ArithmeticGenerator;
use PHPUnit\Framework\TestCase;

class ArithmeticGeneratorTest extends TestCase
{
    public function test_operations_produce_the_expected_integer_results(): void
    {
        $generator = new ArithmeticGenerator;
        foreach ([['add', 7, 5, 12], ['subtract', 9, 4, 5], ['multiply', 7, 0, 0], ['multiply', 8, 9, 72], ['divide', 42, 6, 7], ['divide', 0, 7, 0]] as [$operation, $left, $right, $answer]) {
            $this->assertSame($answer, $generator->answer(compact('operation', 'left', 'right')));
        }
    }

    public function test_every_level_generates_only_allowed_operations_and_exact_nonzero_divisors(): void
    {
        $generator = new ArithmeticGenerator;
        foreach (['easy', 'medium', 'hard'] as $difficulty) {
            foreach (ArithmeticGenerator::OPERATIONS as $operation) {
                for ($i = 0; $i < 30; $i++) {
                    $problem = $generator->generate($difficulty, [$operation]);
                    $this->assertSame($operation, $problem['operation']);
                    $this->assertGreaterThanOrEqual(0, $problem['left']);
                    $this->assertGreaterThanOrEqual(0, $problem['right']);
                    $answer = $generator->answer($problem);
                    $this->assertGreaterThanOrEqual(0, $answer);
                    $this->assertLessThanOrEqual(ArithmeticGenerator::MAX_ANSWER, $answer);
                    if ($operation === 'divide') {
                        $this->assertGreaterThan(0, $problem['right']);
                        $this->assertSame(0, $problem['left'] % $problem['right']);
                        $this->assertSame($problem['left'], $answer * $problem['right']);
                    }
                    $limit = match ($difficulty) { 'easy' => 20, 'medium' => 100, default => 1000 };
                    if ($operation === 'add' || $operation === 'subtract') {
                        $this->assertLessThanOrEqual($limit, $problem['left']);
                        $this->assertLessThanOrEqual($limit, $answer);
                    }
                }
            }
        }
        $recent = [];
        for ($i = 0; $i < 40; $i++) {
            $problem = $generator->generate('medium', ['multiply', 'divide'], $recent);
            $this->assertContains($problem['operation'], ['multiply', 'divide']);
            $this->assertNotContains($problem, $recent);
            $recent = array_slice([...$recent, $problem], -5);
        }
    }
}
