<?php

namespace Database\Factories;

use App\Models\MembershipPlan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class MembershipPlanFactory extends Factory
{
    protected $model = MembershipPlan::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'duration_count' => $this->faker->randomNumber(),
            'duration_metric' => $this->faker->word(),
            'words_quota' => $this->faker->randomNumber(),
            'tokens_quota' => $this->faker->randomNumber(),
            'description' => $this->faker->text(),
            'price' => $this->faker->randomDigitNotNull(),
            'price_decimal' => $this->faker->randomDigitNotNull(),
            'discount_price' => $this->faker->randomDigit(),
            'discount_price_decimal' => $this->faker->randomDigit(),
            'currency' => 'USD',
            'currency_symbol' => '$',
            'is_recommended' => $this->faker->boolean(),
            'can_repeat_order' => $this->faker->boolean(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
