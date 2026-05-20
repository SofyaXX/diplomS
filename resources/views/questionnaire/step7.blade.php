@extends('layouts.app')

@section('title', 'Анкета - Шаг 7 из 8')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <div style="background: #323265; height: 4px; width: 87.5%; border-radius: 4px;"></div>
        <p style="margin-top: 10px; color: #666;">Шаг 7 из 8</p>
    </div>
    
    <h2 style="margin-bottom: 20px;">Какой бюджет на обучение в год?</h2>
    
    <form method="POST" action="{{ route('questionnaire.save', 7) }}">
        @csrf
        
        <div class="form-group">
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer;">
                    <input type="radio" name="budget_level" value="budget" {{ ($questionnaireData['budget_level'] ?? '') == 'budget' ? 'checked' : '' }} required>
                    <span> Только бюджетные места (если возможно)</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer;">
                    <input type="radio" name="budget_level" value="low" {{ ($questionnaireData['budget_level'] ?? '') == 'low' ? 'checked' : '' }}>
                    <span> Низкий (до 150 000 ₽/год)</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer;">
                    <input type="radio" name="budget_level" value="middle" {{ ($questionnaireData['budget_level'] ?? '') == 'middle' ? 'checked' : '' }}>
                    <span> Средний (150 000 - 350 000 ₽/год)</span>
                </label>
                <label style="display: flex; align-items: center; gap: 10px; padding: 12px; border: 1px solid #ddd; border-radius: 10px; cursor: pointer;">
                    <input type="radio" name="budget_level" value="high" {{ ($questionnaireData['budget_level'] ?? '') == 'high' ? 'checked' : '' }}>
                    <span> Высокий (от 350 000 ₽/год)</span>
                </label>
            </div>
        </div>
        
        <div style="display: flex; justify-content: space-between; margin-top: 30px;">
            <button type="submit" name="action" value="prev" class="btn" style="background: #6c757d; color: white;">Назад</button>
            <button type="submit" name="action" value="next" class="btn btn-primary"style="background-color: #E31E25;">Далее</button>
        </div>
    </form>
</div>
@endsection