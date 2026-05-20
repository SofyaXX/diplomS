<?php

use App\Http\Controllers\ApplicantProfileController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UniversityController as AdminUniversityController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\ProgramCatalogController;
use App\Http\Controllers\QuestionnaireController;
use App\Http\Controllers\UniversityCatalogController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/search', [PageController::class, 'search'])->name('search');

// Стандартные маршруты аутентификации Laravel
require __DIR__.'/auth.php';

// Просмотр вузов и программ — доступно всем!
Route::get('/universities/{university}', [UniversityController::class, 'show'])->name('universities.show');
Route::get('/programs/{program}', [ProgramController::class, 'show'])->name('programs.show');

// Страница каталога вузов (доступна всем)
Route::get('/universities', [UniversityCatalogController::class, 'index'])->name('universities.index');
Route::get('/universities/{university}', [UniversityCatalogController::class, 'show'])->name('universities.show');


// Страница каталога специальностей (доступна всем)
Route::get('/programs', [ProgramCatalogController::class, 'index'])->name('programs.index');
Route::get('/programs/{program}', [ProgramCatalogController::class, 'show'])->name('programs.show');

// Маршруты для авторизованных пользователей
Route::middleware('auth')->group(function () {
    // Анкета абитуриента
    Route::get('/applicant/profile', [ApplicantProfileController::class, 'index'])->name('applicant.profile.index');
    Route::get('/applicant/profile/edit', [ApplicantProfileController::class, 'edit'])->name('applicant.profile.edit');
    Route::post('/applicant/profile/update', [ApplicantProfileController::class, 'update'])->name('applicant.profile.update');
    
    // Рекомендации
    Route::get('/recommendations', [RecommendationController::class, 'index'])->name('recommendations.index');
    Route::get('/recommendations/generate', [RecommendationController::class, 'generate'])->name('recommendations.generate');
    
    // Избранное
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/favorites/{program}/add', [FavoriteController::class, 'add'])->name('favorites.add');
    Route::delete('/favorites/{program}/remove', [FavoriteController::class, 'remove'])->name('favorites.remove');

     Route::get('/questionnaire/{step?}', [QuestionnaireController::class, 'showStep'])->name('questionnaire.step');
    Route::post('/questionnaire/{step}', [QuestionnaireController::class, 'saveStep'])->name('questionnaire.save');

    // Админка (только для пользователей с ролью admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    
    Route::resource('universities', AdminUniversityController::class);
    Route::resource('programs', AdminProgramController::class);
    Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile');
});

Route::get('/test-profile', function () {
    $user = auth()->user();
    if (!$user) {
        return 'Не авторизован';
    }
    $profile = $user->profile;
    return [
        'user_id' => $user->id,
        'target_education_level' => $profile->target_education_level ?? 'NULL',
        'current_education_level' => $profile->current_education_level ?? 'NULL',
        'budget_level' => $profile->budget_level ?? 'NULL',
    ];
});




});