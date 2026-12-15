<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'matricule' => 'UCAC'.fake()->unique()->numerify('######'),
            'nom' => fake()->lastName(),
            'prenom' => fake()->firstName(),
            'date_naissance' => fake()->date(),
            'filiere' => fake()->randomElement(['LIG', 'LMI', 'LEG']),
        ];
    }
}
