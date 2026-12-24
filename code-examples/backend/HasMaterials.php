<?php

namespace App\Services\Practice\Trainers;

use App\Models\User;

/** A trainer whose open exercise has lessons to read. Asking for them is neither a hint nor a mistake. */
interface HasMaterials
{
    /**
     * @param  string|null  $code  the code of the last mistake, or its reason where the code is general
     * @return array{lessons: list<array>, start: ?array}
     */
    public function materials(User $user, int $attempt, ?string $code): array;
}
