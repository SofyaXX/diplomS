<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class QuestionnaireController extends Controller
{
    private $steps = [
        1 => ['current_education_level'],
        2 => ['target_education_level'],
        3 => ['average_grade', 'total_ege_score', 'ege_scores'],
        4 => ['favorite_subjects'],
        5 => ['desired_career'],
        6 => ['study_form'],
        7 => ['budget_level'],
        8 => ['city', 'ready_to_relocate'],
    ];
    
    public function showStep($step = 1)
{
    $profile = auth()->user()->profile ?? new Profile();
    
    // Извлекаем сохранённые данные анкеты из JSON
    $questionnaireData = [];
    if ($profile->questionnaire_data) {
        $questionnaireData = json_decode($profile->questionnaire_data, true) ?? [];
    }
    
    // Добавим отладку
    Log::info('ШАГ ' . $step . ' - questionnaireData: ' . json_encode($questionnaireData));
    
    return view('questionnaire.step' . $step, compact('profile', 'questionnaireData', 'step'));
}
    
   public function saveStep(Request $request, $step)
{
    $rules = $this->getValidationRules($step);
    $validated = $request->validate($rules);
    
    $profile = auth()->user()->profile ?? new Profile(['user_id' => auth()->id()]);
    
    // Получаем существующие данные анкеты
    $questionnaireData = $profile->questionnaire_data ? json_decode($profile->questionnaire_data, true) : [];
    
    // Перезаписываем новыми данными
    foreach ($validated as $key => $value) {
        $questionnaireData[$key] = $value;
    }
    $profile->questionnaire_data = json_encode($questionnaireData);
    
    // Сохраняем в отдельные поля (для быстрых запросов)
    foreach ($validated as $key => $value) {
        if ($key === 'ege_scores') {
            $profile->ege_scores = json_encode($value);
        } elseif ($key === 'favorite_subjects') {
            $profile->favorite_subjects = json_encode($value);
        } elseif ($key === 'study_form') {
            $profile->study_form = json_encode($value);
        } elseif ($key === 'desired_career') {
            $profile->desired_career = json_encode($value);
        } elseif ($key === 'ready_to_relocate') {
    $profile->ready_to_relocate = $value ? true : false;
} elseif ($key === 'city') {
            $profile->city = $value;
        } elseif ($key === 'budget_level') {
            $profile->budget_level = $value;
        } elseif ($key === 'current_education_level') {
            $profile->current_education_level = $value;
        } elseif ($key === 'target_education_level') {
            $profile->target_education_level = $value;
        } elseif ($key === 'average_grade') {
            $profile->average_grade = $value;
        } elseif ($key === 'total_ege_score') {
            $profile->total_ege_score = $value;
        }
    }
    
    $profile->save();
    
    if ($request->input('action') === 'next' && $step < 8) {
        return redirect()->route('questionnaire.step', $step + 1);
    } elseif ($request->input('action') === 'prev' && $step > 1) {
        return redirect()->route('questionnaire.step', $step - 1);
    }
    
    return redirect()->route('recommendations.index')
                     ->with('success', 'Анкета сохранена! Вот ваши персонализированные рекомендации.');
}
    
    private function getValidationRules($step)
    {
        $rules = [
            1 => ['current_education_level' => 'required|in:school,spo,bachelor,specialist,master,postgraduate'],
            2 => ['target_education_level' => 'required|in:spo,bachelor,specialist,master,postgraduate'],
            3 => [
                'average_grade' => 'nullable|numeric|min:0|max:5',
                'total_ege_score' => 'nullable|integer|min:0|max:400',
                'ege_scores' => 'nullable|array',
                'ege_scores.*' => 'nullable|integer|min:0|max:100',
            ],
            4 => ['favorite_subjects' => 'nullable|array'],
            5 => ['desired_career' => 'nullable|array'], // Изменено на array для множественного выбора
            6 => ['study_form' => 'nullable|array'],
            7 => ['budget_level' => 'required|in:budget,low,middle,high'],
            8 => [
                'city' => 'nullable|string|max:100',
                'ready_to_relocate' => 'nullable|boolean',
            ],
        ];
        
        return $rules[$step] ?? [];
    }
}