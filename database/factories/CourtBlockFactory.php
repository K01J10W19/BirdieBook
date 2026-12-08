<?php

namespace Database\Factories;

use App\Models\Court;
use App\Models\CourtBlock;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourtBlock>
 */
class CourtBlockFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'court_id' => Court::factory(),
            'block_date' => fake()->dateTimeBetween('+1 day', '+14 days')->format('Y-m-d'),
            'start_time' => '08:00:00',
            'end_time' => '10:00:00',
            'reason' => 'Floor maintenance',
            'created_by' => User::factory()->admin(),
        ];
    }
}
