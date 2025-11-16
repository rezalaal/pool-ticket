<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Tariff;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tariff>
 */
class TariffFactory extends Factory
{
    protected $model = Tariff::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement([
                'عادی',
                'ویژه',
                'کودک',
                'مهمان',
                'ویژه آخر هفته',
            ]),
            'price_per_person' => $this->faker->numberBetween(50000, 200000),
            'is_active' => true,
        ];
    }
}
