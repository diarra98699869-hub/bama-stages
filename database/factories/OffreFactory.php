<?php

namespace Database\Factories;

use App\Models\Offre;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OffreFactory extends Factory
{
    protected $model = Offre::class;

    public function definition(): array
    {
        return [
            'titre_offre' => $this->faker->jobTitle(),
            'desc_offre' => $this->faker->paragraphs(3, asText: true),
            'entreprise_id' => User::factory()->create(['role_user' => 'Entreprise'])->id,
        ];
    }
}
