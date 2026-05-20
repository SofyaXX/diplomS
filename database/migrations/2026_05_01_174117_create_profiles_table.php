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
        Schema::create('profiles', function (Blueprint $table) {
            // Первичный ключ
            $table->id('profile_id');
            
            // Внешний ключ на таблицу users (связь 1:1)
            $table->foreignId('user_id')
                  ->constrained('users', 'id')
                  ->onDelete('cascade')
                  ->unique(); // один пользователь = один профиль
            
            // Любимые школьные предметы (храним как JSON-массив)
            // Например: ["математика", "информатика"]
            $table->json('favorite_subjects')->nullable();
            
            // Желаемая карьерная сфера или профессия
            // Например: "Программист", "Врач", "Дизайнер"
            $table->string('desired_career', 255)->nullable();
            
            // Уровень бюджета: low (низкий), middle (средний), high (высокий)
            $table->enum('budget_level', ['low', 'middle', 'high'])->nullable();
            
            // Желаемый город обучения
            $table->string('city', 100)->nullable();
            
            // Уровень образования: бакалавр, специалитет, СПО и т.д.
            $table->string('education_level', 50)->nullable();
            
            // Форма обучения (может быть несколько, храним как JSON)
            // Например: ["очная", "заочная"]
            $table->json('study_form')->nullable();
            
            // Готовность к переезду (0 = нет, 1 = да)
            $table->boolean('ready_to_relocate')->default(false);
            
            // Временные метки (created_at, updated_at)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};