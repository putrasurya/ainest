<?php

namespace Database\Factories;

use App\Models\UserTokenLog;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class UserTokenLogFactory extends Factory
{
    protected $model = UserTokenLog::class;

    public function definition(): array
    {
        return [
            'token' => Str::random(10),
            'token_sign' => Str::random(10),
            'related_table' => $this->faker->word(),
            'related_id' => $this->faker->randomNumber(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
