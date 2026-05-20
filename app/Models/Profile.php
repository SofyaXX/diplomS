<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    // Таблица
    protected $table = 'profiles';
    
    // Первичный ключ
    protected $primaryKey = 'profile_id';
    
    // Поля для массового заполнения
   protected $fillable = [
    'user_id',
    'current_education_level',
    'target_education_level',
    'favorite_subjects',
    'desired_career',
    'budget_level',
    'city',
    'education_level',
    'study_form',
    'ready_to_relocate',
    'average_grade',
    'total_ege_score',
    'ege_scores',
    'questionnaire_data',
];
    
    // Поля, которые нужно преобразовать в нужные типы
   protected $casts = [
    'favorite_subjects' => 'array',
    'study_form' => 'array',
    'ege_scores' => 'array',
    'ready_to_relocate' => 'boolean',
    'average_grade' => 'decimal:1',
    'target_education_level' => 'string',  // ← ДОБАВЬТЕ ЭТУ СТРОКУ
    'current_education_level' => 'string', // ← И ЭТУ
    'desired_career' => 'array',  // ← ДОБАВЬ ЭТУ СТРОКУ
];
    

    /**
     * Связь: Профиль принадлежит ОДНОМУ пользователю
     * Обратная связь к User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}