<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake('ar_EG')->name(),

            'phone' => '01' .
                fake()->randomElement(['0', '1', '2', '5']) .
                fake()->numerify('########'),

            'gender' => fake()->randomElement([
                'male',
                'female'
            ]),

            'date_of_birth' => fake()->dateTimeBetween(
                '-70 years',
                '-5 years'
            ),

            'address' => fake('ar_EG')->city(),
        ];
    }
}
