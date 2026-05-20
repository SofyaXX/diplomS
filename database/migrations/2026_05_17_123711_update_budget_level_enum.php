<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            // Меняем тип колонки с ENUM на VARCHAR (более гибкий)
            $table->string('budget_level', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            // Возвращаем обратно к ENUM (но лучше не надо)
            $table->enum('budget_level', ['low', 'middle', 'high'])->nullable()->change();
        });
    }
};