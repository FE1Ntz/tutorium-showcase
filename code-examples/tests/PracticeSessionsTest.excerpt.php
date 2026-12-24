<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\ArithmeticAttempt;
use App\Models\FractionAttempt;
use App\Models\PracticeSession;
use App\Models\User;
use App\Services\Practice\ArithmeticGenerator;
use App\Services\Practice\FractionSteps;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class PracticeSessionsTest extends TestCase
{
    use RefreshDatabase;

    private function student(): User
    {
        $user = User::factory()->create(['role' => UserRole::Student]);
        $this->actingAs($user);
        return $user;
    }

    private function sessionOptions(string $trainer = 'arithmetic', string $mode = 'practice', string $format = 'free'): array
    {
        return ['request_id' => (string) Str::uuid(), 'trainer' => $trainer, 'mode' => $mode, 'difficulty' => 'easy',
            'format' => $format, ...($format === 'target' ? ['target_count' => 5] : []),
            'settings' => $trainer === 'arithmetic' ? ['operations' => ['add', 'multiply']] : ['operation' => 'mixed', 'denominators' => 'different']];
    }

    private function action(array $state, string $action, mixed $answer = null, ?string $uuid = null)
    {
        return $this->postJson('/api/practice/sessions/'.$state['session']['id'].'/actions', [
            'request_id' => $uuid ?? (string) Str::uuid(), 'version' => $state['session']['version'], 'exercise_id' => $state['exercise']['id'], 'action' => $action,
            ...($action === 'answer' ? ['answer' => $answer] : []),
        ]);
    }

    private function solve(array $state): array
    {
        $attempt = $state['exercise']['attempt'];
        if ($attempt['trainer'] === 'arithmetic') {
            return $this->action($state, 'answer', app(ArithmeticGenerator::class)->answer($attempt['problem']))->assertOk()->json();
        }
        while (!$state['exercise']['attempt']['completed_at']) {
            $attempt = $state['exercise']['attempt'];
            $answer = app(FractionSteps::class)->solution($attempt['problem'], $attempt['stage'], $attempt['confirmed']);
            $state = $this->action($state, 'answer', $answer)->assertOk()->json();
        }
        return $state;
    }

    public function test_wrong_correct_and_next_requests_are_idempotent_and_statistics_are_authoritative(): void
    {
        $this->student();
        $state = $this->postJson('/api/practice/sessions', $this->sessionOptions())->assertCreated()->json();
        $before = $state;
        $uuid = (string) Str::uuid();
        $state = $this->action($before, 'answer', 99999, $uuid)->assertOk()->assertJsonPath('session.statistics.errors', 1)->assertJsonPath('session.statistics.completed', 0)->json();
        $this->assertSame($state, $this->action($before, 'answer', 99999, $uuid)->assertOk()->json());
        $this->action($before, 'answer', 1, $uuid)->assertConflict();
        $this->action($before, 'answer', 1)->assertConflict();
        $state = $this->solve($state);
        $this->assertSame(1, $state['session']['statistics']['completed']);
        $this->assertSame(50.0, (float) $state['session']['statistics']['accuracy']);
        $this->assertSame(0, $state['session']['statistics']['streak']);
        $before = $state;
        $uuid = (string) Str::uuid();
        $state = $this->action($before, 'next', uuid: $uuid)->assertOk()->assertJsonPath('exercise.position', 2)->json();
        $this->assertSame($state, $this->action($before, 'next', uuid: $uuid)->assertOk()->json());
        $this->assertDatabaseCount('arithmetic_attempts', 2);
        $state = $this->solve($state);
        $this->assertSame(66.7, (float) $state['session']['statistics']['accuracy']);
        $this->assertSame(1, $state['session']['statistics']['best_streak']);
        $this->getJson('/api/practice/overview?timezone=Europe%2FWarsaw')->assertOk()->assertJsonPath('statistics.today', 2)->assertJsonPath('statistics.accuracy', 66.7)->assertJsonPath('active.id', $state['session']['id']);
    }
}
