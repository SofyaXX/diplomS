<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\University;
use App\Models\Program;

class AdminController extends Controller
{
    public function dashboard()
    {
        $usersCount = User::count();
        $universitiesCount = University::count();
        $programsCount = Program::count();
        
        // Все пользователи с пагинацией (по 15 на страницу)
        $allUsers = User::latest()->paginate(15);
        
        return view('admin.dashboard', compact('usersCount', 'universitiesCount', 'programsCount', 'allUsers'));
    }
    
    public function destroyUser(User $user)
    {
        // Не даём удалить самого себя
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.dashboard')
                             ->with('error', 'Вы не можете удалить свой собственный аккаунт.');
        }
        
        // Удаляем связанные данные (профиль, избранное, рекомендации)
        $user->profile()->delete();
        $user->favoritePrograms()->detach();
        $user->recommendations()->delete();
        
        // Удаляем пользователя
        $user->delete();
        
        return redirect()->route('admin.dashboard')
                         ->with('success', 'Пользователь "' . $user->name . '" успешно удалён.');
    }
}