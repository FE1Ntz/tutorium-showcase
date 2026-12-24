<?php

namespace App\Services\Practice;

use App\Services\Practice\Trainers\DecimalTrainer;
use App\Services\Practice\Trainers\FractionTrainer;
use App\Services\Practice\Trainers\GcdTrainer;
use App\Services\Practice\Trainers\IntegerTrainer;
use App\Services\Practice\Trainers\LcmTrainer;
use App\Services\Practice\Trainers\PowerTrainer;
use App\Services\Practice\Trainers\PracticeTrainer;

final class TrainerCatalog
{
    private const TRAINERS = [
        'fractions' => ['class' => FractionTrainer::class, 'symbol' => '½', 'steps' => true, 'table' => 'fraction_attempts'],
        'arithmetic' => ['class' => IntegerTrainer::class, 'symbol' => '×', 'steps' => false, 'table' => 'arithmetic_attempts'],
        'decimals' => ['class' => DecimalTrainer::class, 'symbol' => ',5', 'steps' => false, 'table' => 'decimal_attempts'],
        'powers' => ['class' => PowerTrainer::class, 'symbol' => 'aⁿ', 'steps' => false, 'table' => 'power_attempts'],
        'gcd' => ['class' => GcdTrainer::class, 'symbol' => '∣', 'steps' => false, 'table' => 'divisor_attempts'],
        'lcm' => ['class' => LcmTrainer::class, 'symbol' => '⋮', 'steps' => false, 'table' => 'divisor_attempts'],
    ];

    /** Every attempts table once: the gcd and lcm trainers share one. */
    public static function tables(): array
    {
        return array_values(array_unique(array_map(fn (array $trainer) => $trainer['table'], self::TRAINERS)));
    }

    public static function ids(): array
    {
        return array_keys(self::TRAINERS);
    }

    public function table(string $id): string
    {
        abort_unless(isset(self::TRAINERS[$id]), 404);
        return self::TRAINERS[$id]['table'];
    }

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
