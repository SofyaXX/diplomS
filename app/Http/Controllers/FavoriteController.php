<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FavoriteController extends Controller
{
    // Страница избранного
    public function index()
    {
        $favorites = auth()->user()->favoritePrograms()->with('university')->get();
        return view('favorites.index', compact('favorites'));
    }
    
    // Добавление в избранное
    public function add($programId)
{
    $user = auth()->user();
    
    $program = Program::find($programId);
    
    if (!$program) {
        return response()->json([
            'status' => 'error',
            'message' => 'Программа не найдена'
        ], 404);
    }
    
    // Используем прямой запрос к таблице favorites
    $exists = DB::table('favorites')
        ->where('user_id', $user->id)
        ->where('program_id', $programId)
        ->exists();
    
    if ($exists) {
        return response()->json([
            'status' => 'error',
            'message' => 'Already in favorites'
        ], 400);
    }
    
    $user->favoritePrograms()->attach($programId);
    
    return response()->json([
        'status' => 'added',
        'message' => 'Программа добавлена в избранное'
    ]);
}
    
    // Удаление из избранного
    public function remove($programId)
    {
        $user = auth()->user();
        
        // Удаляем
        $user->favoritePrograms()->detach($programId);
        
        return response()->json([
            'status' => 'removed',
            'message' => 'Программа удалена из избранного'
        ]);
    }
}