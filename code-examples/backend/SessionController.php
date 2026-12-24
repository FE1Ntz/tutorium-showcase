<?php

namespace App\Http\Controllers\Practice;

use App\Http\Controllers\Controller;
use App\Services\Practice\FractionSteps;
use App\Services\Practice\PracticeCenter;
use App\Services\Practice\PracticeSessions;
use App\Services\Practice\TrainerCatalog;
use App\Services\Practice\Trainers\DivisorTrainer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class SessionController extends Controller
{
    public function __construct(private PracticeSessions $sessions, private PracticeCenter $center, private TrainerCatalog $catalog) {}

    private function authorizeStudent(Request $request): void
    {
        abort_unless($request->user()?->isStudent(), 403);
    }

    public function catalog(Request $request): JsonResponse
    {
        $this->authorizeStudent($request);
        return response()->json(['trainers' => $this->catalog->all()]);
    }

    public function overview(Request $request): JsonResponse
    {
        $this->authorizeStudent($request);
        $this->sessions->expireIdle($request->user());
        $data = $request->validate(['timezone' => ['sometimes', 'timezone']]);
        return response()->json($this->center->overview($request->user(), $data['timezone'] ?? config('app.timezone')));
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorizeStudent($request);
        $this->sessions->expireIdle($request->user());
        $data = $request->validate(['page' => ['sometimes', 'integer', 'min:1', 'max:100000']]);
        return response()->json($this->center->history($request->user(), (int) ($data['page'] ?? 1)));
    }

    public function store(Request $request): JsonResponse
    {
        $this->authorizeStudent($request);
        $this->sessions->expireIdle($request->user());
        $data = $request->validate([
            'request_id' => ['required', 'uuid'], 'trainer' => ['required', 'string', 'max:32'],
            'mode' => ['required', Rule::in(['learn', 'practice'])], 'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard', PracticeSessions::PROGRESSIVE])],
            'settings' => ['required', 'array'], 'format' => ['required', Rule::in(['free', 'target'])],
            'target_count' => ['required_if:format,target', 'prohibited_unless:format,target', 'integer', Rule::in([5, 10, 20, 50])],
        ]);
        return response()->json($this->sessions->create($request->user(), $data), 201);
    }

    public function show(Request $request, int $session): JsonResponse
    {
        $this->authorizeStudent($request);
        $this->sessions->expireIdle($request->user());
        $data = $request->validate(['step' => ['sometimes', Rule::in(FractionSteps::ALL_STAGES)]]);
        return response()->json($this->sessions->show($request->user(), $session, $data['step'] ?? null));
    }

    public function action(Request $request, int $session): JsonResponse
    {
        $this->authorizeStudent($request);
        $this->sessions->expireIdle($request->user());
        $data = $request->validate([
            'request_id' => ['required', 'uuid'], 'version' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'exercise_id' => ['required', 'integer', 'min:1'], 'action' => ['required', Rule::in(['answer', 'hint', 'breakdown', 'next', 'finish'])],
            'answer' => ['required_if:action,answer', 'prohibited_unless:action,answer'],
            'correct' => ['prohibited'], 'statistics' => ['prohibited'], 'completed' => ['prohibited'], 'errors' => ['prohibited'], 'hints' => ['prohibited'],
        ]);
        return response()->json($this->sessions->action($request->user(), $session, $data));
    }

    public function partition(Request $request, int $session): JsonResponse
    {
        $this->authorizeStudent($request);
        $this->sessions->expireIdle($request->user());
        $data = $request->validate([
            'exercise_id' => ['required', 'integer', 'min:1'], 'denominator' => ['required', 'integer', 'min:1', 'max:'.FractionSteps::MAX_DENOMINATOR],
        ]);
        return response()->json($this->sessions->partition($request->user(), $session, (int) $data['exercise_id'], (int) $data['denominator']));
    }

    public function materials(Request $request, int $session): JsonResponse
    {
        $this->authorizeStudent($request);
        $this->sessions->expireIdle($request->user());
        $data = $request->validate(['exercise_id' => ['required', 'integer', 'min:1'], 'code' => ['sometimes', 'string', 'max:40']]);
        return response()->json($this->sessions->materials($request->user(), $session, (int) $data['exercise_id'], $data['code'] ?? null));
    }

    public function reading(Request $request, int $session): Response
    {
        $this->authorizeStudent($request);
        $this->sessions->expireIdle($request->user());
        $data = $request->validate(['exercise_id' => ['required', 'integer', 'min:1']]);
        $this->sessions->reading($request->user(), $session, (int) $data['exercise_id']);
        return response()->noContent();
    }

    public function details(Request $request, int $session): JsonResponse
    {
        $this->authorizeStudent($request);
        $this->sessions->expireIdle($request->user());
        $data = $request->validate(['page' => ['sometimes', 'integer', 'min:1', 'max:100000']]);
        return response()->json($this->sessions->details($request->user(), $session, (int) ($data['page'] ?? 1)));
    }
}
