<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('prompt_conversations', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('role');
            $table->text('content');
            $table->integer('token_consumed');
            $table->timestamps();
            $table->softDeletes();

            $table->string('prompt_result_id');
            $table->foreign('prompt_result_id')->references('id')->on('prompt_results')->onDelete('cascade')->onUpdate('cascade');

            $table->foreignId('user_id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('prompt_id')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prompt_conversations');
    }
};
