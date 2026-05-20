@extends('layouts.app')

@section('title', 'Анкета - Шаг 4 из 8')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <div style="background: #323265; height: 4px; width: 50%; border-radius: 4px;"></div>
        <p style="margin-top: 10px; color: #666;">Шаг 4 из 8</p>
    </div>
    
    <h2 style="margin-bottom: 10px;"> Ваши любимые школьные предметы</h2>
    <p style="color: #666; margin-bottom: 20px;">Выберите те, которые вам нравятся (можно несколько)</p>
    
    @php
        $savedSubjects = $questionnaireData['favorite_subjects'] ?? [];
    @endphp
    
    <form method="POST" action="{{ route('questionnaire.save', 4) }}">
        @csrf
        
        <div class="form-group">
            <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                @foreach(['Математика', 'Информатика', 'Русский язык', 'Литература', 'Физика', 'Химия', 'Биология', 'История', 'Обществознание', 'География', 'Иностранный язык'] as $subject)
                    <label style="display: flex; align-items: center; gap: 5px; padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px; cursor: pointer;">
                        <input type="checkbox" name="favorite_subjects[]" value="{{ $subject }}" 
                               {{ in_array($subject, $savedSubjects) ? 'checked' : '' }}>
                        {{ $subject }}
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