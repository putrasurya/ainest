<?php

namespace Database\Factories;

use App\Enums\AiTypeEnum;
use App\Models\Prompt;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class PromptFactory extends Factory
{
    protected $model = Prompt::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->text(),
            'description' => $this->faker->paragraph(),
            'prompt' => $this->faker->paragraph(),
            'input_name' => ['subject'],
            'input_label' => ['Write Subject'],
            'input_type' => ['text'],
            'input_options' => [''],
            'is_private' => false,
            'ai_type' => AiTypeEnum::Text,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
