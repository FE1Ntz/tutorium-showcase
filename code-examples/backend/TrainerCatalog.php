<?php

namespace App\Services\Practice;

use App\Services\Practice\Trainers\FractionTrainer;
use App\Services\Practice\Trainers\IntegerTrainer;
use App\Services\Practice\Trainers\PracticeTrainer;

final class TrainerCatalog
{
    private const TRAINERS = [
        'fractions' => ['class' => FractionTrainer::class, 'symbol' => '½', 'steps' => true],
        'arithmetic' => ['class' => IntegerTrainer::class, 'symbol' => '×', 'steps' => false],
    ];

    public function trainer(string $id): PracticeTrainer
    {
        abort_unless(isset(self::TRAINERS[$id]), 404);
        return app(self::TRAINERS[$id]['class']);
    }

    public function entry(string $id): array
    {
        abort_unless(isset(self::TRAINERS[$id]), 404);
        return [
            'id' => $id, 'name' => __('practice.trainers.'.$id.'.name'), 'description' => __('practice.trainers.'.$id.'.description'),
            'short_description' => __('practice.trainers.'.$id.'.short_description'),
            'category' => 'arithmetic', 'category_name' => __('practice.arithmetic_category'),
            'symbol' => self::TRAINERS[$id]['symbol'], 'supports_steps' => self::TRAINERS[$id]['steps'],
            'modes' => ['learn', 'practice'], 'url' => '/practice/trainers/'.$id,
        ];
    }

    public function all(): array
    {
        return array_map($this->entry(...), array_keys(self::TRAINERS));
    }
}
