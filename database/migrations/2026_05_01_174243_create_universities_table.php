<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('universities', function (Blueprint $table) {
            $table->id('university_id');
            
            // Название вуза (например: "МГУ им. Ломоносова")
            $table->string('name', 255);
            
            // Город расположения
            $table->string('city', 100);
            
            // Полное описание вуза (может быть длинным текстом)
            $table->text('description')->nullable();
            
            // Официальный сайт
            $table->string('website', 255)->nullable();
            
            // Рейтинг вуза (например: 4.5)
            $table->decimal('rating', 3, 2)->nullable();
            
            // Временные метки
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('universities');
    }
};