<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Таблица, с которой связана модель
    protected $table = 'users';
    
    // Первичный ключ
    protected $primaryKey = 'id';
    
    // Поля, которые можно массово заполнять (при создании/обновлении)
    protected $fillable = [
        'name',
        'email',
        'tel',
        'date_of_birth',
        'role',
        'password',
    ];
    
    // Поля, которые должны быть скрыты при выводе (например, в JSON)
    protected $hidden = [
        'password',
        'remember_token',
    ];
    
    // Поля, которые автоматически преобразуются в дату
    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth' => 'date',
    ];

    /**
     * Связь: У пользователя есть ОДИН профиль
     * Один-к-одному (1:1)
     */
    public function profile()
    {
        return $this->hasOne(Profile::class, 'user_id', 'id');
    }

    /**
     * Связь: Пользователь может добавить МНОГО программ в избранное
     * Многие-ко-многим (many-to-many) через промежуточную таблицу favorites
     */
    public function favoritePrograms()
    {
        return $this->belongsToMany(Program::class, 'favorites', 'user_id', 'program_id')
                    ->withTimestamps(); // автоматически заполняет created_at/updated_at в favorites
    }

    /**
     * Связь: У пользователя есть МНОГО рекомендаций
     * Один-ко-многим (1:M)
     */
    public function recommendations()
    {
        return $this->hasMany(Recommendation::class, 'user_id', 'id');
    }
}