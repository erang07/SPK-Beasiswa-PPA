<?php

namespace Database\Factories;

use App\Models\Periode;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Form>
 */
class FormFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $achNumber = [0, 1, 2];
        $periodeNumber = [1, 2];
        $salaryNumber = [0.5, 2.5, 5.0, 7.05, 10.0];

        $ktm = $this->faker->image(storage_path('app/public/ktm'), 400, 300, null, false);
        $proof_achievement = $this->faker->image(storage_path('app/public/proof_achievement'),  400, 300, null, false);
        $proof_beasiswa = $this->faker->image(storage_path('app/public/proof_beasiswa'),  400, 300, null, false);
        $proof_salary = $this->faker->image(storage_path('app/public/proof_salary'),  400, 300, null, false);
        $recommendation = $this->faker->image(storage_path('app/public/recommendation'),  400, 300, null, false);
        $kk = $this->faker->image(storage_path('app/public/kk'),  400, 300, null, false);
        $transcript_ipk = $this->faker->image(storage_path('app/public/transcript_ipk'),  400, 300, null, false);

        return [
            'user_id' => function () {
                return User::factory()->create()->id;
            },
            'periode_id' => fake()->randomElement($periodeNumber),
            'ipk' => fake()->randomFloat(3, 3.5, 4.0),
            'achievement' => fake()->randomElement($achNumber),
            'salary' => fake()->randomElement($salaryNumber),
            'semester' => fake()->numberBetween(2, 8),
            'status' => 'accept',
            'ktm' => $ktm,
            'proof_achievement' => $proof_achievement,
            'proof_beasiswa' => $proof_beasiswa,
            'proof_salary' => $proof_salary,
            'recommendation' => $recommendation,
            'kk' => $kk,
            'transcript_ipk' => $transcript_ipk,
        ];
    }
}
