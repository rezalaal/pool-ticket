<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Ticket;
use App\Models\Tariff;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        $tariff = Tariff::factory()->create();

        $people = $this->faker->numberBetween(1, 6);

        return [
            'tariff_id' => $tariff->id,
            'people_count' => $people,
            'total_amount' => $tariff->price_per_person * $people,
            'printed_at' => null,
        ];
    }
}
