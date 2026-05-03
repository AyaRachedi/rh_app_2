<?php

namespace Database\Factories;

use App\Models\Apprenti;
use Illuminate\Database\Eloquent\Factories\Factory;

class ApprentiFactory extends Factory
{
    protected $model = Apprenti::class;

    public function definition(): array
    {
        return [
            'nom' => $this->faker->lastName(),
            'prenom' => $this->faker->firstName(),
            'email' => $this->faker->unique()->safeEmail(),
            'date_naissance' => $this->faker->date(),
            'telephone' => $this->faker->phoneNumber(),
            'specialite' => $this->faker->word(),
            'niveau' => $this->faker->word(),
            'photo' => $this->faker->image(),
            'statut' => $this->faker->randomElement([
                'actif',
                'inactif',
            ]),
        ];
    }
}
