<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Str;
use OpenAI\Laravel\Facades\OpenAI;

trait HasOpenAI
{
//
//
//    /**
//     * initialize empty array key value for user input from input_name array
//     *
//     * @return Attribute
//     */
//    public function openaiUserInput(): Attribute
//    {
//        return Attribute::get(fn () => array_fill_keys($this->input_name, ''));
//    }
//
//    public function openaiPrompt(): string
//    {
//        $prompt = '';
//
//        foreach ($this->openai_user_input as $name => $value) {
//            $prompt = Str::replace('{{'.$name.'}}', $value, $this->prompt);
//        }
//
//        return $prompt;
//    }
//
//    public function openaiResult(): Attribute
//    {
//        return Attribute::make(
//            get: fn (string $value) => $value,
//            set: fn (string $value) => $value
//        );
//    }
//
//    public function openaiGenerate()
//    {
//        dd($this->openai_user_input);
//        dd($this->openai_prompt);
//        return;
//        $response = OpenAI::completions()->create([
//            'model' => 'gpt-3.5-turbo-instruct',
//            'prompt' => $this->openai_prompt,
//            'max_tokens' => 1000,
//            'temperature' => 0.5
//        ]);
//
//        dd($response);
//
////        $this->openai_result = $response;
//    }
}
