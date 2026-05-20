<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->enum('study_form', ['full-time', 'part-time', 'extramural', 'distance'])
                  ->default('full-time')
                  ->after('duration_of_training')
                  ->comment('full-time=очная, part-time=очно-заочная, extramural=заочная, distance=дистанционная');
        });
    }

    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->dropColumn('study_form');
        });
    }
};