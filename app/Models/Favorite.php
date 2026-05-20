<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    use HasFactory;

    protected $table = 'favorites';
    protected $primaryKey = 'favorite_id';
    
    protected $fillable = [
        'user_id',
        'program_id',
    ];
    
    // Отключаем автоматические поля updated_at (нам нужно только created_at)
    // Но в таблице есть updated_at, оставим как есть
    
    /**
     * Связь: Запись избранного принадлежит пользователю
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    
    /**
     * Связь: Запись избранного принадлежит программе
     */
    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id', 'program_id');
    }
}