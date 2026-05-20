<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id('favorite_id');
            
            // Внешний ключ на пользователя
            $table->foreignId('user_id')
                  ->constrained('users', 'id')
                  ->onDelete('cascade');
            
            // Внешний ключ на программу
            $table->foreignId('program_id')
                  ->constrained('programs', 'program_id')
                  ->onDelete('cascade');
            
            // Чтобы один пользователь не добавил одну программу дважды
            $table->unique(['user_id', 'program_id']);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};