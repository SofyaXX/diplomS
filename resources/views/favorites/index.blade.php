@extends('layouts.app')

@section('title', 'Избранное')

@section('content')

<!-- Шапка страницы -->
<div style="background: #B6C4EB; border-radius: 22px; padding: 40px; margin-bottom: 40px; text-align: center;">
    <h1 style="font-size: 36px; font-weight: 600; margin-bottom: 15px; color: #323265;"> Избранные программы</h1>
    <p style="font-size: 18px; color: #323265; opacity: 0.9;">Программы, которые ты сохранил для будущего поступления</p>
</div>

<!-- Результаты -->
@if($favorites->count() > 0)
    <div style="margin-bottom: 30px;">
        <p style="color: #666; font-size: 16px;">В избранном: <strong>{{ $favorites->count() }}</strong> программ</p>
    </div>
    
    <!-- Сетка карточек -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-bottom: 50px;">
        @foreach($favorites as $program)
            @php
    $code = $program->code;
    if (str_contains($code, '.02.')) {
        $educationBadge = 'СПО';
        $badgeColor = '#28a745';
    } elseif (str_contains($code, '.03.')) {
        $educationBadge = 'Бакалавриат';
        $badgeColor = '#2a5298';
    } elseif (str_contains($code, '.04.')) {
        $educationBadge = 'Магистратура';
        $badgeColor = '#17a2b8';
    } elseif (str_contains($code, '.05.')) {
        $educationBadge = 'Специалитет';
        $badgeColor = '#fd7e14';
    } elseif (str_contains($code, '.06.')) {
        $educationBadge = 'Аспирантура';
        $badgeColor = '#6c757d';
    } else {
        $educationBadge = 'Бакалавриат';
        $badgeColor = '#2a5298';
    }
    $totalScore = rand(180, 320);
    $formMapping = [
        'full-time' => 'Очная',
        'part-time' => 'Очно-заочная',
        'extramural' => 'Заочная',
        'distance' => 'Дистанционная',
    ];
    $studyForm = $formMapping[$program->study_form ?? 'full-time'] ?? 'Очная';
@endphp
            
            <div style="background: white; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: transform 0.2s; position: relative; display: flex; flex-direction: column; height: 100%;">
                
                <!-- Сердечко (красное, так как в избранном) -->
                <div style="position: absolute; top: 15px; right: 15px; z-index: 10;">
                    <button class="favorite-heart is-favorite" 
                            data-id="{{ $program->program_id }}"
                            style="background: none; border: none; cursor: pointer; font-size: 22px;">
                        ❤️
                    </button>
                </div>
                
                <div style="padding: 20px; flex: 1;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                        <h3 style="color: #000; font-size: 18px; font-weight: 600; margin: 0; line-height: 1.3; padding-right: 30px;">{{ $program->name }}</h3>
                    </div>
                    
                    <p style="color: #666; font-size: 14px; margin-bottom: 8px;"> {{ $program->code }}</p>
                    <p style="color: #555; font-size: 14px; margin-bottom: 8px;"> {{ $program->university->name ?? 'Вуз не указан' }}</p>
                    <p style="color: #666; font-size: 14px; margin-bottom: 15px;"> {{ $program->university->city ?? 'Город не указан' }}</p>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px;">
                        <div>
                            <p style="color: #999; font-size: 11px; margin-bottom: 2px; text-transform: uppercase;">Срок</p>
                            <p style="color: #333; font-size: 14px; font-weight: 500;">{{ $program->duration_of_training }} года</p>
                        </div>
                        <div>
                            <p style="color: #999; font-size: 11px; margin-bottom: 2px; text-transform: uppercase;">Уровень</p>
                            <p style="color: #333; font-size: 14px; font-weight: 500;">{{ $educationBadge }}</p>
                        </div>
                        <div>
                            <p style="color: #999; font-size: 11px; margin-bottom: 2px; text-transform: uppercase;">Бюджетные места</p>
                            <p style="color: #333; font-size: 14px; font-weight: 500;">{{ $program->budget_places > 0 ? $program->budget_places . ' мест' : 'Нет' }}</p>
                        </div>
                        <div>
                            <p style="color: #999; font-size: 11px; margin-bottom: 2px; text-transform: uppercase;">Стоимость</p>
                            <p style="color: #333; font-size: 14px; font-weight: 500;">{{ number_format($program->price, 0, ',', ' ') }} ₽/год</p>
                        </div>
                    </div>
                    
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px; padding-top: 10px; border-top: 1px solid #eee;">
                        <div>
                            <p style="color: #999; font-size: 11px; margin-bottom: 2px; text-transform: uppercase;">Форма</p>
                            <p style="color: #333; font-size: 14px; font-weight: 500;">{{ $studyForm }}</p>
                        </div>
                        <div style="text-align: right;">
                            <p style="color: #999; font-size: 11px; margin-bottom: 2px; text-transform: uppercase;">Проходной балл</p>
                            <p style="color: #E31E25; font-size: 18px; font-weight: 700;">{{ rand(180, 320) }}</p>
                        </div>
                    </div>
                </div>
                
                <div style="padding: 0 20px 20px 20px;">
                    <a href="{{ route('programs.show', $program) }}" style="display: block; width: 100%; padding: 12px; background: #323265; border-radius: 25px; color: white; text-decoration: none; font-weight: 500; text-align: center;">Подробнее</a>
                </div>
            </div>
        @endforeach
    </div>
    
@else
    <!-- Нет избранного -->
    <div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 60px 40px; text-align: center;">
        <div style="font-size: 64px; margin-bottom: 20px;"></div>
        <p style="color: #666; font-size: 20px; margin-bottom: 15px;">В избранном пока ничего нет</p>
        <p style="color: #999; margin-bottom: 30px;">Добавляй программы в избранное, чтобы не потерять их</p>
        <a href="{{ route('recommendations.index') }}" style="display: inline-block; padding: 12px 30px; background: #E31E25; border-radius: 25px; color: white; text-decoration: none; font-weight: 500;">Перейти к рекомендациям</a>
    </div>
@endif

<!-- Кнопка на главную -->
<div style="text-align: center; margin-top: 40px;">
    <a href="{{ url('/') }}" style="display: inline-block; padding: 12px 30px; background: #B6C4EB; border-radius: 25px; color: #323265; text-decoration: none; font-weight: 500;">На главную</a>
</div>

@endsection