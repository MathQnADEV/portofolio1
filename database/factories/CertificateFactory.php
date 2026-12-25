<?php

namespace Database\Factories;

use App\Models\Certificate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Certificate>
 */
class CertificateFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => ['id' => fake()->sentence(4)],
            'issuer' => fake()->company(),
            'issued_on' => fake()->dateTimeBetween('-3 years', '-1 day')->format('Y-m-d'),
            'expires_on' => null,
            'credential_id' => fake()->bothify('??######'),
            'credential_url' => fake()->url(),
        ];
    }

    public function published(): static
    {
        return $this->state(['published_at' => now()]);
    }
}
