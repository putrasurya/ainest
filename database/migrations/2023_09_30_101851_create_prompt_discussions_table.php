<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('prompt_discussions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->text('comment');
            $table->ulid('parent_id')->nullable();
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

        Schema::table('prompt_discussions', function (Blueprint $table) {
            $table->foreign('parent_id')
                ->references('id')
                ->on('prompt_discussions')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prompt_discussions');
    }
};
