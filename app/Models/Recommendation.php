<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    use HasFactory;

    protected $table = 'recommendations';
    protected $primaryKey = 'recommendation_id';
    
    protected $fillable = [
        'user_id',
        'program_id',
        'relevance_score',
    ];
    
    protected $casts = [
        'relevance_score' => 'float',
    ];
    
    /**
     * Связь: Рекомендация принадлежит пользователю
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    
    /**
     * Связь: Рекомендация принадлежит программе
     */
    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id', 'program_id');
    }
}