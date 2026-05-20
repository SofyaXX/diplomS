<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Телефон (после email)
            $table->string('tel', 20)->nullable()->after('email');
            
            // Дата рождения (после телефона)
            $table->date('date_of_birth')->nullable()->after('tel');
            
            // Роль: abiturient (абитуриент) или admin (администратор)
            // По умолчанию все новые пользователи — абитуриенты
            $table->enum('role', ['abiturient', 'admin'])->default('abiturient')->after('date_of_birth');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['tel', 'date_of_birth', 'role']);
        });
    }
};