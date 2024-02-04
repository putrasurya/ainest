<?php

namespace Database\Factories;

use App\Models\Team;
use App\Models\Workbook;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Laravel\Jetstream\Features;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Workbook>
 */
class WorkbookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->text(),
            'content' => $this->faker->paragraph(),
            'user_id' => 1,
            'prompt_id' => 1
        ];
    }
}
