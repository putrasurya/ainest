<?php

namespace Database\Factories;

use App\Models\MembershipUserPlan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class MembershipUserPlanFactory extends Factory
{
    protected $model = MembershipUserPlan::class;

    public function definition(): array
    {
        return [
            'words_used' => $this->faker->randomNumber(),
            'tokens_used' => $this->faker->randomNumber(),
            'expiration_at' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
