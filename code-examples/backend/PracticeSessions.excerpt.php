<?php

namespace App\Services\Practice;

use App\Models\PracticeSession;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class PracticeSessions
{
    public function __construct(private TrainerCatalog $catalog) {}

    public function create(User $user, array $data): array
    {
        $data['settings'] = $this->catalog->trainer($data['trainer'])->settings($data['settings']);
        $data['target_count'] = $data['format'] === 'target' ? (int) $data['target_count'] : null;
        $session = DB::transaction(function () use ($user, $data): PracticeSession {
            User::whereKey($user->id)->lockForUpdate()->firstOrFail();
            $session = PracticeSession::where('user_id', $user->id)->where('request_id', $data['request_id'])->first();
            if ($session) {
                foreach (['trainer', 'mode', 'difficulty', 'format', 'settings', 'target_count'] as $key) {
                    abort_unless($session->$key === $data[$key], 409, __('fractions.conflict'));
                }
            } else {
                $session = PracticeSession::create([...$data, 'user_id' => $user->id, 'started_at' => now()]);
                $session->refresh();
                $this->createExercise($user, $session);
            }
            return $session;
        }, 3);
        // Read after releasing the user lock: session actions lock the session first.
        return $this->show($user, $session->id);
    }
}
