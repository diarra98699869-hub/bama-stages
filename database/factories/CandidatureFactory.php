<?php

namespace Database\Factories;

use App\Models\Candidature;
use App\Models\Offre;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CandidatureFactory extends Factory
{
    protected $model = Candidature::class;

    public function definition(): array
    {
        return [
            'stagiaire_id' => User::factory()->create(['role_user' => 'Stagiaire'])->id,
            'offre_id' => Offre::factory()->create()->id,
            'statut_cand' => $this->faker->randomElement(['en_attente', 'acceptee', 'rejetee']),
        ];
    }
}
