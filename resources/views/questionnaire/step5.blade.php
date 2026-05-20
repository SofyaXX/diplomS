@extends('layouts.app')

@section('title', 'Анкета - Шаг 5 из 8')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <div style="background: #323265; height: 4px; width: 62.5%; border-radius: 4px;"></div>
        <p style="margin-top: 10px; color: #666;">Шаг 5 из 8</p>
    </div>
    
    <h2 style="margin-bottom: 10px;"> Какие профессии вас привлекают?</h2>
    <p style="color: #666; margin-bottom: 20px;">Выберите одну или несколько профессий (можно оставить пустым)</p>
    
    @php
        $savedCareers = $questionnaireData['desired_career'] ?? [];
        if (is_string($savedCareers)) {
            $savedCareers = json_decode($savedCareers, true) ?? [];
        }
    @endphp
    
    <form method="POST" action="{{ route('questionnaire.save', 5) }}">
        @csrf
        
        <div class="form-group">
            <div style="display: flex; flex-wrap: wrap; gap: 12px;">
                @foreach(['Программист', 'Врач', 'Дизайнер', 'Учитель', 'Инженер', 'Экономист', 'Юрист', 'Журналист', 'Маркетолог', 'Архитектор', 'Психолог', 'Лингвист', 'Переводчик', 'Биолог', 'Химик', 'Физик', 'Математик', 'Аналитик данных', 'Менеджер', 'Бухгалтер', 'Актер', 'Музыкант', 'Фотограф', 'Веб-дизайнер', 'Тестировщик', 'Системный администратор', 'Специалист по информационной безопасности', 'HR-менеджер', 'Логист', 'Эколог', 'Фельдшер', 'Медсестра', 'Фармацевт', 'Маркетолог', 'Рекламный менеджер', 'Финансист', 'Кадровик'] as $career)
                    <label style="display: flex; align-items: center; gap: 8px; padding: 8px 15px; border: 1px solid #ddd; border-radius: 25px; cursor: pointer; transition: all 0.2s;">
                        <input type="checkbox" name="desired_career[]" value="{{ $career }}" 
                               {{ in_array($career, $savedCareers) ? 'checked' : '' }}>
                        {{ $career }}
                    </label>
                @endforeach
            </div>
        </div>
        
        <div style="display: flex; justify-content: space-between; margin-top: 30px;">
            <button type="submit" name="action" value="prev" class="btn" style="background: #6c757d; color: white;">Назад</button>
            <button type="submit" name="action" value="next" class="btn btn-primary" style="background-color: #E31E25;">Далее</button>
        </div>
    </form>
</div>
@endsection