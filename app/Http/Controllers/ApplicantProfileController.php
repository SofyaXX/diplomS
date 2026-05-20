<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use App\Models\University;

class ApplicantProfileController extends Controller
{
    /**
     * Показать форму анкеты (6 вопросов)
     */
  public function edit()
{
    $profile = auth()->user()->profile ?? new Profile();
    
    // Получаем уникальные города из таблицы universities, где есть вузы
    $availableCities = University::select('city')
        ->distinct()
        ->orderBy('city')
        ->pluck('city')
        ->toArray();
    
    return view('applicant.profile.edit', compact('profile', 'availableCities'));
}

    /**
     * Сохранить/обновить анкету
     */
    public function update(Request $request)
{
    $validated = $request->validate([
        'favorite_subjects' => 'nullable|array',
        'favorite_subjects.*' => 'string',
        'desired_career' => 'nullable|string|max:255',
        'budget_level' => 'nullable|in:low,middle,high',
        'education_level' => 'nullable|string|max:50',
        'study_form' => 'nullable|array',
        'study_form.*' => 'string',
        'city' => 'nullable|string|max:100',
        'custom_city' => 'nullable|string|max:100',
        'ready_to_relocate' => 'nullable|boolean',
    ]);
    
    // Обработка города: если выбран "Другой город" — берем custom_city
    $city = $request->city;
    if ($city === 'other' && $request->custom_city) {
        $city = $request->custom_city;
    }
    
    // Преобразуем массивы в JSON
    $favoriteSubjects = $validated['favorite_subjects'] ?? [];
    $studyForm = $validated['study_form'] ?? [];
    
    $profileData = [
        'user_id' => auth()->id(),
        'favorite_subjects' => !empty($favoriteSubjects) ? json_encode($favoriteSubjects) : null,
        'desired_career' => $validated['desired_career'] ?? null,
        'budget_level' => $validated['budget_level'] ?? null,
        'city' => $city,
        'education_level' => $validated['education_level'] ?? null,
        'study_form' => !empty($studyForm) ? json_encode($studyForm) : null,
        'ready_to_relocate' => $validated['ready_to_relocate'] ?? false,
    ];
    
    $profile = auth()->user()->profile;
    
    if ($profile) {
        $profile->update($profileData);
    } else {
        Profile::create($profileData);
    }
    
    return redirect()->route('recommendations.index')
                     ->with('success', 'Анкета сохранена! Вот ваши рекомендации.');
}

    /**
     * Показать личный кабинет абитуриента
     */
    public function index()
    {
        $user = auth()->user();
        $profile = $user->profile;
        $favoritesCount = $user->favoritePrograms()->count();
        $recommendationsCount = $user->recommendations()->count();

        return view('applicant.profile.index', compact('user', 'profile', 'favoritesCount', 'recommendationsCount'));
    }
}