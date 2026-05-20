@extends('layouts.app')

@section('title', 'Анкета - Шаг 2 из 8')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <div style="background: #323265; height: 4px; width: 25%; border-radius: 4px;"></div>
        <p style="margin-top: 10px; color: #666;">Шаг 2 из 8</p>
    </div>
    
    <h2 style="margin-bottom: 10px;"> Какой уровень образования вы ищете?</h2>
    <p style="color: #666; margin-bottom: 20px;">От этого зависит, какие программы будут рекомендованы</p>
    
    <form method="POST" action="{{ route('questionnaire.save', 2) }}">
        @csrf
        
        <div class="form-group">
            <div style="display: flex; flex-direction: column; gap: 12px; margin-top: 20px;">
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer;">
                    <input type="radio" name="target_education_level" value="spo" {{ old('target_education_level', $questionnaireData['target_education_level'] ?? '') == 'spo' ? 'checked' : '' }} required>
                    <span> СПО (колледж/техникум)</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer;">
                    <input type="radio" name="target_education_level" value="bachelor" {{ old('target_education_level', $questionnaireData['target_education_level'] ?? '') == 'bachelor' ? 'checked' : '' }}>
                    <span> Бакалавриат</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer;">
                    <input type="radio" name="target_education_level" value="specialist" {{ old('target_education_level', $questionnaireData['target_education_level'] ?? '') == 'specialist' ? 'checked' : '' }}>
                    <span> Специалитет</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer;">
                    <input type="radio" name="target_education_level" value="master" {{ old('target_education_level', $questionnaireData['target_education_level'] ?? '') == 'master' ? 'checked' : '' }}>
                    <span> Магистратура</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer;">
                    <input type="radio" name="target_education_level" value="postgraduate" {{ old('target_education_level', $questionnaireData['target_education_level'] ?? '') == 'postgraduate' ? 'checked' : '' }}>
                    <span> Аспирантура / Ординатура</span>
                </label>
            </div>
        </div>
        
        <div style="display: flex; justify-content: space-between; margin-top: 30px;">
            <button type="submit" name="action" value="prev" class="btn" style="background: #6c757d; color: white;">Назад</button>
            <button type="submit" name="action" value="next" class="btn btn-primary" style="background-color: #E31E25;">Далее</button>
        </div>
    </form>
</div>
@endsection