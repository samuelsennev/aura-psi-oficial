<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PsychologistModel>
 */
class PsychologistFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'                => $this->faker->name(),
            'service_description' => 'Teste teste teste teste teste teste teste',
            'crp'                 => '00/' . rand(11111, 99999),
            'approach'            => ['Comportamental', 'Psicanálise', 'Cognitivo'][random_int(0, 2)],
            'address'             => 'Rua Teste, 123. 12345678. Londrina - Paraná, Brasil',
            'phone'               => '4312345678',
            'profile_photo_path'  => null,
        ];
    }
}
