@extends('layouts.app')

@section('title', $university->name)

@section('content')

<!-- Шапка вуза -->
<div style="background: #B6C4EB; border-radius: 22px; padding: 40px; margin-bottom: 40px; color: black;">
    <h1 style="font-size: 36px; font-weight: 600; margin-bottom: 15px;">{{ $university->name }}</h1>
    <div style="display: flex; flex-wrap: wrap; gap: 30px; margin-top: 20px;">
        <div style="display: flex; align-items: center; gap: 8px;">
            <span style="font-size: 20px;"></span>
            <span style="font-size: 18px;">{{ $university->city }}</span>
        </div>
        <div style="display: flex; align-items: center; gap: 8px;">
            <span style="font-size: 20px;"></span>
            <span style="font-size: 18px;">Рейтинг: {{ $university->rating ?? '—' }}</span>
        </div>
        @if($university->website)
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 20px;"></span>
                <a href="{{ $university->website }}" target="_blank" style="color: black; text-decoration: none; font-size: 18px;">{{ $university->website }}</a>
            </div>
        @endif
    </div>
</div>



<!-- Заголовок программ -->
<h2 style="color: #000; font-size: 32px; font-weight: 400; margin-bottom: 30px;"> Направления подготовки</h2>

<!-- Сетка программ -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-bottom: 50px;">
    @foreach($programs as $program)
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
            
            <!-- Сердечко -->
            <div style="position: absolute; top: 15px; right: 15px; z-index: 10;">
                <button class="favorite-heart {{ $program->isFavoritedByUser(auth()->id()) ? 'is-favorite' : '' }}" 
                        data-id="{{ $program->program_id }}"
                        style="background: none; border: none; cursor: pointer; font-size: 22px;">
                    {{ $program->isFavoritedByUser(auth()->id()) ? '❤️' : '🤍' }}
                </button>
            </div>
            
            <div style="padding: 20px; flex: 1;">
                <h3 style="color: #000; font-size: 20px; font-weight: 600; margin-bottom: 8px; padding-right: 30px;">{{ $program->name }}</h3>
                <p style="color: #555; font-size: 14px; margin-bottom: 15px;"> {{ $program->code }}</p>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px 15px; margin-bottom: 15px;">
                    <div>
                        <p style="color: #999; font-size: 11px; margin-bottom: 2px; text-transform: uppercase;">Срок</p>
                        <p style="color: #333; font-size: 14px; font-weight: 500;">{{ $program->duration_of_training }} {{ trans_choice('год|года|лет', $program->duration_of_training) }}</p>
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
                        <p style="color: #E31E25; font-size: 18px; font-weight: 700;">{{ $totalScore }}</p>
                    </div>
                </div>
            </div>
            
            <div style="padding: 0 20px 20px 20px;">
                <a href="{{ route('programs.show', $program) }}" style="display: block; width: 100%; padding: 12px; background: #E31E25; border-radius: 25px; color: white; text-decoration: none; font-weight: 500; text-align: center; transition: opacity 0.2s; box-sizing: border-box;">ПОДРОБНЕЕ</a>
            </div>
        </div>
    @endforeach
</div>

<!-- Кнопка назад -->
<div style="text-align: center; margin-bottom: 40px;">
    <a href="{{ url()->previous() }}" style="display: inline-block; width: 250px; padding: 14px; background: #B6C4EB; border-radius: 25px; color: #323265; text-decoration: none; font-weight: 500; text-align: center;">Назад</a>
</div>

@endsection