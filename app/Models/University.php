<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    use HasFactory;

    protected $table = 'universities';
    protected $primaryKey = 'university_id';
    
    protected $fillable = [
        'name',
        'city',
        'description',
        'website',
        'rating',
    ];
    
    protected $casts = [
        'rating' => 'decimal:2',
    ];

    /**
     * Связь: Один вуз имеет МНОГО направлений подготовки
     */
    public function programs()
    {
        return $this->hasMany(Program::class, 'university_id', 'university_id');
    }
}