@extends('layouts.app')

@section('title', 'Анкета - Шаг 1 из 8')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <div style="background: #323265; height: 4px; width: 12.5%; border-radius: 4px;"></div>
        <p style="margin-top: 10px; color: #666;">Шаг 1 из 8</p>
    </div>
    
    <h2> Ваш текущий уровень образования</h2>
    
    <form method="POST" action="{{ route('questionnaire.save', 1) }}">
        @csrf
        
        <div class="form-group">
            <div style="display: flex; flex-direction: column; gap: 12px; margin-top: 20px;">
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer;">
                    <input type="radio" name="current_education_level" value="school" {{ old('current_education_level', $questionnaireData['current_education_level'] ?? '') == 'school' ? 'checked' : '' }} required>
                    <span> Школа (среднее общее образование, 9-11 классы)</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer;">
                    <input type="radio" name="current_education_level" value="spo" {{ old('current_education_level', $questionnaireData['current_education_level'] ?? '') == 'spo' ? 'checked' : '' }}>
                    <span> СПО (среднее профессиональное образование, колледж/техникум)</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer;">
                    <input type="radio" name="current_education_level" value="bachelor" {{ old('current_education_level', $questionnaireData['current_education_level'] ?? '') == 'bachelor' ? 'checked' : '' }}>
                    <span> Бакалавриат (высшее образование, 4 года)</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer;">
                    <input type="radio" name="current_education_level" value="specialist" {{ old('current_education_level', $questionnaireData['current_education_level'] ?? '') == 'specialist' ? 'checked' : '' }}>
                    <span> Специалитет (высшее образование, 5-6 лет)</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer;">
                    <input type="radio" name="current_education_level" value="master" {{ old('current_education_level', $questionnaireData['current_education_level'] ?? '') == 'master' ? 'checked' : '' }}>
                    <span> Магистратура</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer;">
                    <input type="radio" name="current_education_level" value="postgraduate" {{ old('current_education_level', $questionnaireData['current_education_level'] ?? '') == 'postgraduate' ? 'checked' : '' }}>
                    <span> Аспирантура / Ординатура</span>
                </label>
            </div>
        </div>
        
        <div style="display: flex; justify-content: flex-end; margin-top: 30px;">
            <button type="submit" name="action" value="next" class="btn btn-primary" style="background-color: #E31E25;">Далее</button>
        </div>
    </form>
</div>
@endsection