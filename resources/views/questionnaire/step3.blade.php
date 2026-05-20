@extends('layouts.app')

@section('title', 'Анкета - Шаг 3 из 8')

@section('content')
<div class="card" style="max-width: 700px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <div style="background: #323265; height: 4px; width: 37.5%; border-radius: 4px;"></div>
        <p style="margin-top: 10px; color: #666;">Шаг 3 из 8</p>
    </div>
    
    <h2 style="margin-bottom: 10px;"> Ваши баллы</h2>
    <p style="color: #666; margin-bottom: 20px;">Это поможет точнее подобрать программы</p>
    
    @php
        $savedEgeScores = $questionnaireData['ege_scores'] ?? [];
    @endphp
    
    <form method="POST" action="{{ route('questionnaire.save', 3) }}">
        @csrf
        
        <div class="form-group">
            <label>Ваш средний балл аттестата (опционально)</label>
            <input type="number" name="average_grade" class="form-control" step="0.1" min="0" max="5" 
                   value="{{ old('average_grade', $questionnaireData['average_grade'] ?? '') }}" placeholder="Например: 4.7">
            <small>От 0 до 5. Если не знаете, оставьте пустым.</small>
        </div>
        
        <div class="form-group">
            <label>Ваш общий балл ЕГЭ (сумма всех экзаменов, опционально)</label>
            <input type="number" name="total_ege_score" class="form-control" min="0" max="400" 
                   value="{{ old('total_ege_score', $questionnaireData['total_ege_score'] ?? '') }}" placeholder="Например: 210">
        </div>
        
        <hr>
        
        <h3 style="margin-bottom: 10px;">Баллы ЕГЭ по предметам</h3>
        <p style="color: #666; margin-bottom: 15px;">Укажите баллы по тем предметам, которые сдавали (опционально)</p>
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
            @foreach(['Русский язык', 'Математика', 'Информатика', 'Физика', 'Химия', 'Биология', 'История', 'Обществознание', 'Литература', 'География', 'Иностранный язык'] as $subject)
                <div class="form-group">
                    <label>{{ $subject }}</label>
                    <input type="number" name="ege_scores[{{ $subject }}]" class="form-control" min="0" max="100" 
                           value="{{ old('ege_scores.' . $subject, $savedEgeScores[$subject] ?? '') }}" placeholder="0-100">
                </div>
            @endforeach
        </div>
        
        <div style="display: flex; justify-content: space-between; margin-top: 30px;">
            <button type="submit" name="action" value="prev" class="btn" style="background: #6c757d; color: white;">Назад</button>
            <button type="submit" name="action" value="next" class="btn btn-primary" style="background-color: #E31E25;">Далее</button>
        </div>
    </form>
</div>
@endsection