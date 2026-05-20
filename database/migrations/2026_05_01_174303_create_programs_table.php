<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id('program_id');
            
            // Внешний ключ на вуз
            $table->foreignId('university_id')
                  ->constrained('universities', 'university_id')
                  ->onDelete('cascade');
            
            // Название направления (например: "Программная инженерия")
            $table->string('name', 255);
            
            // Код специальности (например: "09.03.04")
            $table->string('code', 20);
            
            // Описание программы
            $table->text('description')->nullable();
            
            // Вступительные экзамены (ЕГЭ) как JSON
            // Например: ["русский язык", "математика", "информатика"]
            $table->json('exams')->nullable();
            
            // Количество бюджетных мест
            $table->integer('budget_places')->default(0);
            
            // Стоимость обучения в год (в рублях)
            $table->integer('price')->nullable();
            
            // Срок обучения в годах (например: 4)
            $table->integer('duration_of_training')->default(4);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};