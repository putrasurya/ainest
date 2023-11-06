<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('prompts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('ai_type');
            $table->text('prompt');
            $table->json('input_name')->nullable();
            $table->json('input_label')->nullable();
            $table->json('input_type')->nullable();
            $table->json('input_options')->nullable();
            $table->json('chat_training')->nullable();
            $table->boolean('is_featured')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prompts');
    }
};
