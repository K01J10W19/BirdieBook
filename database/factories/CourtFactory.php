<?php

namespace Database\Factories;

use App\Enums\CourtTier;
use App\Models\Court;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Court>
 */
class CourtFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $code = fake()->unique()->bothify('C###');

        return [
            'code' => $code,
            'name' => "Court {$code}",
            'surface_type' => 'PVC',
            'tier' => CourtTier::Standard,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
