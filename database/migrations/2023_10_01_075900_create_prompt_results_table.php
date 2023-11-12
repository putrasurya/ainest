<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('prompt_results', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('gpt_model');
            $table->text('result');
            $table->string('image_dimension')->nullable();
            $table->json('messages')->nullable();
            $table->integer('total_words');
            $table->integer('total_tokens');
            $table->integer('tokens_prompt');
            $table->integer('tokens_completion');
            $table->string('completion_finish_reason');
            $table->json('user_input_log');
            $table->softDeletes();
            $table->timestamps();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('prompt_id')
                ->constrained()
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prompt_results');
    }
};
