<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            // Добавляем новые поля (если их ещё нет)
            if (!Schema::hasColumn('profiles', 'current_education_level')) {
                $table->enum('current_education_level', ['school', 'spo', 'bachelor', 'specialist', 'master', 'postgraduate'])->nullable()->after('user_id');
            }
            
            if (!Schema::hasColumn('profiles', 'target_education_level')) {
                $table->enum('target_education_level', ['spo', 'bachelor', 'specialist', 'master', 'postgraduate'])->nullable()->after('current_education_level');
            }
            
            if (!Schema::hasColumn('profiles', 'average_grade')) {
                $table->decimal('average_grade', 3, 1)->nullable()->after('desired_career');
            }
            
            if (!Schema::hasColumn('profiles', 'total_ege_score')) {
                $table->integer('total_ege_score')->nullable()->after('average_grade');
            }
            
            if (!Schema::hasColumn('profiles', 'ege_scores')) {
                $table->json('ege_scores')->nullable()->after('total_ege_score');
            }
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn([
                'current_education_level',
                'target_education_level',
                'average_grade',
                'total_ege_score',
                'ege_scores'
            ]);
        });
    }
};