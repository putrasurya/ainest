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
        Schema::table('prompts', function (Blueprint $table) {
            $table->removeColumn('chat_training');
            $table->json('chat_training_set_roles')->nullable();
            $table->json('chat_training_set_contents')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prompts', function (Blueprint $table) {
            $table->json('chat_training');
            $table->removeColumn('chat_training_set_roles');
            $table->removeColumn('chat_training_set_contents');
        });
    }
};
