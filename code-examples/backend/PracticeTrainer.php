<?php

namespace App\Services\Practice\Trainers;

use App\Models\User;

interface PracticeTrainer
{
    public function settings(array $settings): array;
    public function create(User $user, array $options): array;
    public function show(User $user, int $attempt): array;
    public function act(User $user, array $attempt, string $action, array $data): array;
}
