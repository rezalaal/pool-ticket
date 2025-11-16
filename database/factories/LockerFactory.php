<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Locker;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Locker>
 */
class LockerFactory extends Factory
{
    protected $model = Locker::class;

    public function definition(): array
    {
        static $number = 1;

        return [
            'number' => $number++,
            'is_available' => true,
            'is_active'   => $this->faker->boolean(85),
        ];
    }
}
