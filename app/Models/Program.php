<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Program extends Model
{
    use HasFactory;

    protected $table = 'programs';
    protected $primaryKey = 'program_id';
    
    protected $fillable = [
        'university_id',
        'name',
        'code',
        'description',
        'exams',
        'budget_places',
        'price',
        'duration_of_training',
        'study_form', // ← ДОБАВИТЬ ЭТУ СТРОКУ
    ];
    
    protected $casts = [
        'exams' => 'array',        // JSON -> массив PHP
        'budget_places' => 'integer',
        'price' => 'integer',
        'duration_of_training' => 'integer',
    ];

    /**
     * Связь: Направление принадлежит ОДНОМУ вузу
     */
    public function university()
    {
        return $this->belongsTo(University::class, 'university_id', 'university_id');
    }

    /**
     * Связь: Программу могут добавить в избранное МНОГИЕ пользователи
     */
    public function favoritedBy()
{
    return $this->belongsToMany(User::class, 'favorites', 'program_id', 'user_id')
                ->withTimestamps();
}
public function isFavoritedByUser($userId)
{
    return DB::table('favorites')
        ->where('user_id', $userId)
        ->where('program_id', $this->program_id)
        ->exists();
}
}